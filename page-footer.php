<?php
/** Shared page ending with the site-wide footer. */
require __DIR__ . '/frontend/includes/footer.php';
?>
<script>
(() => {
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
		return;
	}

	const targets = document.querySelectorAll(
		'main > section:not(.he-business-hero):not(.hassan-home-hero):not(.hassan-page-hero), ' +
		'main .he-catalog-grid > *, main .he-benefit-list > *, main .he-journal-grid > *, ' +
		'main .he-category-grid > *, main .he-why-cards > *, main .he-approach-grid > *'
	);

	if (!targets.length) {
		return;
	}

	const observer = new IntersectionObserver((entries, currentObserver) => {
		entries.forEach((entry) => {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-revealed');
				currentObserver.unobserve(entry.target);
			}
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

	targets.forEach((target) => {
		const siblingIndex = Array.prototype.indexOf.call(target.parentElement.children, target);
		target.style.setProperty('--he-reveal-delay', `${Math.min(siblingIndex, 4) * 70}ms`);
		target.classList.add('he-motion-reveal');
		observer.observe(target);
	});

	document.body.classList.add('he-motion-ready');
})();
</script>
</div>
</body>
</html>
