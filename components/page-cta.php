<?php
$pageCtas = array(
    'blog' => array(
        'eyebrow' => 'BUILD A STRONGER WEBSITE',
        'title' => 'Need practical help with',
        'accent' => 'your website?',
        'text' => 'Explore website development and SEO services shaped around your goals.',
        'href' => SITE_URL . '/services',
        'label' => 'Explore services',
    ),
    'blog-detail' => array(
        'eyebrow' => 'PUT IDEAS INTO PRACTICE',
        'title' => 'Need help with your',
        'accent' => 'website or SEO?',
        'text' => 'Tell us what you are working on and we can discuss a useful next step.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Discuss your project',
    ),
    'team' => array(
        'eyebrow' => "LET'S WORK TOGETHER",
        'title' => 'Looking for web development',
        'accent' => 'or SEO support?',
        'text' => 'Share your goals with Webgrowth and start a project conversation.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Contact us',
    ),
    'team-detail' => array(
        'eyebrow' => 'MORE FROM OUR TEAM',
        'title' => 'Explore practical',
        'accent' => 'website insights.',
        'text' => 'Browse articles and guides from Webgrowth contributors.',
        'href' => SITE_URL . '/blog',
        'label' => 'Read articles',
    ),
    'property' => array(
        'eyebrow' => 'HAVE A PROJECT IN MIND?',
        'title' => "Let's discuss your",
        'accent' => 'next build.',
        'text' => 'Get in touch to talk through a website project, its goals, and the right approach.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Discuss a project',
    ),
    'property-detail' => array(
        'eyebrow' => 'START A PROJECT',
        'title' => 'Have an idea for',
        'accent' => 'your own website?',
        'text' => 'Tell us about your goals and the functionality you need.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Get in touch',
    ),
    'service-detail' => array(
        'eyebrow' => 'START A PROJECT',
        'title' => "Let's plan your",
        'accent' => 'next step.',
        'text' => 'Share your requirements and get a clear project discussion started.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Request a consultation',
    ),
    'web-development' => array(
        'eyebrow' => 'NEED HANDS-ON HELP?',
        'title' => 'Build a website that',
        'accent' => 'fits your goals.',
        'text' => 'Discuss your website requirements with Webgrowth.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Contact us',
    ),
    'seo' => array(
        'eyebrow' => 'NEED SEO SUPPORT?',
        'title' => 'Make your website',
        'accent' => 'easier to find.',
        'text' => 'Talk with Webgrowth about practical search optimization.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Discuss SEO',
    ),
    'resources' => array(
        'eyebrow' => 'PUT THESE RESOURCES TO WORK',
        'title' => 'Need a hand with',
        'accent' => 'your website?',
        'text' => 'We can help you plan development, performance, and search improvements.',
        'href' => SITE_URL . '/contact#contact-form',
        'label' => 'Contact us',
    ),
    'sitemap' => array(
        'eyebrow' => 'LOOKING FOR SOMETHING ELSE?',
        'title' => 'Find the right',
        'accent' => 'next step.',
        'text' => 'Explore our website services or contact us with a specific question.',
        'href' => SITE_URL . '/services',
        'label' => 'Explore services',
    ),
);

if (!isset($pageKey) || !isset($pageCtas[$pageKey])) {
    return;
}

$cta = $pageCtas[$pageKey];
?>
<section class="he-final-cta" aria-labelledby="page-cta-title">
	<div class="auto-container">
		<p class="he-overline"><?php echo htmlspecialchars($cta['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
		<h2 id="page-cta-title"><?php echo htmlspecialchars($cta['title'], ENT_QUOTES, 'UTF-8'); ?> <span class="he-h2-accent"><?php echo htmlspecialchars($cta['accent'], ENT_QUOTES, 'UTF-8'); ?></span></h2>
		<p><?php echo htmlspecialchars($cta['text'], ENT_QUOTES, 'UTF-8'); ?></p>
		<a class="he-pill-button" href="<?php echo htmlspecialchars($cta['href'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($cta['label'], ENT_QUOTES, 'UTF-8'); ?> <span aria-hidden="true">&#8594;</span></a>
	</div>
</section>
