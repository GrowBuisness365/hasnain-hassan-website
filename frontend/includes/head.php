
<?php
/**
 * Shared <head> block.
 *
 * Every page sets these before including this file:
 *   $pageKey       string  the key used in $seo_pages, e.g. 'about'
 *   $crumbs        array   breadcrumb trail of ['label' => ..., 'file' => ...]
 *   $bodyClass     string  optional extra class on <body>
 *   $schema_*      string  optional overrides for structured data
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/form-security.php';
require_once __DIR__ . '/schema.php';

$pageKey = isset($pageKey) ? $pageKey : 'index';

$seo = isset($seo_pages[$pageKey]) ? $seo_pages[$pageKey] : $seo_pages['index'];

$pageTitle    = isset($pageTitle) ? $pageTitle : $seo['title'];
$pageDesc     = isset($pageDesc) ? $pageDesc : $seo['description'];
$metaDesc     = isset($metaDescription) ? $metaDescription : $pageDesc;
$pageKeywords = isset($pageKeywords) ? $pageKeywords : $seo['keywords'];
$bodyClass    = trim((isset($bodyClass) && $bodyClass !== '' ? $bodyClass . ' ' : '') . 'page-' . $pageKey);
$crumbs       = isset($crumbs) ? $crumbs : array();

// Matches the extensionless URLs the .htaccess serves and the sitemap lists.
$canonical = isset($canonical) ? $canonical : (($pageKey === 'index')
    ? SITE_URL . '/'
    : SITE_URL . '/' . $pageKey);

// Duplicate homepage layout and the 404 page must stay out of the index.
$isFilteredBlog = ($pageKey === 'blog' && !empty($_SERVER['QUERY_STRING']));
$robotsMeta = (in_array($pageKey, array('index04b9', 'index-2', 'index-3', 'not-found', 'blog-classic', 'blog-sidebar'), true) || $isFilteredBlog)
  ? 'noindex, follow'
  : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

$meta = array(
    'pageTitle'    => $pageTitle,
    'pageDesc'     => $pageDesc,
    'pageKeywords' => $pageKeywords,
    'canonical'    => $canonical,
);

// Structured data overrides supplied by the page.
foreach (array('schema_headline', 'schema_image', 'schema_date', 'schema_modified', 'schema_author', 'schema_author_type', 'schema_keywords', 'schema_service_type') as $k) {
    if (isset($$k)) {
        $meta[$k] = $$k;
    }
}

if (!isset($meta['schema_image'])) {
    $seoImages = array(
        'about' => 'assets/images/hero/architecture.svg',
        'blog' => 'assets/images/hero/articles.svg',
        'blog-classic' => 'assets/images/hero/articles.svg',
        'blog-sidebar' => 'assets/images/hero/articles.svg',
        'contact' => 'assets/images/hero/contact.svg',
        'faq' => 'assets/images/hero/faq.svg',
        'property' => 'assets/images/hero/projects.svg',
        'services' => 'assets/images/hero/code.svg',
        'team' => 'assets/images/hero/community.svg',
        'team-detail' => 'assets/images/hero/community.svg',
    );

    $meta['schema_image'] = isset($seoImages[$pageKey]) ? $seoImages[$pageKey] : OG_IMAGE;
}

/**
 * Select a social-preview image independently from the structured-data image.
 * Social platforms are more reliable with landscape JPEG or PNG images.
 */
$ogImageRelative = 'assets/images/resource/services.optimized.jpg';
$ogImageInfo = false;
$ogImageSource = isset($meta['schema_image']) ? trim((string) $meta['schema_image']) : '';

if (preg_match('#^https?://#i', $ogImageSource)) {
    $ogImageUrl = $ogImageSource;
} else {
    $projectRoot = realpath(dirname(__DIR__));
    $candidatePath = $projectRoot
        ? realpath($projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($ogImageSource, '/')))
        : false;

    if ($candidatePath && is_file($candidatePath)
        && strpos($candidatePath, $projectRoot . DIRECTORY_SEPARATOR) === 0) {
        $candidateInfo = @getimagesize($candidatePath);

        if ($candidateInfo
            && in_array($candidateInfo['mime'], array('image/jpeg', 'image/png'), true)
            && $candidateInfo[0] >= 600
            && $candidateInfo[1] >= 315
            && ($candidateInfo[0] / $candidateInfo[1]) >= 1.2
            && ($candidateInfo[0] / $candidateInfo[1]) <= 2.0) {
            $ogImageRelative = str_replace(
                DIRECTORY_SEPARATOR,
                '/',
                substr($candidatePath, strlen($projectRoot) + 1)
            );
            $ogImageInfo = $candidateInfo;
        }
    }

    if (!$ogImageInfo) {
        $fallbackPath = $projectRoot
            ? realpath($projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $ogImageRelative))
            : false;

        if ($fallbackPath && is_file($fallbackPath)) {
            $ogImageInfo = @getimagesize($fallbackPath);
        }
    }

    $ogImageUrl = rtrim(SITE_URL, '/') . '/' . ltrim($ogImageRelative, '/');
}
// Article metadata is derived after page overrides have been merged.
$articleOg = array();

if ($pageKey === 'blog-detail') {
    $articleOg['article:published_time'] = isset($meta['schema_date']) ? $meta['schema_date'] . 'T00:00:00+00:00' : '';
    $articleOg['article:modified_time'] = isset($meta['schema_modified']) ? $meta['schema_modified'] . 'T00:00:00+00:00' : '';
    $articleOg['article:author'] = isset($meta['schema_author']) ? $meta['schema_author'] : SITE_NAME;
    $articleOg['article:publisher'] = SITE_URL;
    $articleOg['article:section'] = isset($post['category']) ? $post['category'] : '';
}
?>
<!DOCTYPE html>
<html lang="<?php echo SITE_LANG; ?>">

<head>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5GLLBGCG"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

<meta charset="utf-8">

<!-- Google Search Console Verification -->
<meta name="google-site-verification" content="9kiyhkqbNBFMsMyBr_6opZwrHzOnKAYSjE8qGqgMAEI" />

<title><?php echo htmlspecialchars($pageTitle . ' | ' . SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></title>

<meta name="description" content="<?php echo htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="author" content="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="robots" content="<?php echo htmlspecialchars($robotsMeta, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="theme-color" content="#1A2A43">

<link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">

<!-- Open Graph -->
<meta property="og:type" content="<?php echo ($pageKey === 'blog-detail') ? 'article' : 'website'; ?>">
<meta property="og:site_name" content="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:locale" content="<?php echo SITE_LOCALE; ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($pageTitle . ' | ' . SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image:alt" content="<?php echo htmlspecialchars($pageTitle . ' | ' . SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<?php if (is_array($ogImageInfo)): ?>
<meta property="og:image:width" content="<?php echo (int) $ogImageInfo[0]; ?>">
<meta property="og:image:height" content="<?php echo (int) $ogImageInfo[1]; ?>">
<meta property="og:image:type" content="<?php echo htmlspecialchars($ogImageInfo['mime'], ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>

<?php foreach ($articleOg as $prop => $val): if ($val !== ''): ?>
<meta property="<?php echo htmlspecialchars($prop, ENT_QUOTES, 'UTF-8'); ?>" content="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; endforeach; ?>

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle . ' | ' . SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image:alt" content="<?php echo htmlspecialchars($pageTitle . ' | ' . SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">

<!-- Structured data -->
<?php echo render_schema($pageKey, $meta, $crumbs); ?>

<!-- Stylesheets -->
<link href="<?php echo SITE_URL; ?>/assets/css/bootstrap.css" rel="stylesheet">
<link href="<?php echo SITE_URL; ?>/assets/css/global.css" rel="stylesheet">

<!-- Keep footer and icon stylesheets from blocking the first render. -->
<link href="<?php echo SITE_URL; ?>/assets/css/footer.css" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="<?php echo SITE_URL; ?>/assets/css/footer.css" rel="stylesheet"></noscript>

<link href="<?php echo SITE_URL; ?>/assets/css/font-awesome.min.css" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="<?php echo SITE_URL; ?>/assets/css/font-awesome.min.css" rel="stylesheet"></noscript>

<link href="<?php echo SITE_URL; ?>/assets/css/flaticon_palace-icons.min.css" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="<?php echo SITE_URL; ?>/assets/css/flaticon_palace-icons.min.css" rel="stylesheet"></noscript>

<link href="<?php echo SITE_URL; ?>/assets/css/header.css" rel="stylesheet">
<link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
<link href="<?php echo SITE_URL; ?>/assets/css/responsive.css" rel="stylesheet">
<link href="<?php echo SITE_URL; ?>/assets/css/pages.css" rel="stylesheet">

<!-- Favicons -->
<link rel="icon" href="<?php echo SITE_URL; ?>/assets/images/<?php echo FAVICON; ?>?v=webgrowth-2" type="image/svg+xml">

<!-- Responsive -->
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body<?php echo $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : ''; ?>><div class="page-wrapper">
