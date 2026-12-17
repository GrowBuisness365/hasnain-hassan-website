<?php
$pageKey = 'about';
$crumbs = array(array('label' => 'About'));
require dirname(__DIR__, 2) . '/bootstrap.php';

$aboutCapabilities = array(
    array(
        'number' => '01',
        'title' => 'Website Design & Development',
        'text' => 'Website design and development focused on responsive layouts, clear navigation, useful functionality, and your business goals.',
        'href' => service_url($services[0]),
    ),
    array(
        'number' => '02',
        'title' => 'WordPress Development',
        'text' => 'WordPress websites, custom themes, block themes, and plugin development designed to make website management practical.',
        'href' => service_url($services[1]),
    ),
    array(
        'number' => '03',
        'title' => 'Custom PHP Development',
        'text' => 'Custom PHP functionality, database integrations, and server-side applications built with maintainability and security in mind.',
        'href' => service_url($services[2]),
    ),
    array(
        'number' => '04',
        'title' => 'SEO Services',
        'text' => 'Practical SEO covering technical foundations, on-page improvements, website structure, and search-focused content.',
        'href' => service_url($services[3]),
    ),
    array(
        'number' => '05',
        'title' => 'Technical SEO & Performance',
        'text' => 'Website audits, crawlability, indexability, page speed, structured data, and Core Web Vitals improvements.',
        'href' => service_url($services[4]),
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
<?php include dirname(__DIR__) . '/components/page-title.php'; ?>

<main class="he-page-theme he-about-page">
    <section class="he-about-who" aria-labelledby="about-who-title">
        <div class="auto-container he-about-split">
            <div class="he-about-who_image" role="img" aria-label="A workspace for website development and digital strategy"></div>
            <div class="he-about-section-copy">
                <p class="he-about-eyebrow">ABOUT WEBGROWTH DIGITAL</p>
                <h2 id="about-who-title">A web development company focused on <span>meaningful digital work.</span></h2>
                <p>Webgrowth Digital brings website design and development together with practical SEO services. We help businesses build websites with WordPress and custom PHP, while improving their technical foundations, usability, and visibility in search.</p>
                <p>From responsive layouts and useful functionality to site structure, page speed, and search accessibility, we consider how each part contributes to a dependable website and a clearer experience for visitors.</p>
                <a class="he-about-inline-link" href="<?php echo SITE_URL; ?>/services">Explore our development and SEO services <span aria-hidden="true">&#8594;</span></a>
            </div>
        </div>
    </section>

    <section class="he-about-mission" aria-labelledby="about-mission-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">OUR MISSION &amp; VISION</p>
                <h2 id="about-mission-title">Building useful websites with <span>a clear purpose.</span></h2>
            </div>
            <div class="he-about-mission_grid">
                <article class="he-about-value-card">
                    <span class="he-about-card-number">01</span>
                    <h3>Our Mission</h3>
                    <p>To make website development and SEO more practical for businesses through useful digital solutions, thoughtful implementation, and clear communication.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">02</span>
                    <h3>Our Vision</h3>
                    <p>To help businesses create accessible, dependable digital experiences that serve their audiences and support their long-term online goals.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">03</span>
                    <h3>Our Values</h3>
                    <p>Purposeful work, honest communication, attention to detail, continuous learning, and solutions designed to remain useful beyond launch.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="he-about-services" aria-labelledby="about-services-title">
        <div class="auto-container">
            <div class="he-about-section-heading he-about-section-heading_split">
                <div>
                    <p class="he-about-eyebrow">OUR EXPERTISE</p>
                    <h2 id="about-services-title">Website development and SEO services for <span>business needs.</span></h2>
                </div>
                <p>From planning and building a website to improving its technical foundations and search visibility, our services address connected parts of your digital presence.</p>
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
                <p class="he-about-eyebrow">HOW WE WORK</p>
                <h2 id="about-founder-title">A considered approach to every project</h2>
                <p class="he-about-founder_role">Planning, Development &amp; Optimization</p>
                <p>Every website has a different purpose. We start by understanding the requirements, audience, and priorities before considering the right development or SEO approach.</p>
                <p>From website design and WordPress development to custom PHP functionality and technical SEO, we aim to keep the work understandable, purposeful, and aligned with the agreed scope.</p>
                <a class="he-about-inline-link" href="<?php echo SITE_URL; ?>/services">See how we can help <span aria-hidden="true">&#8594;</span></a>
            </div>
        </div>
    </section>

    <section class="he-about-benefits" aria-labelledby="about-benefits-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHY WEBGROWTH DIGITAL</p>
                <h2 id="about-benefits-title">Digital work guided by <span>practical priorities.</span></h2>
            </div>
            <div class="he-about-benefits_grid">
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">01</span>
                    <h3>Business-focused planning</h3>
                    <p>We consider your audience, business goals, content, and required functionality before recommending a website structure or development approach.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">02</span>
                    <h3>Development expertise</h3>
                    <p>Our work spans website design, WordPress development, and custom PHP solutions, allowing the approach to reflect the needs and complexity of each project.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">03</span>
                    <h3>SEO-aware implementation</h3>
                    <p>We consider technical SEO, on-page structure, crawlability, and performance during planning and implementation—not only after a website goes live.</p>
                </article>
                <article>
                    <span class="he-about-benefit_icon" aria-hidden="true">04</span>
                    <h3>Clear communication</h3>
                    <p>We explain project scope, priorities, and implementation choices clearly, helping you understand what is included and how the work supports your requirements.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="he-about-projects" id="about-projects" aria-labelledby="about-projects-title">
        <div class="auto-container">
            <div class="he-about-section-heading he-about-section-heading_split">
                <div>
                    <p class="he-about-eyebrow">SELECTED TECHNICAL PROJECTS</p>
                    <h2 id="about-projects-title">Explore examples of <span>our technical work.</span></h2>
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
            <p class="he-overline">START A CONVERSATION</p>
            <h2 id="about-cta-title">Let us build a website that <span class="he-h2-accent">grows your business.</span></h2>
            <p>Need a new website, custom development, or SEO support? Tell us about your goals and let us discuss the right next step.</p>
            <a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact#contact-form">
                <span>Discuss Your Project</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>
