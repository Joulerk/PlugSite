<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=utf-8');

$langs = ['ru', 'en'];
$services = ['debugging', 'code-review', 'interview', 'learning', 'web-help'];
$cases = ['bugfix-payment', 'legacy-refactor', 'api-performance', 'frontend-rescue', 'sql-cleanup', 'interview-boost'];
$blog = ['how-to-debug-php', 'code-review-checklist', 'interview-algorithms-week', 'sql-optimization-basics', 'learning-plan-junior'];

function xmlUrl(string $path): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return htmlspecialchars($scheme . '://' . $host . $path, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

$urls = [];
foreach ($langs as $lang) {
    $urls[] = "/{$lang}";
    $urls[] = "/{$lang}/services";
    $urls[] = "/{$lang}/pricing";
    $urls[] = "/{$lang}/cases";
    $urls[] = "/{$lang}/blog";
    $urls[] = "/{$lang}/about";
    $urls[] = "/{$lang}/contact";
    $urls[] = "/{$lang}/privacy";
    $urls[] = "/{$lang}/terms";
    foreach ($services as $service) {
        $urls[] = "/{$lang}/services/{$service}";
        $urls[] = "/{$lang}/services/{$service}/process";
    }
    foreach ($cases as $caseSlug) {
        $urls[] = "/{$lang}/cases/{$caseSlug}";
        $urls[] = "/{$lang}/cases/{$caseSlug}/details";
        $urls[] = "/{$lang}/cases/{$caseSlug}/details/gallery";
    }
    foreach ($blog as $blogSlug) {
        $urls[] = "/{$lang}/blog/{$blogSlug}";
        $urls[] = "/{$lang}/blog/{$blogSlug}/resources";
    }
}
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
  <url>
    <loc><?= xmlUrl($url) ?></loc>
    <changefreq>weekly</changefreq>
  </url>
<?php endforeach; ?>
</urlset>
