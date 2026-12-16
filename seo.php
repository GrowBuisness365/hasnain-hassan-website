<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data/content.php';

$pageKey = 'seo';
$section = isset($_GET['section']) ? trim((string) $_GET['section']) : '';
$crumbs = array(array('label' => 'SEO', 'file' => 'seo'));

$seoSections = array(
    'seo-fundamentals' => array(
        'title' => 'SEO Fundamentals',
        'intro' => 'The core principles of search engine optimization: how search engines work, what they look for, and how to build a foundation.',
        'problems' => 'Many websites ignore the basics—crawlability, indexability, and clear site structure—which makes every other SEO effort harder.',
        'details' => 'SEO starts with making sure search engines can find, crawl, and index your pages. That means clean URLs, proper HTML structure, fast load times, and content that matches what people search for. From there, you build authority through quality content and relevant links.',
        'process' => 'Audit current state → Fix technical foundations → Optimize on-page elements → Create quality content → Build authority → Monitor and refine',
        'benefits' => 'Better visibility in search results, more qualified traffic, and a sustainable foundation for growth.',
        'related' => array('technical-seo-audit-checklist-2026', 'on-page-seo-content-optimization'),
    ),
    'keyword-research' => array(
        'title' => 'Keyword Research',
        'intro' => 'Finding the search terms your audience uses to discover services like yours, and prioritizing them by intent and opportunity.',
        'problems' => 'Targeting keywords that are too competitive, too broad, or irrelevant to your business wastes time and brings the wrong visitors.',
        'details' => 'Start with seed keywords related to your services, then expand using research tools. Look at search volume, keyword difficulty, and search intent (informational, navigational, commercial, transactional). Group keywords into topics and map them to specific pages.',
        'process' => 'Brainstorm seed keywords → Expand with tools → Analyze intent and difficulty → Group by topic → Map to pages → Prioritize',
        'benefits' => 'Content that matches real search queries, higher click-through rates, and traffic that converts.',
        'related' => array('seo-friendly-url-structure', 'content-seo'),
    ),
    'on-page-seo' => array(
        'title' => 'On-Page SEO',
        'intro' => 'Aligning page titles, descriptions, headings, internal links, and content with search intent so your pages rank and convert.',
        'problems' => 'Missing or duplicate titles, thin content, poor heading structure, and missing internal links prevent pages from ranking.',
        'details' => 'Each page needs a unique title tag and meta description, a clear H1, proper heading hierarchy (H2, H3), descriptive alt text for images, and internal links to related content. Content should thoroughly answer the searcher\'s question.',
        'process' => 'Keyword mapping → Title and meta description → Heading structure → Content creation → Internal linking → Image optimization',
        'benefits' => 'Clearer page topics for search engines, better user experience, and higher rankings for targeted queries.',
        'related' => array('on-page-seo-content-optimization', 'semantic-html-for-better-seo'),
    ),
    'off-page-seo' => array(
        'title' => 'Off-Page SEO',
        'intro' => 'Building relevant off-page visibility, sound search practices, and trust signals for long-term results.',
        'problems' => 'Buying links, participating in link schemes, or ignoring off-page signals entirely limits how well your site can rank.',
        'details' => 'Off-page SEO focuses on signals outside your website: backlinks from relevant sites, brand mentions, local citations, and social signals. Quality matters more than quantity—a few links from authoritative, relevant sites are worth more than many from low-quality directories.',
        'process' => 'Audit existing backlinks → Identify link opportunities → Outreach and relationship building → Create link-worthy content → Monitor referring domains',
        'benefits' => 'Increased domain authority, more referral traffic, and stronger competitive positioning.',
        'related' => array(),
    ),
    'technical-seo' => array(
        'title' => 'Technical SEO',
        'intro' => 'Review crawlability, indexability, site structure, page speed, canonical URLs, and structured data.',
        'problems' => 'Slow pages, broken links, duplicate content, missing XML sitemaps, and incorrect robots directives prevent search engines from properly indexing your site.',
        'details' => 'Technical SEO ensures search engines can efficiently crawl and index your site. This includes XML sitemaps, robots.txt, canonical tags, structured data (schema.org), page speed optimization, mobile-friendliness, HTTPS, and fixing crawl errors.',
        'process' => 'Technical audit → Fix crawl errors → Optimize site speed → Implement structured data → Validate mobile usability → Monitor Search Console',
        'benefits' => 'Efficient crawling, faster indexing, rich results in search, and better overall site health.',
        'related' => array('technical-seo-audit-checklist-2026', 'core-web-vitals-wordpress'),
    ),
    'local-seo' => array(
        'title' => 'Local SEO',
        'intro' => 'Helping nearby customers find your business through local search results and maps.',
        'problems' => 'Missing or inconsistent business information across directories, no Google Business Profile, and no local content make it hard for nearby customers to find you.',
        'details' => 'Local SEO focuses on geographic visibility: Google Business Profile optimization, local citations, location pages, review management, and location-specific keywords. Consistency of name, address, and phone (NAP) across the web is critical.',
        'process' => 'Claim and optimize Google Business Profile → Build local citations → Create location pages → Encourage reviews → Target local keywords',
        'benefits' => 'Visibility in local search results and maps, more foot traffic and phone calls from nearby customers.',
        'related' => array('local-seo-for-small-business'),
    ),
    'content-seo' => array(
        'title' => 'Content SEO',
        'intro' => 'Creating content that ranks and converts with clear structure, purpose, and search intent alignment.',
        'problems' => 'Thin content, keyword stuffing, and content that doesn\'t match search intent fails to rank or convert visitors.',
        'details' => 'Content SEO means creating comprehensive, original content that thoroughly addresses the searcher\'s need. Use proper heading structure, include related keywords naturally, add internal links, and keep content updated. Format for readability with short paragraphs, bullet points, and clear takeaways.',
        'process' => 'Topic research → Outline creation → Content writing → On-page optimization → Internal linking → Publishing → Updates',
        'benefits' => 'Authority in your niche, engaged readers, and content that continues to attract traffic over time.',
        'related' => array('on-page-seo-content-optimization', 'semantic-html-for-better-seo'),
    ),
    'link-building' => array(
        'title' => 'Link Building',
        'intro' => 'Earning quality backlinks from relevant websites to build authority and trust.',
        'problems' => 'Buying links, using link farms, or getting links from irrelevant sites can trigger search engine penalties and harm rankings.',
        'details' => 'Sustainable link building means creating content worth linking to and promoting it to the right people. Guest posts on relevant sites, resource page link building, digital PR, and original research all earn links naturally. Focus on relevance and authority over quantity.',
        'process' => 'Link-worthy content creation → Prospect research → Outreach → Follow-up → Monitor new links → Disavow toxic links',
        'benefits' => 'Higher domain authority, more referral traffic, and stronger search visibility.',
        'related' => array(),
    ),
    'google-search-console' => array(
        'title' => 'Google Search Console',
        'intro' => 'Using Google Search Console to monitor search performance, fix indexing issues, and understand how Google sees your site.',
        'problems' => 'Not verifying your site in Search Console means missing critical data about search visibility, indexing errors, and manual actions.',
        'details' => 'Search Console shows which queries bring traffic, which pages appear in search, click-through rates, average positions, indexing errors, mobile usability issues, and security problems. Submit your sitemap, request indexing for new pages, and fix errors promptly.',
        'process' => 'Verify site ownership → Submit XML sitemap → Review performance report → Fix coverage errors → Monitor mobile usability → Track Core Web Vitals',
        'benefits' => 'Direct insight from Google, faster indexing, and early warning of technical issues.',
        'related' => array(),
    ),
    'website-audit' => array(
        'title' => 'Website Audit Services',
        'intro' => 'Find out what is preventing your website from performing at its best. Webgrowth provides website audit services covering technical SEO, indexing, website performance, mobile usability, on-page elements, and content. Get clear findings and prioritized recommendations for improving your website.',
        'problems' => 'Technical errors, indexing issues, broken links, slow page loads, mobile usability problems, and weak on-page content can affect how people use your website and how search engines discover it. A structured website audit helps identify these issues and determine which improvements deserve attention first.',
        'details' => 'The audit reviews technical SEO, crawlability, indexability, website structure, page titles and meta descriptions, heading structure, internal links, content quality, mobile usability, page performance, and relevant backlink signals. The review focuses on identifying issues and opportunities relevant to your website.',
        'process' => 'Review website scope → Crawl and analyze the website → Check technical SEO and indexing → Review on-page content and performance → Prioritize findings → Prepare recommendations',
        'benefits' => 'Understand your website’s technical and on-page condition, identify issues that may affect search visibility and usability, and get a practical action plan for deciding what to improve.',
        'checks' => array(
            'Technical SEO and crawlability',
            'Indexing and search engine accessibility',
            'Page titles, meta descriptions, and headings',
            'Internal links and website structure',
            'Mobile usability and responsive performance',
            'Page speed and Core Web Vitals',
            'Content quality and search intent alignment',
            'Relevant backlink and off-page signals',
        ),
        'deliverables' => array(
            'A summary of the website audit findings',
            'Identified technical and on-page issues',
            'Prioritized recommendations based on impact',
            'Examples of affected pages or URLs where relevant',
            'A practical action plan for the next improvements',
        ),
        'audience' => array(
            'Businesses whose websites are not gaining expected organic visibility',
            'Website owners experiencing indexing or crawlability issues',
            'Businesses planning a website redesign or SEO improvement',
            'Owners who want to understand technical and on-page website issues',
        ),
        'faqs' => array(
            array(
                'q' => 'What is included in a website audit?',
                'a' => 'A website audit can review technical SEO, crawlability, indexing, page titles, headings, internal links, content, mobile usability, page performance, and relevant backlink signals. The exact scope depends on the website.',
            ),
            array(
                'q' => 'Why does my website need an SEO audit?',
                'a' => 'An SEO audit helps identify technical and on-page issues that may affect how search engines discover, understand, and rank your pages. It also helps you prioritize improvements instead of making changes without a clear diagnosis.',
            ),
            array(
                'q' => 'Does a website audit guarantee higher Google rankings?',
                'a' => 'No. An audit identifies issues and opportunities, but search rankings depend on many factors, including competition, content relevance, website quality, and search engine systems. No ranking improvement can be guaranteed.',
            ),
            array(
                'q' => 'Will the audit include fixing website issues?',
                'a' => 'The audit focuses on reviewing the website and providing findings and recommendations. Implementation or development work can be discussed separately based on the issues identified and the required scope.',
            ),
            array(
                'q' => 'How can I request a website audit?',
                'a' => 'Contact Webgrowth with your website URL and a brief description of your goals or concerns. We can discuss the website, the audit scope, and the appropriate next steps.',
            ),
        ),
        'related' => array('technical-seo-audit-checklist-2026'),
    ),
    'seo-tools' => array(
        'title' => 'SEO Tools',
        'intro' => 'Recommended tools for keyword research, technical audits, rank tracking, and performance monitoring.',
        'problems' => 'Using too many tools or the wrong ones creates confusion and wastes budget without improving results.',
        'details' => 'Essential SEO tools include Google Search Console (free), Google Analytics (free), keyword research tools, site audit crawlers, rank trackers, and page speed testing tools. Start with free tools and add paid options as your needs grow.',
        'process' => 'Identify needs → Select core tools → Set up tracking → Establish reporting → Review regularly → Adjust toolset',
        'benefits' => 'Data-driven decisions, measurable progress, and efficient use of time and budget.',
        'related' => array(),
    ),
    'google-indexing' => array(
        'title' => 'Google Indexing',
        'intro' => 'Understanding how Google discovers, crawls, and indexes your pages—and how to get new content indexed faster.',
        'problems' => 'New pages taking weeks to appear in search, important pages not indexed, or outdated content still showing in results.',
        'details' => 'Google discovers pages through links, sitemaps, and manual submission. You can speed up indexing by submitting your XML sitemap, using URL Inspection in Search Console, internal linking to new pages, and keeping your site technically healthy.',
        'process' => 'Submit sitemap → Use URL Inspection for new pages → Internal link to new content → Monitor Coverage report → Fix indexing errors',
        'benefits' => 'Faster appearance in search results, control over which pages are indexed, and quicker visibility for new content.',
        'related' => array('technical-seo-audit-checklist-2026'),
    ),
);

if ($section !== '' && isset($seoSections[$section])) {
    $sectionData = $seoSections[$section];
    $pageTitle = $sectionData['title'];
    $pageDesc = $sectionData['intro'];
    if ($section === 'website-audit') {
        $pageTitle = 'Website Audit Services | SEO & Technical Analysis';
        $metaDescription = 'Get professional website audit services from Webgrowth. Identify technical SEO, indexing, speed, mobile usability, and on-page issues with clear, prioritized recommendations.';
    }
    $canonical = seo_url($section);
} else {
    $section = '';
    $pageTitle = 'SEO Guides and Optimization';
    $pageDesc = 'Explore practical SEO guides on keyword research, technical SEO, on-page optimization, local search, content strategy, and indexing.';
    $canonical = SITE_URL . '/seo';
}

require __DIR__ . '/bootstrap.php';
?>
<style>
  .he-page-theme h1,
  .he-page-theme h2,
  .he-page-theme h3,
  .he-page-theme h4,
  .he-page-theme h5,
  .he-page-theme h6 {
    color: #145C3D !important;
    font-weight: 600 !important;
  }

  .he-page-theme h2 .he-h2-accent {
    color: #1A2A43 !important;
    font-weight: 600 !important;
  }

  .he-page-theme .he-green-link {
    color: #0B3828 !important;
    font-weight: 600 !important;
  }

  .he-page-theme .he-pill-button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 13px 26px !important;
    border: 1px solid #1C7650 !important;
    border-radius: 999px !important;
    background-color: #1C7650 !important;
    background-image: none !important;
    color: #ffffff !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    transition: background-color 0.25s ease, border-color 0.25s ease !important;
  }

  .he-page-theme .he-pill-button:hover {
    background-color: #1A2A43 !important;
    border-color: #1A2A43 !important;
    color: #ffffff !important;
  }

  .he-page-theme .he-green-link {
    transition: color 0.25s ease !important;
  }

  .he-page-theme .he-green-link:hover {
    color: #0B3828 !important;
  }

  .he-section-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
  }

  .he-section-card {
    border: 1px solid #EAF5EF;
    border-radius: 8px;
    padding: 28px;
    background: #ffffff;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }

  .he-section-card:hover {
    transform: translateY(-2px);
    border-color: #145C3D;
  }

  .he-section-card h3 {
    font-size: 19px;
    margin: 0 0 10px 0;
    color: #145C3D !important;
  }

  .he-section-card p {
    font-size: 15px;
    color: #0B3828 !important;
    line-height: 1.6;
    margin: 0 0 16px 0;
  }

  .he-section-card a {
    font-size: 14px;
    font-weight: 600;
  }

  .he-subpage-content {
    max-width: 800px;
    margin: 0 auto;
  }

  .he-subpage-content h2 {
    font-size: 24px;
    margin-top: 0;
    color: #145C3D !important;
  }

  .he-subpage-content h3 {
    font-size: 20px;
    color: #145C3D !important;
  }

  .he-subpage-content p {
    font-size: 16px;
    line-height: 1.7;
    color: #0B3828 !important;
    margin: 0 0 16px 0;
  }

  .he-subpage-content ul {
    margin: 0 0 16px 0;
    padding-left: 20px;
    color: #0B3828 !important;
  }

  .he-subpage-content li {
    margin-bottom: 8px;
  }

  .he-related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    margin-top: 32px;
  }

  .he-related-card {
    border: 1px solid #EAF5EF;
    border-radius: 8px;
    padding: 20px;
    background: #ffffff;
  }

  .he-related-card h3 {
    font-size: 17px;
    margin: 0 0 8px 0;
    color: #145C3D !important;
  }

  .he-related-card p {
    font-size: 14px;
    color: #6B8E79 !important;
    margin: 0 0 12px 0;
  }

/* WEBSITE AUDIT PAGE — TYPOGRAPHY AND SPACING FIX */
.he-page-theme .he-audit-page h1,
.he-page-theme .he-audit-page h2,
.he-page-theme .he-audit-page h3,
.he-page-theme .he-audit-page h4,
.he-page-theme .he-audit-page h5,
.he-page-theme .he-audit-page h6 {
    color: #1A2A43 !important;
    font-weight: 600 !important;
}

.he-page-theme .he-audit-page h2 span,
.he-page-theme .he-audit-page h3 span {
    color: #176747 !important;
}

.he-page-theme .he-audit-page > section {
    padding-top: var(--he-section-pad);
    padding-bottom: var(--he-section-pad);
}

.he-page-theme .he-audit-page .he-audit-process {
    padding-top: 0;
    padding-bottom: 0;
}

.he-page-theme .he-audit-page .he-audit-process h2,
.he-page-theme .he-audit-page .he-audit-process p {
    color: #fff !important;
}

.he-page-theme .he-audit-page .he-audit-process h2 span {
    color: #b7e58b !important;
}

.he-page-theme .he-audit-page .he-about-section-heading h2 {
    max-width: 750px;
    margin: 0;
    font-size: clamp(32px, 4vw, 48px);
    line-height: 1.13;
    letter-spacing: -0.035em;
}

.he-page-theme .he-audit-page .he-about-value-card h3,
.he-page-theme .he-audit-page .he-about-service-card h3,
.he-page-theme .he-audit-page .he-about-benefits_grid h3,
.he-page-theme .he-audit-page .he-related-card h3 {
    color: #172A45 !important;
    font-size: 17px;
    line-height: 1.4;
}

.he-page-theme .he-audit-page .he-about-value-card p,
.he-page-theme .he-audit-page .he-about-service-card p,
.he-page-theme .he-audit-page .he-about-benefits_grid p,
.he-page-theme .he-audit-page .he-audit-faq_heading > p:last-child {
    color: #596879 !important;
    font-size: 14px;
    line-height: 1.75;
}

.he-page-theme .he-audit-page .he-about-photo {
    width: 100%;
    max-width: 450px;
    min-height: 360px;
}

.he-page-theme .he-audit-page .he-about-photo img {
    display: block;
    width: 100%;
    height: 365px;
    object-fit: cover;
    object-position: center 35%;
}

.he-page-theme .he-audit-page .he-audit-checks .he-about-service-card {
    min-height: 190px;
}

.he-page-theme .he-audit-page .he-audit-contact .he-contact-ribbon_inner {
    min-height: 230px;
}

.he-page-theme .he-audit-page .he-audit-contact .he-ribbon-link {
    color: #fff !important;
}

.he-page-theme .he-audit-page .he-audit-contact img {
    height: 100%;
    object-fit: cover;
}

</style>

<?php include __DIR__ . '/components/page-title.php'; ?>

<main class="he-page-theme">
	<?php if ($section === ''): ?>
	<!-- Hub page -->
	<section class="he-service-catalog" aria-labelledby="seo-hub-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">SEO KNOWLEDGE HUB</p>
					<h2 id="seo-hub-title">Master <span class="he-h2-accent">search engine</span> optimization.</h2>
				</div>
				<p>In-depth guides on SEO fundamentals, keyword research, technical SEO, on-page optimization, local SEO, and more.</p>
			</div>
			<div class="he-section-grid">
				<?php foreach ($seoSections as $key => $data): ?>
				<article class="he-section-card">
					<h3><?php echo htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
					<p><?php echo htmlspecialchars($data['intro'], ENT_QUOTES, 'UTF-8'); ?></p>
					<a class="he-green-link" href="<?php echo htmlspecialchars(seo_url($key), ENT_QUOTES, 'UTF-8'); ?>">Read guide <span aria-hidden="true">&#8594;</span></a>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php else: ?>
	<!-- Subpage -->
	<?php if ($section === 'website-audit'): ?>
	    <?php require __DIR__ . '/components/seo-website-audit.php'; ?>
	<?php else: ?>
	<section class="he-about-intro">
		<div class="auto-container he-subpage-content">
			<p class="he-overline"><?php echo $section === 'website-audit' ? 'SEO WEBSITE AUDIT SERVICES' : 'SEO GUIDE OVERVIEW'; ?></p>
			<h2><?php if ($section === 'website-audit'): ?>What your SEO website audit <span class="he-h2-accent">covers.</span><?php else: ?>What this guide <span class="he-h2-accent">covers.</span><?php endif; ?></h2>
			<p><?php echo htmlspecialchars($sectionData['intro'], ENT_QUOTES, 'UTF-8'); ?></p>

			<h3>Problems this addresses</h3>
			<p><?php echo htmlspecialchars($sectionData['problems'], ENT_QUOTES, 'UTF-8'); ?></p>

			<h3>What it covers</h3>
			<p><?php echo htmlspecialchars($sectionData['details'], ENT_QUOTES, 'UTF-8'); ?></p>

			<h3>Process</h3>
			<ul class="he-process-steps">
				<?php foreach (explode(' → ', $sectionData['process']) as $step): ?>
				<li><?php echo htmlspecialchars(trim($step), ENT_QUOTES, 'UTF-8'); ?></li>
				<?php endforeach; ?>
			</ul>

			<h3>Benefits</h3>
			<p><?php echo htmlspecialchars($sectionData['benefits'], ENT_QUOTES, 'UTF-8'); ?></p>

			<?php if ($section === 'website-audit'): ?>

                        <h3>Website Audit Checklist</h3>
                        <p>Key areas reviewed during a website audit include:</p>
                        <ul class="he-process-steps">
                                <?php foreach ($sectionData['checks'] as $check): ?>
                                <li><?php echo htmlspecialchars($check, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                        </ul>

                        <h3>What You Receive</h3>
                        <p>The audit findings are organized into practical information you can use to plan improvements:</p>
                        <ul class="he-process-steps">
                                <?php foreach ($sectionData['deliverables'] as $deliverable): ?>
                                <li><?php echo htmlspecialchars($deliverable, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                        </ul>

                        <h3>Who Can Benefit from a Website Audit?</h3>
                        <ul class="he-process-steps">
                                <?php foreach ($sectionData['audience'] as $audience): ?>
                                <li><?php echo htmlspecialchars($audience, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                        </ul>

                        <h3>Website Audit FAQs</h3>
                        <div class="hassan-faq-list">
                                <?php foreach ($sectionData['faqs'] as $i => $faq): ?>
                                <details class="hassan-faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
                                        <summary><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
                                        <p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </details>
                                <?php endforeach; ?>
                        </div>

                        <?php endif; ?>
<?php if (!empty($sectionData['related'])): ?>
			<h3>Related articles</h3>
			<div class="he-related-grid">
				<?php foreach ($sectionData['related'] as $relatedSlug): 
					$relatedPost = null;
					foreach ($posts as $post) {
						if ($post['slug'] === $relatedSlug) {
							$relatedPost = $post;
							break;
						}
					}
					if ($relatedPost === null) continue;
				?>
				<article class="he-related-card">
					<h3><?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
					<p><?php echo htmlspecialchars($relatedPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
					<a class="he-green-link" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">Read article <span aria-hidden="true">&#8594;</span></a>
				</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
				<span><?php echo $section === 'website-audit' ? 'Request an SEO Website Audit' : 'Discuss your SEO needs'; ?></span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
	</section>
	<?php endif; ?>
        <?php endif; ?>
	<?php if ($section === ''): include __DIR__ . '/components/page-cta.php'; endif; ?>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>
