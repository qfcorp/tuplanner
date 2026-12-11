# Bienvenida de Tukán en TuPlanner

Cuando alguien crea su cuenta (demo o de pago), el **dueño y los administradores** ven una **ventana** «¡Bienvenido a TuPlanner!» con el texto «Estamos para ayudarte en tus primeros pasos» y un **botón verde que abre el WhatsApp de Tukán Software** (098 366 2181, `wa.me/593983662181`) con el mensaje ya escrito (programa y nombre del negocio). Sale **una sola vez** por persona y navegador; después queda un botoncito «💬 ¿Ayuda?» abajo a la izquierda mientras el negocio tenga **30 días o menos**.

Pieza compartida: `src/tukan_bienvenida.php` (copia **sin cambios** de `tukan-central/compartido/tukan_bienvenida.php`). Guía común: `tukan-central/compartido/LEEME_BIENVENIDA.md`. Los textos de la ventana ya vienen traducidos (es, en, fr, pt, it) dentro de la pieza.

## Cómo está conectado
| Qué | Dónde |
|---|---|
| Configuración (`programa` = TuPlanner, `usuario`, `cliente`, `activo`) | `app/bootstrap.php`, bloque «6) Bienvenida de Tukán», después de Avisos |
| Dibujo de la ventana y del botoncito | `app/vistas/_diseno.php`, una sola vez antes de `</body>` (solo con sesión: no sale en Entrar ni en las páginas públicas) |
| Módulo `bienvenida_tukan` (sin precio, en todos los planes) | `src/Modulos.php` (`CATALOGO`, `INCLUIDOS_EN_TODOS`, que `conIncluidos()` y `aLaVenta()` ya respetan) |
| Nombre y descripción del módulo en en/fr/pt/it | `idiomas/claves.txt` y `idiomas/xx.json` (después `php bin/idiomas.php`) |

**Fecha de creación de la cuenta:** `negocios.creado_en` (la del negocio, no la del usuario). No hay migración nueva ni carpeta de datos nueva. El programa no tiene CSP con nonce.

**Negocios que ya existían:** el módulo vale para todo plan y no necesita fila en la base; por eso lo tienen encendido. Como solo sale a negocios de 30 días o menos, los viejos no ven nada.

## Quién la ve
- **Sí:** el dueño y los administradores (`es_admin_total`) de un negocio creado hace 30 días o menos, **también en demo** (justo cuando crean su cuenta) y **también en la app de iPhone** (es un contacto de soporte, no una compra), con el módulo encendido.
- **No:** vendedor, coordinador y consulta; la cuenta del revisor de Google Play (`DemoGoogle::NEGOCIO`); el súper usuario mirando un negocio; un negocio de más de 30 días; un negocio con el módulo apagado.
- Se apaga por negocio desde el Panel Tukán Central o el panel de Tukán (ficha del negocio → Módulos). No aparece en Mi plan, ni en el pedido de demo, ni en el editor de planes.

## Pruebas
- `php src/tukan_bienvenida.php probar` → «BIENVENIDA: FUNCIONA».
- `php tests/run_tests.php logica_141` (el módulo en todos los planes, apagable, sin costo; la pieza decide bien).
- `bash tests/run_web.sh web_141` (por HTTP: dueño y administrador de un negocio nuevo sí; vendedor, negocio de más de 30 días, módulo apagado, revisor de Google Play y pantalla de entrar no).
