<?php
/**
 * Serverless front controller.
 *
 * Provides clean public URLs, permanent redirects from legacy public
 * .php URLs, and an explicit allowlist of publicly accessible pages.
 */

@ob_start();

$root = dirname(__DIR__);

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$rawQuery = parse_url($requestUri, PHP_URL_QUERY);

$path = rawurldecode(trim((string) $requestPath, '/'));

// Preserve original query parameters.
$originalQuery = array();
if (is_string($rawQuery) && $rawQuery !== '') {
    parse_str($rawQuery, $originalQuery);
}

/**
 * Send a permanent redirect without losing query parameters.
 */
function send_permanent_redirect($location)
{
    header('Location: ' . $location, true, 301);
    exit;
}

/**
 * Build a redirect URL while preserving the original query string.
 */
function redirect_with_original_query($path, $queryString)
{
    $location = $path;

    if (is_string($queryString) && $queryString !== '') {
        $location .= '?' . $queryString;
    }

    send_permanent_redirect($location);
}

// Homepage.
if ($path === '') {
    $path = 'index';
}

// Search-engine verification file.
if ($path === 'googlee12ddec2cfc133fb.html') {
    header('Content-Type: text/plain; charset=UTF-8');
    readfile($root . '/' . $path);
    exit;
}

// LLM guidance file.
if ($path === 'llms.txt') {
    $llmsFile = $root . '/llms.txt';

    if (is_file($llmsFile)) {
        header('Content-Type: text/plain; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        readfile($llmsFile);
        exit;
    }
}
// Sitemap and robots.txt.
if ($path === 'sitemap.xml' || $path === 'robots.txt') {
    $_SERVER['SEO_CRAWLER_FILE'] = $path;
    require $root . '/xml-sitemap.php';
    exit;
}

// Admin entry point.
if ($path === 'admin') {
    require $root . '/admin/index.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| Permanent redirects from old public .php URLs
|--------------------------------------------------------------------------
*/

// Redirect legacy PHP Development service URL to its clean detail URL.
if (
    $path === 'services.php' &&
    isset($originalQuery['service']) &&
    $originalQuery['service'] === 'php-development'
) {
    send_permanent_redirect('/services/service-php-development');
}
// Legacy public static pages.
$legacyPages = array(
    'index.php' => '/',
    'about.php' => '/about',
    'blog.php' => '/blog',
    'contact.php' => '/contact',
    'disclaimer.php' => '/disclaimer',
    'faq.php' => '/faq',
    'privacy-policy.php' => '/privacy-policy',
    'property.php' => '/property',
    'resources.php' => '/resources',
    'seo.php' => '/seo',
    'services.php' => '/services',
    'sitemap.php' => '/sitemap',
    'team.php' => '/team',
    'terms-and-conditions.php' => '/terms-and-conditions',
    'web-development.php' => '/web-development',
);

if (isset($legacyPages[$path])) {
    redirect_with_original_query(
        $legacyPages[$path],
        $rawQuery
    );
}

// Legacy blog article URL.
if (in_array($path, array('blog-detail', 'blog-detail.php'), true)) {
    $slug = isset($originalQuery['slug'])
        ? trim((string) $originalQuery['slug'])
        : '';

    if ($slug === '') {
        redirect_with_original_query('/blog', $rawQuery);
    }

    $redirectQuery = $originalQuery;
    unset($redirectQuery['slug']);

    $location = '/blog/' . rawurlencode($slug);

    if (!empty($redirectQuery)) {
        $location .= '?' . http_build_query(
            $redirectQuery,
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    }

    send_permanent_redirect($location);
}

// Legacy service detail URL.
if ($path === 'service-detail.php') {
    $slug = isset($originalQuery['slug'])
        ? trim((string) $originalQuery['slug'])
        : '';

    if ($slug === '') {
        redirect_with_original_query('/services', $rawQuery);
    }

    $redirectQuery = $originalQuery;
    unset($redirectQuery['slug']);

    $location = '/services/service-' . rawurlencode($slug);

    if (!empty($redirectQuery)) {
        $location .= '?' . http_build_query(
            $redirectQuery,
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    }

    send_permanent_redirect($location);
}

// Legacy project detail URLs.
if (in_array($path, array('property-detail', 'property-detail.php'), true)) {
    $slug = isset($originalQuery['project'])
        ? trim((string) $originalQuery['project'])
        : '';

    if ($slug === '') {
        $slug = 'query-planner';
    }

    $redirectQuery = $originalQuery;
    unset($redirectQuery['project']);

    $location = '/property/' . rawurlencode($slug);

    if (!empty($redirectQuery)) {
        $location .= '?' . http_build_query(
            $redirectQuery,
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    }

    send_permanent_redirect($location);
}

if ($path === 'team-detail.php') {
    redirect_with_original_query('/team-detail', $rawQuery);
}

/*
|--------------------------------------------------------------------------
| Resolve clean public URLs
|--------------------------------------------------------------------------
*/

$segments = ($path === '')
    ? array()
    : explode('/', $path);

$firstSegment = $segments[0] ?? '';
$rest = array_slice($segments, 1);

$targetFile = null;
$queryParams = array();

// Clean blog article URL: /blog/<slug>
if (
    $firstSegment === 'blog'
    && !empty($rest[0])
    && count($rest) === 1
) {
    $targetFile = 'frontend/pages/blog-detail.php';
    $queryParams['slug'] = $rest[0];

// Clean service URL: /services/<slug> (canonical form carries the "service-" prefix)
} elseif (
    $firstSegment === 'services'
    && !empty($rest[0])
    && count($rest) === 1
) {
    if (strpos($rest[0], 'service-') !== 0) {
        redirect_with_original_query('/services/service-' . rawurlencode($rest[0]), $rawQuery);
    }

    $targetFile = 'frontend/pages/service-detail.php';
    $queryParams['slug'] = substr($rest[0], strlen('service-'));

// Clean web-development topic URL.
} elseif (
    $firstSegment === 'web-development'
    && !empty($rest[0])
    && count($rest) === 1
) {
    if (strpos($rest[0], 'web-development-') !== 0) {
        redirect_with_original_query('/web-development/web-development-' . rawurlencode($rest[0]), $rawQuery);
    }

    $targetFile = 'frontend/pages/web-development.php';
    $queryParams['section'] = substr($rest[0], strlen('web-development-'));

// Clean SEO topic URL.
} elseif (
    $firstSegment === 'seo'
    && !empty($rest[0])
    && count($rest) === 1
) {
    if (strpos($rest[0], 'seo-') !== 0) {
        redirect_with_original_query('/seo/seo-' . rawurlencode($rest[0]), $rawQuery);
    }

    $targetFile = 'frontend/pages/seo.php';
    $queryParams['section'] = substr($rest[0], strlen('seo-'));

// Clean resource category URL.
} elseif (
    $firstSegment === 'resources'
    && !empty($rest[0])
    && count($rest) === 1
) {
    if (strpos($rest[0], 'resource-') !== 0) {
        redirect_with_original_query('/resources/resource-' . rawurlencode($rest[0]), $rawQuery);
    }

    $targetFile = 'frontend/pages/resources.php';
    $queryParams['type'] = substr($rest[0], strlen('resource-'));

// Clean team member URL: /team/<slug>
} elseif (
    $firstSegment === 'team'
    && !empty($rest[0])
    && count($segments) === 2
) {
    $targetFile = 'frontend/pages/team-detail.php';
    $queryParams['author_slug'] = $rest[0];

// Clean project detail URL: /property/<slug>
} elseif (
    $firstSegment === 'property'
    && !empty($rest[0])
    && count($segments) === 2
) {
    $targetFile = 'frontend/pages/property-detail.php';
    $queryParams['project'] = $rest[0];

// Existing team detail URL.
} elseif (
    $path === 'team-detail'
) {
    $targetFile = 'frontend/pages/team-detail.php';

// Explicit public page allowlist.
} else {
    $publicPages = array(
        'index' => 'index.php',
        'about' => 'frontend/pages/about.php',
        'blog' => 'frontend/pages/blog.php',
        'contact' => 'frontend/pages/contact.php',
        'disclaimer' => 'frontend/pages/disclaimer.php',
        'faq' => 'frontend/pages/faq.php',
        'privacy-policy' => 'frontend/pages/privacy-policy.php',
        'property' => 'frontend/pages/property.php',
        'resources' => 'frontend/pages/resources.php',
        'seo' => 'frontend/pages/seo.php',
        'services' => 'frontend/pages/services.php',
        'sitemap' => 'frontend/pages/sitemap.php',
        'team' => 'frontend/pages/team.php',
        'terms-and-conditions' => 'frontend/pages/terms-and-conditions.php',
        'web-development' => 'frontend/pages/web-development.php',
    );

    if (count($segments) === 1 && isset($publicPages[$path])) {
        $targetFile = $publicPages[$path];
    }
}

// Reject every route not explicitly supported.
if ($targetFile === null || !is_file($root . '/' . $targetFile)) {
    http_response_code(404);
    require $root . '/not-found.php';
    exit;
}

// Preserve original query parameters and apply route parameters.
$_GET = array_merge($originalQuery, $queryParams);
$_SERVER['QUERY_STRING'] = http_build_query($_GET);

require $root . '/' . $targetFile;
