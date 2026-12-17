<?php
$pageKey = 'terms-and-conditions';
$crumbs = array(array('label' => 'Terms and Conditions', 'file' => 'terms-and-conditions'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>


<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme">
	<section class="he-about-intro">
		<div class="auto-container he-legal-content">
			<p class="he-overline">TERMS AND CONDITIONS</p>
			<h2>Using This Website</h2>
			<p>These terms and conditions govern your use of the Webgrowth website. By accessing or using this site, you agree to these terms.</p>

			<h2>Use of the Website</h2>
			<p>You may use this website for lawful purposes only. You may not use the site to post or transmit any unlawful, harmful, or objectionable content.</p>

			<h2>Content and Intellectual Property</h2>
			<p>All content on this website, including articles, code examples, and design elements, is owned by Webgrowth or its contributors. You may view and print content for personal, non-commercial use. You may not reproduce or distribute content without permission.</p>

			<h2>Code Examples</h2>
			<p>Code examples provided on this site are for reading and experimentation. Where a full project exists, it is linked from the relevant article with setup instructions. Use code examples at your own risk.</p>

			<h2>No Warranty</h2>
			<p>The information on this website is provided "as is" without warranty of any kind, either express or implied. We do not guarantee that the website will be error-free or uninterrupted.</p>

			<h2>Limitation of Liability</h2>
			<p>Webgrowth is not liable for any damages arising from your use of this website or reliance on its content.</p>

			<h2>Governing Law</h2>
			<p>These terms are governed by the laws of the jurisdiction in which Webgrowth operates.</p>

			<h2>Contact</h2>
			<p>Questions about these terms may be sent to <?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8'); ?>.</p>

			<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact">Contact us <span aria-hidden="true">&#8594;</span></a>
		</div>
	</section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
