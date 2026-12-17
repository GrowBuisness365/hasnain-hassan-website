<?php
/**
 * Primary navigation with dropdown menus for Services, Web Development, SEO and Resources.
 * Shared by desktop and mobile headers.
 */

$current = isset($current) ? $current : basename($_SERVER['PHP_SELF'], '.php');

// Determine the active section for highlighting parent items when a child page is active.
$activeSections = array(
    'index' => 'index',
    'about' => 'about',
    'services' => 'services',
    'service-detail' => 'services',
    'web-development' => 'web-development',
    'seo' => 'seo',
    'blog' => 'blog',
    'blog-detail' => 'blog',
    'resources' => 'resources',
    'contact' => 'contact',
    'privacy-policy' => 'resources',
    'terms-and-conditions' => 'resources',
    'disclaimer' => 'resources',
    'sitemap' => 'resources',
    'faq' => 'resources',
);

$activeSection = $activeSections[$current] ?? $current;

$currentQuery = array();
parse_str(isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '', $currentQuery);

$navItems = array(
    array(
        'label' => 'Home',
        'file' => SITE_URL . '/',
        'key' => 'index',
    ),
    array(
        'label' => 'About',
        'file' => SITE_URL . '/about',
        'key' => 'about',
    ),
    array(
        'label' => 'Services',
        'file' => SITE_URL . '/services',
        'key' => 'services',
        'dropdown' => array(
            array('label' => 'Website Development', 'file' => SITE_URL . '/services/service-website-development', 'icon' => 'fa-solid fa-laptop-code'),
            array('label' => 'WordPress Development', 'file' => SITE_URL . '/services/service-wordpress-development', 'icon' => 'fa-brands fa-wordpress'),
            array('label' => 'PHP Development', 'file' => SITE_URL . '/services/service-php-development', 'icon' => 'fa-solid fa-server'),
            array('label' => 'Search Engine Optimization', 'file' => SITE_URL . '/services/service-seo', 'icon' => 'fa-solid fa-magnifying-glass'),
            array('label' => 'Technical SEO', 'file' => SITE_URL . '/services/service-technical-seo', 'icon' => 'fa-solid fa-gear'),
            array('label' => 'On-Page SEO', 'file' => SITE_URL . '/services/service-on-page-seo', 'icon' => 'fa-solid fa-file-lines'),
            array('label' => 'Off-Page SEO', 'file' => SITE_URL . '/services/service-off-page-seo', 'icon' => 'fa-solid fa-link'),
            array('label' => 'Website Speed Optimization', 'file' => SITE_URL . '/services/service-website-speed-optimization', 'icon' => 'fa-solid fa-gauge-high'),
        ),
    ),
    array(
        'label' => 'Web Development',
        'file' => SITE_URL . '/web-development',
        'key' => 'web-development',
        'dropdown' => array(
            array('label' => 'PHP Development', 'file' => SITE_URL . '/web-development/web-development-php', 'icon' => 'fa-solid fa-server'),
            array('label' => 'WordPress Development', 'file' => SITE_URL . '/web-development/web-development-wordpress', 'icon' => 'fa-brands fa-wordpress'),
            array('label' => 'HTML & CSS', 'file' => SITE_URL . '/web-development/web-development-html-css', 'icon' => 'fa-solid fa-code'),
            array('label' => 'JavaScript Development', 'file' => SITE_URL . '/web-development/web-development-javascript', 'icon' => 'fa-brands fa-js'),
            array('label' => 'Frontend Development', 'file' => SITE_URL . '/web-development/web-development-frontend', 'icon' => 'fa-solid fa-window-maximize'),
            array('label' => 'Responsive Web Design', 'file' => SITE_URL . '/web-development/web-development-responsive-design', 'icon' => 'fa-solid fa-mobile-screen'),
            array('label' => 'Website Security', 'file' => SITE_URL . '/web-development/web-development-website-security', 'icon' => 'fa-solid fa-shield-halved'),
            array('label' => 'Website Performance', 'file' => SITE_URL . '/web-development/web-development-performance', 'icon' => 'fa-solid fa-gauge-high'),
        ),
    ),
    array(
        'label' => 'SEO',
        'file' => SITE_URL . '/seo',
        'key' => 'seo',
        'dropdown' => array(
            array('label' => 'SEO Fundamentals', 'file' => SITE_URL . '/seo/seo-seo-fundamentals', 'icon' => 'fa-solid fa-book-open'),
            array('label' => 'Keyword Research', 'file' => SITE_URL . '/seo/seo-keyword-research', 'icon' => 'fa-solid fa-key'),
            array('label' => 'On-Page SEO', 'file' => SITE_URL . '/seo/seo-on-page-seo', 'icon' => 'fa-solid fa-file-lines'),
            array('label' => 'Off-Page SEO', 'file' => SITE_URL . '/seo/seo-off-page-seo', 'icon' => 'fa-solid fa-link'),
            array('label' => 'Technical SEO', 'file' => SITE_URL . '/seo/seo-technical-seo', 'icon' => 'fa-solid fa-gear'),
            array('label' => 'Local SEO', 'file' => SITE_URL . '/seo/seo-local-seo', 'icon' => 'fa-solid fa-location-dot'),
            array('label' => 'Content SEO', 'file' => SITE_URL . '/seo/seo-content-seo', 'icon' => 'fa-solid fa-pen-to-square'),
            array('label' => 'Link Building', 'file' => SITE_URL . '/seo/seo-link-building', 'icon' => 'fa-solid fa-link'),
            array('label' => 'Google Search Console', 'file' => SITE_URL . '/seo/seo-google-search-console', 'icon' => 'fa-solid fa-chart-line'),
            array('label' => 'Website Audits', 'file' => SITE_URL . '/seo/seo-website-audit', 'icon' => 'fa-solid fa-clipboard-check'),
            array('label' => 'SEO Tools', 'file' => SITE_URL . '/seo/seo-seo-tools', 'icon' => 'fa-solid fa-screwdriver-wrench'),
            array('label' => 'Google Indexing', 'file' => SITE_URL . '/seo/seo-google-indexing', 'icon' => 'fa-solid fa-sitemap'),
        ),
    ),
    array(
        'label' => 'Blog',
        'file' => SITE_URL . '/blog',
        'key' => 'blog',
    ),
    array(
        'label' => 'Resources',
        'file' => SITE_URL . '/resources',
        'key' => 'resources',
        'dropdown' => array(
            array('label' => 'SEO Checklists', 'file' => SITE_URL . '/resources/resource-seo-checklists', 'icon' => 'fa-solid fa-list-check'),
            array('label' => 'Website Development Guides', 'file' => SITE_URL . '/resources/resource-web-development-guides', 'icon' => 'fa-solid fa-book-open'),
            array('label' => 'WordPress Resources', 'file' => SITE_URL . '/resources/resource-wordpress-resources', 'icon' => 'fa-brands fa-wordpress'),
            array('label' => 'PHP Code Examples', 'file' => SITE_URL . '/resources/resource-php-code-examples', 'icon' => 'fa-solid fa-file-code'),
            array('label' => 'Website Launch Checklist', 'file' => SITE_URL . '/resources/resource-launch-checklist', 'icon' => 'fa-solid fa-rocket'),
            array('label' => 'Technical SEO Checklist', 'file' => SITE_URL . '/resources/resource-technical-seo-checklist', 'icon' => 'fa-solid fa-gear'),
            array('label' => 'Google Search Console Guides', 'file' => SITE_URL . '/resources/resource-gsc-guides', 'icon' => 'fa-solid fa-chart-line'),
            array('label' => 'Website Performance Guides', 'file' => SITE_URL . '/resources/resource-performance-guides', 'icon' => 'fa-solid fa-gauge-high'),
            array('label' => 'Recommended Development Tools', 'file' => SITE_URL . '/resources/resource-dev-tools', 'icon' => 'fa-solid fa-screwdriver-wrench'),
            array('label' => 'Recommended SEO Tools', 'file' => SITE_URL . '/resources/resource-seo-tools', 'icon' => 'fa-solid fa-magnifying-glass'),
        ),
    ),
    array(
        'label' => 'Contact',
        'file' => SITE_URL . '/contact',
        'key' => 'contact',
    ),
);
?>

<ul class="hassan-nav_list">
    <?php foreach ($navItems as $item):
        $isActive = in_array(
            $current,
            isset($item['pages']) ? $item['pages'] : array($item['key']),
            true
        );

        $isSectionActive = isset($item['key']) && $item['key'] === $activeSection;
        $hasDropdown = !empty($item['dropdown']);
    ?>
    <li class="<?php echo ($isActive || $isSectionActive) ? 'is-active' : ''; ?><?php echo $hasDropdown ? ' has-dropdown' : ''; ?>">
        <a<?php echo ($isActive || $isSectionActive) ? ' aria-current="page"' : ''; ?>
            href="<?php echo htmlspecialchars($item['file'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
        </a>

        <?php if ($hasDropdown): ?>
        <details class="hassan-nav_submenu">
            <summary aria-label="<?php echo htmlspecialchars('Toggle ' . $item['label'] . ' submenu', ENT_QUOTES, 'UTF-8'); ?>">
                <span aria-hidden="true"></span>
            </summary>

            <ul class="hassan-nav_dropdown">
                <?php foreach ($item['dropdown'] as $child):
                    $childPath = (string) parse_url($child['file'], PHP_URL_PATH);

                    $childQuery = array();
                    parse_str((string) parse_url($child['file'], PHP_URL_QUERY), $childQuery);

                    $childSegments = explode('/', trim($childPath, '/'));
                    $childParent = $childSegments[0] ?? '';
                    $childSlug = $childSegments[1] ?? '';

                    $prettyChildRoutes = array(
                        'services' => array(
                            'prefix' => 'service-',
                            'page' => 'service-detail',
                            'param' => 'slug',
                        ),
                        'web-development' => array(
                            'prefix' => 'web-development-',
                            'page' => 'web-development',
                            'param' => 'section',
                        ),
                        'seo' => array(
                            'prefix' => 'seo-',
                            'page' => 'seo',
                            'param' => 'section',
                        ),
                        'resources' => array(
                            'prefix' => 'resource-',
                            'page' => 'resources',
                            'param' => 'type',
                        ),
                    );

                    $route = $prettyChildRoutes[$childParent] ?? null;

                    $childActive = $route !== null && strpos($childSlug, $route['prefix']) === 0
                        ? (
                            $current === $route['page']
                            && isset($_GET[$route['param']])
                            && $_GET[$route['param']] === substr($childSlug, strlen($route['prefix']))
                        )
                        : (
                            $current === pathinfo($childPath, PATHINFO_FILENAME)
                            && !array_diff_assoc($childQuery, $currentQuery)
                        );
                ?>
                <li<?php echo $childActive ? ' class="is-active"' : ''; ?>>
                    <a<?php echo $childActive ? ' aria-current="page"' : ''; ?>
                        href="<?php echo htmlspecialchars($child['file'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="hassan-nav_icon <?php echo htmlspecialchars($child['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                        <?php echo htmlspecialchars($child['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </details>
        <?php endif; ?>
    </li>
    <?php endforeach; ?>
</ul>
