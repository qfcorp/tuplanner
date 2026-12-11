#!/usr/bin/env bash
# Bienvenida de Tukán (11 dic 2026): la ventana con el botón al WhatsApp de Tukán sale en las pantallas internas al dueño de un negocio
# creado hace 30 días o menos (también en demo); no sale con un negocio viejo, a un vendedor, con el módulo apagado ni en la pantalla de entrar.
# Lo carga tests/run_web.sh (con web_base.sh).
planes_de_antes
sale() { if grep -q 'id="tkb"' "$TMP/pag.html" && grep -q 'wa.me/593983662181' "$TMP/pag.html"; then echo si; else echo no; fi; }
pantalla() { get "$1" > /dev/null; sale; }

echo "1. Negocio recién creado (demo), dueño"
registrar quinta "Quinta Bienvenida $RANDOM"
check "Inicio abre" "200" "$(get "r=inicio")"
check "Trae id=\"tkb\" y wa.me/593983662181" "si" "$(sale)"
contiene "Dice TuPlanner" "$TMP/pag.html" "TuPlanner"
contiene "El enlace de WhatsApp lleva el programa" "$TMP/pag.html" "cuenta%20de%20TuPlanner"
check "Otra pantalla interna también" "si" "$(pantalla "r=eventos")"
check "Una sola vez en la página" "1" "$(grep -o 'id="tkb"' "$TMP/pag.html" | wc -l | tr -d ' ')"
sql "UPDATE negocios SET estado='activo', plan_codigo='quinta', activo_hasta=CURRENT_DATE + 30 WHERE id=$NID" > /dev/null
check "Negocio ya pagado, recién creado: también" "si" "$(pantalla "r=inicio")"

echo "2. Quien no la ve"
ID_DUENO=$(sql "SELECT id FROM usuarios WHERE negocio_id=$NID AND rol='dueno' LIMIT 1")
sql "UPDATE usuarios SET rol='vendedor' WHERE id=$ID_DUENO" > /dev/null
check "Un vendedor no" "no" "$(pantalla "r=inicio")"
sql "UPDATE usuarios SET rol='admin' WHERE id=$ID_DUENO" > /dev/null
check "Un administrador sí" "si" "$(pantalla "r=inicio")"
sql "UPDATE usuarios SET rol='dueno' WHERE id=$ID_DUENO" > /dev/null
sql "UPDATE negocios SET creado_en = now() - interval '31 days' WHERE id=$NID" > /dev/null
check "Negocio de hace más de 30 días: no" "no" "$(pantalla "r=inicio")"
sql "UPDATE negocios SET creado_en = now() - interval '29 days' WHERE id=$NID" > /dev/null
check "Negocio de hace 29 días: sí" "si" "$(pantalla "r=inicio")"
sql "UPDATE negocios SET modulos_quitados='bienvenida_tukan' WHERE id=$NID" > /dev/null
check "Con el módulo apagado: no" "no" "$(pantalla "r=inicio")"
sql "UPDATE negocios SET modulos_quitados='' WHERE id=$NID" > /dev/null
check "Vuelve a encenderse" "si" "$(pantalla "r=inicio")"

echo "3. Cuenta del revisor de Google Play y pantalla de entrar"
sql "UPDATE negocios SET nombre='Agencia Ejemplo Google Play' WHERE id=$NID" > /dev/null
check "La cuenta del revisor de Google Play: no" "no" "$(pantalla "r=inicio")"
sql "UPDATE negocios SET nombre='Quinta Bienvenida Normal' WHERE id=$NID" > /dev/null
rm -f "$JAR"
check "La pantalla de entrar no la trae" "no" "$(pantalla "r=login")"
