<?php
/**
 * Service detail page. Content comes from $services in includes/data/content.php.
 */

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data/content.php';
require_once dirname(__DIR__) . '/includes/content-store.php';
content_store_apply();

/** Resolve the requested service while keeping the base URL usable. */
$requestedSlug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$service = null;
foreach ($services as $candidate) {
    if ($requestedSlug === '' && $service === null) {
        $service = $candidate;
    } elseif ($requestedSlug !== '' && $candidate['slug'] === $requestedSlug) {
        $service = $candidate;
        break;
    }
}
if ($service === null) {
    http_response_code(404);
    require dirname(__DIR__, 2) . '/not-found.php';
    exit;
}

$pageKey = 'service-detail';

$serviceSeo = array(
    'website-development' => array(
        'title' => 'Business Website Development Services',
        'description' => 'Get a custom business website built around your services, customers and goals. Explore responsive website development with Webgrowth Digital.',
    ),
    'wordpress-development' => array(
        'title' => 'Custom WordPress Development Services',
        'description' => 'Build a flexible WordPress website with custom themes, block themes and plugins, tailored to your business requirements.',
    ),
    'php-development' => array(
        'title' => 'Custom PHP Development Services',
        'description' => 'Get custom PHP development for dynamic websites and web applications, including database integration and tailored functionality.',
    ),
    'seo' => array(
        'title' => 'SEO Services for Businesses',
        'description' => 'Improve your website visibility with practical SEO services covering technical foundations, on-page optimization and search strategy.',
    ),
    'technical-seo' => array(
        'title' => 'Technical SEO Services',
        'description' => 'Identify technical SEO issues affecting crawling, indexing, site structure, page speed, canonical URLs and structured data.',
    ),
    'on-page-seo' => array(
        'title' => 'On-Page SEO Services',
        'description' => 'Improve page relevance with search-focused titles, meta descriptions, headings, internal links and useful website content.',
    ),
    'off-page-seo' => array(
        'title' => 'Off-Page SEO Services',
        'description' => 'Strengthen your website authority and search visibility through relevant off-page SEO practices and trust-building signals.',
    ),
    'website-speed-optimization' => array(
        'title' => 'Website Speed Optimization Services',
        'description' => 'Improve website loading performance, responsiveness and Core Web Vitals with practical speed optimization.',
    ),
);

$seo = isset($serviceSeo[$service['slug']])
    ? $serviceSeo[$service['slug']]
    : array(
        'title' => $service['title'],
        'description' => $service['text'],
    );

$pageTitle = $seo['title'];
$pageDesc = $seo['description'];
$schema_service_type = $service['title'];
$canonical = service_url($service);
$schema_image = $service['image'];
$crumbs = array(
    array('label' => 'Services', 'file' => 'services'),
    array('label' => $service['title']),
);

require dirname(__DIR__, 2) . '/bootstrap.php';
?>
	
<!-- Page Title -->
	<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
    <!-- End Page Title -->
	

<?php
$servicePageContent = array(
    'website-development' => array(
        'eyebrow' => 'BUSINESS WEBSITE DEVELOPMENT',
        'intro_heading' => 'Websites built around your business.',
        'intro_text' => 'Get a professional business website planned around your services, audience and business goals. We build responsive websites using an appropriate technology stack and structure the pages around what your visitors need to know.',
        'deliverables_heading' => 'The foundations of a useful business website.',
        'deliverables_intro' => 'The scope is shaped around your business, content and required functionality.',
        'features' => array(
            array('title' => 'Page structure', 'text' => 'Plan clear pages and navigation so visitors can understand your services and find relevant information.'),
            array('title' => 'Responsive development', 'text' => 'Build layouts and functionality for desktop, tablet and mobile screens.'),
            array('title' => 'Launch preparation', 'text' => 'Review content, forms, links and essential website functionality before launch.')
        ),
        'process_heading' => 'A practical path from idea to website.',
        'process_intro' => 'Work through the requirements and development stages with a clear agreed scope.',
        'steps' => array(
            array('title' => 'Discover', 'text' => 'Discuss your business, audience, website goals and requirements.'),
            array('title' => 'Plan', 'text' => 'Define the page structure, features and suitable technology.'),
            array('title' => 'Develop', 'text' => 'Build the agreed website and responsive layouts.'),
            array('title' => 'Review', 'text' => 'Check the website and address agreed refinements.')
        )
    ),

    'wordpress-development' => array(
        'eyebrow' => 'WORDPRESS DEVELOPMENT',
        'intro_heading' => 'A WordPress website you can manage.',
        'intro_text' => 'Build a flexible WordPress website around your content and business requirements. Development can include custom themes, child themes, block themes and plugins where the project needs tailored functionality.',
        'deliverables_heading' => 'WordPress development built around your needs.',
        'deliverables_intro' => 'Choose the theme, editing experience and functionality that make sense for your website.',
        'features' => array(
            array('title' => 'Custom themes', 'text' => 'Develop or adapt WordPress themes to support your brand, layouts and website requirements.'),
            array('title' => 'Block-based editing', 'text' => 'Create manageable content layouts using suitable WordPress block and editing features.'),
            array('title' => 'Custom plugins', 'text' => 'Build tailored functionality when existing plugins do not meet the project requirements.')
        ),
        'process_heading' => 'From WordPress requirements to a working website.',
        'process_intro' => 'Keep the implementation focused on maintainability, usability and the agreed functionality.',
        'steps' => array(
            array('title' => 'Assess', 'text' => 'Review your existing website, content and functionality requirements.'),
            array('title' => 'Structure', 'text' => 'Plan the theme approach, page layouts and editing requirements.'),
            array('title' => 'Build', 'text' => 'Implement the theme, templates and agreed custom functionality.'),
            array('title' => 'Test', 'text' => 'Review responsive layouts, editing workflows and website behaviour.')
        )
    ),

    'php-development' => array(
        'eyebrow' => 'CUSTOM PHP DEVELOPMENT',
        'intro_heading' => 'Custom functionality for your web application.',
        'intro_text' => 'Develop dynamic websites and web applications with PHP. Projects can include server-side functionality, database integration, forms, administrative tools and custom features based on clearly defined requirements.',
        'deliverables_heading' => 'PHP development focused on functionality.',
        'deliverables_intro' => 'The technical approach depends on the application, data and workflows involved.',
        'features' => array(
            array('title' => 'Backend functionality', 'text' => 'Implement server-side logic and application features around your requirements.'),
            array('title' => 'Database integration', 'text' => 'Connect application functionality with suitable database structures and queries.'),
            array('title' => 'Application structure', 'text' => 'Organize code and application components to support ongoing maintenance.')
        ),
        'process_heading' => 'A structured approach to custom PHP work.',
        'process_intro' => 'Define what the application needs to do before implementation begins.',
        'steps' => array(
            array('title' => 'Specify', 'text' => 'Identify required features, data, users and application workflows.'),
            array('title' => 'Design', 'text' => 'Plan the backend structure and database requirements.'),
            array('title' => 'Implement', 'text' => 'Develop the agreed PHP functionality and integrations.'),
            array('title' => 'Validate', 'text' => 'Test key workflows and review application behaviour.')
        )
    ),

    'seo' => array(
        'eyebrow' => 'SEO SERVICES',
        'intro_heading' => 'SEO built around your business goals.',
        'intro_text' => 'Improve your website visibility through practical search engine optimization. SEO work can cover technical foundations, on-page improvements, content relevance and off-page activities based on your website and target audience.',
        'deliverables_heading' => 'A joined-up approach to SEO.',
        'deliverables_intro' => 'Prioritize the areas that are relevant to your website instead of applying a one-size-fits-all checklist.',
        'features' => array(
            array('title' => 'SEO assessment', 'text' => 'Review your website and identify relevant search visibility and optimization opportunities.'),
            array('title' => 'On-page improvements', 'text' => 'Improve page titles, headings, content relevance and internal linking where needed.'),
            array('title' => 'Search priorities', 'text' => 'Organize technical, content and off-page tasks around your business objectives.')
        ),
        'process_heading' => 'A clear process for improving search visibility.',
        'process_intro' => 'Use website findings and search priorities to guide practical SEO work.',
        'steps' => array(
            array('title' => 'Review', 'text' => 'Understand the website, current content and search objectives.'),
            array('title' => 'Research', 'text' => 'Identify relevant search topics and optimization opportunities.'),
            array('title' => 'Optimize', 'text' => 'Implement agreed technical and content improvements.'),
            array('title' => 'Evaluate', 'text' => 'Review progress and identify the next useful priorities.')
        )
    ),

    'technical-seo' => array(
        'eyebrow' => 'TECHNICAL SEO',
        'intro_heading' => 'Make your website easier to crawl and understand.',
        'intro_text' => 'Technical SEO focuses on the website foundations that help search engines access, interpret and index your pages. Review issues involving crawlability, indexing, site architecture, canonical URLs, structured data and performance.',
        'deliverables_heading' => 'Technical foundations worth reviewing.',
        'deliverables_intro' => 'The review focuses on issues that are relevant to your website and its search visibility.',
        'features' => array(
            array('title' => 'Crawlability and indexing', 'text' => 'Review access to important pages, indexation signals, robots directives and XML sitemaps.'),
            array('title' => 'Site architecture', 'text' => 'Assess URL structure, internal navigation, canonical URLs and page relationships.'),
            array('title' => 'Technical performance', 'text' => 'Review loading performance, structured data and other relevant technical issues.')
        ),
        'process_heading' => 'From technical review to prioritized fixes.',
        'process_intro' => 'Identify the issues, understand their relevance and verify the agreed changes.',
        'steps' => array(
            array('title' => 'Crawl', 'text' => 'Inspect important website URLs and technical signals.'),
            array('title' => 'Diagnose', 'text' => 'Identify crawl, indexation, architecture and performance issues.'),
            array('title' => 'Prioritize', 'text' => 'Organize findings according to relevance and implementation needs.'),
            array('title' => 'Verify', 'text' => 'Check the agreed fixes and review the resulting website signals.')
        )
    ),

    'on-page-seo' => array(
        'eyebrow' => 'ON-PAGE SEO',
        'intro_heading' => 'Make every important page more relevant.',
        'intro_text' => 'Improve how individual website pages communicate their subject and meet search intent. On-page SEO can include keyword and topic alignment, useful content, page titles, meta descriptions, headings and internal links.',
        'deliverables_heading' => 'Improve the elements visitors and search engines read.',
        'deliverables_intro' => 'Focus on page-level improvements that make content clearer and more useful.',
        'features' => array(
            array('title' => 'Search intent and content', 'text' => 'Review whether important pages address the topics and questions relevant to their audience.'),
            array('title' => 'Titles and headings', 'text' => 'Improve title tags, meta descriptions and heading structure where appropriate.'),
            array('title' => 'Internal linking', 'text' => 'Create useful links between related pages and strengthen website navigation.')
        ),
        'process_heading' => 'A page-by-page optimization process.',
        'process_intro' => 'Understand each page before deciding which content and structural changes are appropriate.',
        'steps' => array(
            array('title' => 'Select', 'text' => 'Identify the important pages and their intended search topics.'),
            array('title' => 'Analyze', 'text' => 'Review content, search intent, metadata and page structure.'),
            array('title' => 'Improve', 'text' => 'Make agreed content, heading and internal-linking changes.'),
            array('title' => 'Review', 'text' => 'Check the updated pages for clarity and consistency.')
        )
    ),

    'off-page-seo' => array(
        'eyebrow' => 'OFF-PAGE SEO',
        'intro_heading' => 'Build website credibility beyond your pages.',
        'intro_text' => 'Off-page SEO considers how your website earns relevant visibility and recognition beyond its own pages. Focus on appropriate link opportunities, genuine references and brand presence rather than manipulative link-building practices.',
        'deliverables_heading' => 'Build relevance and trust responsibly.',
        'deliverables_intro' => 'Off-page activities should be relevant to your business, audience and industry.',
        'features' => array(
            array('title' => 'Backlink assessment', 'text' => 'Review existing backlinks and identify potentially relevant quality or relevance concerns.'),
            array('title' => 'Relevant opportunities', 'text' => 'Research appropriate websites and opportunities for genuine industry references.'),
            array('title' => 'Brand presence', 'text' => 'Consider relevant ways to strengthen awareness and visibility beyond your website.')
        ),
        'process_heading' => 'A thoughtful approach to off-page SEO.',
        'process_intro' => 'Prioritize relevance and sustainable practices over artificial link volume.',
        'steps' => array(
            array('title' => 'Review', 'text' => 'Assess the existing backlink profile and website context.'),
            array('title' => 'Research', 'text' => 'Identify relevant websites, audiences and outreach opportunities.'),
            array('title' => 'Develop', 'text' => 'Work on agreed activities that support genuine references and visibility.'),
            array('title' => 'Monitor', 'text' => 'Review backlink and brand visibility developments over time.')
        )
    ),

    'website-speed-optimization' => array(
        'eyebrow' => 'WEBSITE SPEED OPTIMIZATION',
        'intro_heading' => 'Make your website faster and more responsive.',
        'intro_text' => 'Improve website loading performance and user experience by identifying avoidable delays and resource bottlenecks. Optimization can cover images, scripts, stylesheets, caching, delivery and relevant Core Web Vitals.',
        'deliverables_heading' => 'Focus on the causes of slow performance.',
        'deliverables_intro' => 'Choose optimizations based on measurements and the technical setup of your website.',
        'features' => array(
            array('title' => 'Performance assessment', 'text' => 'Review loading behaviour and identify potential bottlenecks affecting important pages.'),
            array('title' => 'Resource optimization', 'text' => 'Assess images, scripts, stylesheets and other resources for practical improvements.'),
            array('title' => 'Caching and delivery', 'text' => 'Review caching and resource delivery options appropriate to the website setup.')
        ),
        'process_heading' => 'Measure, improve and test website performance.',
        'process_intro' => 'Base performance changes on observed issues and review their effects after implementation.',
        'steps' => array(
            array('title' => 'Measure', 'text' => 'Assess current page performance and relevant loading metrics.'),
            array('title' => 'Identify', 'text' => 'Find resource, rendering and delivery bottlenecks.'),
            array('title' => 'Optimize', 'text' => 'Implement suitable performance improvements.'),
            array('title' => 'Retest', 'text' => 'Measure the updated pages and review the results.')
        )
    )
);

$servicePage = isset($servicePageContent[$service['slug']])
    ? $servicePageContent[$service['slug']]
    : null;

$servicePageFaqs = array(
    'website-development' => array(
        array('q' => 'What is included in business website development?', 'a' => 'A project can include planning, page structure, responsive design, development, contact forms and launch preparation. The exact scope depends on your business requirements.'),
        array('q' => 'Can you build a website around my business requirements?', 'a' => 'Yes. The website structure, features and technology can be planned around your services, audience and goals.'),
        array('q' => 'Will my website work on mobile devices?', 'a' => 'Responsive layouts are part of the development process. Pages are checked at common mobile, tablet and desktop screen sizes.'),
        array('q' => 'Can you improve or redesign my existing website?', 'a' => 'Yes. We can review your existing website and discuss improvements to its design, structure, usability and technical setup.')
    ),

    'wordpress-development' => array(
        array('q' => 'Can you create a custom WordPress theme?', 'a' => 'Yes. WordPress themes can be developed or customized to suit your website design, content structure and functionality requirements.'),
        array('q' => 'Can you develop custom WordPress plugins?', 'a' => 'Yes. Custom plugins can provide functionality that is not adequately covered by your existing WordPress setup or available plugins.'),
        array('q' => 'Will I be able to edit my website content?', 'a' => 'WordPress provides content management tools. The editing experience can be planned around the types of pages and content your team needs to manage.'),
        array('q' => 'Can you redesign or improve an existing WordPress website?', 'a' => 'Yes. We can assess your current theme, plugins, content and structure before planning suitable improvements or a redesign.')
    ),

    'php-development' => array(
        array('q' => 'What types of projects can be built with custom PHP?', 'a' => 'PHP can support dynamic websites, custom business applications, database-driven systems, forms, dashboards and other server-side functionality.'),
        array('q' => 'Can you connect a PHP application to a database?', 'a' => 'Yes. Database integration can be included according to the application requirements, data structure and chosen database system.'),
        array('q' => 'Can you add custom functionality to an existing PHP website?', 'a' => 'Yes. The existing codebase can be reviewed to understand its structure and identify a suitable way to add or improve functionality.'),
        array('q' => 'How do you approach security in PHP development?', 'a' => 'Security considerations include input validation, access controls, safe database queries and appropriate handling of user-submitted data. The implementation depends on the project.')
    ),

    'seo' => array(
        array('q' => 'What does your SEO service cover?', 'a' => 'SEO work can include technical reviews, keyword research, on-page improvements, content recommendations and relevant off-page activities, depending on your website needs.'),
        array('q' => 'How long does SEO take to show results?', 'a' => 'SEO results vary with competition, website condition, content quality and the work required. Improvements usually need time to be crawled, evaluated and reflected in search performance.'),
        array('q' => 'Do you research keywords for my business?', 'a' => 'Keyword research can identify relevant search terms, user intent and opportunities that align with your services and target audience.'),
        array('q' => 'Can you work on an existing website instead of rebuilding it?', 'a' => 'Yes. An initial review can identify SEO improvements that may be made within your existing website and highlight any technical limitations.')
    ),

    'technical-seo' => array(
        array('q' => 'What is included in a technical SEO audit?', 'a' => 'A technical review can examine crawling, indexing, site architecture, redirects, canonical URLs, sitemaps, structured data and page performance.'),
        array('q' => 'Can you investigate why pages are not indexed by Google?', 'a' => 'Yes. The review can examine indexing signals, crawl access, page status, canonical settings and other technical factors that may affect indexation.'),
        array('q' => 'Do you check Core Web Vitals?', 'a' => 'Relevant Core Web Vitals and page performance indicators can be reviewed to identify potential user experience and loading issues.'),
        array('q' => 'Will you help fix the technical SEO issues you find?', 'a' => 'The findings can be organized by priority, and suitable fixes can be discussed and scoped according to your website platform and access.')
    ),

    'on-page-seo' => array(
        array('q' => 'What elements are covered by on-page SEO?', 'a' => 'On-page SEO can cover page titles, meta descriptions, headings, content relevance, search intent, image descriptions and internal links.'),
        array('q' => 'Do you optimize existing website content?', 'a' => 'Yes. Existing pages can be reviewed for relevance, clarity, completeness and alignment with the searches your intended audience makes.'),
        array('q' => 'How do you choose keywords for a page?', 'a' => 'Keyword selection considers the page topic, search intent, relevance to your services and the needs of your target audience.'),
        array('q' => 'Should every page target a different keyword?', 'a' => 'Important pages should have clear, distinct purposes. Related terms can appear naturally, but pages should avoid competing with each other for the same search intent.')
    ),

    'off-page-seo' => array(
        array('q' => 'What is off-page SEO?', 'a' => 'Off-page SEO covers activities beyond your website that can support its visibility and credibility, including relevant references, brand mentions and backlinks.'),
        array('q' => 'Are all backlinks beneficial for SEO?', 'a' => 'No. Relevance, context and quality matter more than simply accumulating links. Artificial or manipulative link practices can create risks.'),
        array('q' => 'How do you assess an existing backlink profile?', 'a' => 'A review can consider linking websites, relevance, link patterns and potentially concerning signals to help identify areas that deserve further investigation.'),
        array('q' => 'Can off-page SEO guarantee higher rankings?', 'a' => 'No. Search rankings depend on many factors outside any single activity. Off-page work should focus on relevant visibility and sustainable practices rather than ranking guarantees.')
    ),

    'website-speed-optimization' => array(
        array('q' => 'What can make a website load slowly?', 'a' => 'Common causes include large images, excessive scripts, unoptimized stylesheets, slow server responses, inefficient code and unsuitable caching settings.'),
        array('q' => 'Do you optimize images and other website resources?', 'a' => 'Yes. Image sizes, formats, scripts, stylesheets and other resources can be reviewed for practical performance improvements.'),
        array('q' => 'Can website speed optimization improve Core Web Vitals?', 'a' => 'Suitable changes may improve relevant Core Web Vitals measurements, but results depend on the underlying issues, website setup and real-world conditions.'),
        array('q' => 'Will speed optimization affect my website design or functionality?', 'a' => 'Optimization should preserve the intended design and functionality. Changes should be tested to check that important pages and features continue to work correctly.')
    )
);


$servicePage['faqs'] = isset($servicePageFaqs[$service['slug']])
    ? $servicePageFaqs[$service['slug']]
    : array();

/** Related services and articles for each service detail page. */
$relatedContentMap = array(
    'website-development' => array(
        'services' => array('wordpress-development', 'php-development'),
        'posts' => array('responsive-web-design-wordpress', 'semantic-html-for-better-seo'),
    ),
    'wordpress-development' => array(
        'services' => array('website-development', 'php-development'),
        'posts' => array('wordpress-theme-development-best-practices', 'wordpress-block-theme-development', 'custom-wordpress-plugin-development'),
    ),
    'php-development' => array(
        'services' => array('website-development', 'wordpress-development'),
        'posts' => array('wordpress-theme-development-best-practices', 'custom-wordpress-plugin-development'),
    ),
    'seo' => array(
        'services' => array('technical-seo', 'on-page-seo', 'off-page-seo'),
        'posts' => array('technical-seo-audit-checklist-2026', 'on-page-seo-content-optimization', 'local-seo-for-small-business'),
    ),
    'technical-seo' => array(
        'services' => array('seo', 'website-speed-optimization'),
        'posts' => array('technical-seo-audit-checklist-2026', 'core-web-vitals-wordpress', 'seo-friendly-url-structure'),
    ),
    'on-page-seo' => array(
        'services' => array('seo', 'technical-seo'),
        'posts' => array('on-page-seo-content-optimization', 'semantic-html-for-better-seo', 'seo-friendly-url-structure'),
    ),
    'off-page-seo' => array(
        'services' => array('seo', 'on-page-seo'),
        'posts' => array('local-seo-for-small-business'),
    ),
    'website-speed-optimization' => array(
        'services' => array('technical-seo', 'website-development'),
        'posts' => array('wordpress-performance-optimization', 'core-web-vitals-wordpress'),
    ),
);

$relatedServices = array();
$relatedPosts = array();

if (isset($relatedContentMap[$service['slug']])) {
    $relatedConfig = $relatedContentMap[$service['slug']];

    foreach ($services as $relatedService) {
        if (
            $relatedService['slug'] !== $service['slug']
            && in_array($relatedService['slug'], $relatedConfig['services'], true)
        ) {
            $relatedServices[] = $relatedService;
        }
    }

    foreach ($posts as $relatedPost) {
        if (in_array($relatedPost['slug'], $relatedConfig['posts'], true)) {
            $relatedPosts[] = $relatedPost;
        }
    }
}
?>


<main class="he-page-theme">
    <section class="he-about-intro">
        <div class="auto-container he-about-intro_grid">
            <div class="he-service-detail_visual">
                <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" fetchpriority="high" decoding="async">
            </div>
            <div class="he-about-copy">
                <p class="he-overline"><?php echo htmlspecialchars($servicePage['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h2><?php echo htmlspecialchars($servicePage['intro_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p><?php echo htmlspecialchars($servicePage['intro_text'], ENT_QUOTES, 'UTF-8'); ?></p>
                <a class="he-green-link" href="<?php echo SITE_URL; ?>/contact#contact-form">Discuss this service <span aria-hidden="true">&#8594;</span></a>
            </div>
        </div>
    </section>

    <section class="he-service-catalog" aria-labelledby="service-includes-title">
        <div class="auto-container">
            <div class="he-catalog-heading">
                <div>
                    <p class="he-overline">WHAT TO EXPECT</p>
                    <h2 id="service-includes-title"><?php echo htmlspecialchars($servicePage['deliverables_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>
                <p><?php echo htmlspecialchars($servicePage['deliverables_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="he-catalog-grid">
                <?php foreach ($servicePage['features'] as $index => $feature): ?>
                    <article class="he-catalog-card">
                        <p class="he-card-step"><?php echo sprintf('%02d', $index + 1); ?></p>
                        <h3><?php echo htmlspecialchars($feature['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($feature['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="he-approach-band" aria-labelledby="service-process-title">
        <div class="auto-container">
            <div class="he-band-heading">
                <div>
                    <p class="he-overline">HOW WE WORK</p>
                    <h2 id="service-process-title"><?php echo htmlspecialchars($servicePage['process_heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>
                <p><?php echo htmlspecialchars($servicePage['process_intro'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="he-approach-grid">
                <?php foreach ($servicePage['steps'] as $index => $step): ?>
                    <article>
                        <span><?php echo sprintf('%02d', $index + 1); ?></span>
                        <h3><?php echo htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($step['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <?php if (!empty($relatedServices) || !empty($relatedPosts)): ?>
        <section class="he-service-catalog" id="related-resources" aria-labelledby="related-resources-title">
            <div class="auto-container">
                <div class="he-catalog-heading">
                    <div>
                        <p class="he-overline">EXPLORE MORE</p>
                        <h2 id="related-resources-title">Related services and resources.</h2>
                    </div>
                    <p>Explore related development services and practical articles to learn more about your website requirements.</p>
                </div>

                <div class="he-related-layout">
                    <?php if (!empty($relatedServices)): ?>
                        <div class="he-related-column he-related-services">
                            <div class="he-catalog-heading">
                                <div>
                                    <p class="he-overline">RELATED SERVICES</p>
                                    <h3>Related services</h3>
                                </div>
                            </div>

                            <div class="he-catalog-grid">
                                <?php foreach ($relatedServices as $relatedService): ?>
                                    <article class="he-catalog-card">
                                        <p class="he-card-step">RELATED SERVICE</p>
                                        <h3>
                                            <a href="<?php echo htmlspecialchars(service_url($relatedService), ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars($relatedService['title'], ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h3>
                                        <p><?php echo htmlspecialchars($relatedService['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <a href="<?php echo htmlspecialchars(service_url($relatedService), ENT_QUOTES, 'UTF-8'); ?>">
                                            Explore service <span aria-hidden="true">&#8594;</span>
                                        </a>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($relatedPosts)): ?>
                        <div class="he-related-column he-related-articles">
                            <div class="he-catalog-heading">
                                <div>
                                    <p class="he-overline">FROM THE BLOG</p>
                                    <h3>Helpful articles and guides.</h3>
                                </div>
                            </div>

                            <div class="he-catalog-grid">
                                <?php foreach ($relatedPosts as $relatedPost): ?>
                                    <article class="he-catalog-card">
                                        <p class="he-card-step">
                                            <?php echo htmlspecialchars($relatedPost['category'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                        <h3>
                                            <a href="<?php echo htmlspecialchars(SITE_URL . post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h3>
                                        <p><?php echo htmlspecialchars($relatedPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <a href="<?php echo htmlspecialchars(SITE_URL . post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">
                                            Read article <span aria-hidden="true">&#8594;</span>
                                        </a>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<section class="he-home-faq" id="service-faq" aria-labelledby="service-faq-title">
	<div class="auto-container he-home-faq_grid">
		<div>
			<p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
			<h2 id="service-faq-title">
				Questions about <?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?>.
			</h2>
			<p>Find answers to common questions about this service. Have another question? Get in touch to discuss your requirements.</p>
			<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact#contact-form">
				Ask about this service <span aria-hidden="true">&#8594;</span>
			</a>
		</div>

		<div class="hassan-faq-list">
			<?php foreach ($servicePage['faqs'] as $index => $entry): ?>
				<details class="hassan-faq-item"<?php echo $index === 0 ? ' open' : ''; ?>>
					<summary><?php echo htmlspecialchars($entry['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
					<p><?php echo htmlspecialchars($entry['a'], ENT_QUOTES, 'UTF-8'); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

    <?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
