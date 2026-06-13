<?php

declare(strict_types=1);

header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Robots-Tag: noindex, nofollow', true);
header("Content-Security-Policy: frame-ancestors 'none';");

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function loadLinks(string $filePath): array
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return [];
    }

    try {
        $json = file_get_contents($filePath);

        if ($json === false) {
            return [];
        }

        $data = json_decode(
            $json,
            associative: true,
            flags: JSON_THROW_ON_ERROR
        );

        return is_array($data) ? array_values($data) : [];
    } catch (JsonException) {
        return [];
    }
}

function isAllowedUrl(string $url): bool
{
    $parts = parse_url($url);

    return isset($parts['scheme'], $parts['host'])
        && in_array(strtolower($parts['scheme']), ['http', 'https'], true);
}

function isInAppBrowser(string $userAgent): bool
{
    $ua = strtolower($userAgent);

    $patterns = [
        'instagram',
        'fbav',
        'fban',
        'fb_iab',
        'fbios',
        'fb4a',
        'messenger',
        'threads',
        'barcelona',
        'tiktok',
        'musical_ly',
        'bytedancewebview',
        'aweme',
    ];

    foreach ($patterns as $pattern) {
        if (str_contains($ua, $pattern)) {
            return true;
        }
    }

    return false;
}

$target = $_GET['target'] ?? '';

if ($target !== 'exclusive') {
    header('Location: ./profile.php', true, 302);
    exit;
}

$links = loadLinks(__DIR__ . '/../private/settings.json');
$exclusiveUrl = $links[0]['link'] ?? '';

if (!is_string($exclusiveUrl) || !isAllowedUrl($exclusiveUrl)) {
    header('Location: ./profile.php', true, 302);
    exit;
}

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

if (!isInAppBrowser($userAgent)) {
    header('Location: ' . $exclusiveUrl, true, 302);
    exit;
}

?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Apri nel browser</title>
  <link href="./assets/icons/lock.png" rel="shortcut icon" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: #ffffff;
    }
  </style>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
  <main class="mx-auto flex min-h-screen w-full max-w-md flex-col items-center justify-center px-6 py-10 text-center">
    <div class="mb-8 self-end text-[#25aeea]" aria-hidden="true">
      <svg width="72" height="72" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7 17L17 7" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
        <path d="M9 7H17V15" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>

    <div class="mb-7 flex h-24 w-24 items-center justify-center rounded-full bg-amber-100">
      <div class="h-10 w-12 rounded-lg bg-orange-400 shadow-sm" aria-hidden="true">
        <div class="mx-auto mt-2 h-1.5 w-8 rounded-full bg-white/90"></div>
      </div>
    </div>

    <h1 class="text-4xl font-extrabold tracking-tight text-slate-950 sm:text-5xl">
      Apri nel browser
    </h1>

    <p class="mt-5 text-lg leading-8 text-slate-600">
      Per continuare, apri questa pagina in <strong>Safari</strong> o <strong>Chrome</strong>.
    </p>

    <section class="mt-10 w-full rounded-[2rem] border border-slate-200 bg-white p-6 text-left shadow-xl">
      <div class="flex items-start gap-5 py-3">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#25aeea] text-2xl font-extrabold text-white">1</div>
        <p class="pt-2 text-lg leading-7 text-slate-700">
          Tocca i <strong>tre puntini</strong> in alto a destra.
        </p>
      </div>

      <div class="my-3 border-t border-slate-100"></div>

      <div class="flex items-start gap-5 py-3">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#25aeea] text-2xl font-extrabold text-white">2</div>
        <p class="pt-2 text-lg leading-7 text-slate-700">
          Tocca <strong>“Apri in Safari”</strong> o <strong>“Apri in Chrome”</strong>.
        </p>
      </div>
    </section>

    <a
      href="<?= e($exclusiveUrl) ?>"
      rel="nofollow noopener noreferrer"
      class="mt-8 text-sm font-semibold text-slate-500 underline underline-offset-4"
    >
      Continua manualmente
    </a>
  </main>
</body>
</html>
