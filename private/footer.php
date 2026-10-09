<?php

declare(strict_types=1);

/*
 * Site footer with the legal links. Included after </main> by index.php,
 * profile.php and the legal pages. Identical on every site.
 */

$footerName = loadSite()['name'];
$footerPage = basename(str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '')));
$footerLinkClass = 'whitespace-nowrap underline-offset-4 hover:text-slate-700 hover:underline';

?>
<footer class="mx-auto mt-10 max-w-xl px-4 pb-12 text-center font-sans text-xs leading-6 text-slate-500 sm:px-6 sm:text-sm" aria-label="<?= e(t('footer.label')) ?>">
  <p><?= e(t('footer.copyright', ['year' => date('Y'), 'name' => $footerName])) ?></p>
  <p class="mt-1 flex flex-wrap items-center justify-center gap-x-2 gap-y-1">
    <a href="./privacy-policy.php" class="<?= e($footerLinkClass) ?>"<?= $footerPage === 'privacy-policy.php' ? ' aria-current="page"' : '' ?>><?= e(t('footer.privacy')) ?></a>
    <span aria-hidden="true">·</span>
    <a href="./cookie-policy.php" class="<?= e($footerLinkClass) ?>"<?= $footerPage === 'cookie-policy.php' ? ' aria-current="page"' : '' ?>><?= e(t('footer.cookies')) ?></a>
    <?php if (consentBannerEnabled()): ?>
      <span class="hidden sm:inline" aria-hidden="true">·</span>
      <a href="#" id="cookie-preferences" class="basis-full sm:basis-auto <?= e($footerLinkClass) ?>"><?= e(t('footer.preferences')) ?></a>
    <?php endif; ?>
  </p>
</footer>
