<?php
/** Shared engineering themed hero and breadcrumb for interior pages. */
$crumbs = isset($crumbs) && is_array($crumbs) ? $crumbs : array();
$lastCrumb = count($crumbs) - 1;
$heroLabels = array(
    'about' => 'About Webgrowth', 'blog' => 'Web development and SEO articles',
    'blog-classic' => 'Development insights', 'blog-sidebar' => 'Development insights',
    'blog-detail' => 'Article', 'contact' => 'Website and SEO enquiries',
    'disclaimer' => 'Webgrowth disclaimer', 'faq' => 'Common questions',
    'privacy-policy' => 'Privacy policy', 'property' => 'Selected projects',
    'property-detail' => 'Project details', 'resources' => 'Resource library',
    'seo' => 'SEO knowledge hub', 'service-detail' => 'Our services',
    'services' => 'Website development services', 'sitemap' => 'Site map',
    'team' => 'Our team', 'team-detail' => 'Team member profile',
    'terms-and-conditions' => 'Terms and conditions', 'web-development' => 'Web development hub',
    'not-found' => 'Webgrowth',
);
$heroTitles = array(
    'about' => 'A Web Development Company Focused on Business Growth',
    'services' => 'Website Design and Development Services for Businesses',
    'web-development' => 'Web development guides',
    'seo' => 'Search engine optimization',
    'resources' => 'Practical resources',
    'disclaimer' => 'Disclaimer',
    'privacy-policy' => 'Privacy policy',
    'sitemap' => 'Explore the site',
    'terms-and-conditions' => 'Terms and conditions',
);
$heroImages = array(
    'about' => 'contact.optimized.webp',
    'blog' => 'story-2.optimized.webp',
    'blog-classic' => 'story-2.optimized.webp',
    'blog-sidebar' => 'story-2.optimized.webp',
    'blog-detail' => 'story-2.optimized.webp',
    'contact' => 'contact.optimized.webp',
    'disclaimer' => 'story-2.optimized.webp',
    'faq' => 'faq.optimized.jpg',
    'privacy-policy' => 'story-2.optimized.webp',
    'property' => 'story-2.optimized.webp',
    'property-detail' => 'story-2.optimized.webp',
    'resources' => 'news-1.optimized.jpg',
    'seo' => 'story-2.optimized.webp',
    'service-detail' => 'code.svg',
    'services' => 'contact.optimized.webp',
    'sitemap' => 'story-2.optimized.webp',
    'team' => 'story-2.optimized.webp',
    'team-detail' => 'story-2.optimized.webp',
    'terms-and-conditions' => 'story-2.optimized.webp',
    'web-development' => 'code.svg',
    'not-found' => 'story-2.optimized.webp',
);
$heroImage = isset($heroImages[$pageKey]) ? $heroImages[$pageKey] : 'story-2.optimized.webp';
$heroLabel = isset($heroLabels[$pageKey]) ? $heroLabels[$pageKey] : 'Webgrowth';
$heroTitle = isset($heroTitles[$pageKey]) ? $heroTitles[$pageKey] : $pageTitle;
if (in_array($pageKey, array('web-development', 'seo', 'resources'), true) && isset($section) && $section !== '') {
    $heroTitle = $pageTitle;
}
if ($pageKey === 'blog-detail' && isset($post['title'])) {
    $heroTitle = $post['title'];
}
$heroDescription = isset($pageDesc) && is_string($pageDesc) ? $pageDesc : '';
if ($pageKey === 'blog-detail' && isset($post['excerpt'])) {
    $heroDescription = $post['excerpt'];
}
if ($pageKey === 'property-detail' && isset($project['text'])) {
    $heroDescription = $project['text'];
}
if (function_exists('content_section')) {
    $heroDescription = content_section('hero.' . $pageKey . '.description', $heroDescription);
}
$heroImageExt = strtolower(pathinfo($heroImage, PATHINFO_EXTENSION));
$heroImageDir = ($heroImageExt === 'svg') ? 'hero' : 'resource';
$heroImageUrl = SITE_URL . '/assets/images/' . $heroImageDir . '/' . $heroImage;
$heroBgStyle = ($heroImageExt === 'svg') ? 'contain' : 'cover';
?>
<section class="page-title hassan-page-hero<?php echo ($pageKey === 'about') ? ' hassan-page-hero_featured' : ''; ?>" aria-labelledby="page-hero-title" style="background-image: url('<?php echo htmlspecialchars($heroImageUrl, ENT_QUOTES, 'UTF-8'); ?>'); background-size: <?php echo $heroBgStyle; ?>; background-position: center; background-repeat: no-repeat;">
	<div class="auto-container hassan-page-hero_inner">
		<div class="hassan-page-hero_copy">
			<p class="hassan-hero_eyebrow"><span></span><?php echo htmlspecialchars($heroLabel, ENT_QUOTES, 'UTF-8'); ?></p>
			<h1 id="page-hero-title"><?php echo htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
			<?php if ($heroDescription !== ''): ?><p class="hassan-page-hero_summary"><?php echo htmlspecialchars($heroDescription, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
			<?php if ($pageKey === 'about'): ?>
			<a class="he-service-hero-cta" href="<?php echo SITE_URL; ?>/contact#contact-form">Talk about your goals <span aria-hidden="true">&#8594;</span></a>
			<?php endif; ?>
			<?php if ($pageKey === 'services'): ?>
			<a class="he-service-hero-cta" href="<?php echo SITE_URL; ?>/contact#contact-form">Get a Free Quote <span aria-hidden="true">&#8594;</span></a>
			<?php endif; ?>
			<nav aria-label="Breadcrumb">
				<ol class="bread-crumb clearfix">
					<li><a href="<?php echo SITE_URL; ?>/">Home</a></li>
					<?php foreach ($crumbs as $i => $crumb): ?>
					<li>
						<?php if ($i === $lastCrumb || empty($crumb['file'])): ?>
							<span aria-current="page"><?php echo htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8'); ?></span>
						<?php else: ?>
							<?php
    $crumbFile = (string) $crumb['file'];

    $crumbUrl = preg_match('#^https?://#i', $crumbFile)
        ? $crumbFile
        : SITE_URL . '/' . ltrim($crumbFile, '/');
?>
<a href="<?php echo htmlspecialchars($crumbUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8'); ?>
</a>
						<?php endif; ?>
					</li>
					<?php endforeach; ?>
				</ol>
			</nav>
		</div>
	</div>
</section>
