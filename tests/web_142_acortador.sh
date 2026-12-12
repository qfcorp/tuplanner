#!/usr/bin/env bash
# 🔗 Achicar enlaces (12 dic 2026): la pantalla /?r=acortador (GET), los pedidos POST con y sin CSRF, el menú, el botón bajo las cajas de
# texto, el módulo «acortador» apagado y los correos (correo_cuerpo: el enlace largo sale achicado; el de contraseña no).
# El acortador (YOURLS) es DE MENTIRA (tests/yourls_falso.php o la opción 'http' de la pieza): nunca se llama al de verdad.
# Lo carga tests/run_web.sh (con web_base.sh); TUKAN_ACORTADOR_ENV es el archivo de prueba que deja run_web.sh.
planes_de_antes
LARGO="https://tuplanner.tukanec.com/?r=cot&t=abcdef0123456789abcdef0123456789&ver=completa"
pedir() { # datos...  → código HTTP; respuesta en $TMP/post.html
  curl -s -b "$JAR" -c "$JAR" -o "$TMP/post.html" -w "%{http_code}" -H 'X-Requested-With: XMLHttpRequest' "$@" "$BASE/?r=acortador"
}

echo "1. Sin el acortador configurado en el servidor"
: > "$TUKAN_ACORTADOR_ENV"
registrar quinta "Eventos Enlaces $RANDOM"
check "La pantalla abre" "200" "$(get "r=acortador")"
contiene "Avisa que todavía no está conectado" "$TMP/pag.html" "todavía no está conectado"
get "r=inicio" > /dev/null
no_contiene "Sin configurar: sin el botón bajo las cajas de texto" "$TMP/pag.html" 'data-modo="barra"'

echo "2. Con el acortador de mentira"
for _intento in 1 2 3 4 5; do   # puerto alto al azar; si está ocupado, otro
  PY=$((20000 + RANDOM % 40000))
  php -S 127.0.0.1:"$PY" tests/yourls_falso.php > /dev/null 2>&1 &
  YPID=$!
  for _ in $(seq 1 30); do curl -s -d signature=TokenDePrueba123 -d action=db-stats "http://127.0.0.1:$PY/" 2>/dev/null | grep -q total_links && break 2; sleep 0.1; done
  kill $YPID 2>/dev/null
done
printf 'TUKAN_ACORTADOR_URL=http://127.0.0.1:%s\nTUKAN_ACORTADOR_TOKEN=TokenDePrueba123\n' "$PY" > "$TUKAN_ACORTADOR_ENV"
check "GET: la pantalla abre" "200" "$(get "r=acortador")"
contiene "Trae el formulario para pegar el enlace" "$TMP/pag.html" 'id="tka-form"'
contiene "Título «Achicar enlaces»" "$TMP/pag.html" "Achicar enlaces"
contiene "El dueño ve los Ajustes" "$TMP/pag.html" 'id="tka-ajustes"'
contiene "Dentro del diseño (menú del programa)" "$TMP/pag.html" 'id="tk-menu"'
contiene "El menú tiene «Achicar enlaces»" "$TMP/pag.html" 'href="/?r=acortador"'
T=$(csrf)
get "r=inicio" > /dev/null
contiene "Las páginas internas traen el botón bajo las cajas de texto" "$TMP/pag.html" 'data-modo="barra"'
contiene "… con la dirección de la pantalla" "$TMP/pag.html" 'data-url="/?r=acortador"'
check "Una sola vez en la página" "1" "$(grep -o 'data-modo="barra"' "$TMP/pag.html" | wc -l | tr -d ' ')"

check "POST sin CSRF: 403" "403" "$(pedir --data-urlencode "accion=achicar" --data-urlencode "url=$LARGO")"
contiene "… responde JSON con ok:false (no una página)" "$TMP/post.html" '"ok":false'
no_contiene "… y no achica" "$TMP/post.html" 'ir.tukansoftware.com'
check "POST con CSRF: 200" "200" "$(pedir --data-urlencode "csrf=$T" --data-urlencode "accion=achicar" --data-urlencode "url=$LARGO" --data-urlencode "dominio=ir.tukansoftware.com")"
contiene "Achica: https://ir.tukansoftware.com/ + 7 letras" "$TMP/post.html" '"corto":"https://ir.tukansoftware.com/[a-z2-9]\{7\}"'
contiene "Trae el QR" "$TMP/post.html" '"qr":"https://ir.tukansoftware.com/[a-z2-9]\{7\}.qr"'
check "Quedó en el historial del negocio" "1" "$(sql "SELECT count(*) FROM tukan_acortador_enlaces WHERE cliente_ref = '$NID' AND origen = 'manual'")"
check "Botón de la caja de texto: 200" "200" "$(pedir --data-urlencode "csrf=$T" --data-urlencode "accion=texto" --data-urlencode "texto=Su cotización: $LARGO")"
contiene "… cambia el enlace dentro del texto" "$TMP/post.html" '"texto":"Su cotización: https://ir.tukansoftware.com/'

echo "3. Un vendedor (no es dueño ni administrador)"
ID_DUENO=$(sql "SELECT id FROM usuarios WHERE negocio_id=$NID AND rol='dueno' LIMIT 1")
sql "UPDATE usuarios SET rol='vendedor' WHERE id=$ID_DUENO" > /dev/null
check "El vendedor también usa la pantalla" "200" "$(get "r=acortador")"
no_contiene "… pero sin los Ajustes" "$TMP/pag.html" 'id="tka-ajustes"'
sql "UPDATE usuarios SET rol='dueno' WHERE id=$ID_DUENO" > /dev/null

echo "4. Módulo apagado para el negocio"
pagar_plan quinta   # (en la demo con todos los módulos, quitar uno no cuenta: como en web_141)
sql "UPDATE negocios SET modulos_quitados='acortador' WHERE id=$NID" > /dev/null
check "La pantalla no abre (403)" "403" "$(get "r=acortador")"
no_contiene "… sin formulario" "$TMP/pag.html" 'id="tka-form"'
contiene "… dice que está apagado (no pide cotización)" "$TMP/pag.html" "apagado para tu negocio"
get "r=inicio" > /dev/null
no_contiene "Sin «Achicar enlaces» en el menú" "$TMP/pag.html" 'href="/?r=acortador"'
no_contiene "Sin el botón bajo las cajas de texto" "$TMP/pag.html" 'data-modo="barra"'
T=$(csrf)
check "POST con el módulo apagado: 403" "403" "$(pedir --data-urlencode "csrf=$T" --data-urlencode "accion=achicar" --data-urlencode "url=$LARGO")"
no_contiene "… y no achica" "$TMP/post.html" '"corto"'
sql "UPDATE negocios SET modulos_quitados='' WHERE id=$NID" > /dev/null
kill $YPID 2>/dev/null

echo "5. Correos (función única correo_cuerpo, sin sesión: la cuenta es el negocio)"
correo() { # negocio unSoloUso texto
  TUPLANNER_DB_NAME=$DB TUPLANNER_DB_USER=tuplanner TUPLANNER_DB_PASS=$PGPASSWORD php -r '
    define("TUKAN_SIN_SESION", true);
    require "app/bootstrap.php";
    tukan_acortador_config(["http" => fn (array $d) => $d["action"] === "shorturl"
        ? [200, ["status" => "success", "url" => ["keyword" => $d["keyword"], "url" => $d["url"]]]] : [200, ["db-stats" => ["total_links" => 0]]]]);
    echo correo_cuerpo($argv[3], (int) $argv[1], false, $argv[2] === "1");' "$1" "$2" "$3"
}
C="Hola. Su cotización está aquí: $LARGO. Gracias."
check "Un correo con enlace largo sale achicado" "1" "$(correo "$NID" 0 "$C" | grep -c '^Hola. Su cotización está aquí: https://ir.tukansoftware.com/[a-z2-9]\{7\}. Gracias.$')"
CLAVE="Para cambiar su contraseña entre aquí: https://tuplanner.tukanec.com/?r=clave&token=9f8e7d6c5b4a39281706aabbccdd"
check "Un correo de contraseña (un solo uso) NO se achica" "$CLAVE" "$(correo "$NID" 1 "$CLAVE")"
sql "UPDATE negocios SET modulos_quitados='acortador' WHERE id=$NID" > /dev/null
check "Con el módulo apagado el correo sale igual" "$C" "$(correo "$NID" 0 "$C")"
sql "UPDATE negocios SET modulos_quitados='' WHERE id=$NID" > /dev/null

echo "6. App de iPhone con el acortador sin configurar: sin el WhatsApp de Tukán (Apple 3.1.1)"
: > "$TUKAN_ACORTADOR_ENV"
check "La pantalla abre en la app" "200" "$(get "r=acortador&app=ios")"
contiene "Dice que todavía no está lista" "$TMP/pag.html" "todavía no está lista"
no_contiene "… sin «Escríbanos por WhatsApp» (la Bienvenida de Tukán va aparte)" "$TMP/pag.html" "Escríbanos por WhatsApp"
rm -f "$JAR"
