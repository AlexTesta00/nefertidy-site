<?php

declare(strict_types=1);

require_once __DIR__ . '/../private/bootstrap.php';

header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Robots-Tag: noindex, nofollow', true);
header("Content-Security-Policy: frame-ancestors 'none';");
header('Cache-Control: no-store');
header('Vary: User-Agent');

/*
 * Interstitial for visitors inside an in-app browser (Instagram, Facebook,
 * Messenger, Threads, TikTok). Two modes:
 *
 * - Page mode, ?page=index|profile: used by inAppGuard() on index.php and
 *   profile.php. The page to open externally is one of the site's own pages.
 * - Link mode, ?target=N: N is the index of a link in settings.json (the old
 *   ?target=exclusive means 0). Only links with "isExclusive": true show the
 *   interstitial, and only inside an in-app browser.
 *
 * Where the platform allows it, a script in <head> hands the URL to the
 * external browser before anything is drawn: the content only appears if the
 * app blocks the attempt. Redirects never use a URL taken from the query string.
 */

$site = loadSite();
$userAgent = currentUserAgent();
$app = detectInAppBrowser($userAgent);
$os = detectMobileOs($userAgent);
$page = null;

if (isset($_GET['page'])) {
    $page = normalizePageId(is_string($_GET['page']) ? $_GET['page'] : '');
    $openUrl = pageUrl($page);

    if ($app === null) {
        redirectTo($openUrl);
    }
} else {
    $target = $_GET['target'] ?? '';

    // Backward compatibility with the old URL open-browser.php?target=exclusive.
    if ($target === 'exclusive') {
        $target = '0';
    }

    if (!is_string($target) || !ctype_digit($target)) {
        redirectTo(pageUrl('profile'));
    }

    $links = loadLinks(__DIR__ . '/../private/settings.json');
    $selectedLink = $links[(int) $target] ?? null;

    if (!is_array($selectedLink) || !isAllowedUrl($selectedLink['link'])) {
        redirectTo(pageUrl('profile'));
    }

    $openUrl = $selectedLink['link'];

    if (!$selectedLink['isExclusive'] || $app === null) {
        redirectTo($openUrl);
    }
}

/*
 * Automatic escape to the external browser, where the platform allows it.
 */
$scheme = str_starts_with(strtolower($openUrl), 'https:') ? 'https' : 'http';
$hostPath = (string) preg_replace('#^[a-z][a-z0-9+.\-]*://#i', '', $openUrl);
$escapeUrl = null;
$chromeUrl = null;
$useWindowOpen = false;

if ($os === 'android') {
    // Intent without a package: Android opens the URL in the default browser.
    $escapeUrl = 'intent://' . explode('#', $hostPath, 2)[0]
        . '#Intent;scheme=' . $scheme . ';action=android.intent.action.VIEW;end';
} elseif ($os === 'ios') {
    if ($app === 'instagram') {
        $escapeUrl = 'instagram://extbrowser/?url=' . rawurlencode($openUrl);
    } elseif ($app === 'threads') {
        $escapeUrl = 'barcelona://extbrowser/?url=' . rawurlencode($openUrl);
    } elseif ($app === 'facebook' || $app === 'messenger') {
        // Facebook and Messenger only pass these URLs to iOS through window.open() on a tap.
        $escapeUrl = 'x-safari-' . $scheme . '://' . $hostPath;
        $chromeUrl = ($scheme === 'https' ? 'googlechromes://' : 'googlechrome://') . $hostPath;
        $useWindowOpen = true;
    }
    // TikTok on iOS has no automatic escape: manual steps and "Copy link" only.
}

/*
 * Texts.
 */
$subtitleKey = match ($os) {
    'ios' => 'inapp.subtitle.ios',
    'android' => 'inapp.subtitle.android',
    default => 'inapp.subtitle.other',
};

$steps = $app === 'tiktok'
    ? [t('inapp.step.menu_tiktok'), t('inapp.step.open_browser')]
    : [
        t('inapp.step.menu', ['dots' => $os === 'android' ? '⋮' : '⋯']),
        match ($os) {
            'ios' => t('inapp.step.open_ios'),
            'android' => t('inapp.step.open_android'),
            default => t('inapp.step.open_browser'),
        },
    ];

$secondaryButtonClass = 'flex w-full items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-4 text-base font-semibold text-slate-900 transition-colors hover:bg-slate-50';

?>
<!doctype html>
<html lang="<?= e($site['lang']) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    html.escaping body {
      visibility: hidden;
    }
  </style>
  <script>
    // Runs before anything is drawn: hands the URL to the external browser and
    // keeps the page blank meanwhile. The page is revealed only if the app
    // blocks the attempt (after 1.2 s, or when the visitor comes back to it).
    (function () {
      var escapeUrl = <?= jsValue($escapeUrl) ?>;
      var useWindowOpen = <?= jsValue($useWindowOpen) ?>;
      var root = document.documentElement;
      var revealed = false;

      // No escape for this app, or second load after an attempt (see reveal()):
      // the page is shown at once.
      if (!escapeUrl || /[?&]shown=1(?:&|$)/.test(window.location.search)) {
        return;
      }

      // One attempt per browser tab: after a reload the page is shown at once.
      try {
        var attemptKey = 'inapp-escape:' + escapeUrl;

        if (window.sessionStorage.getItem(attemptKey) === '1') {
          return;
        }

        window.sessionStorage.setItem(attemptKey, '1');
      } catch (error) {
        // No sessionStorage: a single attempt for this page load.
      }

      function reveal() {
        if (revealed) {
          return;
        }

        revealed = true;

        // Chromium-based browsers stop parsing the page as soon as the attempt
        // starts, even when the app ignores it: load the page once more,
        // flagged so that no new attempt is made.
        if (document.readyState !== 'loading' && !document.getElementById('open-url')) {
          var pageUrl = window.location.href.split('#')[0];

          window.location.replace(pageUrl + (pageUrl.indexOf('?') === -1 ? '?' : '&') + 'shown=1');
          return;
        }

        root.classList.remove('escaping');
      }

      root.classList.add('escaping');
      window.setTimeout(reveal, 1200);
      window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
          reveal();
        }
      });
      document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
          reveal();
        }
      });

      if (useWindowOpen) {
        try {
          // Usually blocked without a tap; then location.replace() is tried.
          if (window.open(escapeUrl, '_blank') !== null) {
            return;
          }
        } catch (error) {
          // Blocked: fall through.
        }
      }

      window.location.replace(escapeUrl);
    })();
  </script>
  <meta name="robots" content="noindex, nofollow">
  <meta name="format-detection" content="telephone=no">
  <title><?= e(t('inapp.title')) ?></title>
  <link href="./assets/icons/lock.png" rel="shortcut icon" type="image/x-icon">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          },
        },
      },
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Poppins:regular,700" rel="stylesheet">
  <style>
    body {
      background: #ffffff;
    }
  </style>
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased">
  <main class="mx-auto flex min-h-screen w-full max-w-md flex-col items-center justify-center px-6 py-10 text-center">
    <div class="mb-4 self-end text-[#25aeea]" aria-hidden="true">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7 17L17 7" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
        <path d="M9 7H17V15" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>

    <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-amber-100" aria-hidden="true">
      <div class="h-9 w-11 rounded-lg bg-orange-400 shadow-sm">
        <div class="mx-auto mt-2 h-1.5 w-7 rounded-full bg-white/90"></div>
      </div>
    </div>

    <h1 class="text-4xl font-extrabold tracking-tight text-slate-950 sm:text-5xl">
      <?= e(t('inapp.title')) ?>
    </h1>

    <p class="mt-4 text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
      <?= richText(t($subtitleKey, ['app' => inAppBrowserName($app)])) ?>
    </p>

    <div class="mt-8 w-full space-y-3">
      <?php if ($escapeUrl !== null): ?>
        <a
          id="open-external"
          href="<?= e($escapeUrl) ?>"
          <?php if ($useWindowOpen): ?>data-window-open="true"<?php endif; ?>
          class="flex w-full items-center justify-center gap-2 rounded-full bg-slate-900 px-6 py-4 text-base font-semibold text-white transition-colors hover:bg-slate-700"
        >
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 4h6v6"/>
            <path d="M20 4l-9 9"/>
            <path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>
          </svg>
          <?= e($os === 'ios' ? t('inapp.open_safari') : t('inapp.open_browser')) ?>
        </a>
      <?php endif; ?>

      <?php if ($chromeUrl !== null): ?>
        <a
          href="<?= e($chromeUrl) ?>"
          data-window-open="true"
          class="<?= e($secondaryButtonClass) ?>"
        >
          <?= e(t('inapp.open_chrome')) ?>
        </a>
      <?php endif; ?>

      <button type="button" id="copy-link" class="<?= e($secondaryButtonClass) ?>">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="9" y="9" width="11" height="11" rx="2"/>
          <path d="M5 15V6a2 2 0 0 1 2-2h9"/>
        </svg>
        <span id="copy-link-label" aria-live="polite"><?= e(t('inapp.copy')) ?></span>
      </button>

      <p id="open-url" class="w-full select-all break-all rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left font-mono text-xs leading-5 text-slate-600"><?= e($openUrl) ?></p>
    </div>

    <?php if ($escapeUrl !== null): ?>
      <p class="mt-4 text-sm text-slate-500"><?= e(t('inapp.auto_hint')) ?></p>
    <?php endif; ?>

    <section class="mt-8 w-full rounded-[2rem] border border-slate-200 bg-white p-6 text-left shadow-xl" aria-labelledby="steps-title">
      <h2 id="steps-title" class="text-xs font-semibold uppercase tracking-wider text-slate-500">
        <?= e(t('inapp.steps_title')) ?>
      </h2>

      <ol class="mt-2">
        <?php foreach ($steps as $number => $step): ?>
          <li class="flex items-start gap-4 py-3<?= $number > 0 ? ' border-t border-slate-100' : '' ?>">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#25aeea] text-xl font-extrabold text-white" aria-hidden="true"><?= $number + 1 ?></span>
            <p class="pt-2 text-base leading-7 text-slate-700"><?= richText($step) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <?php if ($page === null): ?>
      <a
        href="<?= e($openUrl) ?>"
        rel="nofollow noopener noreferrer"
        class="mt-8 text-sm font-semibold text-slate-500 underline underline-offset-4"
      >
        <?= e(t('inapp.continue_manually')) ?>
      </a>
    <?php endif; ?>
  </main>

  <script>
    (function () {
      var openUrl = <?= jsValue($openUrl) ?>;
      var copiedText = <?= jsValue(t('inapp.copied')) ?>;
      var copyFailedText = <?= jsValue(t('inapp.copy_failed')) ?>;

      // Facebook/Messenger (iOS) only hand the Safari/Chrome links to iOS when they
      // are opened with window.open() on a tap. The href stays as a fallback.
      Array.prototype.forEach.call(document.querySelectorAll('[data-window-open]'), function (link) {
        link.addEventListener('click', function (event) {
          var opened = null;

          try {
            opened = window.open(link.getAttribute('href'), '_blank');
          } catch (error) {
            opened = null;
          }

          if (opened !== null) {
            event.preventDefault();
          }
        });
      });

      // Copy link
      var copyButton = document.getElementById('copy-link');
      var copyLabel = document.getElementById('copy-link-label');
      var urlBox = document.getElementById('open-url');
      var defaultLabel = copyLabel ? copyLabel.textContent : '';
      var resetTimer = null;

      function showFeedback(text) {
        copyLabel.textContent = text;
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(function () {
          copyLabel.textContent = defaultLabel;
        }, 2000);
      }

      function copyWithTextarea(text) {
        var textarea = document.createElement('textarea');
        var copied = false;

        textarea.value = text;
        textarea.setAttribute('aria-hidden', 'true');
        textarea.style.cssText = 'position:fixed;top:0;left:0;width:1px;height:1px;padding:0;border:0;opacity:0;font-size:16px;';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();

        try {
          textarea.setSelectionRange(0, text.length);
          copied = document.execCommand('copy');
        } catch (error) {
          copied = false;
        }

        document.body.removeChild(textarea);

        return copied;
      }

      function selectUrlBox() {
        if (!urlBox || !window.getSelection) {
          return;
        }

        var range = document.createRange();
        var selection = window.getSelection();

        range.selectNodeContents(urlBox);
        selection.removeAllRanges();
        selection.addRange(range);
      }

      function fallbackCopy() {
        if (copyWithTextarea(openUrl)) {
          showFeedback(copiedText);
          return;
        }

        selectUrlBox();
        showFeedback(copyFailedText);
      }

      if (copyButton && copyLabel) {
        copyButton.addEventListener('click', function () {
          if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(openUrl).then(function () {
              showFeedback(copiedText);
            }, fallbackCopy);
            return;
          }

          fallbackCopy();
        });
      }
    })();
  </script>
</body>
</html>
