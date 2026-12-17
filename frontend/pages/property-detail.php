<?php
/**
 * Project detail page. Content comes from $projects in includes/data/content.php.
 */

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/data/content.php';
require_once dirname(__DIR__) . '/includes/content-store.php';
content_store_apply();

/** Resolve the selected project; keep the base URL mapped to the first entry. */
$requestedProject = isset($_GET['project']) ? trim((string) $_GET['project']) : '';
$project = null;
foreach ($projects as $candidate) {
    if ($requestedProject === '' && $project === null) {
        $project = $candidate;
    } elseif ($requestedProject !== '' && project_slug($candidate) === $requestedProject) {
        $project = $candidate;
        break;
    }
}
if ($project === null) {
    http_response_code(404);
    require dirname(__DIR__, 2) . '/not-found.php';
    exit;
}

$pageKey  = 'property-detail';
$pageTitle = $project['title'];
$pageDesc = $project['text'];
$canonical = SITE_URL . '/' . project_url($project);
$schema_image = $project['image'];
$crumbs = array(
	array('label' => 'Projects', 'file' => 'property'),
	array('label' => $project['title']),
);

require dirname(__DIR__, 2) . '/bootstrap.php';

$facts = array(
    array('icon' => 'fa-solid fa-file-lines', 'title' => 'Articles', 'text' => $project['articles'] . ' write-ups'),
    array('icon' => 'fa-solid fa-tags', 'title' => 'Topics', 'text' => count($project['tags']) . ' covered'),
    array('icon' => 'fa-solid fa-signal', 'title' => 'Status', 'text' => $project['status']),
);
$amenities = $project['tags'];
$relatedPosts = array();
foreach ($posts as $postCandidate) {
    if (count($relatedPosts) >= 3) {
        break;
    }
    if (count(array_intersect($amenities, isset($postCandidate['tags']) ? $postCandidate['tags'] : array())) > 0) {
        $relatedPosts[] = $postCandidate;
    }
}
?>
	
<!-- Page Title -->
	<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
    <!-- End Page Title -->
	
<main class="he-page-theme">
	<section class="he-about-intro" aria-labelledby="project-overview-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">PROJECT OVERVIEW</p>
					<h2 id="project-overview-title">A closer look at <span class="he-h2-accent">this build.</span></h2>
				</div>
				<p>See the technology stack, project status, and related articles for this selected build.</p>
			</div>
			<div class="he-project-detail-grid">
				<div class="he-project-detail-visual">
					<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?> project illustration" fetchpriority="high" decoding="async">
				</div>
				<div class="he-project-detail-summary">
					<p class="he-overline">TECHNOLOGY STACK</p>
					<h3><?php echo htmlspecialchars($project['stack'], ENT_QUOTES, 'UTF-8'); ?></h3>
					<ul class="he-project-tags" aria-label="Project topics">
						<?php foreach ($amenities as $tag): ?>
						<li><?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="he-service-catalog" aria-labelledby="project-facts-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">PROJECT DETAILS</p>
					<h2 id="project-facts-title">The key <span class="he-h2-accent">facts.</span></h2>
				</div>
				<p>Current status and supporting information for this project.</p>
			</div>
			<div class="he-catalog-grid">
				<?php foreach ($facts as $fact): ?>
				<article class="he-catalog-card">
					<span class="he-catalog_icon <?php echo htmlspecialchars($fact['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span>
					<h3><?php echo htmlspecialchars($fact['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
					<p><?php echo htmlspecialchars($fact['text'], ENT_QUOTES, 'UTF-8'); ?></p>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if (!empty($relatedPosts)): ?>
	<section class="he-journal-preview" aria-labelledby="related-project-articles-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">RELATED READING</p>
					<h2 id="related-project-articles-title">Continue exploring <span class="he-h2-accent">these topics.</span></h2>
				</div>
				<a class="he-green-link" href="<?php echo SITE_URL; ?>/blog">View all articles <span aria-hidden="true">&#8594;</span></a>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($relatedPosts as $relatedPost): ?>
				<article>
					<a class="he-journal-image" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">
						<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($relatedPost['image'], ENT_QUOTES, 'UTF-8'); ?>" width="480" height="360" alt="<?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
						<span><?php echo htmlspecialchars($relatedPost['category'], ENT_QUOTES, 'UTF-8'); ?></span>
					</a>
					<div class="he-journal-content">
						<h3><a href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
						<p><?php echo htmlspecialchars($relatedPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
						<a class="he-green-link" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">Read article <span aria-hidden="true">&#8594;</span></a>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
