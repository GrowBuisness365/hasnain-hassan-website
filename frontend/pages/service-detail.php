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

$pageKey   = 'service-detail';
$pageTitle = $service['title'];
$pageDesc  = $service['text'];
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
$serviceFeatures = $service['category'] === 'SEO'
	? array(
		'Review crawlability, indexability, and page structure.',
		'Improve titles, headings, internal links, and content alignment.',
		'Prioritize search improvements around your audience and goals.',
	)
	: array(
		'Plan pages and features around your audience and requirements.',
		'Build a responsive experience with an appropriate web stack.',
		'Review content, functionality, and layouts before launch.',
	);
?>
<main class="he-page-theme">
	<section class="he-about-intro">
		<div class="auto-container he-about-intro_grid">
			<div class="he-service-detail_visual">
				<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" fetchpriority="high" decoding="async">
			</div>
			<div class="he-about-copy">
				<p class="he-overline"><?php echo $service['category'] === 'SEO' ? 'SEO SERVICE' : 'WEB DEVELOPMENT SERVICE'; ?></p>
				<h2>Practical support for <span class="he-h2-accent">your next step.</span></h2>
				<p><?php echo htmlspecialchars($service['text'], ENT_QUOTES, 'UTF-8'); ?></p>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact#contact-form">Discuss this service <span aria-hidden="true">&#8594;</span></a>
			</div>
		</div>
	</section>

	<section class="he-service-catalog" aria-labelledby="service-includes-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">WHAT TO EXPECT</p>
					<h2 id="service-includes-title">A clear scope and <span class="he-h2-accent">useful deliverables.</span></h2>
				</div>
				<p>We shape the work around your requirements and agree on priorities before implementation begins.</p>
			</div>
			<div class="he-catalog-grid">
				<?php foreach ($serviceFeatures as $index => $feature): ?>
				<article class="he-catalog-card">
					<p class="he-card-step"><?php echo sprintf('%02d', $index + 1); ?></p>
					<h3><?php echo array('Understand your needs', 'Plan the work', 'Review the outcome')[$index]; ?></h3>
					<p><?php echo htmlspecialchars($feature, ENT_QUOTES, 'UTF-8'); ?></p>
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
					<h2 id="service-process-title">From first conversation <span class="he-h2-accent">to clear next steps.</span></h2>
				</div>
				<p>Each stage keeps the work focused and expectations clear.</p>
			</div>
			<div class="he-approach-grid">
				<article><span>01</span><h3>Discuss</h3><p>Share your goals, audience, current site, and requirements.</p></article>
				<article><span>02</span><h3>Define</h3><p>Agree on scope, priorities, and a practical plan.</p></article>
				<article><span>03</span><h3>Deliver</h3><p>Complete the agreed development or SEO work.</p></article>
				<article><span>04</span><h3>Review</h3><p>Check the result and discuss any follow-up needs.</p></article>
			</div>
		</div>
	</section>
	<?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
