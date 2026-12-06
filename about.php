<?php
$pageKey = 'about';
$crumbs = array(array('label' => 'About'));
require __DIR__ . '/bootstrap.php';

$aboutCapabilities = array(
    array(
        'number' => '01',
        'title' => 'Web Development',
        'text' => 'Responsive websites planned around your business, customers, and the work your site needs to do.',
        'href' => service_url($services[0]),
    ),
    array(
        'number' => '02',
        'title' => 'WordPress',
        'text' => 'Flexible WordPress builds, custom themes, and practical improvements that are easier to manage.',
        'href' => service_url($services[1]),
    ),
    array(
        'number' => '03',
        'title' => 'PHP Development',
        'text' => 'Custom PHP functionality and integrations built with care for security, performance, and maintainability.',
        'href' => service_url($services[2]),
    ),
    array(
        'number' => '04',
        'title' => 'SEO',
        'text' => 'Technical and on-page foundations that help search engines understand your website and its content.',
        'href' => service_url($services[3]),
    ),
    array(
        'number' => '05',
        'title' => 'Digital Marketing',
        'text' => 'Search-led content and practical digital strategy to help your business reach the right audience online.',
        'href' => 'seo',
    ),
);

$aboutProjects = array();
foreach ($projects as $project) {
    if (!empty($project['featured'])) {
        $aboutProjects[] = $project;
    }
    if (count($aboutProjects) >= 3) {
        break;
    }
}
?>
<?php include __DIR__ . '/components/page-title.php'; ?>

<main class="he-page-theme he-about-page">
    <section class="he-about-who" aria-labelledby="about-who-title">
        <div class="auto-container he-about-split">
            <div class="he-about-who_image" role="img" aria-label="A calm workspace for thoughtful digital work"></div>
            <div class="he-about-section-copy">
                <p class="he-about-eyebrow">WHO WE ARE</p>
                <h2 id="about-who-title">A focused partner for <span>your digital work.</span></h2>
                <p>Webgrowth works with businesses to plan, build, and improve useful websites. We combine development, search foundations, and clear communication so every project has a purposeful direction.</p>
                <p>From a new WordPress site to custom PHP development or an SEO review, our aim is to make the work understandable, dependable, and shaped around real business needs.</p>
                <a class="he-about-inline-link" href="<?php echo SITE_URL; ?>/services">Explore our services <span aria-hidden="true">&#8594;</span></a>
            </div>
        </div>
    </section>

    <section class="he-about-mission" aria-labelledby="about-mission-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">OUR MISSION &amp; VISION</p>
                <h2 id="about-mission-title">Good digital work starts <span>with purpose.</span></h2>
            </div>
            <div class="he-about-mission_grid">
                <article class="he-about-value-card">
                    <span class="he-about-card-number">01</span>
                    <h3>Our Mission</h3>
                    <p>Help businesses create accessible, useful websites and strengthen their online visibility through considered development and practical SEO.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">02</span>
                    <h3>Our Vision</h3>
                    <p>A web where organizations of every size can give people a clear, reliable digital experience and be found by the audiences they serve.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">03</span>
                    <h3>Our Values</h3>
                    <p>Thoughtful quality, honest communication, continuous learning, and a commitment to solutions that make sense beyond launch day.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="he-about-services" aria-labelledby="about-services-title">
        <div class="auto-container">
            <div class="he-about-section-heading he-about-section-heading_split">
                <div>
                    <p class="he-about-eyebrow">WHAT WE DO</p>
                    <h2 id="about-services-title">The right expertise for <span>your next step.</span></h2>
                </div>
                <p>From the foundations of your website to the way people find it, we bring connected digital services under one roof.</p>
            </div>
            <div class="he-about-services_grid">
                <?php foreach ($aboutCapabilities as $capability): ?>
                <article class="he-about-service-card">
                    <span class="he-about-card-number"><?php echo htmlspecialchars($capability['number'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <h3><?php echo htmlspecialchars($capability['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($capability['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a href="<?php echo htmlspecialchars($capability['href'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore <?php echo htmlspecialchars($capability['title'], ENT_QUOTES, 'UTF-8'); ?>">Explore <span aria-hidden="true">&#8594;</span></a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="he-about-founder" aria-labelledby="about-founder-title">
        <div class="auto-container he-about-founder_panel">
            <div class="he-about-founder_mark" aria-hidden="true">WG</div>
            <div class="he-about-founder_copy">
                <p class="he-about-eyebrow">MEET THE TEAM</p>
                <h2 id="about-founder-title">Webgrowth Team</h2>
                <p class="he-about-founder_role">Website Development &amp; SEO</p>
                <p>Our team brings together practical expertise across website development, WordPress, PHP, and search optimization to help businesses strengthen their digital presence.</p>
                <p>We value careful implementation and clear communication, so clients understand what is being built and why.</p>
                <a class="he-about-inline-link" href="<?php echo SITE_URL; ?>/team">Meet the team <span aria-hidden="true">&#8594;</span></a>
            </div>
        </div>
    </section>

    <section class="he-about-benefits" aria-labelledby="about-benefits-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHY CHOOSE US</p>
                <h2 id="about-benefits-title">A thoughtful approach, <span>from first call to launch.</span></h2>
            </div>
            <div class="he-about-benefits_grid">
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">01</span>
                    <h3>Quality with purpose</h3>
                    <p>We focus on reliable, responsive work that serves your customers and supports your goals.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">02</span>
                    <h3>Clear communication</h3>
                    <p>Scope, priorities, and progress stay understandable, with decisions discussed along the way.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">03</span>
                    <h3>Connected expertise</h3>
                    <p>Development and SEO are considered together, from site structure through content and performance.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">04</span>
                    <h3>Support that continues</h3>
                    <p>We make room for questions, review, and practical next steps after the initial work is delivered.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="he-about-projects" id="about-projects" aria-labelledby="about-projects-title">
        <div class="auto-container">
            <div class="he-about-section-heading he-about-section-heading_split">
                <div>
                    <p class="he-about-eyebrow">OUR PROJECTS &amp; EXPERIENCE</p>
                    <h2 id="about-projects-title">Experience made visible <span>through the work.</span></h2>
                </div>
                <a class="he-about-inline-link" href="<?php echo SITE_URL; ?>/property">View all projects <span aria-hidden="true">&#8594;</span></a>
            </div>
            <div class="he-about-projects_grid">
                <?php foreach ($aboutProjects as $project): ?>
                <article class="he-about-project-card">
                    <a class="he-about-project-image" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" decoding="async">
                    </a>
                    <div class="he-about-project-copy">
                        <p class="he-about-project-stack"><?php echo htmlspecialchars($project['stack'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <h3><a href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                        <p><?php echo htmlspecialchars($project['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a class="he-about-inline-link" href="<?php echo htmlspecialchars(project_url($project), ENT_QUOTES, 'UTF-8'); ?>">View project <span aria-hidden="true">&#8594;</span></a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="he-final-cta" aria-labelledby="about-cta-title">
        <div class="auto-container">
            <p class="he-overline">YOUR NEXT STEP STARTS HERE</p>
            <h2 id="about-cta-title">Ready to <span class="he-h2-accent">grow your</span> business online?</h2>
            <p>Share your goals and we'll help you identify a practical place to begin.</p>
            <a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact#contact-form">
                <span>Book a consultation</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/page-footer.php'; ?>
