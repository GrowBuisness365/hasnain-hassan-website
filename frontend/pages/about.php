<?php
$pageKey = 'about';
$crumbs = array(array('label' => 'About'));
require dirname(__DIR__, 2) . '/bootstrap.php';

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
<style>
.he-about-page .hx-media-copy h2{margin:0 0 22px}
.he-about-page .hx-section{padding:96px 0;overflow:hidden}
.he-about-page .hx-tint{background:#F6F8F6}
.he-about-page .hx-section p:not(.he-overline){color:#758078}
.hx-head{max-width:760px;margin:0 auto 52px;text-align:center}
.hx-ico{display:inline-flex;align-items:center;justify-content:center;flex:none;width:56px;height:56px;border-radius:14px;background:#E4F0E9;color:#165c3d;font-weight:700;font-size:1.2rem}
.hx-ico svg{width:26px;height:26px;fill:none;stroke:currentColor;stroke-width:2}
.hx-ico--round{border-radius:50%}
.hx-media{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}
.hx-media-img{position:relative;margin-right:22px}
.hx-media-img::before{content:"";position:absolute;inset:22px -22px -22px 22px;border-radius:24px;background:#DCEBE3}
.hx-media-img img{position:relative;display:block;width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:24px}
.hx-media-copy p{line-height:1.85}
.hx-grid2{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.hx-cols3{display:grid;grid-template-columns:repeat(3,1fr)}
.hx-col{padding:0 34px;text-align:center}
.hx-col+.hx-col{border-left:1px solid #DDE6E0}
.hx-col .hx-ico{margin-bottom:20px}
.hx-flex{display:flex;flex-wrap:wrap;justify-content:center;gap:24px}
.hx-third{flex:0 0 calc(33.333% - 16px);box-sizing:border-box}
.hx-pcard,.hx-hcard{background:#fff;border:1px solid #DDE6E0;border-radius:18px;padding:32px 28px}
.hx-pcard{border-top:4px solid #165c3d}
.hx-pcard .hx-ico{margin-bottom:20px}
.hx-pcard h3{font-size:1.2rem;line-height:1.35;color:#1b2a4a;margin:0 0 12px}
.hx-hcard{display:flex;gap:20px;align-items:flex-start}
@media(max-width:991px){.he-about-page .hx-section{padding:64px 0}.hx-media,.hx-grid2,.hx-cols3{grid-template-columns:1fr;gap:36px}.hx-col{padding:0}.hx-col+.hx-col{border:0}.hx-third{flex-basis:calc(50% - 12px)}}
@media(max-width:640px){.hx-third{flex-basis:100%}}
</style>
    <section class="he-about-who" aria-labelledby="about-who-title">
        <div class="auto-container he-about-split">
            <div class="he-about-who_image" role="img" aria-label="A workspace for website development and digital strategy"></div>
            <div class="he-about-section-copy">
                <p class="he-about-eyebrow">About Webgrowth Digital: A Website Development Company</p>
                <h2 id="about-who-title">Professional Website Development Services for Growing Businesses</h2>
                <p>Webgrowth Digital is a website development company that helps businesses build a strong online presence. We create business websites, WordPress websites, custom PHP solutions, and web applications. We also provide SEO services to help businesses improve their search visibility.</p>
                <p>Our goal is simple: build websites that look professional, work well, and help businesses reach more customers. We focus on clear design, useful features, fast loading times, and easy navigation.</p>
            </div>
        </div>
    </section>

<section class="hx-section hx-tint" aria-labelledby="about-us-title">
<div class="auto-container hx-media">
<div class="hx-media-copy">
<p class="he-overline">ABOUT US</p>
<h2 id="about-us-title">Who We <span class="he-h2-accent">Are</span></h2>
<p>Webgrowth Digital is a digital services company focused on website design, development, and SEO. We help businesses create new websites and improve the ones they already have.</p>
<p>We believe a good website should do more than look attractive. It should explain your services, build trust, and make it easy for visitors to contact you.</p>
<p>That is why we focus on simple layouts, useful content, and reliable website features. We choose the right tools for each project and keep the needs of your business in mind.</p>
</div>
<div class="hx-media-img"><img src="<?php echo SITE_URL; ?>/assets/images/resource/contact.optimized.webp" alt="" loading="lazy" decoding="async"></div>
</div>
</section>

<section class="hx-section" aria-labelledby="about-mission-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">PURPOSE</p>
<h2 id="about-mission-title">Our Mission and <span class="he-h2-accent">Vision</span></h2>
</div>
<div class="hx-grid2">
<div class="hx-pcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Our Mission</h3>
<p>Our mission is to help businesses grow online through reliable websites and practical digital solutions.</p>
<p>Our website development services help businesses build a strong online presence. We build professional websites that bring in visitors, help businesses reach more customers, and support business growth.</p>
</div>
<div class="hx-pcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Our Vision</h3>
<p>Our vision is to become a trusted partner for businesses that need professional websites and digital services.</p>
<p>We want to help businesses reach more people, improve their online presence, and make better use of modern technology.</p>
</div>
</div>
</div>
</section>

<section class="hx-section hx-tint" aria-labelledby="about-services-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">SERVICES</p>
<h2 id="about-services-title">Our Services and <span class="he-h2-accent">Expertise</span></h2>
</div>
<div class="hx-flex">
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Website Design and Development</h3>
<p>We design and build websites for businesses of different sizes. Our business website development approach combines web design and development to create professional, responsive websites. Our development and web design process focuses on clean layouts, simple menus, readable content, and useful features.</p>
<p>We plan every website around your business, services, and target audience. Visitors can easily find details, explore your services, and contact your business through a simple website layout.</p>
<a class="he-green-link" href="<?php echo htmlspecialchars(service_url($services[0]), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore Website Design and Development">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Custom Website Development</h3>
<p>Our custom website development services help businesses get websites that match their needs. We build useful features, clear page layouts, and responsive designs.</p>
<p>We focus on making websites easy to use on computers, tablets, and mobile phones. Each development project starts with an understanding of the business, its goals, and the features it needs.</p>
<a class="he-green-link" href="<?php echo SITE_URL; ?>/services" aria-label="Explore Custom Website Development">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>WordPress Development Services</h3>
<p>We build and improve WordPress websites for businesses that need a flexible website they can manage.</p>
<p>Our WordPress services include business websites, custom themes, plugin development, website redesigns, and website improvements.</p>
<p>WordPress also makes it easier to update pages, add images, and publish new content without editing code.</p>
<a class="he-green-link" href="<?php echo htmlspecialchars(service_url($services[1]), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore WordPress Development Services">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>PHP Web Development</h3>
<p>We use PHP to build dynamic websites and custom website features.</p>
<p>Our PHP development work includes contact forms, database features, custom functions, and backend improvements. We focus on clean code and reliable results.</p>
<a class="he-green-link" href="<?php echo htmlspecialchars(service_url($services[2]), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore PHP Web Development">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Web Application Development</h3>
<p>We build web applications that help businesses manage information and daily tasks.</p>
<p>We design every application to meet the needs of its users. We focus on a clear user interface, useful features, and simple navigation.</p>
<p>Our goal is to make online tools easy to understand and practical to use.</p>
<a class="he-green-link" href="<?php echo SITE_URL; ?>/services" aria-label="Explore Web Application Development">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>SEO and Search Visibility</h3>
<p>A good website also needs to be easy to find online. We provide search engine optimization services to help improve website structure and search visibility.</p>
<p>Our SEO work includes website audits, on-page SEO, technical SEO, and content improvements. We also look for technical issues that may affect how search engines access and understand a website.</p>
<a class="he-green-link" href="<?php echo htmlspecialchars(service_url($services[3]), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore SEO and Search Visibility">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Website Speed and Performance</h3>
<p>A slow website can make visitors leave. We review websites and look for ways to improve loading speed and performance.</p>
<p>Our work can include image optimization, code improvements, mobile checks, and technical fixes. We also review Core Web Vitals to identify areas that may affect page experience.</p>
<a class="he-green-link" href="<?php echo htmlspecialchars(service_url($services[4]), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Explore Website Speed and Performance">Explore <span aria-hidden="true">&#8594;</span></a>
</div>
</div>
</div>
</section>

<section class="hx-section" aria-labelledby="about-manage-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">CONTENT MANAGEMENT</p>
<h2 id="about-manage-title">Easy Website <span class="he-h2-accent">Management</span></h2>
</div>
<div class="hx-grid2">
<div class="hx-hcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>We build websites that business owners can update without difficulty.</p>
</div>
<div class="hx-hcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>A content management system (CMS) allows you to change text, add images, publish articles, and update pages. You do not need to edit code for every small change.</p>
</div>
<div class="hx-hcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>For online stores, we can also develop suitable shopping features and payment gateways based on business requirements. This helps customers complete online purchases through a convenient payment process.</p>
</div>
<div class="hx-hcard">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>We also test websites on mobile devices, tablets, and desktop screens. This helps visitors use the website on the device they prefer.</p>
</div>
</div>
</div>
</section>

<section class="hx-section hx-tint" aria-labelledby="about-founder-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">OUR PROCESS</p>
<h2 id="about-founder-title">How We <span class="he-h2-accent">Work</span></h2>
<p>We use a clear project management process to keep each development project organized.</p>
</div>
<div class="hx-flex">
<div class="hx-pcard hx-third">
<span class="hx-ico hx-ico--round" aria-hidden="true">1</span>
<h3>Understanding Your Business</h3>
<p>First, we learn about your business, services, and goals. We also consider your customers and what they need from your website.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico hx-ico--round" aria-hidden="true">2</span>
<h3>Planning the Website</h3>
<p>Next, we plan the pages, layout, features, and technology. This gives the project a clear direction before development starts.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico hx-ico--round" aria-hidden="true">3</span>
<h3>Design and Development</h3>
<p>We design and build the website based on the agreed requirements. We focus on a clean appearance, useful features, and easy navigation.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico hx-ico--round" aria-hidden="true">4</span>
<h3>Testing the Website</h3>
<p>Before launch, we check the pages, forms, links, and main features. We also test how the website works on different screen sizes.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico hx-ico--round" aria-hidden="true">5</span>
<h3>Launch and Improvements</h3>
<p>Once the website passes our checks, it is ready for launch. We can also help with future updates and improvements as your business grows.</p>
</div>
</div>
</div>
</section>

<section class="hx-section" aria-labelledby="about-benefits-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">WHY US</p>
<h2 id="about-benefits-title">Why Choose <span class="he-h2-accent">Webgrowth Digital?</span></h2>
<p>Choosing the right development partner matters. We focus on practical work, clear communication, and solutions that support business needs.</p>
</div>
<div class="hx-flex">
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Business-focused work</h3>
<p>We plan each website around your services and goals.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Responsive design</h3>
<p>We build websites that work across computers, tablets, and mobile phones.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Useful technology</h3>
<p>We choose tools such as WordPress and PHP based on the needs of each project.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Easy navigation</h3>
<p>We use clear layouts and menus to help visitors find information.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>SEO-aware development</h3>
<p>We consider website structure, speed, and technical SEO during development.</p>
</div>
<div class="hx-pcard hx-third">
<span class="hx-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<h3>Clear communication</h3>
<p>We aim to keep project requirements and progress easy to understand.</p>
</div>
</div>
</div>
</section>

<section class="hx-section hx-tint" aria-labelledby="about-growth-title">
<div class="auto-container hx-media">
<div class="hx-media-copy">
<p class="he-overline">GROWTH</p>
<h2 id="about-growth-title">Supporting Your <span class="he-h2-accent">Digital Growth</span></h2>
<p>Your website is an important part of your online presence. We combine website development with digital marketing and practical SEO to help businesses reach potential customers.</p>
<p>We focus on clear content, useful features, and a smooth browsing experience. Our aim is to create websites that support your business goals and make it easier for customers to connect with you.</p>
</div>
<div class="hx-media-img"><img src="<?php echo SITE_URL; ?>/assets/images/resource/story-3.optimized.webp" alt="" loading="lazy" decoding="async"></div>
</div>
</section>

<section class="hx-section" aria-labelledby="about-quality-title">
<div class="auto-container">
<div class="hx-head hx-head--center">
<p class="he-overline">QUALITY</p>
<h2 id="about-quality-title">Our Commitment to <span class="he-h2-accent">Quality</span></h2>
</div>
<div class="hx-cols3">
<div class="hx-col">
<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>We care about the details that make a website useful. This includes clear content, working features, simple navigation, and good performance.</p>
</div>
<div class="hx-col">
<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>We test our work and look for problems before launch. We also understand that a website may need updates as your business changes.</p>
</div>
<div class="hx-col">
<span class="hx-ico hx-ico--round" aria-hidden="true"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
<p>Our aim is to build websites that remain useful, easy to manage, and ready for future improvements.</p>
</div>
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

    <section class="he-home-faq" aria-labelledby="about-faq-title">
                <style>
            .he-about-page .he-home-faq .auto-container { display: block !important; }
            .he-about-page .he-home-faq_heading { max-width: 860px; margin: 0 auto 32px !important; text-align: center; position: static !important; }
            .he-about-page .he-home-faq_list { max-width: 860px; width: 100%; margin: 0 auto !important; }
            .he-about-page .he-home-faq p:not(.he-overline) { color: #758078; }
            .he-about-page .he-home-faq { padding: 80px 0 0 !important; margin-bottom: 0 !important; background: #f6f8f6; }
            .he-about-page .he-home-faq .auto-container, .he-about-page .he-home-faq_list { padding-bottom: 0 !important; margin-bottom: 0 !important; }
            .he-about-page .he-home-faq details { background: #fff; border: 1px solid #dde6e0; border-radius: 12px; margin: 0 0 14px; overflow: hidden; }
            .he-about-page .he-home-faq details[open] { border-color: #165c3d; }
            .he-about-page .he-home-faq summary { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px; cursor: pointer; list-style: none; font-weight: 600; color: #1b2a4a; }
            .he-about-page .he-home-faq summary::-webkit-details-marker { display: none; }
            .he-about-page .he-home-faq summary::after { content: "+"; font-size: 24px; line-height: 1; color: #165c3d; }
            .he-about-page .he-home-faq details[open] summary::after { content: "\2212"; }
            .he-about-page .he-home-faq details p { margin: 0; padding: 0 24px 22px; line-height: 1.8; }
            .he-about-page .he-home-faq_list { display: block !important; gap: 0 !important; }
            .he-about-page .he-home-faq .he-home-faq_list details { margin: 0 !important; border-radius: 0; }
            .he-about-page .he-home-faq details + details { border-top: 0; }
            .he-about-page .he-home-faq details:first-of-type { border-radius: 12px 12px 0 0; }
            .he-about-page .he-home-faq details:last-of-type { border-radius: 0 0 12px 12px; }
            .he-about-page .he-home-faq details[open] + details { border-top: 1px solid #dde6e0; }
            .he-about-page .he-home-faq { padding: 80px 0 !important; }
            .he-about-page .he-home-faq .he-home-faq_list details { background: transparent; border-width: 0 0 1px; border-radius: 0; padding: 0 !important; }
            .he-about-page .he-home-faq summary { padding: 20px 0 !important; }
            .he-about-page .he-home-faq details p { padding: 0 0 20px !important; }
        </style>
        <div class="auto-container">
            <div class="he-home-faq_heading">
                <p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
                <h2 id="about-faq-title">Frequently Asked Questions</h2>
            </div>
            <div class="he-home-faq_list">
                <details>
                    <summary>What services does Webgrowth Digital offer?</summary>
                    <p>We provide website design, website development, WordPress development, PHP development, web applications, and SEO services.</p>
                </details>
                <details>
                    <summary>Can you build a website for my small business?</summary>
                    <p>Yes. We build websites for small and growing businesses. We plan the design and features around your services and business goals.</p>
                </details>
                <details>
                    <summary>Do you develop WordPress websites?</summary>
                    <p>Yes. We build new WordPress websites and improve existing ones. Our work includes custom themes, plugins, redesigns, and website updates.</p>
                </details>
                <details>
                    <summary>Can you improve my existing website?</summary>
                    <p>Yes. We can review your website and find ways to improve its design, speed, mobile experience, features, and SEO.</p>
                </details>
                <details>
                    <summary>Do you provide SEO services?</summary>
                    <p>Yes. We provide website audits, on-page SEO, technical SEO, and performance improvements to support better search visibility.</p>
                </details>
                <details>
                    <summary>Can you build a custom web application?</summary>
                    <p>Yes. We build web applications based on business needs. These can help manage information, support daily tasks, and provide online services.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="he-final-cta" aria-labelledby="about-cta-title">
        <div class="auto-container">
            <h2 id="about-cta-title">Let's Build Your Website</h2>
                <p>Do you need a new business website, a WordPress website, or custom development? Webgrowth Digital can help you plan and build a solution that meets your needs.</p>
                <p>Let's create a website that presents your business clearly, helps visitors connect with you, and supports your growth.</p>
                <p>Contact Webgrowth Digital to discuss your project.</p>
            <a class="he-pill-button" href="<?php echo SITE_URL; ?>/contact#contact-form">
                <span>Contact Webgrowth Digital</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </section>
</main>
<?php require dirname(__DIR__, 2) . '/page-footer.php'; ?>