
<?php
/**
 * Serverless front controller.
 *
 * Supports clean URLs for pages, services, resources, SEO topics,
 * and blog articles on Vercel.
 */

@ob_start();

$root = dirname(__DIR__);
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = rawurldecode(trim((string) $path, '/'));

// Preserve query parameters from the original URL.
parse_str(parse_url($requestUri, PHP_URL_QUERY) ?? '', $originalQuery);

if ($path === '') {
    $path = 'index.php';
}

if ($path === 'googlee12ddec2cfc133fb.html') {
    header('Content-Type: text/plain; charset=UTF-8');
    readfile($root . '/' . $path);
    exit;
}

// Sitemap and robots.txt.
if ($path === 'sitemap.xml' || $path === 'robots.txt') {
    $_SERVER['SEO_CRAWLER_FILE'] = $path;
    require $root . '/xml-sitemap.php';
    exit;
}

// Admin directory route.
if ($path === 'admin') {
    require $root . '/admin/index.php';
    exit;
}

// Split the path into segments.
$segments = explode('/', $path);
$firstSegment = $segments[0] ?? '';
$rest = array_slice($segments, 1);

$targetFile = null;
$queryParams = array();

if ($firstSegment === 'blog' && !empty($rest[0]) && count($rest) === 1) {
    // /blog/<article-slug> -> blog-detail.php?slug=<article-slug>
    $targetFile = 'blog-detail.php';
    $queryParams['slug'] = $rest[0];

} elseif ($firstSegment === 'services' && !empty($rest[0]) && count($rest) === 1) {
    // /services/service-<slug> -> service-detail.php?slug=<slug>
    $targetFile = 'service-detail.php';
    $queryParams['slug'] = (strpos($rest[0], 'service-') === 0)
        ? substr($rest[0], strlen('service-'))
        : $rest[0];

} elseif ($firstSegment === 'web-development' && !empty($rest[0]) && count($rest) === 1) {
    // /web-development/<topic> -> web-development.php?section=<topic>
    $targetFile = 'web-development.php';
    $queryParams['section'] = (strpos($rest[0], 'web-development-') === 0)
        ? substr($rest[0], strlen('web-development-'))
        : $rest[0];

} elseif ($firstSegment === 'seo' && !empty($rest[0]) && count($rest) === 1) {
    // /seo/<topic> -> seo.php?section=<topic>
    $targetFile = 'seo.php';
    $queryParams['section'] = (strpos($rest[0], 'seo-') === 0)
        ? substr($rest[0], strlen('seo-'))
        : $rest[0];

} elseif ($firstSegment === 'resources' && !empty($rest[0]) && count($rest) === 1) {
    // /resources/<type> -> resources.php?type=<type>
    $targetFile = 'resources.php';
    $queryParams['type'] = (strpos($rest[0], 'resource-') === 0)
        ? substr($rest[0], strlen('resource-'))
        : $rest[0];

} elseif (preg_match('/^[a-zA-Z0-9_-]+(\.php)?$/', $firstSegment)) {
    // Single segment: /about -> about.php
    $targetFile = (substr($firstSegment, -4) === '.php')
        ? $firstSegment
        : $firstSegment . '.php';

} else {
    http_response_code(404);
    require $root . '/not-found.php';
    exit;
}

if ($targetFile === null || !is_file($root . '/' . $targetFile)) {
    http_response_code(404);
    require $root . '/not-found.php';
    exit;
}

// Preserve existing query parameters and apply route parameters.
$_GET = array_merge($originalQuery, $queryParams);
$_SERVER['QUERY_STRING'] = http_build_query($_GET);

require $root . '/' . $targetFile;
