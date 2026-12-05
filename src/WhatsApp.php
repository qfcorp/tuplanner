<?php
declare(strict_types=1);

namespace TuPlanner;

/**
 * WhatsApp con un clic (plan Básica): arma un enlace wa.me con el mensaje
 * listo; el dueño solo toca "Enviar" en su celular.
 */
require_once __DIR__ . '/idioma.php';

final class WhatsApp
{
    /** Convierte 0991234567 / +593 99 123 4567 / 593991234567 en 593991234567. */
    public static function normalizarTelefono(?string $tel): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $tel);
        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '593') && strlen($d) === 12) {
            return $d;
        }
        if (str_starts_with($d, '0') && strlen($d) === 10) {
            return '593' . substr($d, 1);
        }
        if (strlen($d) === 9 && $d[0] === '9') {   // 991234567
            return '593' . $d;
        }
        return strlen($d) >= 10 ? $d : null;       // número de otro país
    }

    /**
     * Enlace wa.me con el mensaje listo. El mensaje sale en el idioma del NEGOCIO (Configuración → Idioma): el de su cliente final.
     * Los textos se escriben en español y aquí se traducen línea por línea (src/idioma.php). $idioma: para tareas programadas.
     */
    public static function enlace(?string $telefono, string $mensaje, ?string $idioma = null): ?string
    {
        $n = self::normalizarTelefono($telefono);
        if ($n === null) return null;
        $idioma ??= function_exists('idioma_negocio') ? idioma_negocio() : 'es';
        if ($idioma !== 'es' && function_exists('tukan_tr_texto')) $mensaje = tukan_tr_texto($mensaje, $idioma);
        return 'https://wa.me/' . $n . '?text=' . rawurlencode($mensaje);
    }

    public static function recordatorio(string $cliente, string $salon, \DateTimeInterface $inicio, string $profesional): string
    {
        $dia = dia_nombre((int) $inicio->format('w'), false, idioma_negocio()) . ' ' . $inicio->format('j/n');
        $nombre = trim(explode(' ', trim($cliente))[0]);
        return "Hola $nombre, te recordamos tu cita en $salon el $dia a las " . $inicio->format('H:i')
             . " con $profesional. Responde SÍ para confirmar. ¡Te esperamos!";
    }
}
