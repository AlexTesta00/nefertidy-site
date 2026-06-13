<?php

declare(strict_types=1);

header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: frame-ancestors 'none';");

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function baseUrl(): string
{
    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return ($isHttps ? 'https' : 'http') . '://' . $host;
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

        if (!is_array($data)) {
            return [];
        }

        return array_values(array_filter($data, static function ($item): bool {
            return is_array($item)
                && isset($item['nome'], $item['link'], $item['icona'])
                && is_string($item['nome'])
                && is_string($item['link'])
                && is_string($item['icona'])
                && $item['nome'] !== ''
                && $item['link'] !== ''
                && $item['icona'] !== '';
        }));
    } catch (JsonException) {
        return [];
    }
}

$links = loadLinks(__DIR__ . '/../private/settings.json');
$baseUrl = baseUrl();
$canonicalUrl = $baseUrl . '/profile.php';
$ogImageUrl = $baseUrl . '/assets/images/og-image.jpeg';

$sameAs = array_values(array_filter(array_map(
    static fn (array $item): string => $item['link'],
    $links
), static fn (string $url): bool => str_starts_with($url, 'https://')));

$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => 'Nefertidy',
    'jobTitle' => 'Modella',
    'url' => $canonicalUrl,
    'image' => $baseUrl . '/assets/images/profile-320.jpg',
    'sameAs' => $sameAs,
];

?>
<!--
  © 2026 Nefertidy. Tutti i diritti riservati.
  Questo sito web, incluso il design, le immagini e i contenuti testuali, è protetto da copyright.
  È vietata la copia, modifica o redistribuzione senza consenso scritto dell’autore.
-->
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>Nefertidy | Link ufficiali e social</title>
  <meta name="description" content="Link ufficiali di Nefertidy, modella. Accedi ai profili social verificati e agli aggiornamenti.">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <meta name="format-detection" content="telephone=no">
  <meta http-equiv="content-language" content="it">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">

  <meta property="og:title" content="Nefertidy | Link ufficiali">
  <meta property="og:description" content="Profili social verificati e aggiornamenti di Nefertidy.">
  <meta property="og:type" content="profile">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= e($ogImageUrl) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:locale" content="it_IT">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Nefertidy | Link ufficiali">
  <meta name="twitter:description" content="Profili social verificati e aggiornamenti di Nefertidy.">
  <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">

  <link href="./assets/icons/lock.png" rel="shortcut icon" type="image/x-icon">
  <link href="./assets/icons/lock.png" rel="apple-touch-icon">
  <link rel="preload" as="image" href="./assets/images/background-1600.jpg">
  <link rel="stylesheet" href="./style/style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Poppins:regular,700" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Poppins', 'sans-serif'],
          },
        },
      },
    }
  </script>
  <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>

<body class="font-sans antialiased bg-white text-slate-900">
  <header class="hearts-bg" aria-label="Sfondo ufficiale del profilo di Nefertidy"></header>

  <main class="-mt-16 sm:-mt-20">
    <section class="max-w-xl mx-auto px-4 sm:px-6">
      <div class="flex justify-center">
        <div class="relative">
          <img
            src="./assets/images/profile-320.jpg"
            alt="Ritratto ufficiale di Nefertidy, modella."
            width="160"
            height="160"
            class="w-[160px] h-[160px] rounded-full object-cover object-[center_10%] ring-4 ring-white shadow-md animate__animated animate__zoomIn"
            decoding="async"
            fetchpriority="high"
          >
        </div>
      </div>

      <div class="text-center mt-4 sm:mt-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight inline-flex items-center gap-2 justify-center animate__animated animate__zoomIn animate__delay-1s">
          Nefertidy
          <img
            src="./assets/icons/verified.png"
            alt="Profilo verificato"
            class="inline-flex items-center justify-center w-6 h-6 rounded-full animate__animated animate__zoomIn object-cover"
            width="24"
            height="24"
          >
        </h1>

        <p class="text-sm sm:text-base text-slate-600 mt-2 animate__animated animate__zoomIn animate__delay-1s">
          MODELLA
        </p>
      </div>

      <div
        id="link-container"
        class="mt-6 sm:mt-8 space-y-3 animate__animated animate__fadeIn animate__delay-2s"
      >
        <?php if ($links === []): ?>
          <p class="text-center text-sm text-slate-500">
            Nessun link disponibile.
          </p>
        <?php else: ?>
          <?php foreach ($links as $index => $item): ?>
            <?php
              $isExclusiveLink = $index === 0;
              $href = $isExclusiveLink ? './open-browser.php?target=exclusive' : $item['link'];
            ?>
            <a
              href="<?= e($href) ?>"
              class="block group"
              data-target="<?= e($href) ?>"
              <?php if ($isExclusiveLink): ?>data-exclusive-link="true"<?php endif; ?>
              rel="noopener noreferrer"
            >
              <div class="flex items-center justify-between rounded-[50px] border px-4 py-3 sm:px-5 sm:py-4 bg-white shadow-[0_0_0_3px_rgba(34,195,255,0.08)] hover:shadow-[0_0_0_4px_rgba(34,195,255,0.14)] transition-shadow">
                <div class="flex items-center gap-3 sm:gap-4">
                  <img
                    class="w-[2rem] h-[2rem] rounded-[50%]"
                    src="<?= e($item['icona']) ?>"
                    alt="<?= e($item['nome']) ?>"
                    loading="lazy"
                    decoding="async"
                    width="32"
                    height="32"
                  >
                  <span class="text-sm">
                    <?= e($item['nome']) ?>
                  </span>
                </div>

                <img
                  src="./assets/icons/arrow.svg"
                  alt=""
                  aria-hidden="true"
                  class="w-5 h-5 opacity-60 group-hover:translate-x-0.5 transition-transform"
                  width="20"
                  height="20"
                >
              </div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <section class="mt-8 rounded-3xl border border-slate-100 bg-slate-50 p-5 text-center shadow-sm animate__animated animate__fadeIn animate__delay-2s">
        <h2 class="text-lg font-bold text-slate-900">Pagina ufficiale di Nefertidy</h2>
        <p class="mt-3 text-sm leading-6 text-slate-600">
          Trova in un unico posto i link ufficiali, i profili social verificati, gli aggiornamenti.
        </p>
      </section>

      <div class="h-24"></div>
    </section>
  </main>
</body>
</html>
