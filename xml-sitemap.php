<?php
/**
 * Emits crawler files from the public page and article data.
 */

require_once __DIR__ . '/frontend/includes/config.php';
require_once __DIR__ . '/frontend/includes/data/content.php';
require_once __DIR__ . '/frontend/includes/content-store.php';

// Use production-managed content when Supabase is configured.
if (function_exists('content_store_configured') && content_store_configured()) {
    content_store_apply();
}

$crawlerFile = isset($_SERVER['SEO_CRAWLER_FILE'])
    ? $_SERVER['SEO_CRAWLER_FILE']
    : 'sitemap.xml';

// Robots.txt
if ($crawlerFile === 'robots.txt') {
    header('Content-Type: text/plain; charset=UTF-8');

    echo "User-agent: *\n";
    echo "Allow: /\n\n";
    echo "# Block admin and private areas\n";
    echo "Disallow: /admin/\n";
    echo "Disallow: /api/\n";
    echo "Disallow: /frontend/includes/\n";
    echo "Disallow: /storage/\n\n";
    echo "# Allow CSS, JS, images for rendering\n";
    echo "Allow: /assets/css/\n";
    echo "Allow: /assets/js/\n";
    echo "Allow: /assets/images/\n\n";
    echo "Sitemap: " . SITE_URL . "/sitemap.xml\n";

    return;
}

// XML sitemap
header('Content-Type: application/xml; charset=UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

<?php
// Static pages.
$sitemapPages = array(
    'about' => array('priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'blog' => array('priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => '2026-12-02'),
    'contact' => array('priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'disclaimer' => array('priority' => '0.3', 'changefreq' => 'yearly', 'lastmod' => '2026-12-02'),
    'faq' => array('priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'privacy-policy' => array('priority' => '0.3', 'changefreq' => 'yearly', 'lastmod' => '2026-12-02'),
    'property' => array('priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => '2026-12-02'),
    'resources' => array('priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'services' => array('priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-11-25'),
    'sitemap' => array('priority' => '0.4', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'team' => array('priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'terms-and-conditions' => array('priority' => '0.3', 'changefreq' => 'yearly', 'lastmod' => '2026-12-02'),
    'web-development' => array('priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
    'seo' => array('priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-12-02'),
);

// Homepage.
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . '/', ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod>2026-11-25</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>

<?php
// Static pages.
foreach ($sitemapPages as $page => $meta):
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . '/' . $page, ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod><?php echo htmlspecialchars($meta['lastmod'], ENT_XML1, 'UTF-8'); ?></lastmod>
        <changefreq><?php echo htmlspecialchars($meta['changefreq'], ENT_XML1, 'UTF-8'); ?></changefreq>
        <priority><?php echo htmlspecialchars($meta['priority'], ENT_XML1, 'UTF-8'); ?></priority>
    </url>
<?php endforeach; ?>

<?php
// SEO topic pages.
$seoSectionSlugs = array(
    'seo-fundamentals',
    'keyword-research',
    'on-page-seo',
    'off-page-seo',
    'technical-seo',
    'local-seo',
    'content-seo',
    'link-building',
    'google-search-console',
    'website-audit',
    'seo-tools',
    'google-indexing',
);

foreach ($seoSectionSlugs as $section):
?>
    <url>
        <loc><?php echo htmlspecialchars(seo_url($section), ENT_XML1, 'UTF-8'); ?></loc>
    </url>
<?php endforeach; ?>
<?php
// Resource category pages.
$resourceTypes = array(
    'seo-checklists',
    'web-development-guides',
    'wordpress-resources',
    'php-code-examples',
    'launch-checklist',
    'technical-seo-checklist',
    'gsc-guides',
    'performance-guides',
    'dev-tools',
    'seo-tools',
);

foreach ($resourceTypes as $resourceType):
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . '/resources/resource-' . $resourceType, ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod>2026-12-02</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
<?php endforeach; ?>

<?php
// Blog articles.
foreach ($posts as $post):
    $postLastmod = isset($post['updated']) ? $post['updated'] : $post['date'];
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . post_url($post), ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod><?php echo htmlspecialchars($postLastmod, ENT_XML1, 'UTF-8'); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
<?php endforeach; ?>

<?php
// Service detail pages.
foreach ($services as $service):
?>
    <url>
        <loc><?php echo htmlspecialchars(service_url($service), ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod>2026-12-02</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>

<?php
// Projects.
foreach ($projects as $project):
    $projectUpdated = strtotime('1 ' . $project['updated']);
    $projectLastmod = $projectUpdated !== false
        ? date('Y-m-d', $projectUpdated)
        : null;
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . '/' . project_url($project), ENT_XML1, 'UTF-8'); ?></loc>
        <?php if ($projectLastmod !== null): ?>
            <lastmod><?php echo htmlspecialchars($projectLastmod, ENT_XML1, 'UTF-8'); ?></lastmod>
        <?php endif; ?>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>

<?php
// Team member pages.
foreach ($team as $member):
?>
    <url>
        <loc><?php echo htmlspecialchars(SITE_URL . '/team/' . team_slug($member), ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod>2026-11-25</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
<?php endforeach; ?>

</urlset>
