<?php
/**
 * Webgrowth - Global site configuration.
 *
 * Every business detail, SEO string and navigation label used across the site
 * is defined here once, so the site can be re-branded by editing this file.
 */

/* ---------------------------------------------------------------- Branding */

define('SITE_NAME', 'Webgrowth');
define('SITE_TAGLINE', 'Web Development & SEO Services');

define('SITE_DESCRIPTION', 'Webgrowth provides custom web development and practical SEO services, including WordPress, PHP, React, Next.js, technical SEO, local SEO and on-page optimization.');

if (getenv('VERCEL')) {
    define('SITE_URL', 'https://webgrowth-digital.vercel.app');
} else {
    define('SITE_URL', 'http://localhost/webgrowth-production');
}

define('SITE_LOCALE', 'en_US');
define('SITE_LANG', 'en');

/* Logo files, relative to assets/images/ */
define('LOGO_LIGHT', 'webgrowth-logo.svg');
define('LOGO_DARK', LOGO_LIGHT);
define('LOGO_FOOTER', 'webgrowth-footer.svg');
define('FAVICON', 'favicon.svg');

/* Social preview image */
define('OG_IMAGE', 'assets/images/resource/story-2.optimized.jpg');

/* ---------------------------------------------------------------- Contact */

define('CONTACT_EMAIL', 'itxhasnainh786@gmail.com');
define('CONTACT_EMAIL_TO', 'itxhasnainh786@gmail.com');
define('CONTACT_PHONE', '03205302727');
define('CONTACT_PHONE_HREF', '+923205302727');
define('CONTACT_ADDRESS', 'Peshawar, Khyber Pakhtunkhwa, Pakistan');
define('CONTACT_ADDRESS_PLAIN', 'Peshawar, Khyber Pakhtunkhwa, Pakistan');
define('CONTACT_MAP_QUERY', 'Peshawar, Khyber Pakhtunkhwa, Pakistan');

/* ------------------------------------------------------------- Mail delivery */

/**
 * Mail is sent over SMTP so messages really land in the inbox.
 *
 * Google requires an App Password for SMTP logins: open
 * https://myaccount.google.com/apppasswords with 2-Step Verification turned on,
 * generate a 16-character password and paste it into MAIL_SMTP_PASS below
 * (or set the MAIL_SMTP_PASS environment variable, which wins over this file).
 */
define('MAIL_TRANSPORT', 'smtp'); // 'smtp' or 'mail' (PHP mail()).
define('MAIL_FROM_NAME', SITE_NAME);
define('MAIL_FROM_ADDRESS', 'itxhasnainh786@gmail.com');
define('MAIL_TO_ADDRESS', CONTACT_EMAIL_TO);

define('MAIL_SMTP_HOST', 'smtp.gmail.com');
define('MAIL_SMTP_PORT', 465); // 465 = SSL, 587 = STARTTLS.
define('MAIL_SMTP_SECURE', 'ssl'); // 'ssl', 'tls' or ''.
define('MAIL_SMTP_USER', 'itxhasnainh786@gmail.com');
define('MAIL_SMTP_PASS', ''); // Google App Password (or see includes/.mail-pass).
define('MAIL_SMTP_AUTH', true);

/**
 * Checks the mail server certificate. Turn this off only when the host has no
 * CA certificate bundle installed and cannot reach the mail server otherwise.
 */
define('MAIL_SMTP_VERIFY_PEER', true);

/* ------------------------------------------------------------------- SEO */

/**
 * Per-page SEO metadata. Keyed by the page filename.
 * title       <title> suffix; the site name is prepended automatically.
 * description meta description, 120-160 characters.
 * keywords    comma separated.
 * priority    sitemap priority, 1.0 is highest.
 * changefreq  sitemap change frequency.
 */
$seo_pages = array(
    'index' => array(
        'title'       => 'Website Development Services',
        'description' => 'Webgrowth Digital creates professional websites for businesses. We offer WordPress development, custom website solutions, and SEO services to help your business grow online.',
        'keywords'    => 'website development services, web development company, WordPress development, PHP development, website redesign, development and web design, user experience, technical SEO, on-page SEO, local SEO',
        'priority'    => '1.0',
        'changefreq'  => 'weekly',
    ),
    'about' => array(
        'title'       => 'About Webgrowth Digital: Website Development Company',
        'description' => 'Meet Webgrowth Digital, a team focused on website development, WordPress solutions, and SEO services. We help businesses build a strong online presence.',
        'keywords'    => 'Webgrowth Digital, web development company, website design and development, WordPress development, custom PHP development, SEO services',
        'priority'    => '0.8',
        'changefreq'  => 'monthly',
    ),
    'services' => array(
        'title'       => 'Website Design & Development Services',
        'description' => 'Explore website design and development services for businesses, including e-commerce websites, WordPress development, landing pages and website redesigns.',
        'keywords'    => 'web development services, WordPress, PHP, React, Next.js, technical SEO, local SEO, semantic SEO',
        'priority'    => '0.8',
        'changefreq'  => 'monthly',
    ),
    'service-detail' => array(
        'title'       => 'Web Development and SEO Service',
        'description' => 'Explore website development and SEO services from Webgrowth, including project scope, delivery approach, and ways to get started.',
        'keywords'    => 'web development service, SEO service, website design, WordPress development, Webgrowth',
        'priority'    => '0.7',
        'changefreq'  => 'monthly',
    ),
    'blog' => array(
        'title'       => 'Web Development and SEO Articles',
        'description' => 'Explore practical articles on web development, WordPress, PHP, website performance, and SEO for business owners and developers.',
        'keywords'    => 'web development articles, SEO articles, WordPress guides, PHP tutorials, website performance',
        'priority'    => '0.9',
        'changefreq'  => 'weekly',
    ),
    'blog-detail' => array(
        'title'       => 'Web Development and SEO Article',
        'description' => 'Read practical advice from Webgrowth on web development, SEO, WordPress, and the decisions behind better websites.',
        'keywords'    => 'web development article, SEO advice, WordPress article, PHP guide, website case study',
        'priority'    => '0.8',
        'changefreq'  => 'weekly',
    ),
    'team' => array(
        'title'       => 'Meet the Webgrowth Team',
        'description' => 'Meet the contributors behind Webgrowth and learn about their roles, technical specialties, and areas of focus.',
        'keywords'    => 'Webgrowth team, web developers, SEO professionals, digital agency team',
        'priority'    => '0.6',
        'changefreq'  => 'monthly',
    ),
    'team-detail' => array(
        'title'       => 'Webgrowth Team Member Profile',
        'description' => 'Read about a Webgrowth team member, their role, professional focus, and practical experience in web development and SEO.',
        'keywords'    => 'Webgrowth team member, web development professional, SEO professional, team profile',
        'priority'    => '0.6',
        'changefreq'  => 'monthly',
    ),
    'property' => array(
        'title'       => 'Web Development Portfolio',
        'description' => 'Explore selected web projects from Webgrowth, with details on their technologies, project goals, and implementation approach.',
        'keywords'    => 'Webgrowth portfolio, web development projects, website case studies, PHP projects',
        'priority'    => '0.8',
        'changefreq'  => 'weekly',
    ),
    'property-detail' => array(
        'title'       => 'Web Development Project Case Study',
        'description' => 'See the technologies, goals, and implementation details for a selected Webgrowth web development project.',
        'keywords'    => 'web development case study, website project, project technologies, Webgrowth',
        'priority'    => '0.7',
        'changefreq'  => 'weekly',
    ),
    'contact' => array(
        'title'       => 'Contact Webgrowth',
        'description' => 'Contact Webgrowth to discuss a new website, redesign, SEO support, maintenance, or a question about our services.',
        'keywords'    => 'contact Webgrowth, website development quote, SEO support, website redesign',
        'priority'    => '0.7',
        'changefreq'  => 'monthly',
    ),
    'faq' => array(
        'title'       => 'Web Design and SEO FAQs',
        'description' => 'Get answers about website design and development, WordPress, SEO, project planning, timelines, and ongoing website support.',
        'keywords'    => 'web design FAQ, website development questions, SEO questions, WordPress support',
        'priority'    => '0.6',
        'changefreq'  => 'monthly',
    ),
    'web-development' => array(
        'title'       => 'Web Development Guides',
        'description' => 'Explore web development guides on PHP, WordPress, frontend design, responsive layouts, website security, and performance optimization.',
        'keywords'    => 'web development, PHP development, WordPress development, frontend development, responsive design, website security, website performance',
        'priority'    => '0.8',
        'changefreq'  => 'monthly',
    ),
    'seo' => array(
        'title'       => 'SEO Guides and Optimization',
        'description' => 'Explore practical SEO guides on keyword research, technical SEO, on-page optimization, local search, content strategy, and indexing.',
        'keywords'    => 'SEO fundamentals, keyword research, on-page SEO, off-page SEO, technical SEO, local SEO, content SEO, link building, Google Search Console, SEO tools',
        'priority'    => '0.8',
        'changefreq'  => 'monthly',
    ),
    'resources' => array(
        'title'       => 'Web Development and SEO Resources',
        'description' => 'Browse practical website development and SEO resources, including checklists, WordPress guides, PHP examples, and performance tools.',
        'keywords'    => 'SEO checklists, web development guides, WordPress resources, PHP code examples, website launch checklist, SEO tools',
        'priority'    => '0.7',
        'changefreq'  => 'monthly',
    ),
    'privacy-policy' => array(
        'title'       => 'Privacy Policy',
        'description' => 'Read how Webgrowth collects, uses, and protects information submitted through the website, contact forms, and email updates.',
        'keywords'    => 'privacy policy, Webgrowth, data protection',
        'priority'    => '0.3',
        'changefreq'  => 'yearly',
    ),
    'terms-and-conditions' => array(
        'title'       => 'Terms and Conditions',
        'description' => 'Review the terms for using the Webgrowth website, including content use, acceptable conduct, liability, and contact details.',
        'keywords'    => 'terms and conditions, Webgrowth, website terms',
        'priority'    => '0.3',
        'changefreq'  => 'yearly',
    ),
    'disclaimer' => array(
        'title'       => 'Website and Content Disclaimer',
        'description' => 'Read the limitations and general-information disclaimer for the Webgrowth website, articles, and educational resources.',
        'keywords'    => 'disclaimer, Webgrowth, informational purposes',
        'priority'    => '0.3',
        'changefreq'  => 'yearly',
    ),
    'sitemap' => array(
        'title'       => 'Website Sitemap',
        'description' => 'Find the main pages, services, guides, articles, projects, and legal information published on the Webgrowth website.',
        'keywords'    => 'sitemap, Webgrowth, site overview',
        'priority'    => '0.4',
        'changefreq'  => 'monthly',
    ),
    'not-found' => array(
        'title'       => 'Page Not Found',
        'description' => 'The page may have moved or no longer exists. Browse Webgrowth services, web development guides, SEO resources, and articles.',
        'keywords'    => 'page not found, 404, Webgrowth',
        'priority'    => '0.1',
        'changefreq'  => 'yearly',
    ),
);

/* --------------------------------------------------------- Social profiles */

/** Set a value to null or an empty string to hide that icon. */
$social = array(
    'facebook'  => 'https://facebook.com/',
    'twitter'   => 'https://twitter.com/',
    'youtube'   => 'https://youtube.com/',
    'instagram' => 'https://instagram.com/',
);

$social_icons = array(
    'facebook'  => 'fa-facebook-f',
    'twitter'   => 'fa-twitter',
    'youtube'   => 'fa-youtube',
    'instagram' => 'fa-instagram',
);

/* ------------------------------------------------------------ Footer links */

$footer_company_links = array(
    'Home'     => SITE_URL . '/',
    'Services' => SITE_URL . '/services',
    'About'    => SITE_URL . '/about',
    'Articles' => SITE_URL . '/blog',
    'Projects' => SITE_URL . '/property',
    'FAQ'      => SITE_URL . '/faq',
    'Contact'  => SITE_URL . '/contact',
);

$footer_bottom_links = array(
    'Privacy Policy' => SITE_URL . '/privacy-policy',
    'Terms & Conditions' => SITE_URL . '/terms-and-conditions',
    'Disclaimer' => SITE_URL . '/disclaimer',
    'Sitemap' => SITE_URL . '/sitemap',
);

/** Helpful service and topic links shown in the footer. */
$footer_explore = array(
    array('label' => 'Web Development', 'file' => SITE_URL . '/web-development'),
    array('label' => 'WordPress',       'file' => SITE_URL . '/web-development/web-development-wordpress'),
    array('label' => 'PHP Development', 'file' => SITE_URL . '/web-development/web-development-php'),
    array('label' => 'Technical SEO',   'file' => SITE_URL . '/seo/seo-technical-seo'),
    array('label' => 'Local SEO',       'file' => SITE_URL . '/seo/seo-local-seo'),
    array('label' => 'Performance',     'file' => SITE_URL . '/web-development/web-development-performance'),
    array('label' => 'Resources',       'file' => SITE_URL . '/resources'),
);

$footer_about = 'Webgrowth provides custom web development and practical SEO services, from WordPress and PHP builds to technical, local, and on-page search optimization.';

$copyright_name = 'Webgrowth';
$footer_start_year = '2024';

/** Where the header/site search submits to. */
define('SEARCH_ACTION', SITE_URL . '/blog');

/* ------------------------------------------------------------ Page routing */

/**
 * Header style per page: '' (default), header-style-two, header-style-three
 * or header-style-four. Also which logo variant the page uses.
 */
$header_styles = array(
    'index'      => array('style' => '',                  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'index-2'    => array('style' => 'header-style-two',   'logo' => LOGO_DARK,  'search' => 'search-light.svg',   'top' => false),
    'index-3'    => array('style' => 'header-style-three', 'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => true),
    'about'      => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'faq'        => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'team'       => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'team-detail' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'services'   => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'service-detail' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT, 'search' => 'search.svg',        'top' => false),
    'property'   => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'property-detail' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT, 'search' => 'search.svg',   'top' => false),
    'blog'       => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'blog-classic' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT,  'search' => 'search.svg',         'top' => false),
    'blog-sidebar' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT,  'search' => 'search.svg',         'top' => false),
    'blog-detail' => array('style' => 'header-style-four', 'logo' => LOGO_LIGHT,   'search' => 'search.svg',         'top' => false),
    'contact'    => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
    'not-found'  => array('style' => 'header-style-four',  'logo' => LOGO_LIGHT, 'search' => 'search.svg',         'top' => false),
);

/**
 * Footer layout per page: 'default', 'two' or 'three'.
 */
$footer_styles = array(
    'index-2' => 'two',
    'index-3' => 'three',
);
