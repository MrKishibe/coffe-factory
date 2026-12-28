<?php
$idiomaFooter = $idiomaActual ?? ((($_SESSION['idioma_admin'] ?? 'es') === 'zh') ? 'zh' : 'es');
$etiquetaCreditos = $idiomaFooter === 'zh' ? '技术支持' : 'Desarrollado por';
?>
<div class="site-credits">
  <p class="site-credits-copy">
    <span class="site-credits-label"><?= esc($etiquetaCreditos) ?></span>
    <strong class="site-credits-brand">Kishibe service</strong>
  </p>
  <?php if (!empty($mostrarProgramadores)): ?>
    <p class="site-credits-devs">
      <span class="site-credits-devs-label"><?= $idiomaFooter === 'zh' ? '程序员：' : 'Programadores:' ?></span>
      <span class="site-credits-devs-names">Santiago Hidalgo, Jose Aparicio, Moises Medina</span>
    </p>
  <?php endif; ?>
  <div class="site-credits-links">
    <a class="site-credit-link site-credit-link-wa" href="https://wa.me/584264519849" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp +584264519849">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M20.52 3.48A11.94 11.94 0 0 0 12.02 0C5.4 0 .02 5.37.02 11.98c0 2.11.55 4.17 1.6 5.99L0 24l6.2-1.63a11.96 11.96 0 0 0 5.8 1.48h.01c6.61 0 11.99-5.38 11.99-11.99 0-3.2-1.25-6.21-3.48-8.38ZM12.01 21.83h-.01a9.95 9.95 0 0 1-5.07-1.39l-.36-.22-3.68.97.98-3.59-.24-.37a9.92 9.92 0 0 1-1.52-5.26c0-5.5 4.48-9.97 9.99-9.97 2.66 0 5.17 1.04 7.05 2.93a9.9 9.9 0 0 1 2.92 7.05c0 5.5-4.48 9.98-9.98 9.98Zm5.48-7.47c-.3-.15-1.77-.87-2.05-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
      <span>+584264519849</span>
    </a>
    <a class="site-credit-link site-credit-link-ig" href="https://www.instagram.com/kishibe_service/" target="_blank" rel="noopener noreferrer" aria-label="Instagram @kishibe_service">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5Zm4.25 4a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5Zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5Zm5.2-3.95a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4Z"/></svg>
      <span>@kishibe_service</span>
    </a>
  </div>
</div>
