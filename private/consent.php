<?php

declare(strict_types=1);

/*
 * Google AdSense loader with prior blocking. Included right before </body>
 * by index.php, profile.php and the legal pages. Identical on every site;
 * the behaviour depends on private/site.php:
 *
 * - adsenseClient null                 -> renders nothing;
 * - adsenseClient set, consentBanner off -> plain AdSense script (consent is
 *   collected by Google's own certified CMP, set up in the AdSense dashboard);
 * - adsenseClient set, consentBanner on  -> cookie banner; AdSense is injected
 *   only after "Accept" (cookie_consent=granted, kept for 12 months).
 */

$consentClient = loadSite()['adsenseClient'];

if ($consentClient === null) {
    return;
}

$consentScriptSrc = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . rawurlencode($consentClient);

if (!consentBannerEnabled()) {
    echo '<script async src="' . e($consentScriptSrc) . '" crossorigin="anonymous"></script>' . "\n";

    return;
}

$consentButtonClass = 'rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#25aeea] focus-visible:ring-offset-2';

?>
<div
  id="cookie-banner"
  class="hidden fixed inset-x-0 bottom-0 z-50 px-4 pb-4 sm:px-6 sm:pb-6"
  role="dialog"
  aria-live="polite"
  aria-label="<?= e(t('consent.label')) ?>"
>
  <div class="mx-auto max-w-xl rounded-3xl border border-slate-200 bg-white p-5 font-sans text-sm leading-6 text-slate-600 shadow-2xl">
    <p>
      <?= e(t('consent.text')) ?>
      <a href="./cookie-policy.php" class="font-semibold text-slate-900 underline underline-offset-4"><?= e(t('consent.policy')) ?></a>.
    </p>

    <div class="mt-4 grid grid-cols-2 gap-3">
      <button type="button" id="cookie-reject" class="<?= e($consentButtonClass) ?>"><?= e(t('consent.reject')) ?></button>
      <button type="button" id="cookie-accept" class="<?= e($consentButtonClass) ?>"><?= e(t('consent.accept')) ?></button>
    </div>
  </div>
</div>

<script>
  (function () {
    var banner = document.getElementById('cookie-banner');
    var acceptButton = document.getElementById('cookie-accept');
    var rejectButton = document.getElementById('cookie-reject');
    var preferencesLink = document.getElementById('cookie-preferences');
    var adsenseSrc = <?= jsValue($consentScriptSrc) ?>;
    var cookiePath = <?= jsValue(cookiePath()) ?>;
    var adsenseLoaded = false;

    if (!banner || !acceptButton || !rejectButton) {
      return;
    }

    function readConsent() {
      var match = document.cookie.match(/(?:^|;\s*)cookie_consent=(granted|denied)(?:;|$)/);

      return match ? match[1] : null;
    }

    function saveConsent(value) {
      document.cookie = 'cookie_consent=' + value
        + '; Max-Age=31536000; Path=' + cookiePath + '; SameSite=Lax'
        + (window.location.protocol === 'https:' ? '; Secure' : '');
    }

    function loadAdsense() {
      if (adsenseLoaded) {
        return;
      }

      adsenseLoaded = true;

      var script = document.createElement('script');
      script.async = true;
      script.src = adsenseSrc;
      script.crossOrigin = 'anonymous';
      document.head.appendChild(script);
    }

    // First-party cookies that AdSense sets on this domain: removed when consent is withdrawn.
    function clearAdsenseCookies() {
      var parts = window.location.hostname.split('.');
      var domains = [''];

      for (var i = 0; i < parts.length - 1; i++) {
        domains.push('; Domain=.' + parts.slice(i).join('.'));
      }

      ['__gads', '__gpi', '__eoi'].forEach(function (name) {
        domains.forEach(function (domain) {
          document.cookie = name + '=; Max-Age=0; Path=/' + domain;
        });
      });
    }

    function showBanner(moveFocus) {
      banner.classList.remove('hidden');

      if (moveFocus) {
        rejectButton.focus();
      }
    }

    function choose(value) {
      saveConsent(value);
      banner.classList.add('hidden');

      if (value === 'granted') {
        loadAdsense();
        return;
      }

      // Consent withdrawn after AdSense was loaded: reload the page without it.
      if (adsenseLoaded) {
        clearAdsenseCookies();
        window.location.reload();
      }
    }

    acceptButton.addEventListener('click', function () {
      choose('granted');
    });

    rejectButton.addEventListener('click', function () {
      choose('denied');
    });

    if (preferencesLink) {
      preferencesLink.addEventListener('click', function (event) {
        event.preventDefault();
        showBanner(true);
      });
    }

    var consent = readConsent();

    if (consent === 'granted') {
      loadAdsense();
    } else if (consent === null) {
      showBanner(false);
    }
  })();
</script>
