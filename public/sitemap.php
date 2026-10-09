<?php

declare(strict_types=1);

require_once __DIR__ . '/../private/bootstrap.php';

$baseUrl = baseUrl() . appBasePath();
$urls = [
    '/' => ['changefreq' => 'weekly', 'priority' => '1.0'],
    '/profile.php' => ['changefreq' => 'weekly', 'priority' => '0.9'],
    '/privacy-policy.php' => ['changefreq' => 'yearly', 'priority' => '0.3'],
    '/cookie-policy.php' => ['changefreq' => 'yearly', 'priority' => '0.3'],
];

header('Content-Type: application/xml; charset=UTF-8');

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $path => $entry): ?>
  <url>
    <loc><?= htmlspecialchars($baseUrl . $path, ENT_XML1 | ENT_COMPAT, 'UTF-8') ?></loc>
    <changefreq><?= $entry['changefreq'] ?></changefreq>
    <priority><?= $entry['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
