#!/usr/bin/env bash
# Recorre las pantallas de TuPlanner en otro idioma y anota los textos que quedaron sin traducir.
# Uso: IDIOMA=en bash tests/idiomas_recorrido.sh        (necesita PostgreSQL local con el usuario tuplanner, clave prueba)
#   IDIOMA=en   idioma que se fuerza para TODA la página (IDIOMA_PRUEBA); vacío = cada quien su idioma (el del cliente en el portal)
#   FALTANTES=/tmp/faltan.txt   archivo donde se anotan los textos sin traducir (IDIOMA_FALTANTES)
#   SALIDA=/tmp/te_idiomas      carpeta donde quedan las páginas y los PDF
set -u
cd "$(dirname "$0")/.."
IDIOMA=${IDIOMA-en}; FALTANTES=${FALTANTES:-/tmp/te_faltan.txt}; SALIDA=${SALIDA:-/tmp/te_idiomas}
export DB=tuplanner_idiomas_prueba PGPASSWORD=${PGPASSWORD:-prueba} PGTZ=America/Guayaquil
PUERTO=${PUERTO:-8197}; BASE="http://127.0.0.1:$PUERTO"
export TUPLANNER_DB_NAME=$DB TUPLANNER_DB_USER=tuplanner TUPLANNER_DB_PASS=$PGPASSWORD TUPLANNER_URL=$BASE
export TUPLANNER_UPLOADS="$SALIDA/uploads" TUKAN_IA_ENV="$SALIDA/ia.env" TUKAN_CORREO_ENV="$SALIDA/correo.env"
rm -rf "$SALIDA"; mkdir -p "$SALIDA/uploads"; rm -f "$FALTANTES"
psql -h 127.0.0.1 -U tuplanner -d postgres -qc "DROP DATABASE IF EXISTS $DB" -c "CREATE DATABASE $DB" > /dev/null 2>&1
php tests/idiomas_datos.php "${CLIENTE_IDIOMA:-en}" > "$SALIDA/datos.txt" 2> "$SALIDA/datos_errores.txt" || { echo "No se pudieron crear los datos:"; cat "$SALIDA/datos_errores.txt" | head; exit 1; }
v() { grep "^$1=" "$SALIDA/datos.txt" | head -1 | cut -d= -f2-; }
IDIOMA_PRUEBA=$IDIOMA IDIOMA_FALTANTES=$FALTANTES php -S 127.0.0.1:$PUERTO -t public tests/router.php > "$SALIDA/servidor.log" 2>&1 &
SERVIDOR=$!; trap 'kill $SERVIDOR 2>/dev/null' EXIT; sleep 1
JAR="$SALIDA/cookies"
# Entrar
curl -s -c "$JAR" -o "$SALIDA/login.html" "$BASE/?r=login"
T=$(grep -o 'name="csrf" value="[^"]*"' "$SALIDA/login.html" | head -1 | sed 's/.*value="//;s/"$//')
curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "login: %{http_code}\n" --data-urlencode "csrf=$T" --data-urlencode "email=$(v email)" --data-urlencode "clave=claveSegura1" "$BASE/?r=login"
E=$(v evento)
RUTAS=(
 "login" "inicio" "calendario" "calendario&vista=sabados" "eventos" "evento&id=$E" "evento_editar&id=$E" "evento_nuevo" "cotizacion&id=$E" "contrato&id=$E" "evento_pagos&id=$E"
 "evento_dia&id=$E" "evento_dia&id=$E&tab=personal" "evento_dia&id=$E&tab=proveedores" "evento_dia&id=$E&tab=cronograma" "invitados&id=$E" "invitados&id=$E&ver=mesas" "invitados&id=$E&ver=invitacion"
 "clientes" "cliente&id=$(v cliente)" "seguimiento" "cobros" "mensajes" "catalogo" "paquetes" "espacios" "personal" "proveedores" "proveedor&id=$(v proveedor)" "mobiliario"
 "reportes" "configuracion" "configuracion&tab=reglas" "configuracion&tab=cobros" "configuracion&tab=pagina" "usuarios" "mi_cuenta" "planes" "notificaciones" "mas" "plano" "plano&p=$(v plano)" "metas"
 "cuestionarios" "puntaje_proveedores" "incidencias" "compras" "compra&id=$(v compra)" "por_pagar" "ayuda" "telegram" "tufactura" "ia_cotizacion" "staff_equipo"
)
for r in "${RUTAS[@]}"; do
  n=$(echo "$r" | tr '&=' '__'); c=$(curl -s -b "$JAR" -o "$SALIDA/$n.html" -w "%{http_code}" "$BASE/?r=$r"); echo "$c  $r"
done
marca() { echo "$1 $( [ -f "$FALTANTES" ] && wc -l < "$FALTANTES" || echo 0)" >> "$SALIDA/marcas.txt"; }
marca privadas_fin
PUBLICAS=(
 "sitio&s=$(v slug)" "cot&t=$(v tok_cot)" "portal&t=$(v tok_portal)" "firmar&t=$(v tok_contrato)" "portal_cuestionario&t=$(v tok_portal)" "portal_extras&t=$(v tok_portal)" "portal_invitados&t=$(v tok_portal)"
 "portal_invitados&t=$(v tok_portal)&ver=mesas" "portal_pagar&t=$(v tok_portal)" "encuesta&t=$(v tok_encuesta)" "invitacion&t=$(v tok_invitado)" "puerta&t=$(v tok_puerta)" "vivo&t=$(v tok_vivo)" "staff&t=$(v tok_staff)"
 "portal_proveedor&t=$(v tok_proveedor)" "verificar&c=XXXX" "registro" "privacidad" "disponible&s=$(v slug)&fecha=2030-01-02" "consulta&s=$(v slug)"
)
for r in "${PUBLICAS[@]}"; do
  n=pub_$(echo "$r" | tr '&=' '__' | cut -c1-40); c=$(curl -s -o "$SALIDA/$n.html" -w "%{http_code}" "$BASE/?r=$r"); echo "$c  $r"
done
marca publicas_fin
# PDF (con sesión) y PDF del portal (sin sesión)
for t in "cotizacion&id=$(v cot)" "contrato&id=$(v contrato)" "recibo&id=$(v pago)" "estado_cuenta&id=$E" "hoja&id=$E" "invitados&id=$E" "mesas&id=$E" "cronograma&id=$E" "plano&id=$(v plano)" "formulario&id=$E" "orden_compra&id=$(v compra)"; do
  n=$(echo "$t" | tr '&=' '__'); c=$(curl -s -b "$JAR" -o "$SALIDA/pdf_$n.pdf" -w "%{http_code}" "$BASE/?r=pdf&tipo=$t"); echo "$c  pdf $t"
done
curl -s -o "$SALIDA/pdf_portal_contrato.pdf" -w "%{http_code}  pdf portal contrato\n" "$BASE/?r=portal&t=$(v tok_portal)&contrato=pdf"
curl -s -o "$SALIDA/pdf_cot_publica.pdf" -w "%{http_code}  pdf cot publica\n" "$BASE/?r=cot&t=$(v tok_cot)&pdf=1"
marca pdf_fin
grep -iE "fatal|warning|deprecated|notice" "$SALIDA/servidor.log" | sort | uniq -c | head -20
[ -f "$FALTANTES" ] && echo "Sin traducir: $(sort -u "$FALTANTES" | wc -l) textos (en $FALTANTES)"
