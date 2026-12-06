<?php
$pageKey = 'services';
$crumbs = array(array('label' => 'Services'));
require __DIR__ . '/bootstrap.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Webgrowth",
  "url": "<?php echo htmlspecialchars(rtrim(SITE_URL, '/') . '/', ENT_QUOTES, 'UTF-8'); ?>"
}
</script>
<style>
  .he-page-theme h1,
  .he-page-theme h2,
  .he-page-theme h3,
  .he-page-theme h4,
  .he-page-theme h5,
  .he-page-theme h6 {
    font-family: inherit !important;
    color: #145C3D !important;
    font-weight: 600 !important;
  }

  .he-page-theme h2 .he-h2-accent {
    color: #1A2A43 !important;
    font-weight: 600 !important;
  }

  .he-page-theme .he-overline {
    font-size: 12px !important;
    letter-spacing: .12em !important;
    text-transform: uppercase !important;
  }

  .he-page-theme .he-green-link,
  .he-page-theme .he-catalog-card > a {
    color: #348c48 !important;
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

  .he-page-theme .he-green-link,
  .he-page-theme .he-catalog-card > a {
    transition: color 0.25s ease !important;
  }

  .he-page-theme .he-green-link:hover,
  .he-page-theme .he-catalog-card > a:hover {
    color: #0B3828 !important;
  }
</style>

<?php include __DIR__ . '/components/page-title.php'; ?>

<?php
$seoServices = array_values(array_filter($services, function ($service) {
	return in_array($service['category'], array('SEO', 'Performance'), true);
}));
$featuredProjects = array_values(array_filter($projects, function ($project) {
	return !empty($project['featured']);
}));
$whatsappPhone = preg_replace('/\D+/', '', CONTACT_PHONE_HREF);
$serviceFaqs = array(
	array('q' => 'How much does a website cost?', 'a' => 'Pricing depends on the number of pages, features, platform, content, and integrations. After we discuss the scope, I will provide a clear quote before work begins.'),
	array('q' => 'How long does a website take to build?', 'a' => 'The timeline depends on the project scope and when content and feedback are ready. I will share milestones and a target launch date once we agree on the requirements.'),
	array('q' => 'Can you redesign my existing website?', 'a' => 'Yes. We can review your current site, identify what should change, and plan a redesign that improves its structure and experience while preserving important content.'),
	array('q' => 'Will my website work on phones and tablets?', 'a' => 'Yes. Responsive layouts are part of the build, and the site is checked at common phone, tablet, and desktop sizes.'),
	array('q' => 'How many revisions are included?', 'a' => 'The proposal will define the review and revision process for your project so expectations are clear before development starts.'),
	array('q' => 'Can you maintain the website after launch?', 'a' => 'Yes. Updates, backups, security checks, and content changes can be discussed and scoped as ongoing maintenance.'),
);
?>

<main class="he-page-theme">
	<section class="he-service-catalog" id="our-services" aria-labelledby="services-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">OUR SERVICES</p>
					<h2 id="services-title">Websites made for <span class="he-h2-accent">your next step.</span></h2>
				</div>
				<p>Choose a website that fits your business, audience, and goals. Every project starts with a clear plan and a direct path for visitors to take action.</p>
			</div>
			<div class="he-catalog-grid">
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-building" aria-hidden="true"></span>
					<p class="he-card-step">01 / BUSINESS</p>
					<h3>Business Website</h3>
					<p>A professional site that explains your services, builds trust, and helps customers get in touch.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-shopping-cart" aria-hidden="true"></span>
					<p class="he-card-step">02 / E-COMMERCE</p>
					<h3>E-commerce Website</h3>
					<p>An online shop planned around your products, customer journey, and checkout requirements.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-briefcase" aria-hidden="true"></span>
					<p class="he-card-step">03 / PORTFOLIO</p>
					<h3>Portfolio Website</h3>
					<p>A polished way to present your work, skills, and case studies to potential clients or employers.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-bullseye" aria-hidden="true"></span>
					<p class="he-card-step">04 / CAMPAIGNS</p>
					<h3>Landing Page</h3>
					<p>A focused page for one offer or campaign, with a clear message and a strong next step.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-wordpress" aria-hidden="true"></span>
					<p class="he-card-step">05 / WORDPRESS</p>
					<h3>WordPress Development</h3>
					<p>A manageable WordPress site with custom layouts and the features your team needs to update content.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
				<article class="he-catalog-card">
					<span class="he-catalog_icon fa fa-refresh" aria-hidden="true"></span>
					<p class="he-card-step">06 / REDESIGN</p>
					<h3>Website Redesign</h3>
					<p>Refresh an outdated site with clearer structure, responsive layouts, and a smoother visitor experience.</p>
					<a href="<?php echo SITE_URL; ?>/contact#contact-form">Get a quote <span aria-hidden="true">&#8594;</span></a>
				</article>
			</div>
			<div class="he-service-seo-note">
				<p>Need search visibility too?</p>
				<nav aria-label="SEO and performance services">
					<?php foreach ($seoServices as $service): ?>
					<a href="<?php echo htmlspecialchars(service_url($service), ENT_QUOTES, 'UTF-8'); ?>">
						<?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?>
					</a>
					<?php endforeach; ?>
				</nav>
			</div>
		</div>
	</section>
	<?php include __DIR__ . '/components/technology-slider.php'; ?>
	<section class="he-approach-band" id="working-process" aria-labelledby="process-title">
		<div class="auto-container">
			<div class="he-band-heading">
				<div>
					<p class="he-overline">OUR WORKING PROCESS</p>
					<h2 id="process-title">A clear path from <span class="he-h2-accent">idea to launch.</span></h2>
				</div>
				<p>Each step keeps the project focused, collaborative, and easy to follow.</p>
			</div>
			<div class="he-approach-grid">
				<article>
					<span>01</span>
					<h3>Discussion</h3>
					<p>Talk through your goals, audience, content, budget, and must-have features.</p>
				</article>
				<article>
					<span>02</span>
					<h3>Planning</h3>
					<p>Agree on the site structure, scope, priorities, and project milestones.</p>
				</article>
				<article>
					<span>03</span>
					<h3>Design</h3>
					<p>Shape a clear visual direction and responsive layouts for your brand.</p>
				</article>
				<article>
					<span>04</span>
					<h3>Development</h3>
					<p>Build the pages and functionality using the platform that fits your needs.</p>
				</article>
				<article>
					<span>05</span>
					<h3>Testing</h3>
					<p>Review page behavior, content, and layouts across common screen sizes.</p>
				</article>
				<article>
					<span>06</span>
					<h3>Launch</h3>
					<p>Complete final checks, publish the website, and walk through the handover.</p>
				</article>
			</div>
		</div>
	</section>



	<section class="he-benefits" id="why-choose-me" aria-labelledby="benefits-title">
		<div class="auto-container he-benefits_grid">
			<div class="he-benefits_intro">
				<p class="he-overline">WHY CHOOSE ME?</p>
				<h2 id="benefits-title">A website made to <span class="he-h2-accent">work for you.</span></h2>
				<p>Thoughtful design and dependable development help your site make a strong first impression and support your business goals.</p>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact#contact-form">Let's discuss your website <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="he-benefit-list">
				<article>
					<span class="fa fa-mobile" aria-hidden="true"></span>
					<div><h3>Responsive Design</h3><p>Layouts adapt for mobile, tablet, and desktop screens.</p></div>
				</article>
				<article>
					<span class="fa fa-paint-brush" aria-hidden="true"></span>
					<div><h3>Modern Design</h3><p>A clean visual style that presents your brand clearly.</p></div>
				</article>
				<article>
					<span class="fa fa-search" aria-hidden="true"></span>
					<div><h3>SEO-Friendly Structure</h3><p>Organized pages and semantic markup give search engines a solid foundation.</p></div>
				</article>
				<article>
					<span class="fa fa-bolt" aria-hidden="true"></span>
					<div><h3>Fast Loading</h3><p>Performance-conscious choices help pages feel quick and responsive.</p></div>
				</article>
				<article>
					<span class="fa fa-tag" aria-hidden="true"></span>
					<div><h3>Affordable Pricing</h3><p>A clear quote shaped around your needs and project scope.</p></div>
				</article>
			</div>
		</div>
	</section>
	<?php include __DIR__ . '/components/technology-slider.php'; ?>
	<section class="he-journal-preview he-service-projects" id="recent-projects" aria-labelledby="projects-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">RECENT PROJECTS</p>
					<h2 id="projects-title">A few things I've <span class="he-h2-accent">been building.</span></h2>
				</div>
				<p>Selected builds and technical projects from the portfolio. Open a project to read more about the work.</p>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($featuredProjects as $project): ?>
				<article>
					<a class="he-journal-image" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">
						<img
							src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8'); ?>"
							width="480"
							height="360"
							alt="Project illustration for <?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?>"
							loading="lazy"
							decoding="async"
						>
						<?php if (!empty($project['badge'])): ?><span><?php echo htmlspecialchars($project['badge'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
					</a>
					<div class="he-journal-content">
						<p><?php echo htmlspecialchars($project['stack'], ENT_QUOTES, 'UTF-8'); ?></p>
						<h3>
							<a href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">
								<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?>
							</a>
						</h3>
						<p><?php echo htmlspecialchars($project['text'], ENT_QUOTES, 'UTF-8'); ?></p>
						<a class="he-green-link" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">
							View project <span aria-hidden="true">&#8594;</span>
						</a>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="he-service-catalog he-service-tech" id="technologies" aria-labelledby="technologies-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">TECHNOLOGIES I USE</p>
					<h2 id="technologies-title">The right tools for <span class="he-h2-accent">your website.</span></h2>
				</div>
				<p>I choose the technologies that suit the project, with a focus on maintainable, responsive websites.</p>
			</div>
			<ul class="he-service-tech-list" aria-label="Website development technologies">
				<li>HTML</li>
				<li>CSS</li>
				<li>JavaScript</li>
				<li>WordPress</li>
				<li>PHP</li>
				<li>Bootstrap</li>
				<li>React</li>
				<li>Next.js</li>
			</ul>
		</div>
	</section>
	<?php include __DIR__ . '/components/technology-slider.php'; ?>
	<section class="he-home-faq" id="service-faq" aria-labelledby="service-faq-title">
		<div class="auto-container he-home-faq_grid">
			<div>
				<p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
				<h2 id="service-faq-title">A few things you may want to know.</h2>
				<p>Have another question about your project? Get in touch and tell me what you are planning.</p>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact#contact-form">Ask me a question <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="hassan-faq-list">
				<?php foreach ($serviceFaqs as $index => $entry): ?>
				<details class="hassan-faq-item"<?php echo $index === 0 ? ' open' : ''; ?>>
					<summary><?php echo htmlspecialchars($entry['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
					<p><?php echo htmlspecialchars($entry['a'], ENT_QUOTES, 'UTF-8'); ?></p>
				</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="he-final-cta he-service-contact" id="contact" aria-labelledby="service-contact-title">
		<div class="auto-container">
			<p class="he-overline">HAVE A WEBSITE PROJECT?</p>
			<h2 id="service-contact-title">Let's talk about <span class="he-h2-accent">what you need.</span></h2>
			<p>Share your idea and I'll help you work out a practical next step.</p>
			<div class="he-service-contact-actions">
				<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact#contact-form">Contact Me <span aria-hidden="true">&#8594;</span></a>
				<a class="he-service-contact-link" href="https://wa.me/<?php echo htmlspecialchars($whatsappPhone, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
				<a class="he-service-contact-link" href="mailto:<?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8'); ?>">Email</a>
			</div>
		</div>
	</section>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>
