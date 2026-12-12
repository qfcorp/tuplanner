<?php /* 🔗 Achicar enlaces: la pantalla (con su título) la arma la pieza compartida, ya en el idioma de la persona (es, en, fr, pt, it). */ ?>
<section class="bloque tk-tarjeta">
<?php if (en_app_tienda() && !tukan_acortador_configurado()): /* apps de iPhone y Google Play: el aviso de la pieza trae el WhatsApp de Tukán; aquí sin él */ ?>
    <h2>🔗 Achicar enlaces</h2>
    <p>Esta herramienta todavía no está lista. Intente más tarde.</p>
<?php else: ?>
    <?= tukan_acortador_pagina_html() ?>
<?php endif; ?>
</section>
