# Bloc de notas — TuPlanner (wedding planners y organizadores de eventos · marca Tukán)

Última actualización: 12 de diciembre de 2026

## 🔗 Achicar enlaces (12 dic 2026)
- Hecho: pieza compartida `src/tukan_acortador.php` (copia sin cambios; guía `tukan-central/compartido/LEEME_ACORTADOR.md`), configurada en `app/bootstrap.php` (cuenta = negocio; Ajustes = `es_admin_total`). Ruta `acortador` (GET pantalla; POST con CSRF → JSON; sin CSRF 403 JSON), también para el coordinador; menú «🔗 Achicar enlaces» en Configuración; `tukan_acortador_html()` en `_diseno.php`. Correos: función única `correo_cuerpo()` (hoy TuPlanner solo manda el correo de la demo, con clave, que no pasa por ahí). No manda WhatsApp por API.
- Módulo `acortador` (sin precio, `INCLUIDOS_EN_TODOS`, apagable por negocio; sale en el catálogo del Panel). Apagado: la pantalla «módulo apagado» ya no ofrece cotizar los módulos que todo plan trae. Migración `122_acortador.sql`. En las apps, sin configurar, la pantalla no muestra el WhatsApp de Tukán.
- Pruebas: `tests/logica_142_acortador.php` y `tests/web_142_acortador.sh` (acortador de mentira `tests/yourls_falso.php`); se actualizaron listas y conteos de módulos de `logica_96`, `logica_98`, `logica_112`, `logica_113`, `logica_140`, `web_98` y `web_114`.
- Falta en el servidor: `bash deploy/conectar_acortador.sh` de tukan-central (una vez por VPS) y actualizar el código (el instalador corre la migración 122).

## Bienvenida de Tukán (11 dic 2026)
- Hecho: al crear la cuenta (demo o de pago) el dueño y los administradores ven una ventana «Estamos para ayudarte en tus primeros pasos» con botón al WhatsApp de Tukán (wa.me/593983662181), una sola vez, y luego un botoncito «¿Ayuda?» mientras el negocio tenga 30 días o menos (`negocios.creado_en`). Pieza compartida `src/tukan_bienvenida.php` (copia sin cambios); guía en `docs/BIENVENIDA_TUKAN.md`.
- Módulo `bienvenida_tukan` (sin precio, en todos los planes con `Modulos::INCLUIDOS_EN_TODOS`, apagable por negocio, sin gastar los módulos a elegir del Básico; encendido por defecto, así que los negocios que ya existían lo tienen sin migración). Sí sale en demos y en la app de iPhone; no a vendedor, coordinador ni consulta, ni a la cuenta del revisor de Google Play, ni al súper usuario mirando.
- Pruebas: `tests/logica_141_bienvenida_tukan.php` y `tests/web_141_bienvenida_tukan.sh`; se actualizaron los conteos y listas de módulos de las pruebas que los cuentan.
- Falta en el servidor: solo actualizar el código. No hay migración ni carpeta nueva.

## Avisos de Tukán (4 dic 2026)
- Hecho: ventana al entrar (una por día) + campanita 🔔 para el dueño y los administradores, con los mensajes que Dimitry escribe en el Panel Tukán Central → Más → Avisos. Pieza compartida `src/tukan_avisos.php` (copia sin cambios); guía en `docs/AVISOS_TUKAN.md`.
- Módulo `avisos_tukan` (sin precio, en todos los planes con `Modulos::INCLUIDOS_EN_TODOS`, apagable por negocio, no se ofrece en Mi plan, registro ni editor de planes, no gasta los 3 módulos a elegir del Básico). Hay un menú «Avisos» de siempre (notificaciones internas): son cosas distintas.
- No lo ven: vendedor, coordinador, consulta, demos (estado «prueba» y la cuenta del revisor de Google), súper usuario mirando, app de iPhone.
- **Arreglo de paso:** en `public/index.php` las líneas `tukan_idioma_iniciar()` e `i18n_fechas_iniciar()` habían quedado por error DENTRO del bloque de `assetlinks.json` y no corrían en las pantallas normales (el idioma no se aplicaba). Ahora van después de cargar el arranque, con `tukan_avisos_iniciar()` antes.
- Pruebas: `tests/logica_140_avisos_tukan.php` y `tests/prueba_web_avisos.sh` (Chromium real con un Panel de prueba). Se actualizaron los conteos de módulos de las pruebas de lógica y `web_98_modulos.sh`.
- Manual: capítulo 18c «Avisos de Tukán» (PDF regenerado). La presentación de ventas no se tocó.
- Falta en el servidor: volver a correr `deploy/instalar.sh` (crea `datos/avisos`) y que el programa esté conectado al Panel (`deploy/conectar_central.sh`). No hay migración nueva.

## 29 nov 2026 — App de iPhone: sin plan, demo ni precios de Tukán (revisión estricta, igual que TuGym y TuCondominio)
- Regla 3.1.1 de Apple y del dueño: dentro de la app de iPhone (`en_app_ios()`) NO se ve nada de planes, precios de Tukán, demo, periodo de
  prueba ni enlaces para pedir demo o comprar. Lo que el negocio cobra a sus clientes (cotizaciones, plan de pagos del evento) sí se ve.
- Arriba solo «TuPlanner» (sin «Plan …»); tira de la demo «Tu acceso termina en N días» sin botón; «Tu acceso vence/venció» en vez de «Tu plan»;
  «Borrar mi cuenta» en el menú (privacidad#borrar-cuenta); privacidad sin pagos del plan ni WhatsApp de ventas.
- Entrar sin «Solicitar demo» («¿No tienes cuenta? Pídesela al dueño o al administrador de tu negocio.»); `?r=registro` (formulario y envío)
  lleva a Entrar. Mi plan aparte: `app/vistas/mi_plan_ios.php` (cuenta, hasta cuándo, módulos encendidos; sin precios ni botones).
- Inicio sin la tarjeta de la demo ni los PDF; /manual.pdf y /primeros_pasos.pdf dan 404 en el iPhone; Ayuda sin PDF ni WhatsApp de ventas y
  con respuesta neutra si habla de planes, demo o precios (AYUDA_VENTA_IOS). Módulo apagado: «no está activo en esta cuenta»; demo terminada:
  «Tu acceso terminó»; Usuarios sin «el plan» en la ayuda de los cargos.
- Prueba nueva: `tests/web_122_iphone_estricto.sh` + `tests/prueba_app_iphone.py` (copia del de TuGym): `bash tests/run_web.sh iphone`
  (171 OK con web_121 actualizada). run_web 2921 OK; lógica 3077 OK con 1 falla que ya existía en main (logica_114, un día de diferencia en una fecha).

## 29 nov 2026 — Panel del SUPERADMINISTRADOR con el kit gráfico común (menú lateral con emojis, ya no en una fila arriba)
- Antes: `app/vistas/_admin.php` tenía el diseño viejo (barra con el menú de texto en una fila: Resumen · Negocios · Nueva demo · Planes y precios · Preguntas IA). Ahora usa el kit: barra de color del programa (Tk · Panel Tukán · usuario · Salir), menú lateral azul noche con secciones y emoji (en celular, botón ☰) y el Inicio (`admin.php`) con botones grandes «Ir a» (Negocios, Pedidos de demo, Nueva demo, Planes y precios, Preguntas IA).
- Archivos: `app/vistas/_admin.php`, `app/vistas/admin.php`, nuevo `public/assets/tukan-super.css` (botones del Inicio y puente de pantallas viejas; no toca el kit `tukan-ui.css/js`, que sigue idéntico).
- iPhone: el menú y los botones no muestran «Planes y precios». La pantalla de entrada del súper usuario no cambia. Panel de usuarios normales, portal público, PDF y correos: sin cambios.
- Pruebas: capturas a 390 px y 1280 px de Resumen, Negocios, Planes y Nueva demo sin desplazamiento lateral; todos los enlaces del menú dan 200; pruebas de lógica 3077 OK (1 falla que ya existía: «Completo, y los 6 meses se suman…», de fechas) y pruebas de pantallas.

## 25 nov 2026 — Súper usuario: entra por el login normal con su clave y código de 2 pasos del Panel Tukán (también en la app de iPhone)
- Antes: solo entraba con el botón «Entrar» del Panel Tukán Central; en el login normal (el de la app de iPhone) decía «El correo o la contraseña no coinciden».
- Ahora: si el login de cliente falla y el programa está conectado al Panel Tukán, `app/paginas/login.php` pregunta al panel (`TukanCentral::verificarSuper`, POST firmado v2 tipo `super` a `/super_api.php`, Anexo C del protocolo). El programa NO guarda ni compara la clave: la revisa el panel (misma clave, mismo código, mismo bloqueo de 5 fallos/15 min).
- Si falta el código, la pantalla pide «Código de 2 pasos» (no cuenta como intento fallido). Panel caído: mensaje de siempre. Un cliente que entra bien nunca toca el panel.
- Archivos: `src/TukanCentral.php`, `app/paginas/login.php`, `app/vistas/login.php`. Pruebas: `tests/logica_95_super_login.php`, `tests/web_95_super_login.sh`, panel de mentira `tests/panel_super_simulado.php`.
- **Falta:** `location = /super_api.php` en el nginx del Panel Central y desplegar primero el Panel Central. La app de iPhone no se recompila.

## 10 nov 2026 — Identidad gráfica común Tukán (decisión de Dimitry: todos los programas iguales, modelo el ERP)
- TuPlanner usa el **kit común** `public/assets/tukan-ui.css` + `tukan-ui.js` (idénticos en todos los programas; no se editan aquí).
  Lo único propio es el color (línea `<style>` en `app/vistas/_diseno.php`): **azul `#3678B4` con texto blanco**, el de
  tukansoftware.com (`#3B82C4`) en su tono de pantalla (**decisión de Dimitry 10 nov: color de la web**; antes rosa antiguo
  `#8A3F5C`). La letra azul sobre el gris usa un tono un poco más oscuro (ver `docs/LINEA_GRAFICA.md`). Portal público, PDF y
  correos sin cambios.
- Barra de arriba del color del programa (logo del negocio, nombre, usuario, Salir); menú izquierdo azul noche con TODO a la
  vista, en grupos (Principal, Ventas, Dinero, Operación, Configuración) y con emoji; en el celular se abre con ☰ (ya no hay
  barra de botones abajo; la pantalla «Más» sigue existiendo en `/?r=mas`).
- Inicio nuevo: saludo, avisos, **primeros pasos** hasta completarlos, cifras, tarjetas del día y accesos rápidos.
- No cambió ninguna función ni ningún dato. El portal público del cliente, los PDF y los correos no se tocaron.
- Detalle: `docs/LINEA_GRAFICA.md`. Manual: «Más → …» ahora dice «Menú → …».

## 6 nov 2026 — Precios nuevos para todos los programas Tukán (decisión de Dimitry)
- **Básico $12 + IVA** con 3 módulos a elegir; **cada módulo más $5 + IVA**; **Completo $25 + IVA** con todo y el Asistente IA.
- **Asistente IA $3 + IVA en Básico, uso limitado** (tope sugerido del mes **$1,50**, antes $4). «Varias sedes» y los módulos gratis no cambian.
- Se aplica UNA sola vez con la migración `113` (marca `planes_12_25` en ajustes). Después se cambia desde el Panel Tukán → Más → **Módulos y precios** (un precio para todos).
- No toca el plan, los módulos ni el precio acordado de cada cliente. Google Play: $14,99 / $70,99 / $141,99 (Básico) y $29,99 / $147,99 / $294,99 (Completo).
- Pruebas: los precios nuevos se revisan aparte; las cuentas de las pruebas viejas usan los precios de antes (así siguen probando las reglas).

## Qué es
Programa para **wedding planners y organizadores de eventos** (bodas, quince años y demás). Pedido de Dimi del 14 oct 2026:
"un programa para wedding planner y organizador de eventos; es diferente que la quinta, porque hace todo el evento".
Se hizo **copiando TuEvento** (qfcorp/tuevento, salones y quintas) y adaptándolo al organizador. TuEvento sigue igual.

## Decisiones tomadas (14 oct 2026)
- [x] **Un solo programa** para bodas, quince años y todos los eventos (no dos)
- [x] Nombre: **TuPlanner** · dirección **tuplanner.tukanec.com** · repositorio **qfcorp/tuplanner**
- [x] Base: **copia de TuEvento** (no un modo dentro de TuEvento, para no dañar uno al tocar el otro)
- [x] Formas de cobro del organizador: las **4** — tarifa fija, porcentaje del presupuesto, comisión de proveedores y reventa (todo pasa por su contrato)
- [x] Planes provisionales: **Planner $39** (3 usuarios) y **Agencia $69** (todo, usuarios sin límite). Se cambian en el panel Tukán → Planes
- [x] Colores: rosa antiguo #8A3F5C y dorado #C9A46A (TuEvento es vino #8E3B52)

## Hecho (14 oct 2026) — lo propio del organizador (migración 100)
- [x] Lugares (quintas, haciendas, iglesias) con dirección, mapa, contacto y tipo; evento con **lugar por definir**
- [x] Tipos nuevos: pedida de mano, baby shower, despedida; categorías nuevas (honorarios, flores, pastel, vestido, maquillaje, invitaciones, transporte)
- [x] Pestaña **Planificación**: tareas por meses (organizador / cliente), lista típica (boda 28, quince 17, general 8), presupuesto por proveedor, repartir el presupuesto con % típicos, pagos directos del cliente a proveedores, comisiones, honorarios fijos o por % a la cotización, resumen del dinero
- [x] Pantalla **Comisiones** (por cobrar, cobradas por periodo, recordatorio por WhatsApp)
- [x] Pestaña **Ideas**: tablero de fotos (organizador y cliente), me encanta / no va, temática y paleta de colores
- [x] **Portal del cliente**: "Tu planificación" (sus tareas, presupuesto sin costos de reventa ni comisiones, sus pagos a proveedores, próximas reuniones) e "Ideas" (sube fotos)
- [x] **Máximo de eventos por día** (aviso y página pública con cupos), honorarios y comisión por defecto en Configuración → Reglas; plantilla de tareas con "para quién"
- [x] Datos de ejemplo de organizador (servicios de organización, paquete "Organización integral de boda", lugares, tareas, decoración propia), textos, planes, íconos "TP"
- [x] Pruebas: **lógica 2271/2271** (nuevas: logica_100, 136) y **pantallas 1916/1916** (nuevas: web_100, 114), sin avisos de PHP; revisado en celular (390 px) y computadora sin errores de JavaScript ni nada que se salga a lo ancho

## Hecho (15 oct 2026) — Pausar y borrar clientes desde el Panel Tukán Central (Anexo A)
- [x] **Pausar** (con tipo: falta de pago, pedido del cliente, revisión, uso indebido u otro, y motivo obligatorio): el negocio queda suspendido; al entrar ve "Tu cuenta está pausada" con el motivo (en revisión y uso indebido, un texto genérico) y el botón de WhatsApp de Tukán. Su página pública, portales (también "Tu planificación" e "Ideas"), invitaciones, firmas y enlaces dicen "temporalmente no disponible". **Reactivar** lo quita
- [x] **Borrar** (escribiendo el nombre exacto y el motivo; solo el dueño del Panel Central): primero se guarda una copia completa del negocio (todas sus filas de todas sus tablas, también las del organizador, y la lista de sus archivos) en `respaldos/borrados/` (fuera de la web, solo la lee el programa), y queda en la **papelera**: no entra, no sale en listas ni cifras, sus páginas dan 404 y no recibe tareas ni avisos
- [x] **Restaurar** dentro de 30 días (desde el Panel Central o desde el Panel Tukán del programa, filtro "Papelera"): vuelve tal cual. A los 30 días la tarea de cada hora lo borra de verdad; la copia se guarda 1 año
- [x] Pruebas: logica_97 (127) y web_97 (56), migración 097. Totales: lógica 2398/2398 y pantallas 1973/1973

## Hecho (18 oct 2026) — Programa modular (Anexo B) y "todo se pide demo"
Regla de Dimi: "todos los programas deben ser modulares para encender o apagar las funciones que necesita el cliente, para cobrar más o menos" y "nada se da gratis, todo se pide demo".
- [x] **Base + módulos**: la base la tienen todos (calendario, eventos, clientes, espacios, catálogo, cotizaciones, cuotas y recibos, Mensajes de hoy, página pública, reportes básicos, usuarios). Módulos con su precio al mes: paquetes $3, contratos con firma $6, portal del cliente $6, cobros en línea Payphone $4, formulario/extras/encuesta $5, día del evento $8, invitados con QR $8, plano $6, mobiliario $5, boda en vivo $5, proveedores y compras $7, portal del proveedor $4, incidencias y puntaje $3, metas y reportes avanzados $4, Telegram $3, exportar Excel/Google Calendar $3. Más los propios del organizador: **planificación $6**, **presupuesto por proveedor $6** (necesita planificación), **comisiones $4** (necesita presupuesto) e **ideas $4**.
- [x] **Planes = precio base + módulos**: Esencial $19 (solo la base, nuevo), Planner $39 (lo mismo que tenía antes) y Agencia $69 (todo). Precios, descripciones y qué trae cada plan se cambian en Panel Tukán → Planes y precios → Catálogo de módulos
- [x] **Por cliente**: módulos extra (se cobran), módulos quitados (se descuentan) y precio acordado. Precio al mes = plan + extras − quitados (o el acordado); es el que se sugiere al registrar el pago
- [x] **Apagar nunca borra datos**: se esconden menús, pestañas, páginas ("Este módulo no está en tu plan" con su precio y el enlace a Mi plan), botones, portales públicos ("No disponible"), PDF, tareas automáticas, Telegram, Mensajes de hoy y tarjetas del Inicio
- [x] **Mi plan** (dueño): lo que paga, sus módulos encendidos y los que puede agregar con su precio; "Pedir este módulo" → pedido que Tukán aprueba o rechaza (Panel Tukán o Panel Central)
- [x] **Panel Tukán**: ficha del negocio → Módulos con interruptores (enciende solo las dependencias), total al mes, precio acordado y pedidos; catálogo de módulos y planes; pedidos de demo en el Resumen con "Crear demo"
- [x] **Nada gratis**: ya no hay registro con prueba gratis. "Solicitar demo" (nombre, negocio, ciudad, WhatsApp, correo, qué necesita y módulos que le interesan) llega como pedido de demo; Tukán crea la demo (todos los módulos o los que elija, por los días que decida). "Tu demo terminó — contáctanos para contratar"
- [x] **Panel Tukán Central** (revisión 3): acción `modulos`, `cliente.modulos`, `mensual_estimado` con módulos, `cambiar_modulos` y `guardar_modulos` (solo el rol dueño, idempotentes y auditados), solicitudes `cambio_modulos` y `demo_pedida`, `crear_demo` con plan, módulos y pedido de demo, `finanzas.por_modulo`
- [x] Pruebas: logica_98 y web_98 (migración 098). Totales: **lógica 2515/2515 y pantallas 2060/2060**, sin avisos de PHP; revisado en celular (390 px) y computadora

## Hecho (20 oct 2026) — Precios del software solo por cotización
- [x] Regla del dueño: el precio del software nunca se publica. En **Mi plan** los módulos que el cliente no tiene dicen «Precio por cotización» con **Pedir cotización**; los otros planes ya no muestran su precio y también tienen **Pedir cotización** (crea el mismo pedido `cambio_modulos` con los módulos de ese plan y la nota «Pide cotización del plan …»). La pantalla «Este módulo no está en tu plan» ya no dice «Agrégalo por $X al mes»: trae **Pedir cotización** y **Ver Mi plan**. Lo que el cliente paga por su propio plan (y su renovación) se sigue viendo. El Panel Tukán y el Panel Central siguen viendo los precios.
- [x] Sin «gratis» en textos visibles (solo demos; en ventas, «meses de regalo»). README sin tabla de precios: «Precios: por cotización (se definen en el Panel Tukán Central)». Manual actualizado y PDF regenerado.
- [x] Pruebas: logica_98 (texto visible sin «gratis», Mi plan y módulo apagado sin precio) y web_98 (sección nueva: sin precios de módulos ni planes que no tiene, Pedir cotización desde el módulo y desde un plan, sin «gratis» en pantallas del cliente y públicas).

## Hecho (21 oct 2026) — Administradores (pedido del dueño de Tukán)
- [x] Rol nuevo **Administrador** (`admin`, migración 099 repetible: cambia el CHECK `usuarios_rol_check`). En Usuarios: «Administrador (mismos permisos que el dueño)» y el contador «Administradores: 2 de 4».
- [x] **Mismo nivel que el dueño** en todo: menú, Usuarios, Configuración, Mi plan, metas, costos y ganancia, plantillas, formularios, espacios/lugares, puntaje de proveedores, avisos «para el dueño» (campana y Telegram), quién vende y metas. Helper `es_admin_total()` (dueño o administrador) en vez de `es_dueno()` en todas las pantallas; `es_comercial()` también incluye al administrador.
- [x] **Máximo 4 administradores activos** sin contar al dueño: un quinto (crear, activar o cambiar de rol) muestra «Puede tener hasta 4 administradores además del dueño». Se cuenta con la fila del negocio bloqueada (dos personas a la vez no pasan el límite).
- [x] **No cuentan en el plan**: `max_usuarios` cuenta a todos los activos menos los administradores (el dueño sigue contando, como antes). Si un administrador pasa a otro rol, empieza a contar (y se revisa el límite). Mi plan también cuenta sin administradores.
- [x] **Seguridad**: nadie se cambia el rol ni se desactiva a sí mismo; al dueño nadie lo cambia, desactiva ni le da clave nueva desde Usuarios (tampoco un administrador); los administradores sí manejan a otros administradores y usuarios. El rol del POST se valida contra la lista: si no vale, error «Ese tipo de usuario no existe…» y no se guarda nada (nunca un rol por defecto). Todos los formularios de Usuarios llevan token CSRF (probado: sin token, 400 y no se guarda).
- [x] **Exclusivo del dueño** (identidad de la cuenta ante Tukán): ser el contacto del negocio en el Panel Tukán Central/Panel Tukán (nombre, correo y teléfono que se envían), «Nueva clave del dueño» desde Tukán, «Entrar como» del súper usuario, el contacto que ven el personal y los proveedores en sus portales, y no poder ser cambiado ni desactivado. Dentro del programa no quedó ninguna pantalla solo para el dueño.
- [x] Pruebas: logica_99 (63) y web_99 (62). Totales: **lógica 2582/2582 y pantallas 2156/2156**, sin avisos de PHP. Manual (capítulo de equipo, con una administradora en los datos de ejemplo y capturas nuevas), MANUAL.md y guía Primeros pasos actualizados y PDF regenerados.

## Hecho (21 oct 2026) — Tope de IA de las demos: 0,50 (decisión de Dimitry)
- [x] Una demo (estado `prueba`) sin tope propio gasta como máximo **0,50 USD al mes en total** (IA y Ayuda), aunque tenga todos los módulos (`Ia::TOPE_DEMO`, `Ia::esDemo()`). El tope propio de Tukán sigue mandando; al registrar el pago (estado `activo`) vuelve sola a 4,00 / 0,50. Pruebas en `logica_110_ia.php`.

## Hecho (21 oct 2026) — Ayuda, Asistente IA y demo por correo (librerías compartidas del Panel Tukán Central)
- [x] Librerías copiadas sin cambios: `src/tukan_ia.php` (versión 1) y `src/tukan_correo.php` (versión 1), con las guías `compartido/LEEME_IA.md` y `LEEME_CORREO.md`.
- [x] Migración **110** repetible (tablas `tukan_ia_faq`, `tukan_ia_gasto`, `negocios.ia_tope_usd`) y **111** (Asistente IA incluido en Agencia: `'*,asistente_ia'`). La papelera no toca `tukan_ia_gasto` (negocio_id de texto).
- [x] **Ayuda** para todos los planes y cargos (Más → Ayuda): FAQ guardada, IA con el manual (manual.html convertido y en caché) o el manual tal cual + WhatsApp. 10 preguntas por minuto por usuario; sin el módulo, 30 respuestas nuevas al mes por negocio. Nunca dice «límite», «cupo» ni «saldo».
- [x] **Asistente IA** (`asistente_ia`, grupo Extras): **incluido en el plan Agencia** (decisión del dueño); en Esencial y Planner, extra por cotización («Pídalo y le cotizamos», sin precio visible). **Cotización a partir de un mensaje** (JSON validado contra lugares, paquetes y servicios; borrador) y **Leer cotización de proveedor** (foto o PDF → partidas «Pidiendo precios»). Sin IA: mensaje neutro con el enlace para hacerlo a mano.
- [x] **Guardián por negocio**: **4,00 USD al mes con el módulo** (incluido o comprado aparte; decisión del dueño, 21 oct) y 0,50 sin él (solo la Ayuda; lo que sugiere la guía), o el tope que ponga Tukán (`ia_tope`). Tope silencioso.
- [x] Panel Tukán → **Preguntas IA** (listar, aprobar, editar, borrar, agregar) y conector v2 **`ia_uso`** / **`ia_tope`** (Anexo C).
- [x] **Enviar por correo** en la demo lista (sello cifrado de un solo uso, CSRF, auditoría sin la contraseña; sin `/etc/tukan-correo.env`: «Configure el correo de Tukán»).
- [x] Pruebas con la API de Anthropic y el SMTP de mentira: logica_110 y web_110. Totales: **lógica 2679/2679 y pantallas 2257/2257**, sin avisos de PHP. Manual (capítulo 18 «Ayuda e inteligencia artificial», capturas 37 a 39), MANUAL.md y Primeros pasos actualizados y PDF regenerados.

## Hecho (28 oct 2026) — Planes de $20 y $45 (decisión de Dimitry, igual en todos los programas Tukán)
- [x] Solo **dos planes** (antes Esencial $19 / Planner $39 / Agencia $69). Precios internos, nunca publicados al cliente:
  **Básico $20** (código `esencial`): la base + **3 módulos que el cliente elige** (ej. planificación, presupuesto y comisiones); cada módulo más **$5**; límites de Esencial (lugares sin límite, 2 usuarios).
  **Completo $45** (código `quinta`): todos los módulos con el **Asistente IA** incluido (mismo tope de uso), sin límites. `PLAN_DEFECTO` sigue en `quinta`.
- [x] Migración **112** repetible: `planes.modulos_elegir` y `planes.precio_modulo_extra`; el plan del medio (Planner, `salon`) desaparece: sus negocios y pagos pasan a Completo;
  quien pagaba Esencial conserva lo que traía su plan como módulos elegidos; Asistente IA $5 en el catálogo. Nombres y precios se ponen una sola vez (marca `planes_20_45`).
- [x] `Modulos::estado()`: los primeros N extra (orden del catálogo) van incluidos, los demás a `precio_modulo_extra`; `FUERA_DEL_CUPO` = Asistente IA ($5 aparte). Devuelve `elegidos`, `por_elegir` y `precio_por_extra`.
- [x] **Mi plan**: «Tu plan trae 3 módulos a tu elección: te quedan X», los elegidos «Incluido · lo elegiste», los demás «Extra · $5», y «Puedes elegirlo en tu plan» con **Elegir este módulo** (sin precios de lo que no tiene).
  **Planes y precios** (súper usuario) y ficha del negocio con los módulos a elegir. **Conector v2**: `planes` y `modulos` con `modulos_elegir` y `precio_modulo_extra`, `modulos.fuera_del_cupo`, `cliente.modulos` con elegidos, `guardar_plan` con los campos nuevos, `finanzas.por_modulo` y el monto de cada pedido con el precio real.
- [x] Pruebas: logica_112 y web_112 (las pruebas viejas emulan los planes de antes con `planes_de_antes`). Puertos de las pruebas de IA por variable (`IA_PUERTO_LOGICA`, `SMTP_PUERTO_LOGICA`). Totales: **lógica 2737/2737 y pantallas 2299/2299**, sin avisos de PHP. Manual, MANUAL.md, guía y Primeros pasos actualizados y PDF regenerados.

## Hecho (28 oct 2026) — App de Android para Google Play (1.0.0, sin cobro dentro de la app)
- [x] App `com.tukansoftware.tuplanner` en qfcorp/tukan-apps (ícono: tablilla de tareas con vistos y anillos dorados sobre ciruela), ficha en español e inglés con 8 capturas y guía `tienda/tuplanner/PUBLICAR_TUPLANNER_CON_CLAUDE.md`.
- [x] `/.well-known/assetlinks.json` desde `src/AppAndroid.php` (huella de la llave de subida + la de Google en `config/.env` con `deploy/app_android.sh HUELLA`; el instalador la conserva).
- [x] **Modo app** (`?app=play`, cookie `tp_app`, `en_app_android()`): Mi plan sin montos, sin «Pedir cotización», sin «Pagar», sin otros planes ni pagos hechos (solo elegir los módulos incluidos); módulo apagado, franja «Renovar», demo terminada / vencido / pausada y límites sin enlaces para pagar afuera. El servidor rechaza cotizaciones desde la app. Lo que el organizador cobra a sus clientes (cuotas, Payphone del portal) se queda: son servicios reales.
- [x] Privacidad: app de Google Play, Anthropic (IA), sección `#borrar-cuenta`; `/privacidad.php`; **Mi cuenta → Borrar mi cuenta**.
- [x] Cuenta del revisor de Google: `deploy/demo_google.php crear | borrar` (negocio «Agencia Ejemplo Google Play» aparte, demo 1 año sin pagos, 6 eventos; el revisor no cambia su contraseña).
- [x] Cobro con Google Play preparado y **apagado**: `TUPLANNER_GOOGLE_PLAY_COBRO=1` (`cobro_google_play()`), sin pantalla de compra todavía (docs/GOOGLE_PLAY.md).
- [x] Pruebas: logica_120 (40) y web_120 (99). Totales: **lógica 2777/2777 y pantallas 2398/2398** (web_96 «El 121: 429» falla a veces en la corrida completa si cruza el cambio de minuto; sola pasa). Manual (preguntas frecuentes: la app y borrar la cuenta) y MANUAL.md actualizados, PDF regenerado.

## Pendiente
0000c. [ ] DIMI: Google Play (ver docs/GOOGLE_PLAY.md): actualizar con el instalador, `sudo bash /var/www/tuplanner/deploy/app_android.sh` (OK), `php /var/www/tuplanner/deploy/demo_google.php crear` (copiar la contraseña) y publicar con tukan-apps/tienda/tuplanner/PUBLICAR_TUPLANNER_CON_CLAUDE.md; después de la primera subida, `app_android.sh HUELLA_DE_GOOGLE`
0000b. [ ] DIMI: actualizar en el servidor (volver a correr el instalador del README): aplica la migración 112 (planes de $20 y $45). Revisar en Panel Tukán → Planes y precios los dos planes y avisar a los clientes que tenían el plan Planner (pasan a Completo)
0000a. [ ] DIMI: actualizar en el servidor (volver a correr el instalador del README): aplica las migraciones 110 (ayuda e IA) y 111 (Asistente IA incluido en Agencia). La IA usa `/etc/tukan-ia.env` y el correo `/etc/tukan-correo.env` del Panel Tukán Central; `www-data` debe poder leerlos. Revisar Panel Tukán → Preguntas IA cada semana
0000. [ ] DIMI: actualizar en el servidor (volver a correr el instalador del README): aplica la migración 099 (rol administrador)
000. [ ] DIMI: actualizar en el servidor (volver a correr el instalador del README): aplica la migración 098 (módulos y pedidos de demo). Revisar los precios de los módulos en Panel Tukán → Planes y precios
0. [ ] DIMI: al actualizar en el servidor, volver a correr el instalador del README: crea la carpeta `respaldos/borrados` y pasa las tareas de cada hora al usuario `www-data`
1. [ ] DIMI: instalar en qfcorp (línea del README) y crear la ruta del túnel `tuplanner.tukanec.com` → HTTP → localhost:80 (Host header)
2. [ ] DIMI: crear el super usuario (`php /var/www/tuplanner/bin/crear_admin.php`) y conectar al Panel Tukán Central (tipo "TuPlanner")
3. [ ] Confirmar precios y qué va en cada plan después de hablar con 2-3 wedding planners
4. [ ] Agregar TuPlanner a tukansoftware.com (repo qfcorp/tukan-web)
5. [ ] Ideas para después: cronograma de pagos a proveedores con recordatorio al cliente por WhatsApp, comparar 2-3 cotizaciones de proveedores por partida, portal del proveedor ligado a las partidas, lista de regalos
6. [ ] Probar Payphone con claves reales (solo se probó con simulador)

---
## Historia heredada de TuEvento (13 oct 2026)
## Hecho (13 oct 2026) — piloto completo
- [x] Base de datos (36 tablas + 5 migraciones) con **bloqueo de doble reserva en la base** (restricción de exclusión por espacio y horario)
- [x] Ventas: calendario mensual y "próximos sábados", eventos (lista y tablero), evento con estados, seguimiento, tareas, clientes, espacios y fechas cerradas, lista de espera
- [x] Página pública del local con "¿está libre tu fecha?" y formulario de consulta (anti-robots, límite por hora)
- [x] Catálogo, paquetes (simulador por invitados), cotizaciones con versiones, IVA por línea, descuento, ganancia (solo dueño), enlace para aceptar, PDF con QR
- [x] Contratos con plantillas y variables, firma del cliente con el dedo, PDF firmado, verificación por QR y huella SHA-256
- [x] Cobros: plan de cuotas automático o a mano, pagos y recibos, comprobantes del cliente, Payphone, garantía, gastos y ganancia real, tablero de cobranza, mensajes de WhatsApp del día
- [x] Portal del cliente (básico en Salón, completo en Quinta)
- [x] Día del evento: cronograma con modo en vivo, personal con su portal, proveedores, mobiliario con disponibilidad, hoja del evento, boda en vivo con QF
- [x] Invitados: invitación digital, confirmación, mesas, pegar lista, control de ingreso con QR, portal de invitados para los novios, PDFs
- [x] Inicio del día, reportes, exportar a Excel, configuración, usuarios y roles, Telegram, calendario de Google, tareas automáticas, panel Tukán, instalador y respaldo
- [x] **Pruebas en entorno simulado: lógica 795/795 y pantallas 916/916**, sin avisos de PHP; revisado en celular y computadora (Chromium) sin errores de JavaScript; QR leídos con un lector real

## Hecho (13 oct 2026) — portal del cliente, segunda parte (ideas de Tripleseat, Perfect Venue, Planning Pod, Aisle Planner, HoneyBook)
- [x] Formulario del evento: plantillas de ejemplo por tipo de evento (8 tipos de pregunta), copia por evento, el cliente lo llena en su portal con guardado automático y avance, cierre X días antes, aviso al local al terminar, respuestas en el evento, en PDF y en la hoja del evento, recordatorio en Mensajes de hoy
- [x] Extras en línea: el local elige qué productos se piden en el portal (texto y foto); el cliente pide, el local aprueba (versión nueva de la cotización + cuota "Extras") o rechaza con nota
- [x] Encuesta de satisfacción con enlace secreto (NPS + estrellas + comentario), botón de reseña en Google para los que recomiendan, aviso al dueño por notas bajas, reporte de satisfacción y NPS en el reporte del mes
- [x] Pruebas: logica_70 y web_70 (migración 070)

## Hecho (13 oct 2026) — plano del salón y metas de ventas (ideas de Tripleseat, Cvent, Planning Pod y Perfect Venue)
- [x] Plano visual del salón: distribuciones por espacio (con ejemplo de boda o corporativo listo), editor con el dedo y el mouse (cuadrícula de 0,5 m, girar, duplicar, deshacer, acercar con dos dedos, se guarda solo)
- [x] Plano de cada evento unido a las mesas de invitados (en los dos sentidos), colores por ocupación, invitados de cada mesa, mesas sin ubicar, PDF a escala con la lista de mesas, y el plano para mirar en el portal de los novios
- [x] Metas de ventas del local y por vendedor (meta de siempre + meses distintos), avance del mes en el Inicio y Reportes → Metas con el año anterior y descarga para Excel
- [x] Pruebas: lógica logica_80 (189) y pantallas web_80 (137), y prueba real en Chromium con dedo (390 px) y mouse

## Hecho (13 oct 2026) — proveedores y compras con trazabilidad completa (ideas de Planning Pod, Odoo, STEL Order, control de pólizas y Momentus)
- [x] Ficha del proveedor: RUC/cédula, banco para transferir, crédito (días, cupo con aviso, anticipo), preferido; estado de cuenta, pagos, eventos, historial de precios, puntaje y bitácora de todo
- [x] Documentos con vencimiento (RUC, permisos, ARCSA, póliza, contrato) con alertas en la lista, la ficha y por Telegram
- [x] Compras / órdenes de compra OC-0001 con ítems e IVA, estados, PDF con QR de verificación, WhatsApp, comparar pedidos de precio y elegir; el proveedor queda solo en el día del evento
- [x] Factura del proveedor a mano o con el XML del SRI (crea el proveedor si el RUC es nuevo); pagos con cheque posfechado, anulación sin borrar, sin pagar de más; retención y descuentos por incidencias
- [x] Por pagar: total, vencido, esta semana, antigüedad 1-30/31-60/61-90/+90, por proveedor, cheques, cupo pasado, Excel; tarjeta en el Inicio; compras en la ganancia real y en Reportes
- [x] Día del evento: llegada real (coordinador o "Ya llegué" del proveedor), puntualidad, cumplimiento y estrellas, bloques del cronograma a cargo de un proveedor; incidencias con foto (graves avisan al dueño), también en la hoja del evento
- [x] Portal del proveedor (Quinta): sus eventos, cronograma, confirmar órdenes, subir factura, pagos y saldo
- [x] Tareas automáticas: pagos por vencer y vencidos, documentos por vencer, proveedores sin confirmar
- [x] Pruebas: logica_60 (321) y web_60 (210), migración 060; revisado en celular (390 px) y computadora sin errores de JavaScript

## Hecho (13 oct 2026) — anexo de contrato por extras
- [x] Si se aprueban extras y el contrato ya está firmado, se prepara solo un anexo ("Anexo 1 al contrato N.º X") con los extras, su valor, el nuevo total y la cuota "Extras"; el cliente lo firma con el dedo (huella SHA-256, QR de verificación, PDF firmado)
- [x] Plantilla editable del anexo en Plantillas de contrato; tarjeta "Tienes un anexo por firmar" en el portal; anexos en la pestaña Contrato; recordatorio en Mensajes de hoy; aviso al local cuando se firma
- [x] Decisión: un pedido de extras aprobado no se deshace (para quitar extras se hace una cotización nueva); sin contrato firmado no hay anexo, los extras entran en el contrato cuando se genere
- [x] Pruebas: logica_70 y web_70 ampliadas (migración 090)

## Hecho (13 oct 2026) — puntaje de proveedores configurable por local
- [x] Proveedores → Cómo se calcula el puntaje: pesos de calificación, puntualidad, cumplimiento e incidencias (suman 100 %; 0 = no cuenta), minutos de tolerancia, cuánto resta cada incidencia (leve, media, grave), tope del nivel con incidencia grave, umbrales de Excelente/Bueno/Regular, periodo (todo, 12 o 6 meses) y mínimo de eventos ("Sin datos suficientes")
- [x] Vista previa en vivo con 3 proveedores reales (puntaje y puesto antes → después) y botón "Volver a los valores recomendados"; solo el dueño guarda, el equipo ve la explicación; cada cambio queda anotado con quién, cuándo, antes y después
- [x] Se usa en la ficha, el ranking, los selectores de compras y del día del evento, y la puntualidad (también en el portal del proveedor). Sin cambiar nada, los resultados son los mismos de antes
- [x] Pruebas: logica_60 (389) y web_60 (258), migración 091

## Hecho (13 oct 2026) — conexión con el Panel Tukán Central
- [x] `tukan_central.php` (protocolo Tukán Central v1): entrar con un clic desde el panel central (crea el super usuario la primera vez y después usa el mismo; queda en el registro) y cifras para el panel central (negocios por estado igual que el panel, nuevos en 30 días, cobrado del mes y del mes anterior, pruebas que vencen en 7 días, pagos vencidos, eventos y cotizaciones del mes, usuarios, ingreso mensual)
- [x] Botón "← Panel Tukán" en el panel cuando se entró desde el central; `TUKAN_SOLO_CENTRAL=1` apaga el ingreso local del super usuario (emergencia: ponerlo en 0 y `bin/crear_admin.php`)
- [x] Cada enlace dura 60 s y sirve una vez, 30 pedidos por minuto por IP, sin datos personales; sin configurar responde 404
- [x] Comando para conectar: `sudo bash /var/www/tuplanner/deploy/conectar_central.sh {ID} {SECRETO} {URL}` (guarda en config/.env y hace una prueba local)
- [x] Pruebas: logica_95 (120) y web_95 (157), migración 095. Totales: lógica 1829/1829 y pantallas 1717/1717

## Hecho (13 oct 2026) — Panel Tukán Central v2
- [x] El panel central ya puede, para TuPlanner: ver todos los clientes con su estado y vencimiento, abrir su ficha (pagos, últimas acciones, notas, WhatsApp listo), ver las solicitudes (registros nuevos, pruebas por terminar o terminadas, planes por vencer o vencidos, dominios gratis) y marcarlas atendidas, y ver las finanzas por mes
- [x] Desde el central: crear demos (con datos de ejemplo; la clave se ve una sola vez), alargar la prueba (no a quien ya paga), registrar pago con la fecha en que pagó, anular pago, suspender, reactivar, cancelar, cambiar plan, nueva clave del dueño, nota interna y cambiar precios de los planes. Si el central reintenta, no se cobra ni se crea dos veces
- [x] "Por vencer" ahora es lo mismo en todos los programas: al día y vence en 7 días o menos. Los que están en días de gracia cuentan como vencidos (antes TuPlanner los contaba como "por vencer")
- [x] Entrar desde el central puede abrir directo la ficha de un negocio (`ir`); los errores traen un código para que el central diga qué pasó; límite 120 pedidos y 30 rechazados por minuto
- [x] Se guarda de dónde vino cada negocio (se registró solo, panel de Tukán o demo del central)
- [x] Pruebas: logica_96 (301) y web_96 (86), migración 096. Totales: lógica 2135/2135 y pantallas 1803/1803
- Falta (no existe en TuPlanner): pedidos de demo, comprobantes de pago y soporte. Si se quieren en el central, hay que construirlos aquí primero (subir comprobante desde la pantalla de prueba terminada y un formulario de ayuda)

## 7 nov 2026 — Legal (auditoría de 20 puntos)
- **Cancelar mi plan** (módulo común `TukanCancelarPlan.php`, copia igual a la de tukan-central/herramientas/cancelar_plan): sección al final de Mi plan con casilla de confirmar y motivo; no borra nada, sigue hasta el último día pagado; guarda en `tukan_cancelaciones` y avisa al Panel (`plux_api.php` acción `cancelar_plan`), que cancela las suscripciones Plux, lo muestra en Inicio y avisa por Telegram. «Seguir con mi plan» lo deshace. En la app de Google Play solo explica cómo cancelar en Google Play.
- **Aceptar términos y privacidad** (módulo común `TukanLegal.php`): aviso arriba para el dueño/administrador hasta que acepte (casilla + Aceptar, se guarda en `tukan_aceptaciones` con versión `2026-10-27` de tukansoftware.com/terminos.html); enlaces **Términos · Privacidad** en el menú y en la pantalla de entrar.
- **+ IVA**: Mi plan y el mensaje de renovación muestran los precios del software con «+ IVA».
- Manual: capítulo nuevo «Términos, privacidad y cancelar tu plan» y PDF regenerado (`SOLO_PDF=1`).
- Pruebas nuevas en las pruebas de pantallas (cancelar, seguir, aceptar términos, casilla de reserva).

## Precios del 10 nov 2026: Básico $12,99 (decisión de Dimitry, Excel «Precios y planes Tukán»)
- El plan **Básico pasa de $12 a $12,99 al mes**, más IVA. Semestral $64,95 (paga 5 meses). Anual $129,90 (paga 10 meses).
- No cambia nada más: 3 módulos a elegir, cada módulo más $5, Asistente IA $3, Completo $25.
- Migración `db/migraciones/115_basico_1299.sql`: una sola vez (marca `basico_1299` en ajustes) y solo si el precio seguía en $12.
- No toca el plan ni el precio acordado de cada cliente.
- Google Play: $15,99 / $76,99 / $152,99 (Básico). Completo igual: $29,99 / $147,99 / $294,99.
- Pruebas del 10 nov: lógica y pantallas bien con el precio nuevo.

## 10 nov 2026 — El cliente paga su plan SOLO, con tarjeta, desde Mi plan
Pedido de Dimitry: «¿el cliente puede solicitar y pagar desde su mismo panel, ya sea de demo… o debo hacerlo yo?». Ahora puede.
- **Cómo funciona:** TuPlanner no habla con Plux. Le pide el cobro al Panel Tukán Central (`plux_api.php`, misma firma de «Cancelar mi plan»). El Panel devuelve la página de pago; cuando Plux aprueba, el Panel manda `registrar_pago` (conector v2) y emite la factura. La cuenta queda activa sola, también si era una demo.
- **Qué ve el dueño o administrador** en Mi plan, solo si el Panel tiene prendido el cobro con tarjeta para TuPlanner: sección **Pagar con tarjeta** con su plan (puede tocar el otro), lo que incluye, la cuenta del mes y los tres períodos con su valor + IVA: cada mes, cada 6 meses (paga 5) y cada año (paga 10). Elige **Suscripción** (viene marcada: se cobra sola cada período) o **Solo esta vez**.
- **Precios:** los mismos que ya calcula el programa (`Planes::cotizarNegocio`: plan + módulos extra + IA, o el precio acordado). Se mandan sin IVA; el IVA lo suma Tukán Pagos. No se inventó ningún precio y no se tocó la migración 115.
- **El precio de otro plan** solo se ve cuando el cliente toca ese plan para pagarlo (es su compra). En el resto de Mi plan sigue sin verse.
- **Con precio acordado** solo paga su plan a ese precio (para cambiar de plan conversa con Tukán). Con precio acordado $0 no se ofrece pagar.
- **Suscripción viva:** se ve su estado y no se ofrece crear otra. Un pago sin terminar tiene **Pagar ahora** y **Cancelar este pago** (para elegir otro). La suscripción activa se deja con «Cancelar mi plan», como antes.
- **Regreso:** `?plux=aprobado` → «¡Pago recibido!»; otro valor → «El pago no se completó». En modo de prueba: «no se cobra de verdad».
- **Si el Panel no contesta o está apagado:** Mi plan queda exactamente igual que antes (probado comparando la página entera).
- **App de Google Play:** no se muestra nada, no se le pregunta al Panel y el servidor rechaza `pagar_tarjeta`.
- **No es un módulo del cliente:** es el plan de Tukán. Se prende y apaga en el Panel (Más → Pagos con Plux → programas).
- Mismo código que TuEvento (se hizo allá primero y se trajo igual).
- Archivos: `src/PagoPlan.php` (nuevo), `app/paginas/planes.php`, `app/vistas/planes.php`, `tests/panel_simulado.php`, `tests/logica_114_pago_solo.php` (62), `tests/web_114_pago_solo.sh` (108), manual (sección «Pagar tu plan con tarjeta», antes de «Cancelar mi plan»), `docs/MANUAL.md`, `docs/GOOGLE_PLAY.md`, `docs/GUIA_DESARROLLO.md`.
- **Falta / para decidir:**
  - DIMI: actualizar TuPlanner en el servidor y prender TuPlanner en el Panel (Pagos con Plux). Sin eso nadie ve el botón.
  - Probar un pago de punta a punta con el Panel y Plux de verdad en modo de prueba (aquí solo se probó con el Panel simulado).
  - Si a un cliente con suscripción viva se le cambian los módulos, el valor de la suscripción no cambia solo (el Panel tiene la acción `cambiar`; TuPlanner todavía no la usa).
  - «Cuánto pagas» con el botón Pagar por WhatsApp sigue visible junto al pago con tarjeta. Si Dimitry quiere, se oculta cuando hay tarjeta.

## 10 nov 2026 (tarde) — Pago con tarjeta, segunda parte (decisiones de Dimitry)
«Si es mayor el valor se debe hacer un prorrateo… no puede ser menor porque no hay cómo quitar módulos ya contratados durante el plan. Prefiero que vea los dos precios.»
- **Los dos precios de entrada:** en «Pagar con tarjeta» el dueño ve los dos planes uno al lado del otro, con lo que incluye cada uno, su cuenta del mes y los 3 períodos con valor + IVA. Elige con una sola marca (plan y período); viene marcado su plan, cada mes. Solo dentro de esa sección (dueño o administrador, cobro con tarjeta prendido, fuera de la app). En el resto de Mi plan, la app y los manuales siguen sin precios de lo que no tiene.
- **La suscripción se ajusta sola:** si en el Panel Tukán de TuPlanner se encienden módulos, se aprueba un pedido de módulos o se cambia el plan, y el negocio tiene suscripción con tarjeta pagada (activa o en gracia), TuPlanner calcula el valor nuevo del mismo período (sin IVA) y manda `cambiar` al Panel. El Panel cobra el valor nuevo desde el próximo cobro y el proporcional aparte (enlace al correo del cliente y en su Mi plan). Si el valor no cambia, no se manda nada. Si el Panel no contesta, el cambio se hace igual y el aviso dice que la suscripción se ajustará cuando el Panel responda (hay que avisarle a Tukán: no hay reintento solo).
- **No se quitan módulos ni se baja el valor** mientras dure el período pagado: el cambio se deshace y sale «Los módulos ya contratados no se pueden quitar mientras dure el período pagado (hasta el dd/mm/aaaa)». Tampoco bajar de plan. Encender o subir sí. Si el Panel no contesta, se usa el último pago con Plux registrado aquí que cubre hoy.
- Los cambios hechos desde el Panel Tukán Central (`cambiar_modulos`, `cambiar_plan`) no se mandan: el Panel ya los ajusta.
- Archivos: `src/PagoPlan.php` (`suscripcionPagada`, `revisarBaja`, `ajustar`), `app/paginas/admin_negocio.php` (plan, módulos y pedidos de módulos dentro de una transacción), `app/paginas/planes.php` y `app/vistas/planes.php` (los dos planes con precio), `tests/panel_simulado.php` (acción `cambiar` como la del Panel), `tests/logica_114_pago_solo.php` (83), `tests/web_114_pago_solo.sh` (130), manual y PDF.
- **Para decidir:** pasar de Básico a Completo cuando el Básico con muchos extras cuesta más que el Completo también se bloquea durante el período, porque el valor bajaría (el Panel contestaría 409 no_baja). Si Dimitry quiere permitirlo, habría que dejar la suscripción en el valor de antes hasta que termine el período.

## 10 nov 2026 (17:19) — Pago con tarjeta, tercera parte: empujar al plan Completo
Dimitry: «lo que queremos es que más gente vaya al Completo… debería salir una advertencia».
- **Aviso «Te sugerimos el Completo»** (`PagoPlan::sugerenciaCompleto`): si el Básico + módulos extra + IA cuesta igual o más que el Completo, sale el aviso fuerte (color de advertencia): «Con tus módulos pagas $X + IVA al mes. El plan Completo cuesta $Y + IVA y trae todos los módulos y el Asistente IA. Te sugerimos pasarte al Completo.» Si está a $5 o menos, sale el aviso suave: «Por $Z más tienes el plan Completo». Aparece arriba de Mi plan, dentro de «Pagar con tarjeta» y en la ficha del negocio del Panel Tukán del programa. En cada módulo que haría igualar o pasar al Completo se avisa antes de pedirlo y se pide confirmar. No sale en la app, ni a quien ya tiene el Completo, ni con precio acordado.
- **Botón «Pasarme al Completo»:** con cobro con tarjeta prendido y sin suscripción, lleva a pagar el Completo (queda marcado). Con suscripción con tarjeta pagada, pasa al Completo en el momento y manda `cambiar` con `pasa_a_completo: true` y el Completo del mismo período: el Panel lo cobra desde el próximo cobro y lo ya pagado no se devuelve. Si no hay cobro con tarjeta, crea el pedido de cambio de plan para Tukán.
- **Pasarse al Completo a mitad del período sí se permite** aunque el valor baje, también desde el Panel Tukán del programa. Esto resuelve el caso de un Básico de $25,99 contra un Completo de $25. Bajar del Completo al Básico sigue bloqueado durante el período.
- Pruebas: `logica_114` (98) y `web_114` (154), con el Panel simulado contestando `pasa_a_completo` como el real.
- **Para que Dimitry sepa:** con suscripción pagada, el dueño se pasa al Completo él solo, sin que Tukán lo apruebe, porque la tarjeta ya está cobrando.

## 10 nov 2026 — Demos automáticas de 3 días (contrato de las demos automáticas)
Pedido de Dimitry: demos automáticas de 3 días; el interesado llena todos sus datos; la clave llega a su correo con el manual y los primeros pasos; con eso se arma la base de interesados. El Panel Tukán Central crea la demo solo (eso está en tukan-central, no aquí).
- **Solicitar demo** (`/?r=registro`): 7 datos obligatorios, en el navegador (`required`) y en el servidor, con el error junto a cada campo y sin perder lo escrito: nombre y apellido, nombre comercial, teléfono (7 a 15 números), celular (09XXXXXXXX o +5939XXXXXXXX; otros países con +), dirección, ciudad y correo (se guarda en minúsculas y sin espacios). Dice «Te enviaremos la clave de tu demo a este correo: escríbelo bien.» y «La demo dura 3 días.» Siguen «qué necesitas» y los módulos que le interesan (opcionales). El formulario no tenía casilla de privacidad y no se inventó una.
- **Para el Panel:** la solicitud `demo_pedida` lleva en `detalle` las claves exactas `nombre`, `nombre_comercial`, `telefono`, `celular`, `direccion`, `ciudad`, `email`, más lo de siempre (`negocio`, `necesita`, `modulos`, `nota`). En la tabla `pedidos_demo`: `negocio` es el nombre comercial y `whatsapp` el celular; se agregaron `telefono` y `direccion` (migración 116).
- **Aviso al instante:** al guardar el pedido, `PedidosDemo::avisarPanel()` manda `POST {Panel}/demo_aviso.php` con token v2 de tipo `demo` y cuerpo `{"accion":"demo_pedida","id":"demo_pedida:N"}`. Máximo 5 segundos. Si el Panel no contesta, no pasa nada y nunca se muestra un error.
- **Página de gracias:** «¡Listo! En unos minutos te llega al correo tu clave, el manual y la guía de primeros pasos. Revisa también la carpeta de spam.»
- **PDF públicos, sin sesión:** `/manual.pdf` (docs/Manual_TuPlanner.pdf) y `/primeros_pasos.pdf` (docs/TuPlanner_Primeros_Pasos.pdf), los sirve `public/index.php`.
- **Dentro del programa:** tarjeta en Inicio mientras la cuenta es demo («Tu demo dura hasta el dd/mm. Descarga el manual y la guía de primeros pasos») con los dos botones; los mismos botones en Ayuda, para todos.
- **3 días:** migración `116_demos_auto.sql` pasa `dias_prueba` de 7 a 3 una sola vez (marca `demo_3_dias`) y solo si seguía en 7.
- **«3 días en todo» (Dimitry):** toda demo dura 3 días: la del formulario, la que crea el Panel (si no manda días, toma el ajuste) y la que Tukán crea a mano en Panel Tukán → Nueva demo (ahí dice «La demo dura 3 días»). Sale del ajuste «Días de demo» de Planes y precios. Alargar sigue en la ficha del negocio. Única excepción: la cuenta del revisor de Google Play (`deploy/demo_google.php`), que dura 1 año a propósito.
- Pruebas: `logica_116_demos_auto.php` (69) y `web_116_demos_auto.sh` (73, con un Panel simulado que revisa la firma). Se ajustaron las pruebas viejas que pedían demo con menos datos o esperaban 7 días.
- **Falta:** DIMI: actualizar en el servidor (instalador del README) para aplicar la migración 116. Probar con el Panel de verdad cuando esté subido `demo_aviso.php`.

## 10 nov 2026 (18:22) — «Pasarme al Completo»: SIEMPRE pagando (corrección de Dimitry)
Dimitry: «Yo no pedí eso: debe cobrarse. Debe tener un método de pago válido y pagar el prorrateo.» La versión que cambiaba el plan solo sin cobro con tarjeta nunca se subió en TuPlanner. Nadie pasa al Completo sin pagar.
- **Con suscripción con tarjeta pagada:** cambia el plan al momento y manda `cambiar` con `pasa_a_completo: true` y el Completo del mismo período. Si el valor sube, el Panel cobra aparte el prorrateo y el dueño ve: «Por los días que faltan se cobra aparte $Y con IVA: toca «Pagar ahora» en «Pagar con tarjeta»». Si baja, rige desde el próximo cobro. Si el Panel no acepta el cambio, el plan se queda como estaba.
- **Con cobro con tarjeta y sin suscripción:** el botón lleva a «Pagar con tarjeta» con el Completo marcado. El plan cambia solo cuando el pago queda aprobado (`registrar_pago`).
- **Sin cobro con tarjeta disponible** (Panel apagado, caído o programa sin conectar): el plan NO cambia y no se crea pedido. Sale: «Para pasarte al Completo necesitas pagar con tarjeta. En este momento el pago con tarjeta no está disponible: escríbenos y te ayudamos.» con el botón de WhatsApp de Tukán. En la app de Google Play, nada.
- **Demo sin cobro con tarjeta:** se ve el aviso sin botón. **Precio acordado:** ni se sugiere ni se cambia. **Bajar del Completo al Básico** sigue bloqueado durante el período pagado.
- **Tukán** sigue pudiendo cambiar el plan desde el Panel o desde el panel interno; con suscripción pagada se manda `cambiar` como ya estaba.
- Se quitaron el pedido con nota, el cambio sin pagar, su mensaje («Desde tu próxima renovación pagas…»), su registro y sus pruebas. Pruebas nuevas en `web_114` (sección 12) y `logica_114`.
- También se actualizó `src/tukan_correo.php` a la versión 2 de la librería común del Panel (con `adjuntos`), copiada tal cual.

## 10 nov 2026 (18:26) — Subir al Completo sin suscripción con tarjeta: prorrateo con tarjeta o «Enviar por WhatsApp»
Dimitry: «Si pagó con transferencia igual paga. Si quiere pagar con tarjeta debe cobrarse el prorrateo y de ahí seguir normal. Si quiere pagar por transferencia el cambio, debes calcular todo y poner un botón "Enviar por WhatsApp".»
- **Para quién:** cliente (no demo) con el período pagado vigente, en el Básico, sin precio acordado y sin suscripción con tarjeta pagada.
- **La cuenta** (`PagoPlan::mejora`): (Completo al mes − lo que paga hoy al mes) × días que faltan ÷ 30, sin IVA. Si su período es de 6 meses o 1 año: la diferencia × meses que pagó ÷ días del período × días que faltan. Nunca negativa. Con IVA = × 1,15.
- **En Mi plan:** bloque «Pasar al Completo» con «te faltan N días (hasta el dd/mm/aaaa). Diferencia: $X + IVA = $Y.» y dos botones: **Pagar $Y con tarjeta** (solo si el cobro con tarjeta está prendido) y **Enviar por WhatsApp** (siempre, menos en la app), con el texto «Hola, soy … (TuPlanner). Quiero pasar al plan Completo pagando por transferencia. Me faltan N días (hasta el …). Valor del cambio: $Y con IVA.»
- **Con tarjeta:** pide al Panel `accion: "mejora"` (plan, plan_nombre, subtotal sin IVA, hasta, comprador, fiscal, volver) y manda al cliente a pagar. El plan cambia solo cuando Mi plan ve en `estado` ese cobro con `origen: "mejora"` y `estado: "pagado"` (`PagoPlan::aplicarMejoras`), una sola vez (tabla `plan_mejoras`, migración 117). El vencimiento no cambia y no se registra pago de suscripción. Queda en el registro que ve Tukán.
- **Menos de $1** (el Panel contesta 422 `minimo`): no se cobra y el plan cambia («La diferencia es menor a $1: no se cobra»).
- **Por WhatsApp:** el plan NO cambia; lo cambia Tukán cuando registra la transferencia, como hoy.
- **Sin cobro con tarjeta:** sale igual la cuenta y solo «Enviar por WhatsApp».
- **Demo o período vencido:** sin prorrateo; pagan el Completo entero en «Pagar con tarjeta». El cliente al día ya no puede pagar el Completo entero (se le regalarían los días que faltan): el servidor lo rechaza.
- Archivos: `src/PagoPlan.php`, `app/paginas/planes.php`, `app/vistas/planes.php`, `db/migraciones/117_mejora_plan.sql`, `tests/panel_simulado.php` (acción `mejora` y `origen`), `logica_114` (130) y `web_114` (200).
- **Falta / para saber:** el plan pagado con tarjeta se aplica al abrir Mi plan en la web (el regreso del pago cae ahí); dentro de la app de Google Play no se consulta al Panel. Si Dimitry quiere, se puede aplicar también desde las tareas de cada hora.

## 10 nov 2026 (19:12) — Menos de $1 pasa directo; la tarea de cada hora aplica lo pagado
- **Menos de $1 (también $0):** el cliente pasa DIRECTO al Completo con el botón «Pasarme ahora (no se cobra)» y el mensaje «La diferencia es menor a $1: no se cobra», aunque el cobro con tarjeta esté apagado o el Panel caído. El programa calcula solo y no le pregunta al Panel (`PagoPlan::pasarSinCobro`). Con el cobro con tarjeta prendido sigue valiendo la respuesta `minimo` del Panel. El vencimiento no cambia y queda en el registro que ve Tukán.
- **Confirmado por Dimitry:** quien en el Básico ya paga igual o más que el Completo pasa sin cobro.
- **Tarea de cada hora:** cuando el dueño pide pagar el prorrateo con tarjeta, su negocio queda anotado (`plan_mejoras_pedidas`, migración 118). `bin/tareas.php` le pregunta al Panel solo por esos negocios y pone el plan si el cobro ya está pagado (`PagoPlan::aplicarPendientes`); ya no depende de que abra Mi plan ni de la app. Si el Panel no contesta, se revisa en la hora siguiente; a los 7 días se deja de esperar.
- Pruebas: `logica_114` (144) y `web_114` (con la tarea de cada hora contra el Panel simulado).

## 10 nov 2026 (19:20) — Precios en Google Play
- Dimitry fijó: **Básico $15,99 al mes / $76,99 6 meses / $152,99 1 año** y **Completo $28,99 al mes / $144,99 6 meses / $289,99 1 año** (el Completo antes era $29,99 / $147,99 / $294,99).
- Son los MISMOS productos de suscripción que ya existen: no se crean ni se renombran; solo se cambia el precio en Play Console.
- En el repo solo estaba en `docs/GOOGLE_PLAY.md` (tabla y nota): ni el código ni las pruebas usan esos precios (el cobro con Google Play sigue apagado).
- **Falta:** DIMI: cambiar el precio de los 3 productos del Completo en Play Console.

## 10 nov 2026 (19:45) — Solicitar demo: un solo teléfono
Dimitry: «No hay que poner teléfono fijo; con un teléfono es suficiente.»
- Se quitó el campo «Teléfono» (fijo) del formulario, de sus validaciones y de sus mensajes. Queda UN teléfono: **Celular / WhatsApp**.
- Ahora son **6 datos obligatorios**: nombre, nombre comercial, celular, dirección, ciudad y correo (`PedidosDemo::CAMPOS`).
- Para el Panel, el `detalle` de `demo_pedida` manda `celular` y, por compatibilidad, `telefono` con el mismo valor. La columna `telefono` de `pedidos_demo` se guarda igual al celular (no hizo falta migración).
- Lo que diga «7 datos» o «teléfono, celular» en las notas de arriba quedó reemplazado por esto. Manual, PDF y pruebas (`logica_116`, `web_116`) al día.

## 10 nov 2026 (19:48) — Solicitar demo: avisa que tarda entre 5 y 10 minutos
Dimitry: «Debes indicar que el proceso de creación de demos demora entre 5 a 10 minutos aproximadamente, para que no espere inmediatamente.»
- En el formulario, junto a «La demo dura 3 días.»: «Preparar tu demo toma entre 5 y 10 minutos aproximadamente.»
- La página de gracias ahora dice: «¡Listo! Estamos preparando tu demo: toma entre 5 y 10 minutos aproximadamente. Cuando esté lista te llega al correo tu clave, el manual y la guía de primeros pasos. Revisa también la carpeta de spam.» (reemplaza «En unos minutos te llega…»).
- Manual, PDF y pruebas (`web_116`) al día.

## 13 nov 2026 — App de iPhone: sin precios ni pagos (regla de Apple), se reconoce por TukanIOS
Regla SIEMPRE de Dimitry (12 nov 2026, regla 3.1.1 de la App Store): dentro de la app de iPhone no se ve ningún precio de los planes o
módulos de Tukán, ni botones, enlaces o formularios para pagar, contratar, cotizar, mejorar o cancelar el plan, ni textos que digan dónde pagar.
- Se reconoce por «TukanIOS» en el User-Agent o por la cookie `canal=ios` que deja `?app=ios` (u `?origen=ios`). Funciones `en_app_ios()`,
  `en_app_tienda()` (Google Play o iPhone) y `NO_EN_APP_IOS` en `app/bootstrap.php`.
- Todo lo que se escondía para Google Play ahora usa `en_app_tienda()`; lo propio de Google Play (cancelar en Google Play) sigue con `en_app_android()`.
- Solo en iPhone: sin la sección «Cancelar mi plan», sin el WhatsApp de ventas en «Solicitar demo», motivo de pausa neutro. `class="tukan-ios"` en `<body>`.
- El servidor rechaza en iPhone pedir plan/cotización, pasar al Completo, pagar o cancelar con tarjeta y cancelar/seguir con el plan.
- Lo que el negocio cobra a sus clientes y «Borrar mi cuenta» siguen igual.
- Archivos: `app/bootstrap.php`, `app/menu.php`, `app/paginas/planes.php`, `app/paginas/tufactura.php`, `app/vistas/_diseno.php`, `espacios.php`,
  `modulo_apagado.php`, `planes.php`, `prueba_terminada.php`, `registro.php`, `usuarios.php`. Prueba nueva: `tests/web_121_app_iphone.sh`. Docs: `docs/GOOGLE_PLAY.md`, `docs/MANUAL.md`, manual.
- **Falta:** regenerar el PDF del manual (`bash docs/manual/generar/generar.sh`) en una máquina con el generador.

- 13 nov 2026: **Aviso de datos reales en «Solicitar demo»** (pedido de Dimitry): «Usa tus datos reales. Los necesitamos para activar tu demo y, después, tu plan. Si están incompletos o no son verdaderos, no podremos preparar tu demo.» Prueba web nueva (`data-aviso-datos-reales`).


## Idiomas (4 dic 2026)
- Español, inglés, francés, portugués e italiano con la pieza compartida Tukán Idiomas v2 (ver `docs/IDIOMAS.md`).
- El cliente final (portal, cotización, contrato, invitados, WhatsApp, PDF) ve todo en SU idioma; texto legal del contrato y SRI quedan en español.
- Pendiente: pantallas internas del equipo, política de privacidad, Telegram, cuestionarios/encuestas propios del negocio. Migración nueva: `121_idiomas.sql`.
- Pruebas: `php tests/prueba_idiomas.php` y `IDIOMA=en bash tests/idiomas_recorrido.sh`.
