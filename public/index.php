<?php

declare(strict_types=1);

session_start();

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$_SESSION['entry_token'] = bin2hex(random_bytes(32));

?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
  <title>Benvenuto</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-white text-slate-900">
  <main class="text-center px-6">
    <h1 class="text-4xl sm:text-5xl font-bold mb-4">
      Hi there! Welcome to Nefertidy's page.
    </h1>

    <p class="text-base sm:text-lg text-slate-600 mb-8">
      Click the button below to access the profile and discover more about Nefertidy's work and social media presence.
    </p>

    <form action="./enter.php" method="post">
      <input
        type="hidden"
        name="entry_token"
        value="<?= htmlspecialchars($_SESSION['entry_token'], ENT_QUOTES, 'UTF-8') ?>"
      >

      <button
        type="submit"
        class="inline-flex items-center justify-center rounded-full bg-slate-900 px-8 py-3 text-white font-semibold hover:bg-slate-700 transition-colors"
      >
        Access Profile
      </button>
    </form>
  </main>
</body>
</html>