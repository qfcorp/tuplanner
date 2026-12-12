<?php
/** Página de un módulo que el negocio no tiene encendido (Anexo B). @var string $modulo */
$cat = modulos()->catalogo();
$m = $cat[$modulo] ?? ['nombre' => $modulo, 'icono' => '🔒', 'descripcion' => ''];
$pedido = false;
foreach (modulos()->solicitudesDe((int) $u['negocio_id']) as $s) {
    if ($s['estado'] === 'pendiente' && in_array($modulo, \TuPlanner\Modulos::parse($s['encender']), true)) $pedido = true;
}
// Pantallas de un evento (día del evento, invitados, plano, formulario…): se deja la cabecera y las pestañas del evento
$tab = (string) ($_GET['r'] ?? '');
$ev = in_array($tab, ['evento_dia', 'invitados', 'plano', 'evento_formulario', 'contrato', 'evento_plan', 'evento_ideas'], true) && !empty($_GET['id'])
    ? (new \TuPlanner\Eventos(db()))->obtener((int) $u['negocio_id'], (int) $_GET['id']) : null;
if ($ev) require RAIZ . '/app/vistas/_evento_tabs.php';
?>
<div class="cabecera tk-titulo-pagina"><h1><span aria-hidden="true"><?= e($m['icono']) ?></span> <?= e($m['nombre']) ?></h1></div>
<section class="bloque tk-tarjeta mod-apagado" style="max-width:640px">
    <?php if (in_array($modulo, \TuPlanner\Modulos::INCLUIDOS_EN_TODOS, true)): /* 🔗 Achicar enlaces y los demás que todo plan trae: no se cotizan, Tukán los apagó */ ?>
    <p class="mod-apagado-etq">🔒 Este módulo está apagado para tu negocio</p>
    <p><?= e($m['descripcion']) ?></p>
    <p class="suave ayuda-chica">No cuesta. Si lo quieres de nuevo, pídele a Tukán que lo encienda.</p>
    <?php else: ?>
    <p class="mod-apagado-etq">🔒 <?= en_app_ios() ? 'Este módulo no está activo en esta cuenta' /* iPhone (Apple 3.1.1): sin «plan» */ : 'Este módulo no está en tu plan' ?></p>
    <p><?= e($m['descripcion']) ?></p>
    <?php if (en_app_tienda()): /* app de Google Play o de iPhone: sin cotizaciones ni precios del software */ ?>
    <p class="suave ayuda-chica">Si ya lo usaste antes, tus datos siguen guardados: al encenderlo, todo vuelve como estaba.</p>
    <?php if (es_admin_total($u)): ?><div class="acciones tk-acciones"><a data-ico="ojo" class="boton tk-boton boton-claro secundario" href="<?= e(url('planes')) ?>#mod-<?= e($modulo) ?>">Ver Mi plan</a></div><?php endif; ?>
    <?php else: ?>
    <?php /* Regla del dueño: el precio de un módulo que el cliente no tiene no se muestra; se pide cotización */ ?>
    <p class="mod-apagado-precio">Pide la cotización y Tukán te escribe con el valor para agregarlo a tu plan.</p>
    <p class="suave ayuda-chica">Si ya lo usaste antes, tus datos siguen guardados: al encenderlo, todo vuelve como estaba.</p>
    <?php if ($pedido): ?>
        <p class="aviso aviso-ok" role="status">Ya pediste este módulo. Tukán te escribe para activarlo.</p>
    <?php endif; ?>
    <?php if (es_admin_total($u)): ?>
        <div class="acciones tk-acciones">
            <?php if (!$pedido): ?>
                <form method="post" action="<?= e(url('planes')) ?>"><?= campo_csrf() ?><input type="hidden" name="accion" value="pedir"><input type="hidden" name="modulo" value="<?= e($modulo) ?>">
                    <button data-ico="enviar" class="boton tk-boton" type="submit">Pedir cotización</button></form>
            <?php endif; ?>
            <a data-ico="ojo" class="boton tk-boton boton-claro secundario" href="<?= e(url('planes')) ?>#mod-<?= e($modulo) ?>">Ver Mi plan</a>
        </div>
    <?php else: ?>
        <p>Pídele al dueño del negocio que lo agregue en <strong>Mi plan</strong>.</p>
    <?php endif; ?>
    <?php endif; ?>
    <?php endif; ?>
</section>
