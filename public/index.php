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

$baseUrl = baseUrl();
$canonicalUrl = $baseUrl . '/';
$profileUrl = $baseUrl . '/profile.php';
$ogImageUrl = $baseUrl . '/assets/images/og-image.jpeg';

$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Nefertidy - Link ufficiali',
    'url' => $canonicalUrl,
    'inLanguage' => 'it',
    'about' => [
        '@type' => 'Person',
        'name' => 'Nefertidy',
        'jobTitle' => 'Modella',
        'url' => $profileUrl,
    ],
];

?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>Nefertidy | Link ufficiali</title>
  <meta name="description" content="Pagina ufficiale di Nefertidy, modella. Trova i profili social verificati e gli aggiornamenti in un unico posto.">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <meta name="format-detection" content="telephone=no">
  <meta http-equiv="content-language" content="it">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">

  <meta property="og:title" content="Nefertidy | Link ufficiali">
  <meta property="og:description" content="Profili social verificati e aggiornamenti di Nefertidy.">
  <meta property="og:type" content="website">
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
  <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>

<body class="font-sans antialiased bg-white text-slate-900">
  <header class="hearts-bg" aria-label="Sfondo ufficiale del profilo di Nefertidy"></header>

  <main class="-mt-16 sm:-mt-20">
    <section class="max-w-xl mx-auto px-4 sm:px-6">
      <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 text-center shadow-sm backdrop-blur">
        <img
          src="./assets/images/profile-320.jpg"
          alt="Ritratto ufficiale di Nefertidy, modella."
          width="128"
          height="128"
          class="mx-auto h-32 w-32 rounded-full object-cover ring-4 ring-white shadow-md"
          decoding="async"
          fetchpriority="high"
        >

        <h1 class="mt-5 text-3xl sm:text-4xl font-extrabold tracking-tight">
          Nefertidy
        </h1>

        <p class="mt-3 text-base text-slate-600">
          Modella
        </p>

        <p class="mt-5 text-sm leading-6 text-slate-600">
          Trova i profili social verificati e gli aggiornamenti di Nefertidy in una sola pagina ufficiale.
        </p>

        <a
          href="./profile.php"
          class="mt-7 inline-flex items-center justify-center rounded-full bg-slate-900 px-8 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition-colors"
        >
          Vedi il profilo ufficiale
        </a>
      </div>
    </section>
  </main>
</body>
</html>
