<?php
/**
 * Project showcase. Lists every project from $projects.
 */

$pageKey = 'property';
$crumbs = array(
	array('label' => 'Projects'),
);
require dirname(__DIR__, 2) . '/bootstrap.php';
?>
	
	<!-- Page Title -->
	<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
    <!-- End Page Title -->
	
<main class="he-page-theme">
	<section class="he-journal-preview" aria-labelledby="projects-list-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">SELECTED PROJECTS</p>
					<h2 id="projects-list-title">Ideas shaped into <span class="he-h2-accent">working projects.</span></h2>
				</div>
				<p>Explore project goals, technologies, and implementation notes from the Webgrowth portfolio.</p>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($projects as $project): ?>
				<article>
					<a class="he-journal-image" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">
						<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8'); ?>" width="480" height="360" alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?> project illustration" loading="lazy" decoding="async">
						<?php if (!empty($project['badge'])): ?><span><?php echo htmlspecialchars($project['badge'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
					</a>
					<div class="he-journal-content">
						<p class="he-journal-meta"><?php echo htmlspecialchars($project['stack'], ENT_QUOTES, 'UTF-8'); ?></p>
						<h3><a href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
						<p><?php echo htmlspecialchars($project['text'], ENT_QUOTES, 'UTF-8'); ?></p>
						<a class="he-green-link" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">View project <span aria-hidden="true">&#8594;</span></a>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
