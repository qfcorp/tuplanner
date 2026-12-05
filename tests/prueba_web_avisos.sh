#!/usr/bin/env bash
# Avisos de Tukán en TuPlanner, de punta a punta con un navegador de verdad (Chromium con Playwright) y un Panel Tukán Central DE PRUEBA
# (el de ../tukan-central, con "php -S"; sin internet). Comprueba: la ventana al entrar (una por día), la campanita, la franja, la urgente,
# quién NO los ve (vendedor, coordinador, consulta, sin sesión, demo, cuenta del revisor de Google, app de iPhone, súper usuario mirando),
# el módulo «avisos_tukan» apagado y el Panel caído.
# Uso: PGPASSWORD=prueba bash tests/prueba_web_avisos.sh [carpeta de capturas]
# Variables: TUKAN_CENTRAL_DIR (carpeta de tukan-central, por defecto ../tukan-central), DB (base de prueba, se borra),
#            PGPORT (puerto de PostgreSQL, por defecto 5432), PUERTO_WEB y PUERTO_CENTRAL (por defecto uno libre).
set -u
export PGTZ=${PGTZ:-America/Guayaquil}
cd "$(dirname "$0")/.."
RAIZ=$(pwd)
CENTRAL=${TUKAN_CENTRAL_DIR:-$RAIZ/../tukan-central}
[ -f "$CENTRAL/compartido/tukan_avisos.php" ] || { echo "No encuentro tukan-central en $CENTRAL (TUKAN_CENTRAL_DIR=...)"; exit 1; }
CENTRAL=$(cd "$CENTRAL" && pwd)
DB=${DB:-tuplanner_avisos_prueba}
export PGPASSWORD=${PGPASSWORD:-prueba}
export PGPORT=${PGPORT:-5432}
TMP=$(mktemp -d)
CAPTURAS="${1:-$TMP/capturas}"; mkdir -p "$CAPTURAS"
libre() { php -r '$s = stream_socket_server("tcp://127.0.0.1:0"); $n = stream_socket_get_name($s, false); echo substr($n, strrpos($n, ":") + 1);'; }
PC=${PUERTO_CENTRAL:-$(libre)}; PF=${PUERTO_WEB:-$(libre)}
PIDS=()
trap 'for p in "${PIDS[@]}"; do kill "$p" 2>/dev/null; done; rm -rf "$TMP"' EXIT
esperar() { for _ in $(seq 1 60); do curl -s -o /dev/null "$1" && return 0; sleep 0.1; done; echo "No arrancó $1"; return 1; }

# --- TuPlanner: base nueva, cuentas reales (activas), una demo, la del revisor de Google y un administrador, vendedor, coordinador y consulta
psql -h 127.0.0.1 -U tuplanner -d postgres -qc "DROP DATABASE IF EXISTS $DB" > /dev/null 2>&1
psql -h 127.0.0.1 -U tuplanner -d postgres -qc "CREATE DATABASE $DB" > /dev/null || { echo "ERROR: no se pudo crear la base $DB"; exit 1; }
psql -h 127.0.0.1 -U tuplanner -d "$DB" -q -v ON_ERROR_STOP=1 -f db/schema.sql > /dev/null || { echo "ERROR en schema.sql"; exit 1; }
for m in db/migraciones/*.sql; do [ -f "$m" ] || continue; psql -h 127.0.0.1 -U tuplanner -d "$DB" -q -v ON_ERROR_STOP=1 -f "$m" > /dev/null || { echo "ERROR en $m"; exit 1; }; done
export TUPLANNER_DB_PORT=$PGPORT TUPLANNER_DB_NAME=$DB TUPLANNER_DB_USER=tuplanner TUPLANNER_DB_PASS=$PGPASSWORD TUPLANNER_UPLOADS=$TMP/uploads TUPLANNER_BORRADOS=$TMP/borrados
export TUPLANNER_AVISOS=$TMP/avisos TUPLANNER_URL=http://127.0.0.1:$PF TUKAN_SOLO_CENTRAL=0 TUKAN_IA_ENV=/no/existe TUKAN_CORREO_ENV=/no/existe
mkdir -p "$TMP/avisos"
N1=$(php tests/crear_cuenta.php quinta "Agencia Uno" dueno@uno.test) || exit 1
N2=$(php tests/crear_cuenta.php quinta "Agencia Dos" dueno@dos.test) || exit 1
N3=$(php tests/crear_cuenta.php quinta "Agencia Demo" dueno@demo.test) || exit 1
N4=$(php tests/crear_cuenta.php quinta "Agencia Ejemplo Google Play" revisor@ejemplo.test) || exit 1
HASH=$(php -r 'echo password_hash("claveSegura1", PASSWORD_DEFAULT);')
SUPER=$(php -r 'echo password_hash("SuperClave2026", PASSWORD_DEFAULT);')
PSQL="psql -h 127.0.0.1 -U tuplanner -d $DB -q"
$PSQL -v ON_ERROR_STOP=1 <<SQL || { echo "ERROR preparando TuPlanner"; exit 1; }
UPDATE negocios SET estado = 'activo', activo_hasta = CURRENT_DATE + 30, prueba_hasta = NULL WHERE id IN ($N1, $N2, $N4);
INSERT INTO usuarios (negocio_id, nombre, email, password_hash, rol) VALUES
  ($N1, 'Ana Administradora', 'admin@uno.test', '$HASH', 'admin'),
  ($N1, 'Vera Vendedora', 'vendedor@uno.test', '$HASH', 'vendedor'),
  ($N1, 'Carlos Coordinador', 'coordinador@uno.test', '$HASH', 'coordinador'),
  ($N1, 'Conrado Consulta', 'consulta@uno.test', '$HASH', 'consulta');
INSERT INTO superadmins (nombre, email, password_hash) VALUES ('Dimitry', 'super@tukan.prueba', '$SUPER');
SQL

# --- Panel Tukán Central de prueba: el programa «tuplanner» con sus dos negocios y los avisos de siempre
export TUKAN_CENTRAL_DATOS="$TMP/central" TUKAN_CENTRAL_ENV=/no/existe TELEGRAM_BOT_TOKEN=
TUKAN_CENTRAL_KEY=$(php -r "echo bin2hex(random_bytes(32));"); export TUKAN_CENTRAL_KEY
( cd "$CENTRAL" && php tests/avisos_preparar_central.php tuplanner "$N1,$N2" quinta ) > "$TMP/central.txt" || { echo "ERROR preparando el Panel de prueba"; cat "$TMP/central.txt"; exit 1; }
SECRETO=$(sed -n 1p "$TMP/central.txt")
( cd "$CENTRAL" && TUKAN_CENTRAL_URL="http://127.0.0.1:$PC" exec php -S "127.0.0.1:$PC" -t public ) > "$TMP/central.log" 2>&1 & PIDS+=($!)
CENTRAL_PID=$!
esperar "http://127.0.0.1:$PC/" || exit 1

# --- TuPlanner con el conector al Panel de prueba
TUKAN_CENTRAL_ID=tuplanner TUKAN_CENTRAL_SECRET="$SECRETO" TUKAN_CENTRAL_URL="http://127.0.0.1:$PC" \
  php -S "127.0.0.1:$PF" -t public tests/router.php > "$TMP/web.log" 2>&1 & PIDS+=($!)
esperar "http://127.0.0.1:$PF/?r=login" || exit 1

echo "== php src/tukan_avisos.php probar"
printf 'TUKAN_CENTRAL_ID=tuplanner\nTUKAN_CENTRAL_SECRET=%s\nTUKAN_CENTRAL_URL=http://127.0.0.1:%s\n' "$SECRETO" "$PC" > "$TMP/prueba.env"
php src/tukan_avisos.php probar "$TMP/prueba.env" "$N1" | tail -4

BASE="http://127.0.0.1:$PF" DB="$DB" N1="$N1" N2="$N2" N3="$N3" N4="$N4" AVISOS_DIR="$TMP/avisos" SALIDA="$CAPTURAS" CENTRAL_DB="$TMP/central/central.sqlite" CENTRAL_PID="$CENTRAL_PID" \
  python3 tests/prueba_web_avisos.py
RES=$?
if grep -qiE "fatal|warning|deprecated|notice" "$TMP/web.log"; then echo "AVISOS DE PHP:"; grep -hiE "fatal|warning|deprecated|notice" "$TMP/web.log" | sort | uniq -c | head; RES=1; else echo "Sin avisos de PHP."; fi
[ $RES -ne 0 ] && { echo "--- web.log"; tail -15 "$TMP/web.log"; echo "--- central.log"; tail -10 "$TMP/central.log"; }
exit $RES
