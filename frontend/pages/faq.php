<?php
$pageKey = 'faq';
$crumbs = array(array('label' => 'FAQ'));
require dirname(__DIR__, 2) . '/bootstrap.php';
?>
<?php include dirname(__DIR__) . '/components/page-title.php'; ?>
<main class="he-page-theme">
<section class="he-home-faq" aria-labelledby="faq-title">
<div class="auto-container he-home-faq_grid">
<div>
<p class="he-overline">PROJECT QUESTIONS</p>
<h2 id="faq-title">Plan your next <span class="he-h2-accent">website step.</span></h2>
<p>Find practical answers about website projects, SEO support, and getting started with Webgrowth.</p>
<a href="<?php echo SITE_URL; ?>/contact" class="he-green-link">Contact us <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hassan-faq-list">
<?php foreach ($faqs as $i => $entry): ?>
<details class="hassan-faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
<summary><?php echo htmlspecialchars($entry['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
<p><?php echo htmlspecialchars($entry['a'], ENT_QUOTES, 'UTF-8'); ?></p>
</details>
<?php endforeach; ?>
</div>
</div>
</section>
<section class="he-final-cta" aria-labelledby="faq-contact-title">
<div class="auto-container">
<p class="he-overline">NEED MORE INFORMATION?</p>
<h2 id="faq-contact-title">Let's discuss <span class="he-h2-accent">your project.</span></h2>
<p>Share your goals and we can talk through a practical next step.</p>
<a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact#contact-form">Contact us <span aria-hidden="true">&#8594;</span></a>
</div>
</section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
