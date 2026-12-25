<?php
/** Contributor directory for Webgrowth. */
$pageKey = 'team';
$crumbs = array(array('label' => 'Our Team'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>
<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
<main class="he-page-theme he-editorial-page hassan-contributors">
	<section class="he-journal-preview" aria-labelledby="team-list-title">
		<div class="auto-container">
			<div class="he-catalog-heading">
				<div>
					<p class="he-overline">OUR CONTRIBUTORS</p>
					<h2 id="team-list-title">Meet the people behind <span class="he-h2-accent">our work.</span></h2>
				</div>
				<p>Get to know the contributors, their technical backgrounds, and the subjects they explore.</p>
			</div>
			<div class="he-journal-grid">
				<?php foreach ($team as $member): ?>
				<article>
					<a class="he-journal-image" href="<?php echo SITE_URL; ?>/team/<?php echo rawurlencode(team_slug($member)); ?>">
						<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($member['image'], ENT_QUOTES, 'UTF-8'); ?>" width="400" height="400" loading="lazy" decoding="async" alt="Portrait of <?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?>">
						<span><?php echo htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8'); ?></span>
					</a>
					<div class="he-journal-content">
						<h3><a href="<?php echo SITE_URL; ?>/team/<?php echo rawurlencode(team_slug($member)); ?>"><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
						<p><?php echo htmlspecialchars($member['bio'], ENT_QUOTES, 'UTF-8'); ?></p>
						<a class="he-green-link" href="<?php echo SITE_URL; ?>/team/<?php echo rawurlencode(team_slug($member)); ?>">View profile <span aria-hidden="true">&#8594;</span></a>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php include dirname(__DIR__) . '/components/page-cta.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
