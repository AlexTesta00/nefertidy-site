<?php

declare(strict_types=1);

function baseUrl(): string
{
    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return ($isHttps ? 'https' : 'http') . '://' . $host;
}

$baseUrl = baseUrl();
$urls = [
    '/',
    '/profile.php',
];

header('Content-Type: application/xml; charset=UTF-8');

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $path): ?>
  <url>
    <loc><?= htmlspecialchars($baseUrl . $path, ENT_XML1 | ENT_COMPAT, 'UTF-8') ?></loc>
    <changefreq>weekly</changefreq>
    <priority><?= $path === '/' ? '1.0' : '0.9' ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
