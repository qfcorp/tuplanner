<?php
/**
 * Mi plan en la app de iPhone (regla 3.1.1 de Apple y del dueño, 29 nov 2026; igual que TuGym y TuCondominio): SOLO información neutra.
 * Qué cuenta tiene, hasta cuándo está activa y qué módulos tiene encendidos (solo los nombres). Sin precios, sin planes para elegir,
 * sin módulos para agregar o pedir, sin cotizar, pagar, renovar ni cancelar, sin «demo» y sin decir dónde se paga.
 * La llama app/vistas/planes.php cuando en_app_ios(). Variables: las mismas de planes.php ($estadoMod, $catalogo, $estadoCuenta).
 */
$esDemo = in_array($u['estado'] ?? '', ['prueba', 'prueba_vencida'], true);
$vence = $esDemo ? ($u['prueba_hasta'] ?? null) : ($u['activo_hasta'] ?? null);
$nombrePlan = (string) preg_replace('/^Plan\s+/iu', '', (string) ($u['plan_nombre'] ?? $u['plan_codigo']));
$terminada = in_array($estadoCuenta, ['prueba_vencida', 'vencido', 'suspendido', 'cancelado'], true);
$activos = array_values(array_filter($catalogo, fn($m) => in_array($m['id'], $estadoMod['activos'] ?? [], true) && $m['id'] !== 'facturacion'));
?>
<div class="cabecera tk-titulo-pagina" id="mi-plan-ios">
    <div>
        <h1>Mi plan</h1>
        <p><?= $esDemo ? 'Tu cuenta' : 'Tu plan: <strong>' . e($nombrePlan) . '</strong>' ?><?php if ($terminada): ?> no está activa. Tus datos están guardados<?php elseif ($vence): ?><?= $esDemo ? ' está activa hasta el ' : ' · activo hasta el ' ?><?= (new DateTimeImmutable($vence))->format('d/m/Y') ?><?php else: ?><?= $esDemo ? ' está activa' : ' · activo' ?><?php endif; ?>.</p>
    </div>
</div>

<section class="bloque tk-tarjeta">
    <h2>Tus módulos encendidos</h2>
    <?php if (!$activos): ?>
        <p class="vacio tk-vacio">Tu cuenta trae lo de siempre (abajo).</p>
    <?php else: ?>
    <ul class="modulos">
        <?php foreach ($activos as $m): ?>
        <li class="modulo modulo-activo" id="modulo-<?= e($m['id']) ?>" data-modulo="<?= e($m['id']) ?>"><span aria-hidden="true"><?= e($m['icono']) ?></span> <strong><?= e($m['nombre']) ?></strong></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</section>

<section class="bloque tk-tarjeta">
    <h2>Lo que siempre tienes</h2>
    <ul style="margin:0;padding-left:20px">
        <?php foreach (\TuPlanner\Modulos::BASE as $b): ?><li><?= e(is_array($b) ? (string) reset($b) : (string) $b) ?></li><?php endforeach; ?>
    </ul>
</section>
