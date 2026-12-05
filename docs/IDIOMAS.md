# Idiomas de TuPlanner (español, inglés, francés, portugués e italiano)

TuPlanner usa **Tukán Idiomas** (`src/tukan_idiomas.php`, copia SIN CAMBIOS de `tukan-central/compartido/tukan_idiomas.php`, versión 2)
y `src/idioma.php` (idioma del negocio y del cliente, nombres de días y meses, fechas escritas).

## Cómo funciona
- El programa se escribe **solo en español**. Si la persona elige otro idioma con el botón 🌐 (barra de arriba, pantalla de entrar y páginas
  públicas del cliente), la página se arma en español y al final se traduce con `idiomas/xx.php`.
- El idioma de la pantalla se elige así: `?lang=xx` (y se recuerda en una cookie de 1 año y en `usuarios.idioma`) › cookie › el de la cuenta
  (`usuarios.idioma`) › el del negocio (**Configuración → Negocio → Idioma del negocio**, `negocios.idioma`) › español.
  Entrar y registrarse (sin negocio) usan el idioma del navegador si es uno de los cinco.
- **Idioma del negocio** = el de lo que ve su cliente final cuando no eligió otro: **PDF** (cotización, contrato, anexos, recibos, estado de
  cuenta, hoja del evento, lista de invitados, cronograma, plano, órdenes de compra), **mensajes de WhatsApp** (`WhatsApp::enlace()`),
  el contrato y los anexos nuevos (el texto de la plantilla se traduce línea por línea al prepararlos y así queda guardado), fechas y números en letras.
  Si el cliente abre su enlace (portal, cotización, firma) y elige un idioma con 🌐, su pantalla y el PDF que baje salen en ese idioma.
- Lo que escriben los usuarios (nombres, mensajes, descripciones, notas, textos de contratos que el negocio cambió) **no se traduce**: no está en el diccionario.
- No se traducen: `<script>`, `<style>`, descargas, respuestas JSON ni lo marcado entre `<!--notr-->` y `<!--/notr-->`.
  Siguen en español: los documentos del SRI (TuFactura), la política de privacidad y los términos de Tukán (`TukanLegal`), el panel del
  súper administrador (`admin_*`) y el conector con el Panel Tukán Central.
- Los nombres de los meses y de los días salen en el idioma del documento o de la pantalla (`mes_nombre()`, `dia_nombre()`, `fecha_en_idioma()`).
  El número en letras de los contratos (`Letras::dolares`) está en español e inglés; en francés, portugués e italiano sale con cifras (`1.234,50 USD`).
- Dinero y números: se escriben siempre al estilo de Ecuador (`$1.234,50`).
- Lo que no tiene traducción **se queda en español**: nunca se rompe nada. Los módulos apagados siguen apagados.

## Archivos
| Archivo | Para qué |
|---|---|
| `idiomas/claves.txt` | Todos los textos en español que se traducen (uno por línea; `{n}` = número, `{s}` = texto variable) |
| `idiomas/xx.json` | Traducción de cada clave (se edita aquí) |
| `idiomas/xx.php` | Lo que usa el programa (lo arma `php bin/idiomas.php`; no se edita a mano) |
| `idiomas/frases_js.txt` | Frases que escribe el JavaScript (`TR('…')` y `TRF('… {s}', valor)`; las arma `php bin/idiomas.php`) |
| `db/migraciones/121_idiomas.sql` | `negocios.idioma` y `usuarios.idioma` |

## Agregar textos nuevos (cuando se cambia una pantalla)
1. Recorrer las pantallas en inglés y ver qué quedó sin traducir (corre todas las pruebas de pantallas):
   ```bash
   IDIOMA_PRUEBA=en IDIOMA_FALTANTES=/tmp/faltan.txt PGPASSWORD=prueba bash tests/run_web.sh
   sort -u /tmp/faltan.txt
   ```
2. Agregar a `idiomas/claves.txt` solo los textos del programa (no los nombres de las pruebas), con `{n}` y `{s}`.
3. Agregar la traducción en `idiomas/en.json` (y `fr.json`, `pt.json`, `it.json`).
4. `php bin/idiomas.php` (revisa que estén todas las del inglés y que `{n}`/`{s}` coincidan) y `php tests/prueba_idiomas.php`.
5. Si un texto lo escribe el JavaScript: ponerlo como `TR('texto')` (o `TRF('texto con {s}', valor)`) y correr `php bin/idiomas.php`.
6. Mensajes de WhatsApp y textos de PDF se escriben en español: se traducen solos si el texto (con `{s}` en lo que cambia) está en el diccionario.
