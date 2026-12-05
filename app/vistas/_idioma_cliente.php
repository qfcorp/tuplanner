<?php /** Idioma del cliente final (sus PDF, mensajes y portal). @var string $icSel idioma elegido ('' = el del negocio) @var string $icPrefijo */
$icPrefijo ??= ''; $icSel ??= ''; ?>
<div class="campo tk-campo">
    <label for="<?= e($icPrefijo) ?>idioma">Idioma del cliente <small>(para sus PDF y mensajes)</small></label>
    <select id="<?= e($icPrefijo) ?>idioma" name="<?= e($icPrefijo) ?>idioma">
        <option value="">— El del negocio —</option>
        <!--notr--><?php foreach (tukan_idiomas() as $k => [$n, $b]): ?><option value="<?= e($k) ?>" <?= $icSel === $k ? 'selected' : '' ?>><?= $b ?> <?= e($n) ?></option><?php endforeach; ?><!--/notr-->
    </select>
</div>
