<?php

declare(strict_types=1);

session_start();

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex', true);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: frame-ancestors 'none';");

$canViewProfile = $_SESSION['can_view_profile'] ?? false;
$accessTime = $_SESSION['profile_access_time'] ?? 0;

if (
    $canViewProfile !== true ||
    !is_int($accessTime) ||
    time() - $accessTime > 900
) {
    unset($_SESSION['can_view_profile'], $_SESSION['profile_access_time']);

    header('Location: ./index.php');
    exit;
}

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

?>
<!-- 
  © 2026 Nefertidy. Tutti i diritti riservati.
  Questo sito web, incluso il design, le immagini e i contenuti testuali, è protetto da copyright.
  È vietata la copia, modifica o redistribuzione senza consenso scritto dell’autore.
-->
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="description" content="Nefertidy creator of digital content. Discover her social profiles, portfolio, and contact information." />
  <meta name="keywords" content="Nefertidy, model, content creator, social media, portfolio, contact" />
  <meta name="robots" content="index, follow">

  <meta property="og:title" content="Nefertidy – Model & Content Creator" />
  <meta property="og:description" content="Nefertidy creator of digital content. Discover her social profiles, portfolio, and contact information." />
  <meta property="og:type" content="website">

  <meta name="privacy" content="GDPR compliant">
  <meta http-equiv="content-language" content="it">
  <meta name="format-detection" content="telephone=no">

  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex">

  <link href="./assets/icons/lock.png" rel="shortcut icon" type="image/x-icon" />
  <link href="./assets/icons/lock.png" rel="apple-touch-icon" />

  <title>Nefertidy – Home</title>

  <link rel="stylesheet" href="./style/style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Poppins:regular,700" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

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
</head>

<body class="font-sans antialiased bg-white text-slate-900">
  <header class="hearts-bg"></header>

  <main class="-mt-16 sm:-mt-20">
    <section class="max-w-xl mx-auto px-4 sm:px-6">
      <div class="flex justify-center">
        <div class="relative">
          <img
            src="./assets/images/profile.jpeg"
            alt="Nefertidy in a stylish outfit, smiling confidently at the camera."
            class="w-[160px] h-[160px] rounded-full object-cover object-[center_10%] ring-4 ring-white shadow-md animate__animated animate__zoomIn"
          />
        </div>
      </div>

      <div class="text-center mt-4 sm:mt-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight inline-flex items-center gap-2 justify-center animate__animated animate__zoomIn animate__delay-1s">
          Nefertidy
          <img
            src="./assets/icons/verified.png"
            alt="Verified"
            class="inline-flex items-center justify-center w-6 h-6 rounded-full animate__animated animate__zoomIn object-cover"
          >
        </h1>

        <p class="text-sm sm:text-base text-slate-600 mt-2 animate__animated animate__zoomIn animate__delay-1s">
          CONTENT CREATOR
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
          <?php foreach ($links as $item): ?>
            <a
              href="<?= e($item['link']) ?>"
              class="block group"
              data-target="<?= e($item['link']) ?>"
            >
              <div class="flex items-center justify-between rounded-[50px] border px-4 py-3 sm:px-5 sm:py-4 bg-white shadow-[0_0_0_3px_rgba(34,195,255,0.08)] hover:shadow-[0_0_0_4px_rgba(34,195,255,0.14)] transition-shadow">
                <div class="flex items-center gap-3 sm:gap-4">
                  <img
                    class="w-[2rem] h-[2rem] rounded-[50%]"
                    src="<?= e($item['icona']) ?>"
                    alt="<?= e($item['nome']) ?>"
                    loading="lazy"
                  />
                  <span class="text-sm">
                    <?= e($item['nome']) ?>
                  </span>
                </div>

                <img
                  src="./assets/icons/arrow.svg"
                  alt=""
                  aria-hidden="true"
                  class="w-5 h-5 opacity-60 group-hover:translate-x-0.5 transition-transform"
                />
              </div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="h-24"></div>
    </section>
  </main>

  <div
    id="adult-modal"
    class="fixed inset-0 z-50 hidden"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="adult-modal-title"
  >
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

    <div class="relative min-h-screen flex items-center justify-center px-4">
      <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-xl text-center">
        <h2 id="adult-modal-title" class="text-xl font-bold text-slate-900">
          Conferma età
        </h2>

        <p class="mt-3 text-sm text-slate-600">
          Stai per aprire un link esterno. Confermi di avere almeno 18 anni?
        </p>

        <div class="mt-6 flex gap-3">
          <button
            type="button"
            id="adult-cancel"
            class="w-full rounded-full border px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
          >
            Annulla
          </button>

          <button
            type="button"
            id="adult-continue"
            class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700"
          >
            Continua
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="./script/script.js"></script>
</body>
</html>