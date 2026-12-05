# Avisos de Tukán en TuPlanner

Las novedades, promociones, recordatorios y avisos urgentes que Dimitry escribe en **Panel Tukán Central → Más → Avisos** llegan al **dueño y a los administradores** de cada negocio: una **ventana** al entrar (máximo una por día) y la **campanita 🔔** de la barra de arriba.
Pieza compartida: `src/tukan_avisos.php` (copia **sin cambios** de `tukan-central/compartido/tukan_avisos.php`). Guía común: `tukan-central/compartido/LEEME_AVISOS.md`.

## Cómo está conectado
| Qué | Dónde |
|---|---|
| Configuración (`admin`, `cliente`, `activo`, carpeta) | `app/bootstrap.php`, bloque «5) Avisos de Tukán» |
| Atiende `?tukan_avisos=lista\|evento` | `public/index.php`, ANTES de `tukan_idioma_iniciar()` |
| Campanita | `app/vistas/_diseno.php`, dentro de `.tk-usuario` |
| Módulo `avisos_tukan` (sin precio, en todos los planes) | `src/Modulos.php` (`CATALOGO`, `INCLUIDOS_EN_TODOS`, `conIncluidos()`, `aLaVenta()`) |
| Frases de la pantalla en en/fr/pt/it | `idiomas/claves.txt` y `idiomas/xx.json` (después `php bin/idiomas.php`) |
| Carpeta de datos (copia y lo leído) | `datos/avisos` (la crea `deploy/instalar.sh`; no va a GitHub). Otra ruta: `TUPLANNER_AVISOS` |
| Conector con el Panel | `TUKAN_CENTRAL_ID`, `TUKAN_CENTRAL_SECRET`, `TUKAN_CENTRAL_URL` de `config/.env` (los deja `deploy/conectar_central.sh`) |

## Quién los ve
- **Sí:** dueño y administradores (`es_admin_total`) de un negocio real, con el módulo `avisos_tukan` encendido.
- **No:** vendedor, coordinador y consulta; las demos (estado «prueba», también la cuenta del revisor de Google Play); el súper usuario mirando un negocio; la app de iPhone (Apple 3.1.1); quien no inició sesión; los portales y páginas públicas.
- El módulo se apaga por negocio desde el Panel Tukán Central o el panel de Tukán (ficha del negocio → Módulos). No aparece en Mi plan, ni en el pedido de demo, ni en el editor de planes (todo plan lo trae).
- Si el Panel Tukán Central no contesta, TuPlanner sigue igual: la consulta la hace el JavaScript con tiempos cortos.

## Pruebas
- `php src/tukan_avisos.php probar config/.env` → «AVISOS: FUNCIONAN».
- `php tests/run_tests.php logica_140` (módulo: sin precio, en todos los planes, apagable, no se ofrece a la venta).
- `PGPORT=... bash tests/prueba_web_avisos.sh` (navegador real con un Panel Tukán Central de prueba de `../tukan-central`: ventana, campanita, una por día, quién no la ve, módulo apagado, Panel caído, celular).
