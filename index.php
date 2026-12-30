<?php
$pageKey = 'index';
require __DIR__ . '/bootstrap.php';
$homePosts = array_slice($posts, 0, 3);

// Featured articles. Image and link come from the post with the same title in $posts
// when one exists; otherwise the first posts' images are used and the link goes to /blog.
$featuredArticles = [
	[
		'title'    => 'WordPress Theme Development Best Practices',
		'category' => 'WordPress',
		'excerpt'  => 'Learn how to build and customize WordPress themes.',
	],
	[
		'title'    => 'Technical SEO Audit Checklist for 2026',
		'category' => 'Technical SEO',
		'excerpt'  => 'Review important technical checks for your website.',
	],
	[
		'title'    => 'Custom WordPress Plugin Development',
		'category' => 'WordPress',
		'excerpt'  => 'Learn how custom plugins add features to WordPress websites.',
	],
];
foreach ($featuredArticles as $i => $article) {
	$match = null;
	foreach ($posts as $candidate) {
		if (isset($candidate['title']) && strcasecmp(trim($candidate['title']), $article['title']) === 0) {
			$match = $candidate;
			break;
		}
	}
	$source = $match ?? ($homePosts[$i] ?? null);
	$featuredArticles[$i]['image'] = $source['image'] ?? 'assets/images/resource/story-2.optimized.webp';
	$featuredArticles[$i]['url']   = $match ? post_url($match) : SITE_URL . '/blog';
}

$homeFaqs = [
	[
		'q' => 'What website development services do you provide?',
		'a' => 'We provide custom website development, WordPress development, PHP web development, website redesign, responsive design, and web application development.',
	],
	[
		'q' => 'Do you provide WordPress development services?',
		'a' => 'Yes. We build WordPress websites, customize themes, develop plugins, and improve existing websites.',
	],
	[
		'q' => 'Can you redesign my existing website?',
		'a' => 'Yes. We can improve your website design, mobile layout, content structure, and features. We can also review its speed and usability.',
	],
	[
		'q' => 'Do you provide SEO services with website development?',
		'a' => 'Yes. We offer technical SEO, on-page SEO, local SEO, and website speed optimization. These services help improve website performance and search visibility.',
	],
	[
		'q' => 'Can you develop custom PHP websites?',
		'a' => 'Yes. We build PHP websites and custom features. These can include contact forms, admin panels, and database systems.',
	],
	[
		'q' => 'Can you build an e-commerce website?',
		'a' => 'Yes. We can develop e-commerce features based on your needs. These may include product pages, shopping carts, checkout pages, and payment gateways.',
	],
	[
		'q' => 'How do you manage website development projects?',
		'a' => 'We start by discussing your requirements and project goals. Then, we agree on the project scope and plan the work. We share regular updates so you can follow the progress.',
	],
];
?>


<main class="he-site-home">

	<style>
		/* Paragraph text color. Small labels (.he-overline, .he-card-step) and the dark image sections keep their own colors. */
		.he-site-home :is(.he-about-copy, .he-catalog-card, .he-journal-content, .he-journal-preview .he-catalog-heading, .he-home-faq, .hx-section) p:not(.he-overline):not(.he-card-step) { color: #758078; }

		/* Hero paragraphs are white */
		.he-site-home .he-business-hero_copy p:not(.he-overline) { color: #fff; }

		/* Shared section system for the content sections (hx- prefix keeps it separate from existing styles) */
		.hx-section { padding: 96px 0; overflow: hidden; }
		.hx-tint { background: #F6F8F6; }
		.hx-head { max-width: 760px; margin: 0 0 52px; }
		.hx-head--center { margin-left: auto; margin-right: auto; text-align: center; }
		.hx-head h2 { margin: 0 0 14px; }
		.hx-head .hx-sub { margin: 0; line-height: 1.8; }

		.hx-ico { display: inline-flex; align-items: center; justify-content: center; flex: none; width: 56px; height: 56px; border-radius: 14px; background: #E4F0E9; color: #165c3d; }
		.hx-ico svg { width: 26px; height: 26px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
		.hx-ico--round { border-radius: 50%; }

		/* Image + text */
		.hx-media { display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
		.hx-media-img { position: relative; margin-right: 22px; }
		.hx-media-img::before { content: ""; position: absolute; inset: 22px -22px -22px 22px; border-radius: 24px; background: #DCEBE3; }
		.hx-media-img img { position: relative; display: block; width: 100%; height: auto; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 24px; box-shadow: 0 22px 46px rgba(17, 47, 88, .14); }
		.hx-media-copy h2 { margin: 0 0 22px; }
		.hx-media-copy p { margin: 0 0 16px; line-height: 1.85; }
		.hx-media-copy p:last-child { margin-bottom: 0; }
		.hx-media-copy .hx-lead { font-size: 1.2rem; line-height: 1.75; color: #1b2a4a; }

		/* Three open columns with dividers */
		.hx-cols3 { display: grid; grid-template-columns: repeat(3, 1fr); }
		.hx-col { padding: 0 40px; text-align: center; }
		.hx-col + .hx-col { border-left: 1px solid #DDE6E0; }
		.hx-col .hx-ico { width: 72px; height: 72px; margin-bottom: 24px; }
		.hx-col .hx-ico svg { width: 32px; height: 32px; }
		.hx-col p { margin: 0; line-height: 1.85; }

		/* Horizontal cards, two per row */
		.hx-grid2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
		.hx-hcard { display: flex; align-items: flex-start; gap: 22px; padding: 32px; background: #fff; border: 1px solid #DDE6E0; border-radius: 18px; transition: box-shadow .2s ease, transform .2s ease; }
		.hx-hcard:hover { box-shadow: 0 16px 36px rgba(17, 47, 88, .09); transform: translateY(-2px); }
		.hx-hcard p { margin: 0; line-height: 1.8; }

		/* Four cards with green top edge */
		.hx-grid4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
		.hx-pcard { padding: 34px 28px; background: #fff; border: 1px solid #DDE6E0; border-top: 4px solid #165c3d; border-radius: 18px; transition: box-shadow .2s ease, transform .2s ease; }
		.hx-pcard:hover { box-shadow: 0 16px 36px rgba(17, 47, 88, .09); transform: translateY(-2px); }
		.hx-pcard .hx-ico { margin-bottom: 22px; }
		.hx-pcard h3 { margin: 0 0 12px; font-size: 1.2rem; line-height: 1.35; color: #1b2a4a; }
		.hx-pcard p { margin: 0 0 12px; line-height: 1.75; }
		.hx-pcard p:last-child { margin-bottom: 0; }

		/* Technology tiles, last row centred */
		.hx-tiles { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
		.hx-tile { flex: 0 0 calc(25% - 15px); box-sizing: border-box; padding: 32px 22px; background: #fff; border: 1px solid #DDE6E0; border-radius: 16px; text-align: center; transition: box-shadow .2s ease, transform .2s ease; }
		.hx-tile:hover { box-shadow: 0 16px 36px rgba(17, 47, 88, .09); transform: translateY(-2px); }
		.hx-tile .hx-ico { margin-bottom: 18px; }
		.hx-tile h3 { margin: 0 0 8px; font-size: 1.1rem; color: #165c3d; }
		.hx-tile p { margin: 0; line-height: 1.7; }

		@media (max-width: 1100px) {
			.hx-grid4 { grid-template-columns: repeat(2, 1fr); }
			.hx-tile { flex-basis: calc(33.333% - 14px); }
		}
		@media (max-width: 991px) {
			.hx-section { padding: 68px 0; }
			.hx-media { grid-template-columns: 1fr; gap: 56px; }
			.hx-cols3 { grid-template-columns: 1fr; gap: 40px; }
			.hx-col { padding: 0; }
			.hx-col + .hx-col { border-left: 0; border-top: 1px solid #DDE6E0; padding-top: 40px; }
			.hx-grid2 { grid-template-columns: 1fr; }
			.hx-tile { flex-basis: calc(50% - 10px); }
		}
		@media (max-width: 640px) {
			.hx-grid4 { grid-template-columns: 1fr; }
			.hx-hcard { padding: 24px; gap: 16px; }
			.hx-tile { flex-basis: 100%; }
			.hx-media-img { margin-right: 14px; }
			.hx-media-img::before { inset: 14px -14px -14px 14px; }
		}
	</style>

	<!-- 1. Hero -->
	<section class="he-business-hero" aria-labelledby="home-title">
		<div class="he-business-hero_photo">
			<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="Professionals working together on a business project" fetchpriority="high" decoding="async">
		</div>
		<div class="auto-container he-business-hero_inner">
			<div class="he-business-hero_copy">
				<p class="he-overline">WEB DEVELOPMENT SERVICES <span aria-hidden="true">&middot;</span> SEO SERVICES</p>
				<h1 id="home-title">Website Development Services for <span class="he-h2-accent">Growing Businesses</span></h1>
				<p class="he-lead">Webgrowth Digital builds professional websites for growing businesses. We offer custom website development, WordPress development, PHP development, website redesign, and SEO services.</p>
				<p class="he-lead">We create websites that look good and work well on all devices. Our focus is simple design, easy navigation, fast loading, and useful features. Whether you need a new website or want to improve your current one, we can help.</p>
				<div class="he-business-hero_actions">
					<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
						<span>Discuss Your Website Project</span>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>
					<a class="he-text-button" href="<?php echo SITE_URL; ?>/services">View Our Services <span aria-hidden="true">&#8594;</span></a>
				</div>
				<div class="he-hero-tags" aria-label="Technologies We Work With">
					<span>WordPress</span>
					<span>PHP</span>
					<span>HTML &amp; CSS</span>
					<span>JavaScript</span>
					<span>React</span>
					<span>Next.js</span>
					<span>MySQL</span>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. Web Development and SEO Built Around Your Business -->
	<section class="he-about-intro" aria-labelledby="intro-title">
		<div class="auto-container he-about-intro_grid">
			<div class="he-about-photo">
				<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-3.optimized.webp" width="294" height="392" alt="Professional planning a project" loading="lazy" decoding="async">
			</div>
			<div class="he-about-copy">
				<p class="he-overline">WEB DEVELOPMENT AND SEO</p>
				<h2 id="intro-title">Web Development and SEO Built <span class="he-h2-accent">Around Your Business</span></h2>
				<p>A good website helps people understand your business and contact you. We combine website development with search engine optimization (SEO) to improve your online presence.</p>
				<p>We first learn about your business and your target audience. Then, we plan the right website structure and features. Our goal is to create a website that is easy to use and supports your business goals.</p>
			</div>
		</div>
	</section>

	<!-- 3. Professional Web Development and SEO Services -->
	<section class="he-service-catalog" id="home-services" aria-labelledby="home-services-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">SERVICES OVERVIEW</p>
					<h2 id="home-services-title">Professional Web Development and <span class="he-h2-accent">SEO Services</span></h2>
				</div>
			</div>
			<div class="he-catalog-grid">
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-code" aria-hidden="true"></span>
					<p class="he-card-step">01 / BUILD</p>
					<h3>Custom Website Development</h3>
					<p>We build custom websites for businesses with different needs. Each website is planned around your services, goals, and customers.</p>
					<p>We create clear pages, useful features, and simple layouts. Our business website development services help you build a strong online presence and reach more potential customers.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[0]), ENT_QUOTES, 'UTF-8'); ?>">Explore Website Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fab fa-wordpress" aria-hidden="true"></span>
					<p class="he-card-step">02 / BUILD</p>
					<h3>WordPress Development Services</h3>
					<p>We build and improve WordPress websites for businesses. Our WordPress development services include theme customization, plugin development, website updates, and custom features.</p>
					<p>WordPress is a flexible content management system (CMS). It lets you update pages, publish articles, and manage website content without writing code.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[1]), ENT_QUOTES, 'UTF-8'); ?>">Explore WordPress Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-terminal" aria-hidden="true"></span>
					<p class="he-card-step">03 / ENGINEER</p>
					<h3>PHP Web Development</h3>
					<p>We provide PHP web development for websites that need custom features. We can build contact forms, admin panels, database systems, and other website functions.</p>
					<p>Our focus is clean code, reliable performance, and easy website management. We build solutions based on your project needs.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[2]), ENT_QUOTES, 'UTF-8'); ?>">Explore PHP Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-desktop" aria-hidden="true"></span>
					<p class="he-card-step">04 / REDESIGN</p>
					<h3>Website Redesign and Responsive Design</h3>
					<p>An old website can make your business look less professional. We redesign websites with modern layouts, clear content, and better navigation.</p>
					<p>We make sure your website works on desktop, tablet, and mobile devices. We also create a user friendly website with simple menus and clear page layouts.</p>
					<a href="<?php echo SITE_URL; ?>/services">Explore Website Redesign <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-window-maximize" aria-hidden="true"></span>
					<p class="he-card-step">05 / APPLICATIONS</p>
					<h3>Web Application Development</h3>
					<p>We build web applications and custom website features for businesses. These can include dashboards, online forms, and database systems.</p>
					<p>For online stores, we can add product pages, shopping carts, checkout pages, and payment gateways. We choose features based on your business needs.</p>
					<a href="<?php echo SITE_URL; ?>/services">Explore Web Application Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-tachometer" aria-hidden="true"></span>
					<p class="he-card-step">06 / TECHNICAL</p>
					<h3>Technical SEO Services</h3>
					<p>Technical SEO helps search engines find and understand your website. We check website structure, indexing, crawling, mobile usability, and page speed.</p>
					<p>We find technical issues and suggest clear ways to fix them. We also review Core Web Vitals to help improve website performance.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[4]), ENT_QUOTES, 'UTF-8'); ?>">Explore Technical SEO <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fas fa-file-lines" aria-hidden="true"></span>
					<p class="he-card-step">07 / ON-PAGE</p>
					<h3>On-Page SEO Services</h3>
					<p>On-page SEO helps improve your website pages for search engines and visitors. We work on page titles, headings, meta descriptions, images, and internal links.</p>
					<p>We also improve page content with relevant keywords. Our aim is to make every page clear, useful, and easy to read.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[5]), ENT_QUOTES, 'UTF-8'); ?>">Explore On-Page SEO <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-map-marker" aria-hidden="true"></span>
					<p class="he-card-step">08 / LOCAL</p>
					<h3>Local SEO Services</h3>
					<p>Local SEO helps people find your business in local search results. We review your website content, business information, and location pages.</p>
					<p>We help improve your local online presence so potential customers can find your services more easily.</p>
					<a href="<?php echo htmlspecialchars(seo_url('local-seo'), ENT_QUOTES, 'UTF-8'); ?>">Explore Local SEO Guides <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-share-alt" aria-hidden="true"></span>
					<p class="he-card-step">09 / OPTIMIZE</p>
					<h3>Website Speed Optimization</h3>
					<p>A slow website can frustrate visitors. It can also affect your search performance.</p>
					<p>We check your website speed and find areas that need improvement. Our work may include image compression, caching, code improvements, and other performance fixes.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[7]), ENT_QUOTES, 'UTF-8'); ?>">Explore Website Speed Optimization <span aria-hidden="true">&#8594;</span></a>
				</article>
			</div>
		</div>
	</section>

	<!-- 4. Your Website Development Company for Business Growth -->
	<section class="hx-section hx-tint" aria-labelledby="company-title">
		<div class="auto-container hx-media">
			<div class="hx-media-img">
				<img src="<?php echo SITE_URL; ?>/assets/images/resource/contact.optimized.webp" width="564" height="423" alt="Business professionals reviewing information together" loading="lazy" decoding="async">
			</div>
			<div class="hx-media-copy">
				<p class="he-overline">WEBGROWTH DIGITAL</p>
				<h2 id="company-title">Your Website Development Company for <span class="he-h2-accent">Business Growth</span></h2>
				<p class="hx-lead">Choosing the right website development company is important for your business. You need a website that looks professional, works well, and helps customers understand your services.</p>
				<p>Webgrowth Digital builds websites around your business needs. We focus on clean design, useful features, and reliable development.</p>
				<p>Whether you need a simple business website or a custom web application, we can help you choose the right solution.</p>
			</div>
		</div>
	</section>

	<!-- 5. WordPress Development Services for Flexible Websites -->
	<section class="hx-section" aria-labelledby="wordpress-title">
		<div class="auto-container">
			<div class="hx-head hx-head--center">
				<p class="he-overline">WORDPRESS DEVELOPMENT</p>
				<h2 id="wordpress-title">WordPress Development Services for <span class="he-h2-accent">Flexible Websites</span></h2>
			</div>
			<div class="hx-cols3">
				<div class="hx-col">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></span>
					<p>WordPress makes website management easier for businesses. You can use it to manage service pages, blogs, images, and other content.</p>
				</div>
				<div class="hx-col">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg></span>
					<p>We help businesses build and improve WordPress websites. Our work includes theme customization, custom plugins, website features, and speed improvements.</p>
				</div>
				<div class="hx-col">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></span>
					<p>We focus on responsive design, simple content management, and reliable performance. This helps you manage your website as your business grows.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. SEO-Friendly Website Design and Development -->
	<section class="hx-section hx-tint" aria-labelledby="seo-friendly-title">
		<div class="auto-container">
			<div class="hx-head hx-head--center">
				<p class="he-overline">SEO-FRIENDLY DESIGN</p>
				<h2 id="seo-friendly-title">SEO-Friendly Website Design and <span class="he-h2-accent">Development</span></h2>
			</div>
			<div class="hx-grid2">
				<div class="hx-hcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></span>
					<p>A good website should be easy to use and easy to understand. We create a clear user interface (UI) with simple layouts, readable text, and easy navigation.</p>
				</div>
				<div class="hx-hcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
					<p>We also consider SEO during development. This includes mobile design, page structure, internal links, and Core Web Vitals.</p>
				</div>
				<div class="hx-hcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
					<p>Our web design and development approach helps create a better experience for visitors. It also gives search engines a clear view of your website content.</p>
				</div>
				<div class="hx-hcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
					<p>We understand how website performance and search visibility support digital marketing. Our goal is to build a strong foundation for your online growth.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 7. Explore Website Development Solutions -->
	<section class="he-image-statement" aria-labelledby="web-dev-categories-title">
		<img src="<?php echo SITE_URL; ?>/assets/images/resource/contact.optimized.webp" width="564" height="423" alt="Business professionals reviewing information together" loading="lazy" decoding="async">
		<div class="he-image-statement_overlay"></div>
		<div class="auto-container">
			<div class="he-image-statement_copy">
				<p class="he-overline">WEB DEVELOPMENT CATEGORIES</p>
				<h2 id="web-dev-categories-title">Explore Website <span class="he-h2-accent">Development</span> Solutions</h2>
				<p>Explore our website development resources to learn more about building and improving websites.</p>
				<div class="he-category-grid">
					<article class="he-category-card">
						<h3>PHP Development Guides</h3>
						<p>Learn about PHP features and backend development.</p>
						<a class="he-green-link" href="<?php echo web_development_url('php'); ?>">Explore PHP Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>WordPress Development Guides</h3>
						<p>Explore WordPress themes, plugins, and website management.</p>
						<a class="he-green-link" href="<?php echo web_development_url('wordpress'); ?>">Explore WordPress Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Frontend Development</h3>
						<p>Learn how developers build website layouts and features.</p>
						<a class="he-green-link" href="<?php echo web_development_url('frontend'); ?>">Explore Frontend Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Responsive Design</h3>
						<p>Understand how websites work on different screen sizes.</p>
						<a class="he-green-link" href="<?php echo web_development_url('responsive-design'); ?>">Explore Responsive Design Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Website Security</h3>
						<p>Learn how to protect your website.</p>
						<a class="he-green-link" href="<?php echo web_development_url('website-security'); ?>">Explore Website Security Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Website Performance</h3>
						<p>Find ways to improve website speed and usability.</p>
						<a class="he-green-link" href="<?php echo web_development_url('performance'); ?>">Explore Website Performance Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- 8. Explore Search Engine Optimization -->
	<section class="he-image-statement" aria-labelledby="seo-categories-title" style="margin-top: 0;">
		<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="SEO strategy and planning" loading="lazy" decoding="async">
		<div class="he-image-statement_overlay"></div>
		<div class="auto-container">
			<div class="he-image-statement_copy he-seo-split">
				<div class="he-seo-text">
					<p class="he-overline">SEO CATEGORIES</p>
					<h2 id="seo-categories-title">Explore Search Engine <span class="he-h2-accent">Optimization</span></h2>
					<p>Our SEO resources cover important topics that can help improve your website.</p>
				</div>
				<div class="he-category-grid">
					<article class="he-category-card">
						<h3>Technical SEO Guides</h3>
						<p>Learn about crawling, indexing, and website structure.</p>
						<a class="he-green-link" href="<?php echo seo_url('technical-seo'); ?>">Explore Technical SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>On-Page SEO Guides</h3>
						<p>Improve page titles, headings, and content.</p>
						<a class="he-green-link" href="<?php echo seo_url('on-page-seo'); ?>">Explore On-Page SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Off-Page SEO</h3>
						<p>Understand links and other external SEO signals.</p>
						<a class="he-green-link" href="<?php echo seo_url('off-page-seo'); ?>">Explore Off-Page SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Local SEO Guides</h3>
						<p>Learn how to improve local search visibility.</p>
						<a class="he-green-link" href="<?php echo seo_url('local-seo'); ?>">Explore Local SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Keyword Research</h3>
						<p>Find useful search terms for your business.</p>
						<a class="he-green-link" href="<?php echo seo_url('keyword-research'); ?>">Explore Keyword Research Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Content Optimization</h3>
						<p>Make your website content clear and helpful.</p>
						<a class="he-green-link" href="<?php echo seo_url('content-seo'); ?>">Explore Content Optimization Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- 9. Featured Articles and Tutorials -->
	<section class="he-journal-preview" aria-labelledby="journal-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">FEATURED ARTICLES AND TUTORIALS</p>
					<h2 id="journal-title">Featured <span class="he-h2-accent">Articles</span> and Tutorials</h2>
					<p>Explore our articles to learn more about website development and SEO.</p>
				</div>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/blog">Read all articles <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($featuredArticles as $article): ?>
					<article>
						<a class="he-journal-image" href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>">
							<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8'); ?>" width="480" height="360" alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
							<span><?php echo htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8'); ?></span>
						</a>
						<div class="he-journal-content">
							<h3><a href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
							<p><?php echo htmlspecialchars($article['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
							<a class="he-green-link" href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>">Read full article: <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?> <span aria-hidden="true">&#8594;</span></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 10. Practical Web Development and SEO for Your Business -->
	<section class="hx-section hx-tint" aria-labelledby="practical-title">
		<div class="auto-container">
			<div class="hx-head hx-head--center">
				<p class="he-overline">PRACTICAL APPROACH</p>
				<h2 id="practical-title">Practical Web Development and SEO for <span class="he-h2-accent">Your Business</span></h2>
			</div>
			<div class="hx-grid4">
				<div class="hx-pcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span>
					<h3>Development Around Your Needs</h3>
					<p>Every business is different. We discuss your goals and plan website features around your needs.</p>
				</div>
				<div class="hx-pcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
					<h3>Development and SEO Together</h3>
					<p>We consider SEO during website development. This includes page structure, mobile usability, and website speed.</p>
				</div>
				<div class="hx-pcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span>
					<h3>Practical Technical Work</h3>
					<p>We focus on responsive design, useful features, clean code, and website performance. We choose solutions that fit your project.</p>
				</div>
				<div class="hx-pcard">
					<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></span>
					<h3>Clear Project Communication</h3>
					<p>We keep website projects simple and organized. First, we discuss your needs and agree on the project scope. Then, we share updates as work moves forward. You know what we are working on and what comes next.</p>
					<p>Good project management helps keep development work on track and makes communication easier.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 11. Technologies We Work With (then the existing slider) -->
	<section class="hx-section" aria-labelledby="tech-title">
		<div class="auto-container">
			<div class="hx-head hx-head--center">
				<p class="he-overline">TECHNOLOGIES</p>
				<h2 id="tech-title">Technologies <span class="he-h2-accent">We Work With</span></h2>
				<p class="hx-sub">We use modern technologies to build and improve business websites.</p>
			</div>
			<div class="hx-tiles">
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></span>
					<h3>WordPress</h3>
					<p>Flexible website development and content management.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg></span>
					<h3>PHP</h3>
					<p>Backend development and custom website features.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span>
					<h3>HTML and CSS</h3>
					<p>Website structure and design.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></span>
					<h3>JavaScript</h3>
					<p>Interactive website features.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></span>
					<h3>React</h3>
					<p>Modern frontend development.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
					<h3>Next.js</h3>
					<p>Website and web application development.</p>
				</div>
				<div class="hx-tile">
					<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></span>
					<h3>MySQL</h3>
					<p>Database development for dynamic websites.</p>
				</div>
			</div>
		</div>
	</section>

	<?php include __DIR__ . '/frontend/components/technology-slider.php'; ?>

	<!-- 12. FAQ -->
	<section class="he-home-faq" aria-labelledby="home-faq-title">
		<div class="auto-container">
			<div class="he-home-faq_heading">
				<p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
				<h2 id="home-faq-title">Questions About Our <span class="he-h2-accent">Web Development and SEO Services</span></h2>
			</div>

			<div class="he-home-faq_list">
				<?php foreach ($homeFaqs as $faq): ?>
					<details>
						<summary><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
						<p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 13. Let's Make Your Next Website Move Count -->
	<section class="he-contact-ribbon" aria-labelledby="ribbon-title">
		<div class="auto-container he-contact-ribbon_inner">
			<div>
				<h2 id="ribbon-title">Let's Make Your Next Website <span class="he-h2-accent">Move Count</span></h2>
				<p>Your website should do more than show information. It should help people understand your business, explore your services, and contact you.</p>
				<p>Webgrowth Digital combines website development and SEO to help businesses build a strong online presence. We focus on useful solutions, clear communication, and reliable websites.</p>
				<a class="he-ribbon-link" href="<?php echo SITE_URL; ?>/contact">Discuss Your Project <span aria-hidden="true">&#8594;</span></a>
			</div>
			<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="Business professionals collaborating" loading="lazy" decoding="async">
		</div>
	</section>

	<!-- 14. Ready to Improve Your Website? -->
	<section class="he-final-cta" aria-labelledby="final-cta-title">
		<div class="auto-container">
			<h2 id="final-cta-title">Ready to Improve <span class="he-h2-accent">Your Website?</span></h2>
			<p>Do you need a new business website, WordPress development, custom PHP features, or SEO support?</p>
			<p>Webgrowth Digital can help you plan and build the right solution for your business.</p>
			<p><strong>Contact us today to discuss your website project and take the next step toward a stronger online presence.</strong></p>
			<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
				<span>Contact Us Today</span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
	</section>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>