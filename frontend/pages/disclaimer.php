<?php
$pageKey = 'disclaimer';
$crumbs = array(array('label' => 'Disclaimer', 'file' => 'disclaimer'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>


<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme">
	<section class="he-about-intro">
		<div class="auto-container he-legal-content">
			<p class="he-overline">DISCLAIMER</p>
			<h2>How to Use This Information</h2>
			<p>The information provided by Webgrowth is for general educational and informational purposes only.</p>

			<h2>Professional Advice</h2>
			<p>Articles and guides on web development and SEO are based on general knowledge and experience. They do not constitute professional advice. For specific projects, consult with a qualified professional.</p>

			<h2>Accuracy</h2>
			<p>We strive to keep information accurate and up to date, but technology and search engine practices change frequently. We make no representations or warranties about the completeness, accuracy, or suitability of the information.</p>

			<h2>Third-Party Links</h2>
			<p>This website may contain links to third-party websites or services. We are not responsible for the content or practices of those sites.</p>

			<h2>No Guarantees of Results</h2>
			<p>SEO and development results vary based on many factors outside our control. We do not guarantee specific rankings, traffic, or business outcomes.</p>

			<h2>Changes</h2>
			<p>We may update or modify content on this website at any time without notice.</p>

			<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact">Contact us <span aria-hidden="true">&#8594;</span></a>
		</div>
	</section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
