<?php
declare(strict_types=1);

namespace TuPlanner;

use PDO;

/**
 * Idiomas de TuPlanner (español, inglés, francés, portugués e italiano) — parte que usa la base de datos.
 * La pieza compartida (src/tukan_idiomas.php, sin cambios) y src/idioma_extra.php (fechas, mensajes) se cargan con asegurar(),
 * así también funcionan fuera de la web (tareas automáticas, pruebas).
 *
 * Quién manda: ?lang= › cookie › usuarios.idioma › negocios.idioma › español (pantallas).
 * Lo que ve el cliente final (PDF, correos, WhatsApp, portal): clientes.idioma › negocios.idioma › español.
 */
final class Idioma
{
    /** Carga la pieza compartida y deja listos los diccionarios (idiomas/xx.php). Se puede llamar muchas veces. */
    public static function asegurar(): void
    {
        require_once dirname(__DIR__) . '/src/tukan_idiomas.php';
        require_once dirname(__DIR__) . '/src/idioma_extra.php';
        if (!tukan_idioma_config()['dir']) tukan_idioma_config(['dir' => dirname(__DIR__) . '/idiomas']);
    }

    /** ¿Es un idioma que conocemos? */
    public static function valido(?string $l): bool
    {
        self::asegurar();
        return $l !== null && $l !== '' && isset(tukan_idiomas()[$l]);
    }

    /** clientes.idioma › negocios.idioma › español. Sin la columna todavía (antes de la migración 120): español. */
    public static function delCliente(PDO $db, ?int $clienteId, ?int $negocioId = null): string
    {
        try {
            if ($clienteId) {
                $st = $db->prepare('SELECT c.idioma, n.idioma AS idioma_negocio FROM clientes c JOIN negocios n ON n.id = c.negocio_id WHERE c.id = ?');
                $st->execute([$clienteId]);
                if ($f = $st->fetch()) {
                    foreach ([$f['idioma'], $f['idioma_negocio']] as $l) if (self::valido($l)) return (string) $l;
                    return 'es';
                }
            }
            if ($negocioId) return self::delNegocio($db, $negocioId);
        } catch (\Throwable) { /* sin columna: español */ }
        return 'es';
    }

    public static function delNegocio(PDO $db, int $negocioId): string
    {
        try {
            $st = $db->prepare('SELECT idioma FROM negocios WHERE id = ?');
            $st->execute([$negocioId]);
            $l = (string) $st->fetchColumn();
            return self::valido($l) ? $l : 'es';
        } catch (\Throwable) {
            return 'es';
        }
    }

    public static function delEvento(PDO $db, int $eventoId): string
    {
        try {
            $st = $db->prepare('SELECT cliente_id, negocio_id FROM eventos WHERE id = ?');
            $st->execute([$eventoId]);
            if ($f = $st->fetch()) return self::delCliente($db, (int) $f['cliente_id'], (int) $f['negocio_id']);
        } catch (\Throwable) { /* español */ }
        return 'es';
    }

    /** Guarda el idioma de un cliente ('' = el del negocio). Un idioma que no existe se ignora. */
    public static function guardarCliente(PDO $db, int $negocioId, int $clienteId, ?string $idioma): void
    {
        $idioma = trim((string) $idioma);
        if ($idioma !== '' && !self::valido($idioma)) return;
        $db->prepare('UPDATE clientes SET idioma = ? WHERE id = ? AND negocio_id = ?')->execute([$idioma ?: null, $clienteId, $negocioId]);
    }

    /** Guarda el idioma del negocio (el de sus clientes que no tienen uno propio). */
    public static function guardarNegocio(PDO $db, int $negocioId, ?string $idioma): void
    {
        $idioma = trim((string) $idioma);
        if (!self::valido($idioma)) $idioma = 'es';
        $db->prepare('UPDATE negocios SET idioma = ? WHERE id = ?')->execute([$idioma === 'es' ? null : $idioma, $negocioId]);
    }

    /** Un mensaje (WhatsApp, correo) en el idioma de quien lo recibe. */
    public static function mensaje(string $texto, string $idioma): string
    {
        if ($idioma === 'es' || $texto === '') return $texto;
        self::asegurar();
        return i18n_mensaje($texto, $idioma);
    }
}
