
<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data/content.php';

$pageKey = 'resources';
$section = isset($_GET['type']) ? trim((string) $_GET['type']) : '';
$crumbs = array(array('label' => 'Resources', 'file' => 'resources'));

$resourceTypes = array(
    'seo-checklists' => array(
        'title' => 'SEO Checklists',
        'description' => 'Practical checklists for technical, on-page, and off-page SEO audits.',
        'items' => array(
            array('title' => 'Technical SEO Checklist', 'desc' => 'Crawlability, indexability, site speed, structured data, and Core Web Vitals.'),
            array('title' => 'On-Page SEO Checklist', 'desc' => 'Title tags, meta descriptions, headings, content quality, and internal links.'),
            array('title' => 'Off-Page SEO Checklist', 'desc' => 'Backlink quality, local citations, brand mentions, and review management.'),
            array('title' => 'Local SEO Checklist', 'desc' => 'Google Business Profile, NAP consistency, location pages, and local keywords.'),
        ),
    ),
    'web-development-guides' => array(
        'title' => 'Website Development Guides',
        'description' => 'Comprehensive guides for building modern, responsive websites.',
        'items' => array(
            array('title' => 'PHP Development Guide', 'desc' => 'Server-side development with modern PHP standards and practices.'),
            array('title' => 'WordPress Development Guide', 'desc' => 'Child themes, block themes, custom plugins, and WordPress best practices.'),
            array('title' => 'HTML & CSS Guide', 'desc' => 'Semantic HTML5 and modern CSS for accessible, well-structured pages.'),
            array('title' => 'Responsive Design Guide', 'desc' => 'Mobile-first layouts that work on every screen size.'),
        ),
    ),
    'wordpress-resources' => array(
        'title' => 'WordPress Resources',
        'description' => 'Theme development, plugin best practices, and WordPress optimization.',
        'items' => array(
            array('title' => 'Theme Development Best Practices', 'desc' => 'Clean, maintainable WordPress themes using template hierarchy and child themes.'),
            array('title' => 'Custom Plugin Development', 'desc' => 'Extending WordPress safely with hooks, admin settings, and security best practices.'),
            array('title' => 'Performance Optimization', 'desc' => 'Caching, image optimization, database cleanup, and lightweight theme choices.'),
            array('title' => 'Security Hardening', 'desc' => 'Protecting WordPress sites from common attacks and vulnerabilities.'),
        ),
    ),
    'php-code-examples' => array(
        'title' => 'PHP Code Examples',
        'description' => 'Practical PHP snippets and patterns for common development tasks.',
        'items' => array(
            array('title' => 'Database Connection', 'desc' => 'Secure PDO connection with prepared statements.'),
            array('title' => 'Form Handling', 'desc' => 'Validating and sanitizing user input with CSRF protection.'),
            array('title' => 'File Upload', 'desc' => 'Secure file upload with type validation and storage.'),
            array('title' => 'API Integration', 'desc' => 'Consuming REST APIs with cURL and error handling.'),
        ),
    ),
    'launch-checklist' => array(
        'title' => 'Website Launch Checklist',
        'description' => 'Everything you need before launching a new website.',
        'items' => array(
            array('title' => 'Pre-Launch', 'desc' => 'Testing, content review, analytics setup, and backup verification.'),
            array('title' => 'Launch Day', 'desc' => 'DNS configuration, SSL certificate, monitoring setup, and announcement.'),
            array('title' => 'Post-Launch', 'desc' => 'Search Console submission, sitemap upload, and performance monitoring.'),
        ),
    ),
    'technical-seo-checklist' => array(
        'title' => 'Technical SEO Checklist',
        'description' => 'A checklist for auditing and fixing technical SEO issues.',
        'items' => array(
            array('title' => 'Crawlability', 'desc' => 'Robots.txt, XML sitemap, crawl budget, and redirect chains.'),
            array('title' => 'Indexability', 'desc' => 'Canonical tags, noindex tags, and duplicate content.'),
            array('title' => 'Site Speed', 'desc' => 'Core Web Vitals, image optimization, and caching.'),
            array('title' => 'Mobile Usability', 'desc' => 'Responsive design, touch targets, and mobile page speed.'),
        ),
    ),
    'gsc-guides' => array(
        'title' => 'Google Search Console Guides',
        'description' => 'Using Google Search Console for monitoring and improving search visibility.',
        'items' => array(
            array('title' => 'Getting Started', 'desc' => 'Verifying ownership, submitting sitemaps, and understanding the dashboard.'),
            array('title' => 'Performance Report', 'desc' => 'Analyzing queries, pages, countries, and devices.'),
            array('title' => 'Coverage Issues', 'desc' => 'Fixing indexing errors, excluded pages, and valid pages.'),
            array('title' => 'Core Web Vitals', 'desc' => 'Monitoring LCP, INP, and CLS for better rankings.'),
        ),
    ),
    'performance-guides' => array(
        'title' => 'Website Performance Guides',
        'description' => 'Optimizing page load speed and Core Web Vitals.',
        'items' => array(
            array('title' => 'Image Optimization', 'desc' => 'Modern formats, lazy loading, and responsive images.'),
            array('title' => 'Caching Strategies', 'desc' => 'Browser caching, CDN, and server-side caching.'),
            array('title' => 'Core Web Vitals', 'desc' => 'LCP, INP, and CLS measurement and improvement.'),
            array('title' => 'Code Optimization', 'desc' => 'CSS/JS minification, code splitting, and critical CSS.'),
        ),
    ),
    'dev-tools' => array(
        'title' => 'Recommended Development Tools',
        'description' => 'Tools for coding, debugging, testing, and deployment.',
        'items' => array(
            array('title' => 'Code Editors', 'desc' => 'VS Code, PHPStorm, and lightweight editors for web development.'),
            array('title' => 'Version Control', 'desc' => 'Git repositories, branching strategies, and deployment workflows.'),
            array('title' => 'Browser DevTools', 'desc' => 'Inspecting elements, debugging JavaScript, and analyzing network requests.'),
            array('title' => 'Testing Tools', 'desc' => 'Unit testing, integration testing, and accessibility testing.'),
        ),
    ),
    'seo-tools' => array(
        'title' => 'Recommended SEO Tools',
        'description' => 'Tools for keyword research, audits, rank tracking, and performance monitoring.',
        'items' => array(
            array('title' => 'Keyword Research', 'desc' => 'Finding search terms with the right volume and intent.'),
            array('title' => 'Site Audits', 'desc' => 'Crawling websites to find technical SEO issues.'),
            array('title' => 'Rank Tracking', 'desc' => 'Monitoring keyword positions over time.'),
            array('title' => 'Analytics', 'desc' => 'Measuring traffic, conversions, and user behavior.'),
        ),
    ),
);

/**
 * Extra guide sections for each resource sub page (benefits + FAQs + related reading).
 * Rendered through components/guide-sections.php so every page shares one design.
 */
$resourceSectionGuide = array(
    'seo-checklists' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Nothing overlooked', 'text' => 'A structured checklist keeps every audit consistent.'),
            array('icon' => 'fa fa-clock-o', 'title' => 'Faster audits', 'text' => 'Work through a proven order instead of guessing what to check next.'),
            array('icon' => 'fa fa-shield', 'title' => 'Fewer mistakes', 'text' => 'Repeatable steps reduce the chance of missing a critical fix.'),
        ),
        'faqs' => array(
            array('q' => 'Who are these checklists for?', 'a' => 'They suit website owners, marketers, and developers who want a repeatable way to audit and improve a site.'),
            array('q' => 'How often should I run the checklists?', 'a' => 'Run the full set before a launch or redesign, then review the key items every few months.'),
            array('q' => 'Can I use these checklists for any website?', 'a' => 'Yes. The items are platform-neutral, though some steps differ slightly for WordPress or custom builds.'),
        ),
        'related' => array('technical-seo-audit-checklist-2026', 'on-page-seo-content-optimization'),
    ),
    'web-development-guides' => array(
        'benefits' => array(
            array('icon' => 'fa fa-code', 'title' => 'Practical examples', 'text' => 'Guides focus on techniques you can apply to real projects.'),
            array('icon' => 'fa fa-cogs', 'title' => 'Modern standards', 'text' => 'Content reflects current PHP, CSS, and JavaScript practice.'),
            array('icon' => 'fa fa-refresh', 'title' => 'Stay current', 'text' => 'Reference material for the parts of development that change often.'),
        ),
        'faqs' => array(
            array('q' => 'Are these guides beginner-friendly?', 'a' => 'They range from fundamentals to advanced patterns, so there is an entry point for most skill levels.'),
            array('q' => 'Which platform do the guides target?', 'a' => 'Most examples are platform-neutral or note where WordPress and custom builds differ.'),
            array('q' => 'How current are the guides?', 'a' => 'They follow modern web standards and are updated as common practice changes.'),
        ),
        'related' => array('semantic-html-for-better-seo', 'responsive-web-design-wordpress'),
    ),
    'wordpress-resources' => array(
        'benefits' => array(
            array('icon' => 'fa fa-cogs', 'title' => 'Clean, maintainable code', 'text' => 'Follow theme and plugin practices that are easy to update.'),
            array('icon' => 'fa fa-shield', 'title' => 'Security minded', 'text' => 'Guidance that avoids common WordPress vulnerabilities.'),
            array('icon' => 'fa fa-bolt', 'title' => 'Better performance', 'text' => 'Lightweight approaches that keep sites fast.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need coding experience?', 'a' => 'A basic understanding of PHP and WordPress helps, but the resources explain the reasoning behind each step.'),
            array('q' => 'Do these cover both themes and plugins?', 'a' => 'Yes. The resources span theme development, plugins, performance, and security.'),
            array('q' => 'Are these suitable for client projects?', 'a' => 'They are written with maintainable, production-ready practices in mind.'),
        ),
        'related' => array('wordpress-theme-development-best-practices', 'wordpress-security-hardening'),
    ),
    'php-code-examples' => array(
        'benefits' => array(
            array('icon' => 'fa fa-code', 'title' => 'Copy-ready patterns', 'text' => 'Snippets you can adapt to common development tasks.'),
            array('icon' => 'fa fa-shield', 'title' => 'Secure by default', 'text' => 'Examples use prepared statements and input validation.'),
            array('icon' => 'fa fa-cogs', 'title' => 'Clean structure', 'text' => 'Code that is readable and easy to extend.'),
        ),
        'faqs' => array(
            array('q' => 'Which PHP version do the examples target?', 'a' => 'They follow modern PHP practice and work with currently supported PHP versions.'),
            array('q' => 'Can I use the examples in production?', 'a' => 'They are practical starting points. Review and adapt them to your project before deploying.'),
            array('q' => 'Do the examples include security?', 'a' => 'Yes. Validation and prepared statements are built into the examples.'),
        ),
        'related' => array('wordpress-theme-development-best-practices', 'custom-wordpress-plugin-development'),
    ),
    'launch-checklist' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Nothing missed', 'text' => 'A clear list of what to verify before going live.'),
            array('icon' => 'fa fa-shield', 'title' => 'Safer launches', 'text' => 'Backups, SSL, and monitoring are checked in advance.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'A stronger start', 'text' => 'Analytics and Search Console are set up from day one.'),
        ),
        'faqs' => array(
            array('q' => 'When should I use the launch checklist?', 'a' => 'Start it during final testing and work through it in the days before launch.'),
            array('q' => 'Does it cover SEO?', 'a' => 'Yes. Sitemaps, Search Console, and indexing checks are included.'),
            array('q' => 'What about after launch?', 'a' => 'The checklist includes post-launch monitoring and submission tasks.'),
        ),
        'related' => array('seo-friendly-url-structure', 'technical-seo-audit-checklist-2026'),
    ),
    'technical-seo-checklist' => array(
        'benefits' => array(
            array('icon' => 'fa fa-cogs', 'title' => 'Focused on fundamentals', 'text' => 'Crawlability, indexing, and speed in one place.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Performance aware', 'text' => 'Core Web Vitals checked alongside technical fixes.'),
            array('icon' => 'fa fa-check', 'title' => 'Prioritised', 'text' => 'Items ordered so the highest-impact fixes come first.'),
        ),
        'faqs' => array(
            array('q' => 'How is this different from the general SEO checklist?', 'a' => 'This one focuses specifically on technical factors such as crawling, indexing, and speed.'),
            array('q' => 'How do I prioritise the items?', 'a' => 'Start with anything blocking crawling or indexing, then move to speed and mobile usability.'),
            array('q' => 'Do I need special tools?', 'a' => 'Google Search Console and a site crawler cover most of the checklist.'),
        ),
        'related' => array('technical-seo-audit-checklist-2026', 'core-web-vitals-wordpress'),
    ),
    'gsc-guides' => array(
        'benefits' => array(
            array('icon' => 'fa fa-search', 'title' => 'Understand the data', 'text' => 'Make sense of queries, pages, and coverage reports.'),
            array('icon' => 'fa fa-bolt', 'title' => 'Fix issues faster', 'text' => 'Find and resolve indexing problems quickly.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Track progress', 'text' => 'Use performance data to guide content decisions.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need Search Console to rank well?', 'a' => 'It is not required, but it is the most direct source of data from Google and is free to use.'),
            array('q' => 'What is the Coverage report?', 'a' => 'It shows which pages Google has indexed and which were excluded, along with the reason.'),
            array('q' => 'How often should I check it?', 'a' => 'Review performance monthly and coverage after publishing or changing pages.'),
        ),
        'related' => array('technical-seo-audit-checklist-2026', 'seo-friendly-url-structure'),
    ),
    'performance-guides' => array(
        'benefits' => array(
            array('icon' => 'fa fa-bolt', 'title' => 'Faster pages', 'text' => 'Techniques that reduce load time for real users.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Better Core Web Vitals', 'text' => 'Guidance aimed at LCP, INP, and CLS.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Better results', 'text' => 'Faster sites tend to rank and convert better.'),
        ),
        'faqs' => array(
            array('q' => 'What are Core Web Vitals?', 'a' => 'A set of real-world performance metrics that measure loading, interactivity, and visual stability.'),
            array('q' => 'What should I optimise first?', 'a' => 'Start with images and render-blocking resources, then move to caching and code splitting.'),
            array('q' => 'Does a CDN help?', 'a' => 'Often. A CDN reduces latency for visitors far from your server, but fix the basics first.'),
        ),
        'related' => array('core-web-vitals-wordpress', 'wordpress-performance-optimization'),
    ),
    'dev-tools' => array(
        'benefits' => array(
            array('icon' => 'fa fa-cogs', 'title' => 'A solid toolkit', 'text' => 'Editors, version control, and testing in one list.'),
            array('icon' => 'fa fa-code', 'title' => 'A better workflow', 'text' => 'Tools that improve how you write and ship code.'),
            array('icon' => 'fa fa-shield', 'title' => 'Fewer mistakes', 'text' => 'Testing and review tools catch problems early.'),
        ),
        'faqs' => array(
            array('q' => 'Are these tools free?', 'a' => 'Many are free or have free tiers; a few professional tools are paid.'),
            array('q' => 'Which editor should I choose?', 'a' => 'Pick one you are comfortable with. VS Code and PHPStorm are both common for web work.'),
            array('q' => 'Do I need version control?', 'a' => 'Yes. Git is essential for tracking changes and collaborating safely.'),
        ),
        'related' => array('custom-wordpress-plugin-development', 'semantic-html-for-better-seo'),
    ),
    'seo-tools' => array(
        'benefits' => array(
            array('icon' => 'fa fa-search', 'title' => 'Find the right data', 'text' => 'Tools grouped by the job they do best.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Track performance', 'text' => 'Keep an eye on rankings and traffic over time.'),
            array('icon' => 'fa fa-clock-o', 'title' => 'Save time', 'text' => 'Automate repetitive research and reporting.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need paid SEO tools?', 'a' => 'Not to start. Search Console and Analytics cover the essentials; add paid tools as needs grow.'),
            array('q' => 'Which is best for keyword research?', 'a' => 'The best tool is the one whose data you will act on. Many teams mix free and paid options.'),
            array('q' => 'How many tools do I need?', 'a' => 'Keep it small: one research tool, one crawler, and Search Console cover most work.'),
        ),
        'related' => array('technical-seo-audit-checklist-2026', 'on-page-seo-content-optimization'),
    ),
);

/** Guide sections for the Resources hub page. */
$resourceHubGuide = array(
    'process' => array(
        'overline' => 'HOW TO USE THIS LIBRARY',
        'title' => 'A simple way to',
        'accent' => 'get started.',
        'intro' => 'Browse by topic, work through the checklists, then apply the guides to your own project.',
        'steps' => array(
            array('title' => 'Pick your topic', 'text' => 'Start with the area you are working on, whether that is SEO, development, or performance.'),
            array('title' => 'Work the checklists', 'text' => 'Use the checklists to find issues and confirm nothing important is missed.'),
            array('title' => 'Apply the guides', 'text' => 'Follow the guides to implement fixes and improvements step by step.'),
            array('title' => 'Keep learning', 'text' => 'Return to the journal for new articles as your needs change.'),
        ),
    ),
    'benefits' => array(
        'overline' => 'WHY THESE RESOURCES',
        'title' => 'Built to be',
        'accent' => 'useful.',
        'intro' => 'Every resource is written to be practical, current, and easy to act on, whether you build sites yourself or work with a developer.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'Browse articles',
        'items' => array(
            array('icon' => 'fa fa-check', 'title' => 'Practical, not theoretical', 'text' => 'Each resource focuses on steps you can apply to a real website.'),
            array('icon' => 'fa fa-cogs', 'title' => 'Modern practice', 'text' => 'Content reflects current tools, standards, and search behaviour.'),
            array('icon' => 'fa fa-refresh', 'title' => 'Kept relevant', 'text' => 'Resources are reviewed and refreshed as common practice changes.'),
            array('icon' => 'fa fa-users', 'title' => 'For every role', 'text' => 'Useful whether you are a business owner, marketer, or developer.'),
        ),
    ),
    'related' => array('technical-seo-audit-checklist-2026', 'wordpress-theme-development-best-practices', 'core-web-vitals-wordpress'),
    'faqs' => array(
        'overline' => 'COMMON QUESTIONS',
        'title' => 'Resource library questions.',
        'intro' => 'How the library is organised and how to make the most of it.',
        'link' => SITE_URL . '/contact',
        'linkLabel' => 'Ask a question',
        'items' => array(
            array('q' => 'Are the resources free to use?', 'a' => 'Yes. The guides and checklists are free to read and apply to your own projects.'),
            array('q' => 'How are resources organised?', 'a' => 'They are grouped by topic, from SEO checklists and development guides to tools and launch checklists.'),
            array('q' => 'Can you help me apply them?', 'a' => 'Yes. If you would prefer help implementing improvements, get in touch and we can scope the work.'),
            array('q' => 'How often is new content added?', 'a' => 'New articles and resources are added regularly through the journal.'),
        ),
    ),
);

if ($section !== '' && !isset($resourceTypes[$section])) {
    http_response_code(404);
    require dirname(__DIR__, 2) . '/not-found.php';
    exit;
}
if ($section !== '' && isset($resourceTypes[$section])) {
    $typeData = $resourceTypes[$section];
    $pageTitle = $typeData['title'];
    $pageDesc = $typeData['description'];
    $canonical = resource_url($section);
} else {
    $section = '';
    $pageTitle = 'Resource Library';
    $pageDesc = 'Practical resources for developers, SEO practitioners, and website owners: checklists, guides, code examples, and tool recommendations.';
    $canonical = SITE_URL . '/resources';
}

/**
 * Build the shared guide sections (Home / About / Services style).
 * Hub pages use the hub guide; sub pages use their own benefits + FAQs.
 */
$guideProcess = array();
$guideBenefits = array();
$guideRelated = array();
$guideFaqs = array();

/** Resolve a list of article slugs into full post arrays. */
$guidePostLookup = function ($slugs) use ($posts) {
    $found = array();
    foreach ((array) $slugs as $slug) {
        foreach ($posts as $candidate) {
            if ($candidate['slug'] === $slug) {
                $found[] = $candidate;
                break;
            }
        }
    }
    return $found;
};

if ($section === '') {
    $guideProcess = $resourceHubGuide['process'];
    $guideBenefits = $resourceHubGuide['benefits'];
    $guideFaqs = $resourceHubGuide['faqs'];
    $guideRelated = array(
        'overline' => 'FROM THE JOURNAL',
        'title' => 'More',
        'accent' => 'reading.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'All articles',
        'posts' => $guidePostLookup($resourceHubGuide['related']),
    );
} else {
    $sectionGuide = isset($resourceSectionGuide[$section]) ? $resourceSectionGuide[$section] : array();

    $guideBenefits = array(
        'overline' => 'WHY THESE RESOURCES',
        'title' => $typeData['title'],
        'accent' => 'at a glance.',
        'intro' => $typeData['description'],
        'items' => isset($sectionGuide['benefits']) ? $sectionGuide['benefits'] : array(),
    );
    $guideRelated = array(
        'overline' => 'KEEP READING',
        'title' => 'Related',
        'accent' => 'articles.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'All articles',
        'posts' => $guidePostLookup(isset($sectionGuide['related']) ? $sectionGuide['related'] : array()),
    );
    $guideFaqs = array(
        'overline' => 'COMMON QUESTIONS',
        'title' => 'Questions about ' . $typeData['title'] . '.',
        'intro' => 'Quick answers about this resource collection.',
        'link' => SITE_URL . '/contact',
        'linkLabel' => 'Ask a question',
        'items' => isset($sectionGuide['faqs']) ? $sectionGuide['faqs'] : array(),
    );
}

require dirname(__DIR__, 2) . '/bootstrap.php';
?>


<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme">
    <?php if ($section === ''): ?>
    <!-- Hub page -->
    <section class="he-service-catalog" aria-labelledby="resources-hub-title">
        <div class="auto-container">
            <div class="he-catalog-heading">
                <div>
                    <p class="he-overline">RESOURCE LIBRARY</p>
                    <h2 id="resources-hub-title">Practical <span class="he-h2-accent">tools and</span> guides.</h2>
                </div>
                <p>SEO checklists, web development guides, WordPress resources, PHP code examples, and more for developers and website owners.</p>
            </div>
            <div class="he-type-grid">
                <?php foreach ($resourceTypes as $key => $data): ?>
                <article class="he-type-card">
                    <h3><?php echo htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($data['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="he-green-link" href="<?php echo htmlspecialchars(resource_url($key), ENT_QUOTES, 'UTF-8'); ?>">Browse <span aria-hidden="true">&#8594;</span></a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Home / About / Services style sections -->
    <?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>
    <?php else: ?>
    <!-- Subpage -->
    <section class="he-about-intro">
        <div class="auto-container">
            <p class="he-overline"><?php echo htmlspecialchars($typeData['title'], ENT_QUOTES, 'UTF-8'); ?></p>
            <h2>Explore this <span class="he-h2-accent">resource collection.</span></h2>
            <p><?php echo htmlspecialchars($typeData['description'], ENT_QUOTES, 'UTF-8'); ?></p>

            <div class="he-item-grid">
                <?php foreach ($typeData['items'] as $item): ?>
                <article class="he-item-card">
                    <h3><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Home / About / Services style sections -->
    <?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>

    <section class="he-about-intro">
        <div class="auto-container">
            <a class="he-pill-button" href="<?php echo htmlspecialchars(SITE_URL . '/resources', ENT_QUOTES, 'UTF-8'); ?>">
                <span>Back to resource library</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($section === ''): include dirname(__DIR__) . '/components/page-cta.php'; endif; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
