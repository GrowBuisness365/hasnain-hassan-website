<?php
$pageKey = 'privacy-policy';
$crumbs = array(array('label' => 'Privacy Policy', 'file' => 'privacy-policy'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>


<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme">
	<section class="he-about-intro">
		<div class="auto-container he-legal-content">
			<p class="he-overline">PRIVACY POLICY</p>
			<h2>How We Handle Information</h2>
			<p>This privacy policy explains how Webgrowth collects, uses, and protects information when you visit our website or contact us.</p>

			<h2>Information We Collect</h2>
			<p>We may collect personal information such as your name and email address when you submit our contact form or subscribe to our newsletter. We do not collect personal information through passive means such as cookies unless you explicitly provide it.</p>

			<h2>How We Use Your Information</h2>
			<p>We use your information to respond to your inquiries, send newsletter updates (if you subscribe), and improve our website and services. We do not sell or rent your personal information to third parties.</p>

			<h2>Contact Form</h2>
			<p>Messages submitted through our contact form are sent via email to the site owner. We retain messages only as long as needed to respond to your inquiry.</p>

			<h2>Email Subscriptions</h2>
			<p>If you subscribe to our newsletter, your email address is stored to send you occasional updates about web development and SEO content. You can unsubscribe at any time using the link in each email.</p>

			<h2>Third-Party Services</h2>
			<p>We use Google Analytics to analyze website traffic. Google Analytics collects anonymized data such as pages visited and time on site. We do not use advertising or remarketing cookies.</p>

			<h2>Your Rights</h2>
			<p>You may request access to, correction of, or deletion of your personal information by contacting us at <?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8'); ?>.</p>

			<h2>Changes to This Policy</h2>
			<p>We may update this privacy policy from time to time. Changes will be posted on this page with an updated date.</p>

			<a class="he-green-link" href="<?php echo SITE_URL; ?>/contact">Contact us <span aria-hidden="true">&#8594;</span></a>
		</div>
	</section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
