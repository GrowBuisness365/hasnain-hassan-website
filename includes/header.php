<?php
/** Shared, responsive Webgrowth navigation with sticky header and dropdown menus. */
$current = isset($current) ? $current : $pageKey;
?>
<header class="hassan-site-header he-service-header" id="site-header">
	<div class="he-topbar"><div class="auto-container he-topbar_inner"><p>Web development &amp; SEO services</p><a href="mailto:<?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8'); ?></a><span>Thoughtful digital work for growing businesses</span></div></div>
	<div class="auto-container hassan-site-header_inner">
		<a class="hassan-site-brand" href="<?php echo SITE_URL; ?>/index.php" aria-label="Webgrowth home">
			<img src="<?php echo SITE_URL; ?>/assets/images/<?php echo rawurlencode(LOGO_LIGHT); ?>?v=webgrowth-logo-1" width="240" height="60" alt="Webgrowth">
		</a>
		<nav class="hassan-primary-nav" aria-label="Main navigation">
			<?php include __DIR__ . '/nav.php'; ?>
		</nav>
		<a class="hassan-header-cta" href="<?php echo SITE_URL; ?>/contact">Get a quote <span aria-hidden="true">&#8599;</span></a>
		<details class="hassan-mobile-nav">
			<summary aria-label="Toggle navigation menu"><span></span><span></span><span></span></summary>
			<nav class="hassan-mobile-nav_panel" aria-label="Mobile navigation">
				<?php include __DIR__ . '/nav.php'; ?>
			</nav>
		</details>
	</div>
</header>
<script>
(() => {
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		return;
	}

	document.querySelectorAll('.hassan-nav_list > li.has-dropdown').forEach((item) => {
		const submenu = item.querySelector('.hassan-nav_submenu');
		const trigger = submenu && submenu.querySelector(':scope > summary');
		if (!submenu || !trigger) {
			return;
		}

		item.addEventListener('mouseenter', () => {
			submenu.open = true;
		});
		item.addEventListener('mouseleave', () => {
			submenu.open = false;
		});
		item.addEventListener('focusin', () => {
			submenu.open = true;
		});
		item.addEventListener('focusout', (event) => {
			if (!item.contains(event.relatedTarget)) {
				submenu.open = false;
			}
		});
		trigger.addEventListener('click', (event) => {
			event.preventDefault();
			submenu.open = true;
		});
	});
})();
</script>
