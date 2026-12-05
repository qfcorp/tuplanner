-- =====================================================================
-- 121 — Idiomas (5 dic 2026): español, inglés, francés, portugués e italiano (Tukán Idiomas v2).
--   - negocios.idioma: el idioma del negocio = el de lo que ve su cliente final (PDF, WhatsApp, avisos y portal por defecto).
--   - usuarios.idioma: el idioma que cada persona eligió con el botón 🌐 (NULL = el del negocio).
-- Se puede correr muchas veces. NO cambia ninguna fila existente (todo sigue en español).
-- =====================================================================
SET client_min_messages = warning;

ALTER TABLE negocios ADD COLUMN IF NOT EXISTS idioma VARCHAR(2) NOT NULL DEFAULT 'es';
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS idioma VARCHAR(2);
