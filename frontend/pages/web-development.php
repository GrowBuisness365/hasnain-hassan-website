<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data/content.php';

$pageKey = 'web-development';
$section = isset($_GET['section']) ? trim((string) $_GET['section']) : '';
$crumbs = array(array('label' => 'Web Development', 'file' => 'web-development'));

$webDevSections = array(
    'php' => array(
        'title' => 'PHP Development',
        'intro' => 'Server-side development with PHP for dynamic, database-driven web applications.',
        'problems' => 'Many websites rely on outdated PHP versions, insecure coding practices, and monolithic codebases that are hard to maintain.',
        'details' => 'PHP remains one of the most widely used server-side languages. Modern PHP (8.x) offers typed properties, match expressions, JIT compilation, and strong typing. I build applications using current PHP standards with Composer dependency management, PSR autoloading, and secure coding practices.',
        'process' => 'Requirements gathering → Architecture design → Development with modern PHP standards → Testing → Deployment → Maintenance',
        'benefits' => 'Fast execution, extensive ecosystem, affordable hosting, and a large talent pool make PHP a practical choice for many web projects.',
        'related' => array('custom-wordpress-plugin-development', 'wordpress-security-hardening', 'wordpress-performance-optimization'),
    ),
    'wordpress' => array(
        'title' => 'WordPress Development',
        'intro' => 'Flexible WordPress websites built around your business needs using child themes, block themes, and custom plugins.',
        'problems' => 'WordPress sites often suffer from bloated themes, too many plugins, poor performance, and security vulnerabilities from outdated components.',
        'details' => 'I build WordPress sites using child themes and the block editor (Gutenberg) for maintainability. Custom plugins extend functionality safely using WordPress hooks, admin settings, and database tables. Security and performance are considered from the start.',
        'process' => 'Discovery → Theme selection or custom theme → Plugin evaluation → Content migration → Testing → Launch → Training',
        'benefits' => 'Easy content management, thousands of themes and plugins, large community, and straightforward hosting make WordPress accessible for businesses of all sizes.',
        'related' => array('wordpress-theme-development-best-practices', 'custom-wordpress-plugin-development', 'wordpress-block-theme-development'),
    ),
    'html-css' => array(
        'title' => 'HTML & CSS',
        'intro' => 'Semantic HTML and modern CSS for accessible, well-structured web pages.',
        'problems' => 'Poorly structured HTML and unmaintainable CSS lead to accessibility issues, slow rendering, and difficult updates.',
        'details' => 'Semantic HTML5 elements (article, section, nav, main, aside) help search engines and assistive technology understand your content. Modern CSS with custom properties, flexbox, and grid creates responsive layouts without heavy frameworks.',
        'process' => 'Content structure → Semantic markup → CSS architecture → Responsive breakpoints → Accessibility audit → Performance check',
        'benefits' => 'Fast-loading pages, better accessibility, easier maintenance, and solid foundations for any frontend framework.',
        'related' => array('semantic-html-for-better-seo', 'responsive-web-design-wordpress'),
    ),
    'javascript' => array(
        'title' => 'JavaScript Development',
        'intro' => 'Interactive web experiences with modern JavaScript, from vanilla JS to frameworks.',
        'problems' => 'Over-reliance on JavaScript for basic content, poorly optimized bundles, and accessibility gaps in interactive components.',
        'details' => 'Progressive enhancement means core content works without JavaScript. Interactive features use modern JavaScript (ES6+) with module-based organization. Frameworks like React and Next.js are used when they add real value.',
        'process' => 'Feature planning → Vanilla JS prototype → Framework selection (if needed) → Component development → Testing → Optimization',
        'benefits' => 'Interactive user experiences, dynamic content updates, and modern development tooling when appropriate.',
        'related' => array(),
    ),
    'frontend' => array(
        'title' => 'Frontend Development',
        'intro' => 'HTML, CSS, Bootstrap, Tailwind CSS, React, and Next.js for responsive, modern interfaces.',
        'problems' => 'Frontend code that works on desktop but breaks on mobile, slow first paint, and inaccessible interactive components.',
        'details' => 'Mobile-first responsive design with Bootstrap or Tailwind CSS. React and Next.js for applications that need client-side interactivity or server-side rendering. Component-based architecture for maintainability.',
        'process' => 'Design review → Component architecture → Responsive implementation → Cross-browser testing → Performance audit → Deployment',
        'benefits' => 'Consistent interfaces across devices, faster development with component libraries, and modern tooling for scalable frontend code.',
        'related' => array('responsive-web-design-wordpress', 'frontend-development'),
    ),
    'responsive-design' => array(
        'title' => 'Responsive Web Design',
        'intro' => 'Websites that adapt cleanly to every screen size without sacrificing performance.',
        'problems' => 'Fixed-width layouts, unoptimized images, and touch targets that are too small on mobile devices.',
        'details' => 'Fluid grids, flexible images, and CSS media queries create layouts that work on phones, tablets, and desktops. Touch-friendly navigation, readable typography at all sizes, and performance-conscious asset delivery.',
        'process' => 'Mobile-first design → Breakpoint planning → Fluid layouts → Touch optimization → Device testing → Performance validation',
        'benefits' => 'Better mobile user experience, improved search rankings (mobile-first indexing), and a single codebase for all devices.',
        'related' => array('responsive-web-design-wordpress'),
    ),
    'website-security' => array(
        'title' => 'Website Security',
        'intro' => 'Protect your website from common threats with hardening and best practices.',
        'problems' => 'Outdated software, weak passwords, missing HTTPS, and unvalidated user input expose websites to attacks.',
        'details' => 'Security headers, input validation, prepared statements for database queries, file permission reviews, and regular updates. For WordPress, login hardening, file permission checks, and malware scanning.',
        'process' => 'Security audit → Vulnerability remediation → Hardening → Monitoring → Regular updates → Incident response planning',
        'benefits' => 'Reduced risk of data breaches, protected user information, and maintained site availability.',
        'related' => array('wordpress-security-hardening'),
    ),
    'performance' => array(
        'title' => 'Website Performance',
        'intro' => 'Optimize load speed, Core Web Vitals, and overall site responsiveness.',
        'problems' => 'Large unoptimized images, render-blocking resources, slow server response, and unused CSS/JavaScript.',
        'details' => 'Image optimization with modern formats (WebP, AVIF), lazy loading, CSS and JavaScript minification, caching strategies, and Core Web Vitals monitoring (LCP, INP, CLS).',
        'process' => 'Performance audit → Identify bottlenecks → Optimize assets → Implement caching → Monitor Core Web Vitals → Ongoing optimization',
        'benefits' => 'Better search rankings, improved user experience, lower bounce rates, and higher conversion rates.',
        'related' => array('core-web-vitals-wordpress', 'wordpress-performance-optimization'),
    ),
);

/**
 * Extra guide sections for each Web Development sub page (benefits + FAQs).
 * Rendered through components/guide-sections.php so every page shares one design.
 */
$webDevSectionGuide = array(
    'php' => array(
        'benefits' => array(
            array('icon' => 'fa fa-bolt', 'title' => 'Fast execution', 'text' => 'Modern PHP runs quickly and comfortably handles database-driven traffic.'),
            array('icon' => 'fa fa-code', 'title' => 'Maintainable code', 'text' => 'Typed properties, PSR autoloading, and Composer keep the codebase clean.'),
            array('icon' => 'fa fa-shield', 'title' => 'Secure by default', 'text' => 'Input validation and prepared statements protect your data at the source.'),
        ),
        'faqs' => array(
            array('q' => 'Which PHP version should I use?', 'a' => 'Use a currently supported release such as PHP 8.x. Older versions no longer receive security updates and run slower.'),
            array('q' => 'Do I need a framework?', 'a' => 'Not always. A framework helps larger applications, while a well-structured plain-PHP project can be simpler and faster for smaller sites.'),
            array('q' => 'Is PHP still a good choice in 2026?', 'a' => 'Yes. PHP powers a large share of the web, has affordable hosting, and its modern versions are fast and actively maintained.'),
        ),
    ),
    'wordpress' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Easy content management', 'text' => 'Publish and update pages without touching code.'),
            array('icon' => 'fa fa-cogs', 'title' => 'Flexible, lean setup', 'text' => 'Child themes and a small plugin set keep the site fast and maintainable.'),
            array('icon' => 'fa fa-shield', 'title' => 'Hardened and supported', 'text' => 'Security and performance are handled from the very first build.'),
        ),
        'faqs' => array(
            array('q' => 'Should I use a page builder?', 'a' => 'Only when it adds real value. Custom blocks and templates often load faster and stay cleaner than heavy page builders.'),
            array('q' => 'How many plugins are too many?', 'a' => 'There is no fixed limit, but every plugin is a maintenance and security responsibility. Keep the list small and current.'),
            array('q' => 'Can you migrate an existing site to WordPress?', 'a' => 'Yes. Content, URLs, and SEO signals are preserved during a carefully planned migration.'),
        ),
    ),
    'html-css' => array(
        'benefits' => array(
            array('icon' => 'fa fa-code', 'title' => 'Semantic structure', 'text' => 'Meaningful HTML helps search engines and assistive technology read your pages.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Fast rendering', 'text' => 'Modern CSS removes the weight of heavy frameworks.'),
            array('icon' => 'fa fa-check', 'title' => 'Accessible by design', 'text' => 'Proper landmarks, labels, and contrast improve usability for everyone.'),
        ),
        'faqs' => array(
            array('q' => 'Do I still need a CSS framework?', 'a' => 'Often no. Custom properties, flexbox, and grid cover most layouts without the overhead of a full framework.'),
            array('q' => 'What does semantic HTML mean?', 'a' => 'Using elements like header, nav, main, article, and section that describe their purpose instead of relying on divs alone.'),
            array('q' => 'Does clean markup help SEO?', 'a' => 'Yes. Clear structure and fast rendering make it easier for search engines to understand and rank your pages.'),
        ),
    ),
    'javascript' => array(
        'benefits' => array(
            array('icon' => 'fa fa-bolt', 'title' => 'Interactive experiences', 'text' => 'Dynamic features respond instantly without full page reloads.'),
            array('icon' => 'fa fa-check', 'title' => 'Progressive enhancement', 'text' => 'Core content still works even when JavaScript is unavailable.'),
            array('icon' => 'fa fa-cogs', 'title' => 'Organised modules', 'text' => 'ES6+ modules keep interactive code structured and testable.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need a JavaScript framework?', 'a' => 'Only if the project needs rich, app-like interactivity. Many sites are faster and simpler with plain JavaScript.'),
            array('q' => 'What is progressive enhancement?', 'a' => 'Building a working baseline first, then layering JavaScript on top so nothing breaks when scripts fail to load.'),
            array('q' => 'How can I keep JavaScript fast?', 'a' => 'Ship only what each page needs, defer non-critical scripts, and keep bundles small.'),
        ),
    ),
    'frontend' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Consistent interfaces', 'text' => 'Component-based builds keep the design uniform across every page.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Modern performance', 'text' => 'Server rendering and code splitting keep pages quick to load.'),
            array('icon' => 'fa fa-code', 'title' => 'Scalable codebase', 'text' => 'Reusable components make future features faster to add.'),
        ),
        'faqs' => array(
            array('q' => 'Should I use Bootstrap, Tailwind, or custom CSS?', 'a' => 'It depends on the project. Tailwind suits rapid, utility-driven builds, Bootstrap speeds up teams, and custom CSS gives the most control.'),
            array('q' => 'When is React or Next.js worth it?', 'a' => 'When the site has complex, app-like interactivity or needs server-side rendering for performance and SEO.'),
            array('q' => 'Can you match an existing design?', 'a' => 'Yes. A provided design or reference is implemented as a responsive, component-based frontend.'),
        ),
    ),
    'responsive-design' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Works on every screen', 'text' => 'Layouts adapt cleanly from small phones to large desktops.'),
            array('icon' => 'fa fa-search', 'title' => 'Better search rankings', 'text' => 'Mobile-friendly pages satisfy mobile-first indexing requirements.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Touch-friendly and fast', 'text' => 'Readable type, comfortable tap targets, and lean assets.'),
        ),
        'faqs' => array(
            array('q' => 'What does mobile-first mean?', 'a' => 'Designing for the smallest screen first, then adding complexity as space increases.'),
            array('q' => 'How many breakpoints do I need?', 'a' => 'As few as the design requires. Content usually dictates the breakpoints rather than fixed device widths.'),
            array('q' => 'Does responsive design affect SEO?', 'a' => 'Yes. Google uses mobile-first indexing, so a responsive, fast mobile experience supports rankings.'),
        ),
    ),
    'website-security' => array(
        'benefits' => array(
            array('icon' => 'fa fa-shield', 'title' => 'Reduced risk', 'text' => 'Hardening against common attacks lowers the chance of a breach.'),
            array('icon' => 'fa fa-check', 'title' => 'Protected user data', 'text' => 'Validation and encryption keep visitor information safe.'),
            array('icon' => 'fa fa-clock-o', 'title' => 'Maintained uptime', 'text' => 'Monitoring and updates keep the site available and trustworthy.'),
        ),
        'faqs' => array(
            array('q' => 'What is the most important security step?', 'a' => 'Keeping all software updated. Most compromises exploit known issues in outdated components.'),
            array('q' => 'Do I need HTTPS?', 'a' => 'Yes. HTTPS protects data in transit and is expected by both users and search engines.'),
            array('q' => 'How often should a site be checked?', 'a' => 'Run updates and basic checks regularly, with a deeper security review at least once a year.'),
        ),
    ),
    'performance' => array(
        'benefits' => array(
            array('icon' => 'fa fa-tachometer', 'title' => 'Faster load times', 'text' => 'Optimised assets and caching cut the time to first meaningful paint.'),
            array('icon' => 'fa fa-search', 'title' => 'Stronger search results', 'text' => 'Core Web Vitals improvements support better rankings.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Higher conversions', 'text' => 'Quick, responsive pages keep visitors engaged and reduce bounce rates.'),
        ),
        'faqs' => array(
            array('q' => 'What are Core Web Vitals?', 'a' => 'Google metrics covering loading (LCP), interactivity (INP), and visual stability (CLS).'),
            array('q' => 'What hurts performance most?', 'a' => 'Large unoptimised images, render-blocking resources, and unused CSS or JavaScript are the usual causes.'),
            array('q' => 'How do I measure site speed?', 'a' => 'Use PageSpeed Insights and Search Console for real-world data, and Lighthouse for lab testing.'),
        ),
    ),
);

/** Guide sections for the Web Development hub page. */
$webDevHubGuide = array(
    'process' => array(
        'overline' => 'HOW WE WORK',
        'title' => 'A practical approach to',
        'accent' => 'web development.',
        'intro' => 'Plan the build, choose the right stack, develop to modern standards, then test and optimise before launch.',
        'steps' => array(
            array('title' => 'Plan and scope', 'text' => 'We clarify goals, audience, and features, then agree on a stack that fits the project and budget.'),
            array('title' => 'Build the foundation', 'text' => 'Semantic structure, a responsive CSS architecture, and maintainable code get the build off to a solid start.'),
            array('title' => 'Develop and integrate', 'text' => 'Features, content, and integrations are implemented with security and performance in mind.'),
            array('title' => 'Test and optimise', 'text' => 'Cross-browser, device, and performance testing happen before launch and continue as the site grows.'),
        ),
    ),
    'benefits' => array(
        'overline' => 'WHY IT MATTERS',
        'title' => 'What good development',
        'accent' => 'delivers.',
        'intro' => 'A well-built website is faster, safer, and easier to grow. These are the outcomes a solid development process produces.',
        'link' => SITE_URL . '/services',
        'linkLabel' => 'Explore development services',
        'items' => array(
            array('icon' => 'fa fa-tachometer', 'title' => 'Fast, responsive sites', 'text' => 'Lean code and optimised assets keep pages quick on every device.'),
            array('icon' => 'fa fa-shield', 'title' => 'Secure foundations', 'text' => 'Validation, HTTPS, and regular updates protect your site and its visitors.'),
            array('icon' => 'fa fa-code', 'title' => 'Maintainable code', 'text' => 'Clear structure and standards make the site easy to extend and support.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Built to grow', 'text' => 'Scalable architecture means new features and pages do not mean a rebuild.'),
        ),
    ),
    'related' => array('responsive-web-design-wordpress', 'core-web-vitals-wordpress', 'semantic-html-for-better-seo'),
    'faqs' => array(
        'overline' => 'COMMON QUESTIONS',
        'title' => 'Web development questions, answered.',
        'intro' => 'The questions we hear most from businesses planning a new website or rebuild.',
        'link' => SITE_URL . '/contact',
        'linkLabel' => 'Ask a question',
        'items' => array(
            array('q' => 'Which technology should my website use?', 'a' => 'It depends on your goals. WordPress suits content-driven sites, while custom PHP or a modern JavaScript stack fits complex, application-like projects.'),
            array('q' => 'How long does a website take to build?', 'a' => 'A focused marketing site can take a few weeks, while larger custom builds take longer. Scope and features drive the timeline.'),
            array('q' => 'Will my site be mobile-friendly?', 'a' => 'Yes. Every build is responsive and tested across phones, tablets, and desktops.'),
            array('q' => 'Can you improve an existing website?', 'a' => 'Yes. Existing sites can be audited, secured, speeded up, and extended without a full rebuild where appropriate.'),
        ),
    ),
);

// If a section is requested, render the subpage; otherwise render the hub.
if ($section !== '' && !isset($webDevSections[$section])) {
    http_response_code(404);
    require dirname(__DIR__, 2) . '/not-found.php';
    exit;
}
if ($section !== '' && isset($webDevSections[$section])) {
    $sectionData = $webDevSections[$section];
    $pageTitle = $sectionData['title'];
    $pageDesc = $sectionData['intro'];
    $canonical = web_development_url($section);
} else {
    $section = '';
    $pageTitle = 'Web Development Guides';
    $pageDesc = 'Explore web development guides on PHP, WordPress, frontend design, responsive layouts, website security, and performance optimization.';
    $canonical = SITE_URL . '/web-development';
}

/**
 * Build the shared guide sections (Home / About / Services style).
 * Hub pages use the hub guide; sub pages use their own benefits + FAQs.
 */
$guideOverview = array();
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
    $guideProcess = $webDevHubGuide['process'];
    $guideBenefits = $webDevHubGuide['benefits'];
    $guideFaqs = $webDevHubGuide['faqs'];
    $guideRelated = array(
        'overline' => 'FROM THE JOURNAL',
        'title' => 'More development',
        'accent' => 'reading.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'All articles',
        'posts' => $guidePostLookup($webDevHubGuide['related']),
    );
} else {
    $sectionGuide = isset($webDevSectionGuide[$section]) ? $webDevSectionGuide[$section] : array();

    $guideOverview = array(
        'overline' => 'GUIDE OVERVIEW',
        'title' => 'What this guide',
        'accent' => 'covers.',
        'items' => array(
            array('icon' => 'fa fa-exclamation-circle', 'title' => 'Problems this addresses', 'text' => $sectionData['problems']),
            array('icon' => 'fa fa-check-circle', 'title' => 'What it covers', 'text' => $sectionData['details']),
        ),
    );

    $sectionProcessSteps = array();
    foreach (explode(' → ', $sectionData['process']) as $processStep) {
        $processStep = trim($processStep);
        if ($processStep !== '') {
            $sectionProcessSteps[] = array('title' => $processStep, 'text' => '');
        }
    }
    $guideProcess = array(
        'overline' => 'HOW IT WORKS',
        'title' => 'The process,',
        'accent' => 'step by step.',
        'steps' => $sectionProcessSteps,
    );

    $guideBenefits = array(
        'overline' => 'WHY IT MATTERS',
        'title' => $sectionData['title'],
        'accent' => 'in practice.',
        'intro' => $sectionData['benefits'],
        'items' => isset($sectionGuide['benefits']) ? $sectionGuide['benefits'] : array(),
    );
    $guideRelated = array(
        'overline' => 'KEEP READING',
        'title' => 'Related',
        'accent' => 'articles.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'All articles',
        'posts' => $guidePostLookup(isset($sectionData['related']) ? $sectionData['related'] : array()),
    );
    $guideFaqs = array(
        'overline' => 'COMMON QUESTIONS',
        'title' => 'Questions about ' . $sectionData['title'] . '.',
        'intro' => 'Quick answers to the questions we hear most about this topic.',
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
	<section class="he-service-catalog" aria-labelledby="webdev-hub-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">WEB DEVELOPMENT</p>
					<h2 id="webdev-hub-title">Learn <span class="he-h2-accent">web development</span> with Webgrowth.</h2>
				</div>
				<p>Practical guides and tutorials across the full web development stack, from server-side PHP to frontend performance.</p>
			</div>
			<div class="he-section-grid">
				<?php foreach ($webDevSections as $key => $data): ?>
				<article class="he-section-card">
					<h3><?php echo htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
					<p><?php echo htmlspecialchars($data['intro'], ENT_QUOTES, 'UTF-8'); ?></p>
					<a class="he-green-link" href="<?php echo htmlspecialchars(web_development_url($key), ENT_QUOTES, 'UTF-8'); ?>">Read guide <span aria-hidden="true">&#8594;</span></a>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Home / About / Services style sections -->
	<?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>
	<?php else: ?>
	<!-- Subpage -->
	<!-- Home / About / Services style sections -->
	<?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>

	<section class="he-about-intro">
		<div class="auto-container he-subpage-content">
			<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
				<span>Discuss your project</span>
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
