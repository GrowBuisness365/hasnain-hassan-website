<?php
http_response_code(404);
$pageKey = 'not-found';
$crumbs = array(array('label' => 'Page not found'));

// Internal rewrites and ErrorDocument both land here; make sure the
// response status is a real 404 and never a soft 200.
if (!headers_sent()) {
	header('HTTP/1.1 404 Not Found', true, 404);
	header('Status: 404 Not Found');
}

require __DIR__ . '/bootstrap.php';
?>
	
<!-- Page Title -->
	<?php include __DIR__ . '/frontend/components/page-title.php'; ?>
    <!-- End Page Title -->
	
<main class="he-page-theme he-editorial-page">
	<section class="he-final-cta he-error-section" aria-labelledby="not-found-title">
		<div class="auto-container">
			<p class="he-overline">404 · PAGE NOT FOUND</p>
			<h2 id="not-found-title">Oops! that page can't be found.</h2>
			<p>We're really sorry but we can't seem to find the page you were looking for.</p>
			<div class="he-error-actions">
				<a href="<?php echo SITE_URL; ?>/" class="he-pill-button">Go back home now <span aria-hidden="true">&#8594;</span></a>
				<a href="<?php echo SITE_URL; ?>/blog" class="he-green-link">Browse articles <span aria-hidden="true">&#8594;</span></a>
			</div>
		</div>
	</section>
	<?php include __DIR__ . '/frontend/components/technology-slider.php'; ?>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>
