# Manual de TuPlanner (por módulo)

Versión completa con capturas: [Manual_TuPlanner.pdf](Manual_TuPlanner.pdf) (45 páginas). Las capturas están en [manual/capturas](manual/capturas) y salen del negocio de ejemplo «Planner Demo Tukanec».
Entrar: **tuplanner.tukanec.com** con tu correo y tu contraseña. Ayuda: WhatsApp 098 366 2181 · info@tukansoftware.com · tukansoftware.com.

Cada parte dice si es de la **base** (la tienen todos) o de un **módulo** (se enciende en Mi plan). Si un módulo no está en tu plan, su pantalla dice «Este módulo no está en tu plan» con el botón **Ver Mi plan**. Apagar un módulo no borra nada.

Para regenerar el manual (base de ejemplo, capturas y PDF): `bash docs/manual/generar/generar.sh` (o `SOLO_PDF=1` para rehacer solo el PDF).

---

## La base

### Entrar y el Inicio
- Correo y contraseña → **Entrar**. Menú: a la izquierda en la computadora, con todas las secciones a la vista y agrupadas (Principal, Ventas, Dinero, Operación, Configuración) y «Buscar evento o cliente…» arriba; en el celular se abre con el botón ☰ de arriba a la izquierda. En la barra de arriba: el nombre del negocio, tu nombre (lleva a Mi cuenta) y Salir.
- **App de Android** (Google Play, «TuPlanner»): el mismo correo y la misma contraseña, a pantalla completa. En la app no se ven precios ni pagos del plan de TuPlanner (Mi plan muestra solo el plan y los módulos); lo que cobras a tus clientes funciona igual.
- **App de iPhone** («TuPlanner»): el mismo correo y la misma contraseña. Igual que en Android, en la app no se ven precios ni pagos del plan de TuPlanner: Mi plan muestra solo tu plan, su fecha y tus módulos; lo que cobras a tus clientes funciona igual.
- **Menú → Mi cuenta → Borrar mi cuenta**: abre un correo listo para pedir que se borre la cuenta y sus datos (máximo 15 días). Detalle en la política de privacidad.
- El Inicio muestra comprobantes por revisar, cifras, próximos 7 días, avisos, seguimientos, tareas y cuotas.
- Cuenta nueva: guía **Primeros pasos** (datos del negocio, logo, lugares y precios, primer evento).

![Inicio](manual/capturas/02_inicio_compu.png)

### Usuarios y roles (Menú → Usuarios)
| Rol | Qué puede hacer |
|---|---|
| Dueño | Todo, incluida la configuración, los usuarios y el plan |
| Administrador (hasta 4) | Lo mismo que el dueño: menú, usuarios, configuración, Mi plan, metas y dinero. Crea, cambia y desactiva a otros administradores y usuarios. **No cuentan** en el límite de usuarios del plan. No puede cambiar ni desactivar al dueño, ni a sí mismo |
| Vendedor | Atiende consultas, cotiza, hace contratos y registra cobros |
| Coordinador | Organiza el día del evento; ve tareas e ideas; no ve dinero |
| Solo consulta | Ve todo pero no cambia nada (contador, socio) |

- **Menú → Usuarios** (dueño o administrador) → **Agregar a alguien** → ¿Qué va a hacer?: **Administrador (mismos permisos que el dueño)**, Vendedor, Coordinador o Solo consulta. Arriba dice «Administradores: 2 de 4».
- **Administradores:** hasta 4 además del dueño; un quinto (al crear o activar) muestra «Puede tener hasta 4 administradores además del dueño». No cuentan en el límite de usuarios del plan (el dueño sí cuenta); si un administrador pasa a otro rol, empieza a contar.
- **Solo del dueño:** ser la cuenta registrada en Tukán (contacto del negocio en el Panel Tukán Central y «Nueva clave del dueño» desde Tukán). Nadie, ni un administrador, cambia ni desactiva al dueño; nadie se cambia el rol ni se desactiva a sí mismo.
- En este manual, «solo el dueño» vale también para los administradores.

### Configuración (dueño y administradores)
Pestañas Negocio, Reglas, Cobros en línea, Página pública, Tareas, Google Calendar (módulo Exportar) y Más. En **Reglas**: IVA, validez de la cotización, retención de la fecha, reserva para separar, número de pagos, **máximo de eventos por día**, **cómo cobras tus honorarios** (tarifa fija o porcentaje) y **comisión que pides a los proveedores**.

![Reglas](manual/capturas/06_config_reglas.png)

### Lugares, catálogo y plantilla de tareas
- **Lugares**: quintas, haciendas e iglesias con tipo, dirección, mapa y contacto; fechas cerradas.
- **Catálogo y precios**: tus honorarios («Organización») y lo que revendes; subir precios en bloque.
- **Configuración → Tareas**: la lista que se copia a cada evento, para el Organizador o el Cliente, con días antes del evento.

### Eventos
Estados: consulta → cotizado (fecha retenida) → separado (pagó la reserva, el lugar queda bloqueado) → confirmado (contrato firmado) → realizado; o perdido / cancelado con motivo. **Nuevo evento**: cliente, qué celebran, fecha, invitados, lugares (o «Lugar por definir») y presupuesto del cliente.

![Tablero de ventas](manual/capturas/11_eventos_tablero.png)

### Cotización, pagos y cobros
- **Cotización**: desde un paquete, copiando la anterior o en blanco; enlace para que el cliente la acepte; al aceptar se arma el plan de pagos.
- **Pagos** del evento: registrar pago con recibo (la reserva separa la fecha sola), comprobantes por revisar, garantía, gastos y ganancia.
- **Cobros**: cuotas vencidas y por vencer, comprobantes y garantías por devolver.
- **Seguimiento** y **Mensajes por WhatsApp de hoy**.
- **Reportes**: ventas, cobrado, por cobrar y ocupación.

---

## Módulos del organizador

### Planificación
Pestaña **Planificación** → Lista de tareas por meses («6 meses antes»… «Después del evento»), del Organizador o del Cliente (la marca en su portal). **Cargar la lista típica**, **Nueva tarea**, **Cambiar**.

![Tareas](manual/capturas/17_plan_tareas.png)

### Presupuesto por proveedor (necesita Planificación)
- **Repartir con los porcentajes típicos** arma las partidas de una boda, unos quince años u otro evento.
- Cada partida: proveedor, estado (Idea, Pidiendo precios, Contratado, Descartado), estimado, contratado, **quién le paga** (el cliente directo o «va en nuestro contrato», que el cliente no ve) y pagos del cliente.
- **Dinero del evento**: presupuesto del cliente, costo total, lo que queda, lo pagado al negocio y a proveedores.

![Dinero del evento](manual/capturas/14_plan_dinero.png)

### Honorarios y comisiones
- **Tus honorarios**: tarifa fija o porcentaje del presupuesto → **Poner en la cotización**.
- **Comisiones de proveedores** (necesita Presupuesto): % o fijo por partida contratada; **Menú → Comisiones** con Por cobrar (Recordarle por WhatsApp, Ya me pagó) y Cobradas por periodo.

### Ideas e inspiración
Temática, paleta de colores y tablero de fotos (❤️ Va / ✕ No va); el cliente sube las suyas en su portal.

---

## Otros módulos
Paquetes y simulador · Contratos con firma (firma con el dedo, QR de verificación, anexos) · Portal del cliente (sin claves: evento, documentos, pagos, Tu planificación, ideas) · Cobros en línea (Payphone) · Formulario, extras y encuesta · Día del evento · Invitados con QR · Plano del salón · Mobiliario y menaje · Boda en vivo · Proveedores y compras · Portal del proveedor · Incidencias y puntaje · Metas y reportes avanzados · Avisos por Telegram · Exportar a Excel y Google Calendar · **Asistente IA** (incluido en Completo; en Básico se pide aparte y no cuenta entre los 3 que eliges).

## Mi plan y demos
- **Planes:** **Básico** (la base + **3 módulos que tú eliges**; si necesitas más, se suman a tu plan) y **Completo** (todos los módulos, con el **Asistente IA** incluido, usuarios sin límite). Tukán cotiza por WhatsApp.
- **Menú → Mi plan**: módulos encendidos, los que puedes agregar («Precio por cotización» y **Pedir cotización**) y lo que viene siempre incluido. En el Básico dice «Tu plan trae 3 módulos a tu elección» y cuántos te quedan: los que elegiste dicen «Incluido · lo elegiste», los demás que pagas dicen «Extra», y mientras te queden por elegir, los que no tienes dicen «Puedes elegirlo en tu plan» con **Elegir este módulo**. El **Asistente IA** viene incluido en el plan Completo; en el Básico dice «Pídalo y le cotizamos».
- **Pagar tu plan con tarjeta (si ves la sección «Pagar con tarjeta» en Mi plan):** sirve en la demo y si ya eres cliente. Ves los planes uno al lado del otro, con lo que incluye cada uno y su valor sin IVA → elige plan y cada cuánto pagas: cada mes, cada 6 meses (pagas 5, recibes 6) o cada año (pagas 10, recibes 12); sale marcado tu plan, cada mes → elige **Suscripción** (se cobra sola a tu tarjeta cada período, hasta que la canceles) o **Solo esta vez** → **Pagar con tarjeta** → se abre la página de pago segura. Los valores son sin IVA: el IVA se suma al pagar y la factura te llega al correo. Al aprobarse vuelves a Mi plan con «¡Pago recibido!» y tu plan se activa solo (la demo pasa a ser tu cuenta, sin perder nada). Si el pago no se completó, Mi plan lo dice y puedes intentar otra vez. Si ya tienes una suscripción con tarjeta, no se crea otra; un pago sin terminar se termina con **Pagar ahora** o se quita con **Cancelar este pago**. Si te agregan un módulo con la suscripción con tarjeta: desde el próximo cobro se cobra el valor nuevo y lo proporcional de los días que faltan se cobra aparte (enlace al correo y en Mi plan con **Pagar ahora**). Los módulos ya pagados no se quitan ni se baja del Completo al Básico mientras dure el período pagado. **Te sugerimos el Completo:** si con tus módulos pagas lo mismo o más que el Completo (o estás cerca), Mi plan lo avisa, también antes de pedir un módulo que te haría pasarlo. **Pasar al Completo cuando ya pagaste tu período:** bloque **Pasar al Completo** con la cuenta a la vista (días que faltan, hasta qué fecha y valor de la diferencia con IVA); pagas solo esa diferencia y tu vencimiento no cambia. Dos formas: **Pagar con tarjeta** (el plan cambia al aprobarse el pago) o **Enviar por WhatsApp** (mensaje listo para pagar por transferencia; el plan cambia cuando Tukán registra el pago). Si la diferencia es menor a un dólar (por ejemplo, si ya pagas lo mismo o más que el Completo), no se cobra: **Pasarme ahora (no se cobra)** y pasas en ese momento. Con suscripción con tarjeta, **Pasarme al Completo** te pasa ya: si cuesta más, lo proporcional se cobra aparte con **Pagar ahora**; si cuesta menos, rige desde el próximo cobro. Nadie pasa al Completo sin pagar; en la demo o con el período vencido se paga el Completo entero. Si no ves la sección, se paga como siempre (botón **Pagar** → WhatsApp). Si tu negocio es del exterior (**Configuración → Datos del negocio → País**, y sin cédula/RUC ecuatoriano válido), los valores de tu plan y el cobro con tarjeta salen sin IVA. En la ficha de cada cliente también eliges su **País** (Ecuador por defecto) y su ciudad. En la app de Google Play no aparece.
- No hay registro abierto: **Solicitar demo** → llena todos los datos (nombre y apellido, nombre del negocio, celular o WhatsApp, dirección, ciudad y correo) → **la demo dura 3 días** y preparar la demo toma entre 5 y 10 minutos aproximadamente; cuando está lista llega al correo la clave, el manual y la guía de primeros pasos (revisa el spam). En **Inicio** de la demo está la tarjeta «Tu demo dura hasta el…» con **Descargar el manual** y **Descargar primeros pasos**; los mismos botones están siempre en **Menú → Ayuda**. Al contratar, nada de lo cargado se pierde.
- El valor del programa siempre es por cotización según los módulos: WhatsApp 098 366 2181.

## Ayuda e inteligencia artificial
- **Ayuda (base, todos los planes y cargos):** **Menú → Ayuda** → cuadro **¿Qué necesita hacer?** (hasta 500 letras) → **Preguntar**. Responde al instante y paso a paso con el manual. Las preguntas ya hechas quedan guardadas (Tukán las revisa) y salen de inmediato. Hasta 10 preguntas por minuto. Si no sirvió: **WhatsApp 098 366 2181**. Grupo de ayuda en Telegram: https://t.me/+dQfU0W9yvo85MzRh
- **Asistente IA (incluido en el plan Completo; en el Básico, «Pídalo y le cotizamos»):**
  - **Eventos** o **Nuevo evento** → **✨ Desde un mensaje de WhatsApp** → pega el mensaje del cliente → **Proponer la cotización** → borrador con cliente, tipo, fecha, invitados, lugar (o por definir), paquete y servicios de **tu catálogo** → **Guardar evento y cotización** (evento en Consulta, cotización en borrador; no se envía nada).
  - **Planificación → Presupuesto** → **✨ Leer cotización de proveedor** → sube la foto o el PDF de la proforma (y una nota) → **Leer la cotización** → marca las partidas → **Agregar al presupuesto** (quedan «Pidiendo precios», el cliente le paga directo).
  - Si no se puede leer automáticamente: «En este momento no pudimos procesar … automáticamente; puede hacerlo a mano aquí» con el enlace.
- Para Tukán: la IA se configura una vez en el servidor (`/etc/tukan-ia.env`, `bash deploy/configurar_ia.sh` del Panel Tukán Central). Sin ese archivo la Ayuda responde con las preguntas guardadas y el manual. Gasto por negocio y mes con tope (4,00 USD con el módulo, incluido o comprado aparte; 0,50 USD sin él; una demo, 0,50 USD en total aunque tenga todos los módulos; Tukán lo cambia desde el Panel con «Tope de IA»). Preguntas guardadas: Panel de TuPlanner → **Preguntas IA**.

## 18b. Avisos por Telegram (módulo «Avisos por Telegram»)
Los avisos de TuPlanner llegan a tu Telegram por el bot de **Tukán Software**: **un solo bot para todos los programas Tukán**, no uno distinto por programa.
- **Para conectarte** (cada persona del equipo, con su propio Telegram): **Menú → Mi cuenta → Conectar mi Telegram → Abrir Telegram y conectar** y en Telegram presiona **Iniciar**. El enlace sirve una sola vez; si caduca, genera otro. Para dejar de recibir avisos: **Desconectar Telegram**.
- **Qué te llega:** pagos, firmas, consultas nuevas, cuotas por cobrar y los seguimientos del día.
- Si usas **más de un programa Tukán**, conecta cada uno desde su pantalla; el bot es el mismo. Si no ves el botón, los avisos no están en tu plan o todavía no están activos en tu instalación: WhatsApp **098 366 2181**.

## 18c. Avisos de Tukán (módulo «Avisos de Tukán», incluido en todos los planes)
Tukán Software te manda **novedades, promociones, recordatorios y avisos urgentes**. Solo los ven el **dueño y los administradores**.
- **Ventana al entrar:** como máximo **una por día**. **Entendido** la cierra; **No mostrar más** evita que ese aviso vuelva. La **urgente** no se cierra hasta tocar **Entendido**.
- **Campanita 🔔** (arriba, junto a tu nombre): todos los avisos, con el número de los no leídos. **Marcar todo como leído** quita el número. Los recordatorios salen en una franja arriba, sin molestar.
- Si el Panel de Tukán no contesta, TuPlanner funciona igual. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán lo puede apagar por cuenta. No se confunde con el menú **Avisos** (la lista interna de pagos, firmas y cuotas).
- Las demos (mientras duran), la app de iPhone y el súper usuario de Tukán mirando tu cuenta no muestran estos avisos.

## 18d. Bienvenida de Tukán (módulo «Bienvenida de Tukán», incluido en todos los planes)
Cuando creas tu cuenta, TuPlanner te saluda con una ventana: **«Estamos para ayudarte en tus primeros pasos»**. Toca el botón verde de **WhatsApp** y escribes directo a Tukán Software (098 366 2181) con el mensaje ya listo. La ventana sale **una sola vez**; después queda un botoncito **💬 ¿Ayuda?** abajo a la izquierda durante los primeros 30 días (tiene una ✕ para ocultarlo).
- La ven el **dueño y los administradores**; vendedores, coordinadores y consulta no. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán la puede apagar por cuenta.

## 18e. 🔗 Achicar enlaces (módulo «Achicar enlaces», incluido en todos los planes)
Convierte un enlace largo (tu cotización, el portal del cliente, tu página) en uno corto como **ir.tukansoftware.com/abc2def** para WhatsApp, redes o un código QR. Está en el menú **Configuración → 🔗 Achicar enlaces** (en el celular: **Más**).
1. Pega el enlace largo, elige la dirección corta (ir.tukansoftware.com, ec.qfproducciones.com o ir.qfcorp.pro) y, si quieres, una palabra (por ejemplo **boda-ana**). Toca **Achicar**.
2. Toca **Copiar** o **QR**. Abajo quedan los últimos enlaces de tu negocio.
- Debajo de las cajas de texto con un enlace largo aparece el botón **🔗 Achicar enlaces**. Los botones **Enviar por WhatsApp** y los correos del programa salen solos con enlaces cortos (nunca los de contraseña o códigos).
- El dueño y los administradores cambian los **Ajustes** en la misma pantalla. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán lo puede apagar por cuenta. Si el acortador no contesta, todo sale con el enlace largo.

## Factura electrónica con TuFactura (módulo aparte, viene apagado) — Próximamente
*9 nov 2026*

Con este módulo, cada pago confirmado de un evento sale como **factura electrónica autorizada por el SRI** y le llega al cliente por correo.

**Cómo se consigue**
- **TuFactura (facturación electrónica del SRI): Próximamente.** Todavía no se puede pedir.
- Cuando esté disponible, Tukán Software te avisará. No viene en ningún plan ni en la demo.

**Conectar tu cuenta** (una sola vez, el administrador)
1. En TuFactura, abre **Configuración → Conexiones** y crea una clave para el punto de emisión que vas a usar. La clave empieza con `tf_`.
2. En TuPlanner, abre **🧾 Factura electrónica**, pega la clave y toca **Conectar**. La clave se guarda cifrada y no se vuelve a mostrar.
3. Si quieres, marca **Facturar automático al cobrar**. Revisa también si tus precios ya traen IVA y la tarifa (15 %, 5 % o 0 %).

**Facturar**
- **A mano:** toca **Facturar**, en **Menú → Factura electrónica**.
- **Sola:** con «automático» encendido, cada cobro sale facturado al momento.
- La factura va a nombre de la cédula o el RUC del cliente. Si no los tiene, va a consumidor final.
- El total es exactamente lo que cobraste. Cuando la cuenta del SRI no lo permite, queda 1 centavo menos.
- El mismo cobro nunca se factura dos veces.
- Datos del cliente: país (Ecuador por defecto) y ciudad. Con cédula o RUC ecuatoriano válido siempre se factura con IVA; con otro país y sin cédula/RUC válido, la factura y el cobro Plux salen sin IVA.
- El PDF autorizado se baja con un toque.


**Si algo falla**
- Si TuFactura o el SRI no responden, el cobro igual se guarda. La factura queda pendiente: toca **Reintentar las pendientes** o **Revisar**.
- Si apagas el módulo, las facturas hechas se quedan en TuFactura.


## Súper usuario
El panel del súper usuario tiene el mismo diseño gráfico que el resto: menú a la izquierda con emojis (☰ en el celular) y botones grandes «Ir a» en el Inicio. El súper usuario de Tukán entra por el login normal del programa (también en la app de iPhone) escribiendo su correo, su clave y su código de 2 pasos del Panel Tukán. La clave y el código se revisan en el Panel Tukán; el programa no los guarda.
