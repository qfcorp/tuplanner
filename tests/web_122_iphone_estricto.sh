# App de iPhone (App Store, regla 3.1.1 de Apple; 29 nov 2026): revisión ESTRICTA de todas las pantallas, igual que TuGym y TuCondominio.
# En el iPhone (navegador «TukanIOS» o cookie canal=ios) NO puede verse nada de planes, precios de Tukán, demo, periodo de prueba, ni
# enlaces para pedir demo o comprar. Lo que el negocio cobra a SUS clientes (cotizaciones, plan de pagos del evento) sí se ve.
# Cuentas: revisor (deploy/demo_google.php), negocio en demo (todos los módulos), negocio pagado (Básico) y negocio vencido.
# Recorre todas las pantallas con tests/prueba_app_iphone.py (copia del de TuGym). Lo carga tests/run_web.sh: bash tests/run_web.sh iphone
echo "App de iPhone: revisión estricta de todas las pantallas"
web 2>/dev/null || true; unset CURL_HOME
ENV_DB="TUPLANNER_DB_NAME=$DB TUPLANNER_DB_USER=tuplanner TUPLANNER_DB_PASS=$PGPASSWORD"
env $ENV_DB php deploy/demo_google.php crear > "$TMP/rev.txt" 2>&1; check "Cuenta del revisor (deploy/demo_google.php crear)" "0" "$?"
CLAVE_REV=$(grep -oE 'Contrasena: [^ ]+' "$TMP/rev.txt" | head -1 | sed 's/Contrasena: //')
N_DEMO=$(env $ENV_DB php tests/crear_cuenta.php quinta "Quinta Demo iPhone" demo.iphone@prueba.ec)
N_PAGO=$(env $ENV_DB php tests/crear_cuenta.php esencial "Salón Pagado iPhone" pagado.iphone@prueba.ec)
sql "UPDATE negocios SET estado='activo', activo_hasta=CURRENT_DATE + 40 WHERE id=$N_PAGO" > /dev/null
N_VENC=$(env $ENV_DB php tests/crear_cuenta.php quinta "Quinta Vencida iPhone" vencido.iphone@prueba.ec)
sql "UPDATE negocios SET estado='activo', activo_hasta=CURRENT_DATE - 30 WHERE id=$N_VENC" > /dev/null
PED0=$(sql "SELECT count(*) FROM pedidos_demo")
EXC_NEGOCIO=$(sql "SELECT coalesce(json_agg(DISTINCT n), '[]') FROM (SELECT nombre AS n FROM negocios UNION SELECT nombre FROM usuarios) x WHERE n IS NOT NULL")
cat > "$TMP/config_ios.json" <<JSON
{
  "base": "$BASE",
  "max": 350,
  "pantallas_software": ["planes", "prueba_terminada", "tufactura", "ayuda"],
  "saltar": ["r=(pdf|exportar|ical|archivo|proveedor_archivo|imagen_publica|verificar|verificar_oc|vivo)\\\\b"],
  "excepciones": ["Mi plan", "Tu plan", "r=planes\\\\b", "siguiente plan", "plan autom[aá]tico", "Armar plan", "accion=plan\\\\b", "Guardar plan", "servicios con precios", "Cambiar el plan a mano", "Cambio de planes de los novios", "activos del plan", "Contratar (el banquete|transporte)", "en d[oó]lares con IVA", "Al cotizar", "cotiza, hace contratos", "a qui[eé]n comprar", "fechas, cotizar", "Cobros en l[ií]nea \\\\(Payphone\\\\)", "plan(es)? de pagos?", "plan del evento", "planificaci[oó]n", "planific", "Planner", "r=evento_plan", "r=portal_plan", "evento_plan", "portal_plan",
                  "plano", "Precio unitario", "Precio \\\\(\\\\\$\\\\)", "\\\\bPrecio\\\\b(?=\\\\s*(\\\\(|\\\\\$|Cantidad|Costo|Stock))", "precio (al cliente|por persona|del paquete|del extra|de venta)",
                  "(?<!pida una )(?<!pedir una )cotizaci[oó]n(es)?", "Cotizad[oa]s?", "r=cot\\\\b", "r=ia_cotizacion", "Paga ahora", "Contratad[oa]s?", "lo contratado", "hay que contratar", "Contratar (fotograf|comida|m[uú]sica|decoraci|flores|DJ|lugar|banquete|video)\\\\w*", "(cliente|que) contrat\\\\w*", "contrate EL CLIENTE",
                  "Precios en d[oó]lares", "d[oó]lares con \\\\d+/100", "[0-9][0-9.,]* d[oó]lares", "se cotizan", "cotizaci%C3%B3n", "Cat[aá]logo y precios", "demo\\\\.iphone@prueba\\\\.ec", "@prueba\\\\.ec", "data-plan-[a-z]+"],
  "excepciones_literales": $EXC_NEGOCIO,
  "acciones_negocio": ["recargar"],
  "registro": {"rutas": ["/?r=registro"], "campos_negocio": ["nombre_comercial"],
               "post": {"nombre": "Ana iPhone", "nombre_comercial": "Negocio iPhone", "celular": "0991234567", "direccion": "Av. Amazonas", "ciudad": "Quito", "email": "ana.iphone@prueba.ec"},
               "web_login_debe": ["r=registro", "Solicitar demo"]},
  "cuentas": [
    {"nombre": "Revisor de Apple/Google (negocio de ejemplo)", "correo": "revisor.google@tukanec.com", "clave": "$CLAVE_REV", "minimo": 20, "ios_debe": {"/?r=planes": "Mi plan"}},
    {"nombre": "Negocio en demo (todos los módulos)", "correo": "demo.iphone@prueba.ec", "clave": "claveSegura1", "marca_sesion": "Quinta Demo iPhone", "minimo": 20,
     "web_debe": {"/?r=inicio": "Demo"}},
    {"nombre": "Negocio pagado (Básico)", "correo": "pagado.iphone@prueba.ec", "clave": "claveSegura1", "marca_sesion": "Salón Pagado iPhone", "minimo": 15,
     "web_debe": {"/?r=planes": "\\\\\$[0-9]"}},
    {"nombre": "Negocio vencido", "correo": "vencido.iphone@prueba.ec", "clave": "claveSegura1", "inicio": "/?r=prueba_terminada", "minimo": 1, "menu_legal": false}
  ]
}
JSON
if python3 -c "import json,sys; json.load(open(sys.argv[1]))" "$TMP/config_ios.json"; then
  python3 tests/prueba_app_iphone.py "$TMP/config_ios.json" > "$TMP/py_ios.txt" 2>&1; RC=$?
  grep -E "FALLA|→|Resultado" "$TMP/py_ios.txt" | head -80
  check "Recorrido estricto de todas las pantallas (prueba_app_iphone.py)" "0" "$RC"
  PY_OK=$(grep -oE 'Resultado: [0-9]+ bien' "$TMP/py_ios.txt" | grep -oE '[0-9]+'); OK=$((OK + ${PY_OK:-0}))
else
  check "config_ios.json bien armado" "0" "1"
fi
check "Desde el iPhone no se pidió ninguna demo" "$PED0" "$(sql "SELECT count(*) FROM pedidos_demo")"
