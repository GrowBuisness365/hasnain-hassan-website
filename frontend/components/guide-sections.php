<?php
/**
 * Shared content sections for hub and guide pages.
 *
 * Reuses the exact section markup already used on the Home, About and Services
 * pages, so the SEO, Resources and Web Development pages (and their sub pages)
 * share one consistent design. No new CSS is required.
 *
 * A page sets any of the arrays below BEFORE including this file, then includes
 * it where the sections should appear. Each section renders only when it has
 * content, so pages can use as many or as few as they need.
 *
 *   $guideOverview = array(
 *       'overline' => '', 'title' => '', 'accent' => '', 'intro' => '',
 *       'items'    => array(array('icon' => 'fa fa-check', 'title' => '', 'text' => ''), ...),
 *   );
 *   $guideProcess  = array(
 *       'overline' => '', 'title' => '', 'accent' => '', 'intro' => '',
 *       'steps'    => array(array('title' => '', 'text' => ''), ...),
 *   );
 *   $guideBenefits = array(
 *       'overline' => '', 'title' => '', 'accent' => '', 'intro' => '',
 *       'link' => '', 'linkLabel' => '',
 *       'items' => array(array('icon' => 'fa fa-check', 'title' => '', 'text' => ''), ...),
 *   );
 *   $guideRelated  = array(
 *       'overline' => '', 'title' => '', 'accent' => '',
 *       'link' => '', 'linkLabel' => '',
 *       'posts' => array(...post arrays from includes/data/content.php...),
 *   );
 *   $guideFaqs     = array(
 *       'overline' => '', 'title' => '', 'intro' => '',
 *       'link' => '', 'linkLabel' => '',
 *       'items' => array(array('q' => '', 'a' => ''), ...),
 *   );
 */

if (!function_exists('guide_text')) {
    /** Escape a value for safe HTML output. */
    function guide_text($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>

<?php if (!empty($guideOverview['items'])): ?>
<section class="he-benefits" aria-labelledby="guide-overview-title">
	<div class="auto-container he-benefits_grid">
		<div class="he-benefits_intro">
			<p class="he-overline"><?php echo guide_text($guideOverview['overline'] ?? ''); ?></p>
			<h2 id="guide-overview-title"><?php echo guide_text($guideOverview['title'] ?? ''); ?><?php if (!empty($guideOverview['accent'])): ?> <span class="he-h2-accent"><?php echo guide_text($guideOverview['accent']); ?></span><?php endif; ?></h2>
			<?php if (!empty($guideOverview['intro'])): ?>
			<p><?php echo guide_text($guideOverview['intro']); ?></p>
			<?php endif; ?>
		</div>
		<div class="he-benefit-list">
			<?php foreach ($guideOverview['items'] as $item): ?>
			<article>
				<span class="<?php echo guide_text($item['icon'] ?? 'fa fa-check'); ?>" aria-hidden="true"></span>
				<div>
					<h3><?php echo guide_text($item['title']); ?></h3>
					<?php if (!empty($item['text'])): ?><p><?php echo guide_text($item['text']); ?></p><?php endif; ?>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if (!empty($guideProcess['steps'])): ?>
<section class="he-approach-band" aria-labelledby="guide-process-title">
	<div class="auto-container">
		<div class="he-band-heading">
			<div>
				<p class="he-overline"><?php echo guide_text($guideProcess['overline'] ?? ''); ?></p>
				<h2 id="guide-process-title"><?php echo guide_text($guideProcess['title'] ?? ''); ?><?php if (!empty($guideProcess['accent'])): ?> <span class="he-h2-accent"><?php echo guide_text($guideProcess['accent']); ?></span><?php endif; ?></h2>
			</div>
			<?php if (!empty($guideProcess['intro'])): ?>
			<p><?php echo guide_text($guideProcess['intro']); ?></p>
			<?php endif; ?>
		</div>
		<div class="he-approach-grid">
			<?php foreach ($guideProcess['steps'] as $index => $step): ?>
			<article>
				<span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
				<h3><?php echo guide_text($step['title']); ?></h3>
				<?php if (!empty($step['text'])): ?><p><?php echo guide_text($step['text']); ?></p><?php endif; ?>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if (!empty($guideBenefits['items'])): ?>
<section class="he-benefits" aria-labelledby="guide-benefits-title">
	<div class="auto-container he-benefits_grid">
		<div class="he-benefits_intro">
			<p class="he-overline"><?php echo guide_text($guideBenefits['overline'] ?? ''); ?></p>
			<h2 id="guide-benefits-title"><?php echo guide_text($guideBenefits['title'] ?? ''); ?><?php if (!empty($guideBenefits['accent'])): ?> <span class="he-h2-accent"><?php echo guide_text($guideBenefits['accent']); ?></span><?php endif; ?></h2>
			<?php if (!empty($guideBenefits['intro'])): ?>
			<p><?php echo guide_text($guideBenefits['intro']); ?></p>
			<?php endif; ?>
			<?php if (!empty($guideBenefits['link'])): ?>
			<a class="he-green-link" href="<?php echo guide_text($guideBenefits['link']); ?>"><?php echo guide_text($guideBenefits['linkLabel'] ?? 'Learn more'); ?> <span aria-hidden="true">&#8594;</span></a>
			<?php endif; ?>
		</div>
		<div class="he-benefit-list">
			<?php foreach ($guideBenefits['items'] as $item): ?>
			<article>
				<span class="<?php echo guide_text($item['icon'] ?? 'fa fa-check'); ?>" aria-hidden="true"></span>
				<div>
					<h3><?php echo guide_text($item['title']); ?></h3>
					<?php if (!empty($item['text'])): ?><p><?php echo guide_text($item['text']); ?></p><?php endif; ?>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if (!empty($guideRelated['posts'])): ?>
<section class="he-journal-preview" aria-labelledby="guide-related-title">
	<div class="auto-container">
		<div class="he-catalog-heading">
			<div>
				<p class="he-overline"><?php echo guide_text($guideRelated['overline'] ?? ''); ?></p>
				<h2 id="guide-related-title"><?php echo guide_text($guideRelated['title'] ?? ''); ?><?php if (!empty($guideRelated['accent'])): ?> <span class="he-h2-accent"><?php echo guide_text($guideRelated['accent']); ?></span><?php endif; ?></h2>
			</div>
			<?php if (!empty($guideRelated['link'])): ?>
			<a class="he-green-link" href="<?php echo guide_text($guideRelated['link']); ?>"><?php echo guide_text($guideRelated['linkLabel'] ?? 'Read all articles'); ?> <span aria-hidden="true">&#8594;</span></a>
			<?php endif; ?>
		</div>
		<div class="he-journal-grid">
			<?php foreach ($guideRelated['posts'] as $relatedPost): ?>
			<article>
				<a class="he-journal-image" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">
					<img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($relatedPost['image'], ENT_QUOTES, 'UTF-8'); ?>" width="480" height="360" alt="<?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
					<span><?php echo htmlspecialchars($relatedPost['category'], ENT_QUOTES, 'UTF-8'); ?></span>
				</a>
				<div class="he-journal-content">
					<p class="he-journal-meta"><?php echo htmlspecialchars($relatedPost['read'], ENT_QUOTES, 'UTF-8'); ?></p>
					<h3><a href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
					<p><?php echo htmlspecialchars($relatedPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
					<a class="he-green-link" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">Read article <span aria-hidden="true">&#8594;</span></a>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if (!empty($guideFaqs['items'])): ?>
<section class="he-home-faq" aria-labelledby="guide-faq-title">
	<div class="auto-container he-home-faq_grid">
		<div>
			<p class="he-overline"><?php echo guide_text($guideFaqs['overline'] ?? ''); ?></p>
			<h2 id="guide-faq-title"><?php echo guide_text($guideFaqs['title'] ?? ''); ?></h2>
			<?php if (!empty($guideFaqs['intro'])): ?>
			<p><?php echo guide_text($guideFaqs['intro']); ?></p>
			<?php endif; ?>
			<?php if (!empty($guideFaqs['link'])): ?>
			<a class="he-green-link" href="<?php echo guide_text($guideFaqs['link']); ?>"><?php echo guide_text($guideFaqs['linkLabel'] ?? 'Ask a question'); ?> <span aria-hidden="true">&#8594;</span></a>
			<?php endif; ?>
		</div>
		<div class="hassan-faq-list">
			<?php foreach ($guideFaqs['items'] as $index => $faq): ?>
			<details class="hassan-faq-item"<?php echo $index === 0 ? ' open' : ''; ?>>
				<summary><?php echo guide_text($faq['q']); ?></summary>
				<p><?php echo guide_text($faq['a']); ?></p>
			</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>
