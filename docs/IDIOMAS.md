# Idiomas de TuPlanner (español, inglés, francés, portugués e italiano)

TuPlanner usa **Tukán Idiomas** (`src/tukan_idiomas.php`, copia sin cambios de `tukan-central/compartido/tukan_idiomas.php`, versión 2).

## Cómo funciona
- El programa se escribe **solo en español**. La página se arma en español y al final se traduce con `idiomas/xx.php`.
- **Lo que ve el cliente final va en SU idioma** (el del cliente): sitio público del negocio, cotización, portal del evento, formulario,
  extras, invitados, firma de contrato, invitaciones, encuesta, mensajes de WhatsApp, y los PDF (cotización, recibo, estado de cuenta,
  lista de invitados, plano). Orden: `clientes.idioma` › `negocios.idioma` › español.
- Para la pantalla del equipo del negocio: `?lang=xx` › cookie › `usuarios.idioma` (Mi cuenta → Idioma) › `negocios.idioma` (Configuración) › español.
- Dónde se cambia: **cliente** (ficha del cliente → Idioma), **negocio** (Configuración → Idioma del negocio), **usuario** (Mi cuenta → Idioma).
- **El texto legal del contrato queda en español** (va entre `<!--notr-->…<!--/notr-->`), igual que la factura electrónica del SRI.
- Lo que escribe el negocio (nombres de salones, paquetes, productos, textos de contrato) **no se traduce**.
- Las fechas se escriben en el formato de cada idioma (`src/idioma_extra.php`, `i18n_fechas`).
- Los módulos activos/inactivos funcionan igual: el idioma no cambia qué módulos ve cada local.
- Los textos del JavaScript usan `TR('…')` (`public/assets/*.js`); el diseño los pasa a la página con `tukan_idioma_js()`.
- Para activarlo en un servidor ya instalado hay que correr la migración `121_idiomas.sql` (la aplica `deploy/instalar.sh`).

## Archivos
| Archivo | Para qué |
|---|---|
| `idiomas/claves.txt` | Textos del sitio y los PDF en español (uno por línea; `{n}` = número, `{s}` = texto variable) |
| `idiomas/js.txt` | Frases `TR('…')` del JavaScript (lo arma `bin/idiomas.php`) |
| `idiomas/xx.json` | Traducción de cada clave (se edita aquí) |
| `idiomas/xx.php` | Lo que usa el programa (lo arma `php bin/idiomas.php`; no se edita a mano) |
| `src/idioma_extra.php`, `src/Idioma.php` | Fechas, PDF, mensajes de WhatsApp, errores JSON; idioma del cliente/local/evento |
| `tests/prueba_idiomas.php` | Prueba: diccionarios completos, `{n}`/`{s}`, fechas, texto legal sin traducir |
| `tests/idiomas_recorrido.sh` | Recorre todas las pantallas y los 13 PDF en otro idioma y anota lo que falta |

## Estado
- Traducido a los 4 idiomas: sitio público, cotización y portal del cliente, formulario, invitados, plano, firma, encuesta, portales de
  personal y proveedor, PDF del cliente, JavaScript (118 frases).
- Lo propio de TuPlanner (planificación, tablero de ideas, país/ciudad, avisos a proveedores): **solo lo que ve el cliente en su portal está traducido**; las pantallas internas no.
- **Pendiente:** las pantallas internas del equipo del negocio (administración) todavía están en español en los 4 idiomas
  (unos 1.500 textos; ver «Agregar textos nuevos» para sacarlos con el recorrido), la política de privacidad (texto legal) y los mensajes de Telegram.

## Agregar textos nuevos (cuando se cambia una pantalla)
1. Ver qué quedó sin traducir: `IDIOMA=en FALTANTES=/tmp/faltan.txt bash tests/idiomas_recorrido.sh`
   (cliente en su idioma: `IDIOMA= CLIENTE_IDIOMA=fr bash tests/idiomas_recorrido.sh`).
2. Agregar a `idiomas/claves.txt` solo los textos del programa (no los datos de prueba), con `{n}` y `{s}`.
3. Agregar la traducción en `idiomas/en.json`, `fr.json`, `pt.json` e `it.json`.
4. `php bin/idiomas.php` (revisa que estén todas y que `{n}`/`{s}` coincidan) y `php tests/prueba_idiomas.php`.
