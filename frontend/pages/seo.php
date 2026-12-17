<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data/content.php';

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

/**
 * Extra guide sections for each SEO sub page (benefits + FAQs).
 * Rendered through components/guide-sections.php so every page shares one design.
 */
$seoSectionGuide = array(
    'seo-fundamentals' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Clean, understandable structure', 'text' => 'Clear URLs, headings, and internal links help search engines interpret your pages.'),
            array('icon' => 'fa fa-bolt', 'title' => 'Foundations first', 'text' => 'Crawlability and indexing are fixed before any content or link work begins.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Compounding returns', 'text' => 'Strong fundamentals make every later SEO effort more effective.'),
        ),
        'faqs' => array(
            array('q' => 'Where should a website start with SEO?', 'a' => 'Start with a technical foundation. If search engines cannot crawl and index your pages, content and links will never deliver their full value.'),
            array('q' => 'How important is site structure?', 'a' => 'Very. A logical structure with clear internal links helps both search engines and visitors reach the pages that matter.'),
            array('q' => 'How often should a site be reviewed?', 'a' => 'Review the fundamentals at least annually and after any redesign, migration, or major content change.'),
        ),
    ),
    'keyword-research' => array(
        'benefits' => array(
            array('icon' => 'fa fa-search', 'title' => 'The right queries', 'text' => 'Target terms your customers actually use, not just the ones that sound impressive.'),
            array('icon' => 'fa fa-users', 'title' => 'Better intent match', 'text' => 'Content is written for real search intent, so visitors are more likely to engage.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Higher return', 'text' => 'Effort goes into keywords with the best balance of demand and competition.'),
        ),
        'faqs' => array(
            array('q' => 'How many keywords should I target?', 'a' => 'Focus on a small group of related keywords mapped to specific pages rather than spreading thin across hundreds.'),
            array('q' => 'What is search intent?', 'a' => 'Search intent is the reason behind a query, such as informational, navigational, commercial, or transactional. Matching it is key to ranking and converting.'),
            array('q' => 'Should I target long-tail keywords?', 'a' => 'Yes. Longer, specific phrases are often less competitive and attract visitors who are closer to a decision.'),
        ),
    ),
    'on-page-seo' => array(
        'benefits' => array(
            array('icon' => 'fa fa-check', 'title' => 'Unique, clear titles', 'text' => 'Every page gets a distinct title and meta description that describes its topic.'),
            array('icon' => 'fa fa-code', 'title' => 'Logical headings', 'text' => 'A clear H1 to H3 structure helps search engines and readers follow the page.'),
            array('icon' => 'fa fa-refresh', 'title' => 'Stronger internal links', 'text' => 'Related pages are connected so authority and readers flow through the site.'),
        ),
        'faqs' => array(
            array('q' => 'How long should a meta description be?', 'a' => 'Aim for roughly 150 to 160 characters so it displays fully in search results.'),
            array('q' => 'Do headings affect rankings?', 'a' => 'Headings help search engines understand page structure and topic, and they improve readability for visitors.'),
            array('q' => 'How many internal links should a page have?', 'a' => 'There is no fixed number. Add internal links where they genuinely help the reader reach related content.'),
        ),
    ),
    'off-page-seo' => array(
        'benefits' => array(
            array('icon' => 'fa fa-globe', 'title' => 'Relevant backlinks', 'text' => 'Links from trustworthy, related sites carry more weight than many low-quality ones.'),
            array('icon' => 'fa fa-users', 'title' => 'Brand mentions', 'text' => 'Consistent mentions build recognition and indirect trust with search engines.'),
            array('icon' => 'fa fa-shield', 'title' => 'A safer profile', 'text' => 'Avoiding risky link schemes protects your site from penalties.'),
        ),
        'faqs' => array(
            array('q' => 'Are backlinks still important?', 'a' => 'Yes. Links from authoritative, relevant sites remain one of the strongest trust signals in search.'),
            array('q' => 'Should I buy backlinks?', 'a' => 'No. Paid or low-quality links can harm your rankings. Earn links by creating content worth citing.'),
            array('q' => 'How do I begin with off-page SEO?', 'a' => 'Audit your existing links, find relevant opportunities in your industry, and create content others want to reference.'),
        ),
    ),
    'technical-seo' => array(
        'benefits' => array(
            array('icon' => 'fa fa-cogs', 'title' => 'Efficient crawling', 'text' => 'Search engines can discover and index your pages without obstruction.'),
            array('icon' => 'fa fa-tachometer', 'title' => 'Faster performance', 'text' => 'Speed and Core Web Vitals improvements help both rankings and users.'),
            array('icon' => 'fa fa-code', 'title' => 'Rich results', 'text' => 'Structured data helps your pages qualify for enhanced search listings.'),
        ),
        'faqs' => array(
            array('q' => 'What is a technical SEO audit?', 'a' => 'A review of the technical factors that affect crawling, indexing, speed, mobile usability, and structured data.'),
            array('q' => 'How often should I run a technical audit?', 'a' => 'At least once a year, and after any major change such as a redesign or migration.'),
            array('q' => 'What are Core Web Vitals?', 'a' => 'A set of real-world performance metrics covering loading, interactivity, and visual stability.'),
        ),
    ),
    'local-seo' => array(
        'benefits' => array(
            array('icon' => 'fa fa-globe', 'title' => 'Map visibility', 'text' => 'Appear in local map results where nearby customers are searching.'),
            array('icon' => 'fa fa-check', 'title' => 'Consistent listings', 'text' => 'Matching name, address, and phone details build trust across directories.'),
            array('icon' => 'fa fa-star', 'title' => 'Reviews that convert', 'text' => 'A steady flow of reviews helps you stand out in local results.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need a Google Business Profile?', 'a' => 'Yes. It is the foundation of local SEO and the main way you appear in local map results.'),
            array('q' => 'What does NAP consistency mean?', 'a' => 'Your business name, address, and phone number should match exactly across every listing and directory.'),
            array('q' => 'How do I get more local reviews?', 'a' => 'Ask satisfied customers for a review after a positive experience and make leaving one easy.'),
        ),
    ),
    'content-seo' => array(
        'benefits' => array(
            array('icon' => 'fa fa-code', 'title' => 'Original, useful content', 'text' => 'Pages that genuinely answer the searcher question perform better.'),
            array('icon' => 'fa fa-search', 'title' => 'Natural keyword use', 'text' => 'Related terms are included naturally rather than forced in.'),
            array('icon' => 'fa fa-refresh', 'title' => 'Long-term value', 'text' => 'Evergreen content keeps attracting traffic over time.'),
        ),
        'faqs' => array(
            array('q' => 'How long should an article be?', 'a' => 'Long enough to answer the query thoroughly. Depth and clarity matter far more than a fixed word count.'),
            array('q' => 'Is keyword stuffing still a problem?', 'a' => 'Yes. It hurts readability and can trigger ranking penalties. Use keywords naturally.'),
            array('q' => 'How often should I update content?', 'a' => 'Review important pages periodically and refresh facts, examples, and links so they stay accurate.'),
        ),
    ),
    'link-building' => array(
        'benefits' => array(
            array('icon' => 'fa fa-globe', 'title' => 'Quality links', 'text' => 'Focus on relevance and authority rather than sheer volume.'),
            array('icon' => 'fa fa-users', 'title' => 'Real relationships', 'text' => 'Outreach and digital PR earn links that last.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Stronger authority', 'text' => 'A healthy link profile raises how much weight your pages can earn.'),
        ),
        'faqs' => array(
            array('q' => 'What makes a good backlink?', 'a' => 'A link from a relevant, trustworthy site, placed naturally and pointing to useful content.'),
            array('q' => 'How long does link building take?', 'a' => 'It is ongoing. Meaningful links usually build gradually through consistent content and outreach.'),
            array('q' => 'Are guest posts still useful?', 'a' => 'Relevant guest posts can be, as long as they are on quality sites and add real value rather than existing only for a link.'),
        ),
    ),
    'google-search-console' => array(
        'benefits' => array(
            array('icon' => 'fa fa-search', 'title' => 'Direct data', 'text' => 'See the queries and pages Google shows your site for.'),
            array('icon' => 'fa fa-bolt', 'title' => 'Faster indexing', 'text' => 'Submit pages and sitemaps to speed up discovery.'),
            array('icon' => 'fa fa-shield', 'title' => 'Early warnings', 'text' => 'Catch indexing and security issues before they spread.'),
        ),
        'faqs' => array(
            array('q' => 'Is Google Search Console free?', 'a' => 'Yes. It is a free tool that any site owner can verify and use.'),
            array('q' => 'What should I check first?', 'a' => 'Verify your property, submit your sitemap, then review the performance and coverage reports.'),
            array('q' => 'How do I request indexing for a new page?', 'a' => 'Use the URL Inspection tool and choose Request indexing after submitting an updated sitemap.'),
        ),
    ),
    'seo-tools' => array(
        'benefits' => array(
            array('icon' => 'fa fa-cogs', 'title' => 'The right stack', 'text' => 'A focused set of tools instead of overlapping subscriptions.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Actionable data', 'text' => 'Reports that point to decisions, not just numbers.'),
            array('icon' => 'fa fa-clock-o', 'title' => 'Time saved', 'text' => 'Automation and templates reduce manual reporting.'),
        ),
        'faqs' => array(
            array('q' => 'Do I need paid SEO tools?', 'a' => 'Not to start. Google Search Console and Analytics cover the essentials; add paid tools as your needs grow.'),
            array('q' => 'Which tool is best for keyword research?', 'a' => 'The right tool is the one whose data you will actually act on. Many teams use a mix of free and paid options.'),
            array('q' => 'How many tools do I need?', 'a' => 'Keep the stack small. One research tool, one crawler, and Search Console cover most day-to-day work.'),
        ),
    ),
    'google-indexing' => array(
        'benefits' => array(
            array('icon' => 'fa fa-bolt', 'title' => 'Faster discovery', 'text' => 'New pages reach search results sooner.'),
            array('icon' => 'fa fa-search', 'title' => 'More control', 'text' => 'Decide which pages should and should not be indexed.'),
            array('icon' => 'fa fa-check', 'title' => 'A healthier site', 'text' => 'Fixing indexing errors keeps the right pages eligible for search.'),
        ),
        'faqs' => array(
            array('q' => 'How long does Google take to index a page?', 'a' => 'It varies. It can be days or weeks; submitting a sitemap and using URL Inspection can speed it up.'),
            array('q' => 'Why is my page not indexed?', 'a' => 'Common reasons include noindex tags, thin content, few internal links, or the page being new.'),
            array('q' => 'Can I force Google to index a page?', 'a' => 'You can request indexing, but you cannot force it. Google decides based on quality, relevance, and crawl resources.'),
        ),
    ),
);

/** Guide sections for the SEO hub page. */
$seoHubGuide = array(
    'process' => array(
        'overline' => 'HOW WE WORK',
        'title' => 'A practical approach to',
        'accent' => 'SEO growth.',
        'intro' => 'Audit first, fix the foundations, then build content and authority that compounds over time.',
        'steps' => array(
            array('title' => 'Audit the website', 'text' => 'We review your site, competitors, and current visibility to find what is holding rankings back.'),
            array('title' => 'Fix the foundations', 'text' => 'Technical SEO, indexing, and site structure are corrected so search engines can crawl confidently.'),
            array('title' => 'Optimise and create', 'text' => 'On-page optimisation and content are aligned with the queries your audience actually searches.'),
            array('title' => 'Build and measure', 'text' => 'Authority grows through quality links while rankings, traffic, and conversions are tracked.'),
        ),
    ),
    'benefits' => array(
        'overline' => 'WHY SEO MATTERS',
        'title' => 'What good SEO',
        'accent' => 'delivers.',
        'intro' => 'SEO is not a one-off task. Done properly, it compounds into durable visibility and traffic you do not have to pay for twice.',
        'link' => SITE_URL . '/services',
        'linkLabel' => 'Explore SEO services',
        'items' => array(
            array('icon' => 'fa fa-search', 'title' => 'Sustainable visibility', 'text' => 'Rankings built on solid technical foundations and relevant content, not short-term tricks.'),
            array('icon' => 'fa fa-users', 'title' => 'Qualified traffic', 'text' => 'You attract visitors who are already searching for what you offer, so traffic is more likely to convert.'),
            array('icon' => 'fa fa-bolt', 'title' => 'A faster, healthier site', 'text' => 'Technical fixes improve crawlability, speed, and user experience at the same time.'),
            array('icon' => 'fa fa-line-chart', 'title' => 'Measurable progress', 'text' => 'Clear reporting shows which queries, pages, and improvements are driving results.'),
        ),
    ),
    'related' => array('technical-seo-audit-checklist-2026', 'on-page-seo-content-optimization', 'local-seo-for-small-business'),
    'faqs' => array(
        'overline' => 'COMMON QUESTIONS',
        'title' => 'SEO questions, answered.',
        'intro' => 'The questions we hear most from businesses starting or reviewing their SEO.',
        'link' => SITE_URL . '/contact',
        'linkLabel' => 'Ask a question',
        'items' => array(
            array('q' => 'How long does SEO take to show results?', 'a' => 'SEO is a long-term investment. Early technical and on-page improvements can show within weeks, while ranking and authority gains typically build over several months.'),
            array('q' => 'Do you guarantee first-page rankings?', 'a' => 'No one can honestly guarantee specific rankings. We focus on fixing issues, improving relevance, and building authority that improves visibility over time.'),
            array('q' => 'Is SEO still worth it in 2026?', 'a' => 'Yes. Organic search remains one of the most cost-effective channels for reaching people who are actively looking for your services.'),
            array('q' => 'What do you need from me to start?', 'a' => 'Access to your website, analytics, and Search Console, plus a short conversation about your goals and target customers.'),
        ),
    ),
);

// Return a genuine 404 for unknown SEO guide sections.
if ($section !== '' && !isset($seoSections[$section])) {
    require dirname(__DIR__, 2) . '/not-found.php';
    exit;
}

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
    $guideProcess = $seoHubGuide['process'];
    $guideBenefits = $seoHubGuide['benefits'];
    $guideFaqs = $seoHubGuide['faqs'];
    $guideRelated = array(
        'overline' => 'FROM THE JOURNAL',
        'title' => 'More SEO',
        'accent' => 'reading.',
        'link' => SITE_URL . '/blog',
        'linkLabel' => 'All articles',
        'posts' => $guidePostLookup($seoHubGuide['related']),
    );
} elseif ($section !== 'website-audit') {
    $sectionGuide = isset($seoSectionGuide[$section]) ? $seoSectionGuide[$section] : array();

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

	<!-- Home / About / Services style sections -->
	<?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>
	<?php else: ?>
	<!-- Subpage -->
	<?php if ($section === 'website-audit'): ?>
	    <?php require dirname(__DIR__) . '/components/seo-website-audit.php'; ?>
	<?php else: ?>
	<!-- Home / About / Services style sections -->
	<?php include dirname(__DIR__) . '/components/guide-sections.php'; ?>

	<section class="he-about-intro">
		<div class="auto-container he-subpage-content">
			<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
				<span>Discuss your SEO needs</span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
	</section>
	<?php endif; ?>
        <?php endif; ?>
	<?php if ($section === ''): include dirname(__DIR__) . '/components/page-cta.php'; endif; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
