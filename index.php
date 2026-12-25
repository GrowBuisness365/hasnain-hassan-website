<?php
$pageKey = 'index';
require __DIR__ . '/bootstrap.php';
$homePosts = array_slice($posts, 0, 3);
?>


<main class="he-site-home">
	<section class="he-business-hero" aria-labelledby="home-title">
		<div class="he-business-hero_photo">
			<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="Professionals working together on a business project" fetchpriority="high" decoding="async">
		</div>
		<div class="auto-container he-business-hero_inner">
			<div class="he-business-hero_copy">
				<p class="he-overline">WEB DEVELOPMENT SERVICES <span aria-hidden="true">&middot;</span> SEO SERVICES</p>
				<h1 id="home-title">Website Development Services for <span class="he-h2-accent">Growing Businesses</span></h1>
				<p class="he-lead">Webgrowth Digital helps businesses build and improve their websites through custom website development, WordPress and PHP development, website redesign, and practical SEO. We focus on responsive experiences, technical foundations, and search visibility.</p>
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
				<div class="he-hero-tags" aria-label="Services">
					<span>WordPress</span>
					<span>PHP</span>
					<span>React &amp; Next.js</span>
					<span>Technical SEO</span>
				</div>
			</div>
		</div>
	</section>

	<section class="he-about-intro" aria-labelledby="intro-title">
		<div class="auto-container he-about-intro_grid">
			<div class="he-about-photo">
				<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-3.optimized.webp" width="294" height="392" alt="Professional planning a project" loading="lazy" decoding="async">
				<span>Web development<br>with search in mind</span>
			</div>
			<div class="he-about-copy">
				<p class="he-overline">A PRACTICAL APPROACH</p>
				<h2 id="intro-title">Web Development and SEO Built Around <span class="he-h2-accent">Your Business</span>.</h2>
				<p>Webgrowth Digital combines professional web development services with practical search engine optimization (SEO) to help businesses create fast, user-friendly, and search-friendly websites. We focus on clear site structure, technical performance, and useful content so visitors and search engines can understand your website.</p>
				<p>Our website development services include WordPress website development, custom PHP development, and modern frontend development with React and Next.js. Every project is planned around your business goals, audience, and website requirements.</p>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/about">More about our approach <span aria-hidden="true">&#8594;</span></a>
				<div class="he-capability-note">
					<strong>Development + SEO</strong>
					<span>One thoughtful foundation for your website.</span>
				</div>
			</div>
		</div>
	</section>


	<section class="he-service-catalog" id="home-services" aria-labelledby="home-services-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">SERVICES OVERVIEW</p>
					<h2 id="home-services-title">Professional Web Development and <span class="he-h2-accent">SEO Services</span>.</h2>
				</div>
				<p>Explore website development, WordPress and PHP development, technical SEO, on-page SEO, local SEO, and website speed optimization. Choose the support that matches your website goals.</p>
			</div>
			<div class="he-catalog-grid">
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-code" aria-hidden="true"></span>
					<p class="he-card-step">01 / BUILD</p>
					<h3>Custom Website Development</h3>
					<p>Custom website development using PHP, HTML, CSS, Bootstrap, Tailwind CSS, React, and Next.js to create responsive business websites.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[0]), ENT_QUOTES, 'UTF-8'); ?>">Explore Website Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fab fa-wordpress" aria-hidden="true"></span>
					<p class="he-card-step">02 / BUILD</p>
					<h3>WordPress Development</h3>
					<p>WordPress website development for businesses that need flexible, manageable websites tailored to their services and customers.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[1]), ENT_QUOTES, 'UTF-8'); ?>">Explore WordPress Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-terminal" aria-hidden="true"></span>
					<p class="he-card-step">03 / ENGINEER</p>
					<h3>PHP Development</h3>
					<p>Custom PHP web development for dynamic websites, business features, and server-side web applications.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[2]), ENT_QUOTES, 'UTF-8'); ?>">Explore PHP Development <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-tachometer" aria-hidden="true"></span>
					<p class="he-card-step">04 / TECHNICAL</p>
					<h3>Technical SEO</h3>
					<p>Technical SEO services covering crawlability, indexability, website structure, page speed, and structured data.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[4]), ENT_QUOTES, 'UTF-8'); ?>">Explore Technical SEO <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fas fa-file-lines" aria-hidden="true"></span>
					<p class="he-card-step">05 / ON-PAGE</p>
					<h3>On-Page SEO</h3>
					<p>On-page SEO services that improve titles, meta descriptions, headings, content relevance, and internal links.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[5]), ENT_QUOTES, 'UTF-8'); ?>">Explore On-Page SEO <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-map-marker" aria-hidden="true"></span>
					<p class="he-card-step">06 / LOCAL</p>
					<h3>Local SEO</h3>
                                        <p>Local SEO support to help businesses improve visibility in local search results and reach nearby customers.</p>
                                        <a href="<?php echo htmlspecialchars(seo_url('local-seo'), ENT_QUOTES, 'UTF-8'); ?>">Explore Local SEO Guides <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-share-alt" aria-hidden="true"></span>
					<p class="he-card-step">07 / OPTIMIZE</p>
					<h3>Website Speed Optimization</h3>
					<p>Website speed optimization to improve loading performance, Core Web Vitals, and overall website responsiveness.</p>
					<a href="<?php echo htmlspecialchars(service_url($services[7]), ENT_QUOTES, 'UTF-8'); ?>">Explore Website Speed Optimization <span aria-hidden="true">&#8594;</span></a>
				</article>
			</div>
		</div>
	</section>

	<section class="he-image-statement" aria-labelledby="web-dev-categories-title">
		<img src="<?php echo SITE_URL; ?>/assets/images/resource/contact.optimized.webp" width="564" height="423" alt="Business professionals reviewing information together" loading="lazy" decoding="async">
		<div class="he-image-statement_overlay"></div>
		<div class="auto-container">
			<div class="he-image-statement_copy">
				<p class="he-overline">WEB DEVELOPMENT CATEGORIES</p>
				<h2 id="web-dev-categories-title">Explore Website <span class="he-h2-accent">Development</span> Solutions.</h2>
				<p>Explore practical website development guidance covering WordPress, PHP, frontend development, responsive design, website security, and performance.</p>
				<div class="he-category-grid">
					<article class="he-category-card">
						<h3>PHP Development Guides</h3>
						<p>Server-side development with PHP for dynamic web applications.</p>
						<a class="he-green-link" href="<?php echo web_development_url('php'); ?>">Explore PHP Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>WordPress Development Guides</h3>
						<p>Flexible WordPress websites built around your business needs.</p>
						<a class="he-green-link" href="<?php echo web_development_url('wordpress'); ?>">Explore WordPress Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Frontend Development</h3>
						<p>HTML, CSS, Bootstrap, Tailwind CSS, React, and Next.js for responsive interfaces.</p>
						<a class="he-green-link" href="<?php echo web_development_url('frontend'); ?>">Explore Frontend Development Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Responsive Design</h3>
						<p>Websites that adapt cleanly to every screen size without sacrificing performance.</p>
						<a class="he-green-link" href="<?php echo web_development_url('responsive-design'); ?>">Explore Responsive Design Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Website Security</h3>
						<p>Protect your website from common threats with hardening and best practices.</p>
						<a class="he-green-link" href="<?php echo web_development_url('website-security'); ?>">Explore Website Security Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Website Performance</h3>
						<p>Optimize load speed, Core Web Vitals, and overall responsiveness.</p>
						<a class="he-green-link" href="<?php echo web_development_url('performance'); ?>">Explore Website Performance Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
				</div>
			</div>
		</div>
	</section>


	<section class="he-image-statement" aria-labelledby="seo-categories-title" style="margin-top: 0;">
		<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="SEO strategy and planning" loading="lazy" decoding="async">
		<div class="he-image-statement_overlay"></div>
		<div class="auto-container">
			<div class="he-image-statement_copy he-seo-split">
				<div class="he-seo-text">
					<p class="he-overline">SEO CATEGORIES</p>
					<h2 id="seo-categories-title">Explore Search Engine <span class="he-h2-accent">Optimization</span>.</h2>
					<p>Learn about technical SEO, on-page SEO, off-page SEO, local SEO, keyword research, and content optimization.</p>
				</div>
				<div class="he-category-grid">
					<article class="he-category-card">
						<h3>Technical SEO Guides</h3>
						<p>Crawlability, indexability, site structure, and page speed.</p>
						<a class="he-green-link" href="<?php echo seo_url('technical-seo'); ?>">Explore Technical SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>On-Page SEO Guides</h3>
						<p>Titles, descriptions, headings, and content aligned with search intent.</p>
						<a class="he-green-link" href="<?php echo seo_url('on-page-seo'); ?>">Explore On-Page SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Off-Page SEO</h3>
						<p>Relevant visibility, references, and trust signals for your website.</p>
						<a class="he-green-link" href="<?php echo seo_url('off-page-seo'); ?>">Explore Off-Page SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Local SEO Guides</h3>
						<p>Help nearby customers find your business through local search.</p>
						<a class="he-green-link" href="<?php echo seo_url('local-seo'); ?>">Explore Local SEO Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Keyword Research</h3>
						<p>Find the search terms your audience uses to discover services like yours.</p>
						<a class="he-green-link" href="<?php echo seo_url('keyword-research'); ?>">Explore Keyword Research Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
					<article class="he-category-card">
						<h3>Content Optimization</h3>
						<p>Create content that ranks and converts with clear structure and purpose.</p>
						<a class="he-green-link" href="<?php echo seo_url('content-seo'); ?>">Explore Content Optimization Guides <span aria-hidden="true">&#8594;</span></a>
					</article>
				</div>
			</div>
		</div>
	</section>


	<section class="he-journal-preview" aria-labelledby="journal-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">FROM THE JOURNAL</p>
					<h2 id="journal-title">Featured <span class="he-h2-accent">articles</span> and tutorials.</h2>
				</div>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/blog">Read all articles <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($homePosts as $post): ?>
					<article>
						<a class="he-journal-image" href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>">
							<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>" width="480" height="360" alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
							<span><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
						</a>
						<div class="he-journal-content">
							<p class="he-journal-meta"><?php echo htmlspecialchars($post['read'], ENT_QUOTES, 'UTF-8'); ?></p>
							<h3><a href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
							<p><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
							<a class="he-green-link" href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>">Read full article: <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?> <span aria-hidden="true">&#8594;</span></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>


	<section class="he-about-intro" aria-labelledby="why-title" style="background: #F6F8F6;">
		<div class="auto-container he-why-layout">
			<div class="he-why-intro">
				<p class="he-overline">WHY CHOOSE WEBGROWTH DIGITAL</p>
				<h2 id="why-title">Practical Web Development and <span class="he-h2-accent">SEO for Your Business</span>.</h2>
				<p>Webgrowth Digital brings website development and SEO together to help businesses build, improve, and maintain useful, search-friendly websites.</p>
			</div>
			<div class="he-why-cards">
				<article class="he-why-card">
					<h3>Development Around Your Needs</h3>
					<p>Website solutions planned around your requirements, services, and intended audience.</p>
				</article>
				<article class="he-why-card">
					<h3>Development and SEO Together</h3>
					<p>Technical foundations and search considerations addressed together when planning and improving your website.</p>
				</article>
				<article class="he-why-card">
					<h3>Practical Technical Work</h3>
					<p>Support across PHP, WordPress, frontend development, website functionality, and performance improvements.</p>
				</article>
				<article class="he-why-card">
					<h3>Clear Project Communication</h3>
					<p>Understand the project scope, priorities, and practical next steps before work moves forward.</p>
				</article>
			</div>
		</div>
	</section>

	<section class="he-benefits" aria-labelledby="resources-title">
		<div class="auto-container he-benefits_grid">
			<div class="he-benefits_intro">
				<p class="he-overline">LATEST RESOURCES</p>
				<h2 id="resources-title">Useful <span class="he-h2-accent">tools and</span> guides.</h2>
				<p>Practical resources for developers, SEO practitioners, and website owners.</p>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/resources">Browse all resources <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="he-benefit-list">
				<article class="he-resource-card">
					<h3>SEO Checklists</h3>
					<p>Technical, on-page, and off-page SEO checklists for auditing your site.</p>
					<a class="he-green-link" href="<?php echo resource_url('seo-checklists'); ?>">View <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-resource-card">
					<h3>Web Development Guides</h3>
					<p>Comprehensive guides for building modern, responsive websites.</p>
					<a class="he-green-link" href="<?php echo resource_url('web-development-guides'); ?>">View <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-resource-card">
					<h3>WordPress Resources</h3>
					<p>Theme development, plugin best practices, and WordPress optimization.</p>
					<a class="he-green-link" href="<?php echo resource_url('wordpress-resources'); ?>">View <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-resource-card">
					<h3>PHP Code Examples</h3>
					<p>Practical PHP snippets and patterns for common development tasks.</p>
					<a class="he-green-link" href="<?php echo resource_url('php-code-examples'); ?>">View <span aria-hidden="true">&#8594;</span></a>
				</article>
			</div>
		</div>
	</section>

	<?php include __DIR__ . '/frontend/components/technology-slider.php'; ?>

        <section class="he-home-faq" aria-labelledby="home-faq-title">
                <div class="auto-container">
                        <div class="he-home-faq_heading">
                                <p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
                                <h2 id="home-faq-title">Questions About Our <span class="he-h2-accent">Web Development and SEO Services</span>.</h2>
                                <p>Find answers about our website development, redesign, SEO support, project process, and ongoing maintenance.</p>
                        </div>

                        <?php if (isset($faqs) && is_array($faqs) && !empty($faqs)): ?>
                                <div class="he-home-faq_list">
                                        <?php foreach ($faqs as $faq): ?>
                                                <?php if (!isset($faq['q'], $faq['a'])) { continue; } ?>
                                                <details>
                                                        <summary><?php echo htmlspecialchars((string) $faq['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
                                                        <p><?php echo htmlspecialchars((string) $faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                                                </details>
                                        <?php endforeach; ?>
                                </div>
                        <?php endif; ?>
                </div>
        </section>
	<section class="he-contact-ribbon" aria-labelledby="ribbon-title">
		<div class="auto-container he-contact-ribbon_inner">
			<div>
				<p class="he-overline">HAVE A PROJECT IN MIND?</p>
				<h2 id="ribbon-title">Let's make your <span class="he-h2-accent">next website</span> move count.</h2>
				<p>Tell us about your project, goals, and website requirements.</p>
				<a class="he-ribbon-link" href="<?php echo SITE_URL; ?>/contact">Talk about your project <span aria-hidden="true">&#8594;</span></a>
			</div>
			<img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp" width="523" height="392" alt="Business professionals collaborating" loading="lazy" decoding="async">
		</div>
	</section>

	<section class="he-final-cta" aria-labelledby="final-cta-title">
		<div class="auto-container">
			<p class="he-overline">YOUR NEXT STEP STARTS HERE</p>
			<h2 id="final-cta-title">Ready to <span class="he-h2-accent">improve your</span> website?</h2>
			<p>Share your goals and we'll help you identify a practical place to begin.</p>
			<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact">
				<span>Discuss Your Project</span>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"></line>
					<polyline points="12 5 19 12 12 19"></polyline>
				</svg>
			</a>
		</div>
	</section>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>



