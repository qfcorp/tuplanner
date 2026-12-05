-- 121 · Idiomas (4 dic 2026): español, inglés, francés, portugués e italiano (pieza compartida src/tukan_idiomas.php).
--   usuarios.idioma  = idioma de la pantalla de cada usuario (botón 🌐 o «Mi cuenta»)
--   negocios.idioma  = idioma del negocio (lo que ve un cliente que no tiene idioma propio: portal, PDF, correos, WhatsApp)
--   clientes.idioma  = idioma del cliente final (sus PDF, correos, WhatsApp y su portal salen en este idioma)
--   Vacío = español. Se puede correr muchas veces; no toca las filas que ya existen.
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS idioma VARCHAR(5);
ALTER TABLE negocios ADD COLUMN IF NOT EXISTS idioma VARCHAR(5);
ALTER TABLE clientes ADD COLUMN IF NOT EXISTS idioma VARCHAR(5);
