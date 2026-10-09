<?php

declare(strict_types=1);

require_once __DIR__ . '/../private/bootstrap.php';

header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: frame-ancestors 'none';");

// The text lives in private/legal/<document>.<lang>.php (lang from private/site.php).
$legalDocument = 'privacy';
$legalPage = 'privacy-policy.php';

$site = loadSite();
$pageTitle = t('legal.' . $legalDocument . '.title');
$metaTitle = $pageTitle . ' | ' . $site['name'];
$metaDescription = t('legal.' . $legalDocument . '.description', ['name' => $site['name']]);
$canonicalUrl = baseUrl() . appBasePath() . '/' . $legalPage;
$contentFile = __DIR__ . '/../private/legal/' . $legalDocument . '.' . $site['lang'] . '.php';

if (!is_file($contentFile)) {
    $contentFile = __DIR__ . '/../private/legal/' . $legalDocument . '.en.php';
}

?>
<!doctype html>
<html lang="<?= e($site['lang']) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title><?= e($metaTitle) ?></title>
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="robots" content="index, follow">
  <meta name="format-detection" content="telephone=no">
  <meta http-equiv="content-language" content="<?= e($site['lang']) ?>">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">

  <link href="./assets/icons/lock.png" rel="shortcut icon" type="image/x-icon">
  <link href="./assets/icons/lock.png" rel="apple-touch-icon">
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
</head>

<body class="font-sans antialiased bg-white text-slate-900">
  <header class="hearts-bg" aria-label="<?= e(t('legal.header_label', ['name' => $site['name']])) ?>"></header>

  <main class="-mt-16 sm:-mt-20">
    <section class="max-w-3xl mx-auto px-4 sm:px-6">
      <article class="legal-content rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm backdrop-blur sm:p-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
          <?= e($pageTitle) ?>
        </h1>

        <?php require $contentFile; ?>
      </article>

      <p class="mt-6 text-center text-sm">
        <a href="./profile.php" class="font-semibold text-slate-600 underline underline-offset-4 hover:text-slate-900">
          ← <?= e(t('legal.back')) ?>
        </a>
      </p>
    </section>
  </main>

  <?php require __DIR__ . '/../private/footer.php'; ?>
  <?php require __DIR__ . '/../private/consent.php'; ?>
</body>
</html>
