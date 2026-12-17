<?php
require_once dirname(__DIR__) . '/includes/form-security.php';
require_once dirname(__DIR__) . '/includes/contact-handler.php';
$pageKey = 'contact';
$crumbs = array(array('label' => 'Contact'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>

	<!-- End Main Header -->
	
	<!-- Page Title -->
<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
	<!-- End Page Title -->
<main class="he-page-theme he-contact-page">
	<!-- Contact Form -->
	<?php include dirname(__DIR__) . '/components/contact-form.php'; ?>
	<!-- End Contact Form -->
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
