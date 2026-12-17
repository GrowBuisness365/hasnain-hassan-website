<?php
$pageKey = 'sitemap';
$crumbs = array(array('label' => 'Sitemap', 'file' => 'sitemap'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>


<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme">
	<section class="he-about-intro">
		<div class="auto-container he-sitemap-content">
			<p class="he-overline">EXPLORE THE WEBSITE</p>
			<h2>Find the right <span class="he-h2-accent">page or resource.</span></h2>
			<p>Browse Webgrowth services, learning resources, projects, and policies.</p>

			<div class="he-sitemap-section">
				<h2>Main Pages</h2>
				<ul>
					<li><a href="<?php echo SITE_URL; ?>/">Home</a></li>
					<li><a href="<?php echo SITE_URL; ?>/about">About</a></li>
					<li><a href="<?php echo SITE_URL; ?>/services">Services</a></li>
					<li><a href="<?php echo SITE_URL; ?>/web-development">Web Development</a></li>
					<li><a href="<?php echo SITE_URL; ?>/seo">SEO</a></li>
					<li><a href="<?php echo SITE_URL; ?>/blog">Blog</a></li>
					<li><a href="<?php echo SITE_URL; ?>/resources">Resources</a></li>
					<li><a href="<?php echo SITE_URL; ?>/contact">Contact</a></li>
					<li><a href="<?php echo SITE_URL; ?>/faq">FAQ</a></li>
					<li><a href="<?php echo SITE_URL; ?>/team">Our Team</a></li>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Services</h2>
				<ul>
					<?php foreach ($services as $service): ?>
					<li><a href="<?php echo htmlspecialchars(service_url($service), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Web Development Topics</h2>
				<ul>
					<li><a href="<?php echo web_development_url('php'); ?>">PHP Development</a></li>
					<li><a href="<?php echo web_development_url('wordpress'); ?>">WordPress Development</a></li>
					<li><a href="<?php echo web_development_url('html-css'); ?>">HTML & CSS</a></li>
					<li><a href="<?php echo web_development_url('javascript'); ?>">JavaScript Development</a></li>
					<li><a href="<?php echo web_development_url('frontend'); ?>">Frontend Development</a></li>
					<li><a href="<?php echo web_development_url('responsive-design'); ?>">Responsive Web Design</a></li>
					<li><a href="<?php echo web_development_url('website-security'); ?>">Website Security</a></li>
					<li><a href="<?php echo web_development_url('performance'); ?>">Website Performance</a></li>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>SEO Topics</h2>
				<ul>
					<li><a href="<?php echo seo_url('seo-fundamentals'); ?>">SEO Fundamentals</a></li>
					<li><a href="<?php echo seo_url('keyword-research'); ?>">Keyword Research</a></li>
					<li><a href="<?php echo seo_url('on-page-seo'); ?>">On-Page SEO</a></li>
					<li><a href="<?php echo seo_url('off-page-seo'); ?>">Off-Page SEO</a></li>
					<li><a href="<?php echo seo_url('technical-seo'); ?>">Technical SEO</a></li>
					<li><a href="<?php echo seo_url('local-seo'); ?>">Local SEO</a></li>
					<li><a href="<?php echo seo_url('content-seo'); ?>">Content SEO</a></li>
					<li><a href="<?php echo seo_url('link-building'); ?>">Link Building</a></li>
					<li><a href="<?php echo seo_url('google-search-console'); ?>">Google Search Console</a></li>
					<li><a href="<?php echo seo_url('website-audit'); ?>">Website Audits</a></li>
					<li><a href="<?php echo seo_url('seo-tools'); ?>">SEO Tools</a></li>
					<li><a href="<?php echo seo_url('google-indexing'); ?>">Google Indexing</a></li>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Resources</h2>
				<ul>
					<li><a href="<?php echo resource_url('seo-checklists'); ?>">SEO Checklists</a></li>
					<li><a href="<?php echo resource_url('web-development-guides'); ?>">Website Development Guides</a></li>
					<li><a href="<?php echo resource_url('wordpress-resources'); ?>">WordPress Resources</a></li>
					<li><a href="<?php echo resource_url('php-code-examples'); ?>">PHP Code Examples</a></li>
					<li><a href="<?php echo resource_url('launch-checklist'); ?>">Website Launch Checklist</a></li>
					<li><a href="<?php echo resource_url('technical-seo-checklist'); ?>">Technical SEO Checklist</a></li>
					<li><a href="<?php echo resource_url('gsc-guides'); ?>">Google Search Console Guides</a></li>
					<li><a href="<?php echo resource_url('performance-guides'); ?>">Website Performance Guides</a></li>
					<li><a href="<?php echo resource_url('dev-tools'); ?>">Recommended Development Tools</a></li>
					<li><a href="<?php echo resource_url('seo-tools'); ?>">Recommended SEO Tools</a></li>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Legal</h2>
				<ul>
					<li><a href="<?php echo SITE_URL; ?>/privacy-policy">Privacy Policy</a></li>
					<li><a href="<?php echo SITE_URL; ?>/terms-and-conditions">Terms and Conditions</a></li>
					<li><a href="<?php echo SITE_URL; ?>/disclaimer">Disclaimer</a></li>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Articles</h2>
				<ul>
					<?php foreach ($posts as $post): ?>
					<li><a href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Projects</h2>
				<ul>
					<?php foreach ($projects as $project): ?>
					<li><a href="<?php echo htmlspecialchars(SITE_URL . '/' . project_url($project), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="he-sitemap-section">
				<h2>Contributors</h2>
				<ul>
					<?php foreach ($team as $member): ?>
					<li><a href="<?php echo htmlspecialchars(SITE_URL . '/team/' . team_slug($member), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
