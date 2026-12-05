<?php
declare(strict_types=1);

namespace TuPlanner;

/** Números en letras para contratos: 4.850,50 -> "cuatro mil ochocientos cincuenta dólares con 50/100". */
final class Letras
{
    private const UNIDADES = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez',
        'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve', 'veinte',
        'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'];
    private const DECENAS = ['', '', '', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
    private const CENTENAS = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];

    public static function dolares(float $valor, ?string $idioma = null): string
    {
        $valor = round(abs($valor), 2);
        $entero = (int) floor($valor);
        $centavos = (int) round(($valor - $entero) * 100);
        $idioma ??= function_exists('idioma_salida') ? idioma_salida() : 'es';
        if ($idioma === 'en') {
            return self::numeroEn($entero) . ($entero === 1 ? ' US dollar' : ' US dollars') . ' and ' . sprintf('%02d', $centavos) . '/100';
        }
        if ($idioma !== 'es') {   // francés, portugués e italiano: el valor con cifras (los números en letras solo están en español e inglés)
            return number_format($valor, 2, ',', '.') . ' USD';
        }
        $texto = $entero === 0 ? 'cero' : self::numero($entero);
        $texto = preg_replace('/uno$/', 'un', $texto);
        return $texto . ($entero === 1 ? ' dólar' : ' dólares') . ' con ' . sprintf('%02d', $centavos) . '/100';
    }

    public static function numero(int $n): string
    {
        if ($n < 30) return self::UNIDADES[$n];
        if ($n < 100) {
            $d = intdiv($n, 10); $u = $n % 10;
            return self::DECENAS[$d] . ($u ? ' y ' . self::UNIDADES[$u] : '');
        }
        if ($n === 100) return 'cien';
        if ($n < 1000) {
            $c = intdiv($n, 100); $r = $n % 100;
            return self::CENTENAS[$c] . ($r ? ' ' . self::numero($r) : '');
        }
        if ($n < 1000000) {
            $m = intdiv($n, 1000); $r = $n % 1000;
            $miles = $m === 1 ? 'mil' : preg_replace('/uno$/', 'ún', self::numero($m)) . ' mil';
            return $miles . ($r ? ' ' . self::numero($r) : '');
        }
        $mm = intdiv($n, 1000000); $r = $n % 1000000;
        $millones = $mm === 1 ? 'un millón' : preg_replace('/uno$/', 'ún', self::numero($mm)) . ' millones';
        return $millones . ($r ? ' ' . self::numero($r) : '');
    }

    private const EN_UNIDADES = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen',
        'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
    private const EN_DECENAS = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

    /** 4850 -> "four thousand eight hundred fifty" */
    public static function numeroEn(int $n): string
    {
        if ($n < 20) return self::EN_UNIDADES[$n];
        if ($n < 100) return self::EN_DECENAS[intdiv($n, 10)] . ($n % 10 ? '-' . self::EN_UNIDADES[$n % 10] : '');
        if ($n < 1000) return self::EN_UNIDADES[intdiv($n, 100)] . ' hundred' . ($n % 100 ? ' ' . self::numeroEn($n % 100) : '');
        if ($n < 1000000) return self::numeroEn(intdiv($n, 1000)) . ' thousand' . ($n % 1000 ? ' ' . self::numeroEn($n % 1000) : '');
        return self::numeroEn(intdiv($n, 1000000)) . ' million' . ($n % 1000000 ? ' ' . self::numeroEn($n % 1000000) : '');
    }
}
