<?php
/**
 * Dedicated Website Audit Services page content.
 * Uses the existing $sectionData, SITE_URL and shared site components.
 */
?>

<div class="he-audit-page">

    <!-- Introduction: Homepage split layout -->
    <section class="he-about-intro he-audit-intro" aria-labelledby="audit-intro-title">
        <div class="auto-container he-about-intro_grid">
            <div class="he-about-photo">
                <img src="<?php echo SITE_URL; ?>/assets/images/resource/story-3.optimized.webp"
                     width="294" height="392"
                     alt="Woman holding a chart during a website planning review"
                     loading="lazy" decoding="async">
                <span>Technical SEO<br>and website review</span>
            </div>
            <div class="he-about-copy">
                <p class="he-overline">WEBSITE AUDIT SERVICES</p>
                <h2 id="audit-intro-title">Understand What Our Website Audit Services <span class="he-h2-accent">Reveal.</span></h2>
                <p><?php echo htmlspecialchars($sectionData['intro'], ENT_QUOTES, 'UTF-8'); ?></p>
                <a class="he-green-link" href="#audit-checks">Explore the audit checks <span aria-hidden="true">&#8594;</span></a>
                <div class="he-capability-note">
                    <strong>Technical review + practical recommendations</strong>
                    <span>A clearer picture of your website's current condition.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Why an audit matters -->
    <section class="he-about-mission he-audit-why" aria-labelledby="audit-why-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHY AUDIT YOUR WEBSITE?</p>
                <h2 id="audit-why-title">Why a <span>Website SEO Audit Matters.</span></h2>
            </div>
            <div class="he-about-mission_grid">
                <article class="he-about-value-card">
                    <span class="he-about-card-number">01</span>
                    <h3>Find technical issues</h3>
                    <p>Identify crawlability, indexing, broken-link, and performance problems that may affect your website.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">02</span>
                    <h3>Understand your pages</h3>
                    <p>Review page titles, headings, internal links, content, and mobile usability to understand areas that need attention.</p>
                </article>
                <article class="he-about-value-card">
                    <span class="he-about-card-number">03</span>
                    <h3>Prioritize improvements</h3>
                    <p>Bring findings together into practical recommendations so you can decide what to improve first.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Audit checks -->
    <section class="he-about-services he-audit-checks" id="audit-checks" aria-labelledby="audit-checks-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHAT WE REVIEW</p>
                <h2 id="audit-checks-title">What Our <span>SEO Website Audit Covers.</span></h2>
                <p>Key areas reviewed during a website audit include:</p>
            </div>
            <div class="he-about-services_grid he-audit-checks_grid">
                <?php foreach ($sectionData['checks'] as $i => $check): ?>
                <article class="he-about-service-card">
                    <span class="he-about-card-number"><?php echo sprintf('%02d', $i + 1); ?></span>
                    <h3><?php echo htmlspecialchars($check, ENT_QUOTES, 'UTF-8'); ?></h3>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Audit process -->
    <section class="he-image-statement he-audit-process" aria-labelledby="audit-process-title">
        <img src="<?php echo SITE_URL; ?>/assets/images/resource/contact.optimized.webp"
             alt="" loading="lazy" decoding="async">
        <div class="he-image-statement_overlay"></div>
        <div class="auto-container">
            <div class="he-image-statement_copy">
                <p class="he-overline">OUR AUDIT PROCESS</p>
                <h2 id="audit-process-title">A structured review, from discovery to <span>clear next steps.</span></h2>
                <p>Each stage helps build an understanding of your website and organize the findings into useful recommendations.</p>
                <ol class="he-audit-process_steps">
                    <?php foreach (explode(' → ', $sectionData['process']) as $i => $step): ?>
                    <li>
                        <span><?php echo sprintf('%02d', $i + 1); ?></span>
                        <?php echo htmlspecialchars(trim($step), ENT_QUOTES, 'UTF-8'); ?>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </section>

    <!-- Deliverables -->
    <section class="he-about-benefits he-audit-deliverables" aria-labelledby="audit-deliverables-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHAT YOU RECEIVE</p>
                <h2 id="audit-deliverables-title">What Your <span>Website Audit Report Includes.</span></h2>
                <p><?php echo htmlspecialchars($sectionData['benefits'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="he-about-benefits_grid he-audit-deliverables_grid">
                <?php foreach ($sectionData['deliverables'] as $i => $deliverable): ?>
                <article>
                    <span class="he-about-benefit_icon"><?php echo sprintf('%02d', $i + 1); ?></span>
                    <h3><?php echo htmlspecialchars($deliverable, ENT_QUOTES, 'UTF-8'); ?></h3>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Intended audience -->
    <section class="he-about-mission he-audit-audience" aria-labelledby="audit-audience-title">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">WHO THIS SERVICE HELPS</p>
                <h2 id="audit-audience-title">Is a website audit the <span>right next step?</span></h2>
            </div>
            <div class="he-about-mission_grid he-audit-audience_grid">
                <?php foreach ($sectionData['audience'] as $i => $audience): ?>
                <article class="he-about-value-card">
                    <span class="he-about-card-number"><?php echo sprintf('%02d', $i + 1); ?></span>
                    <p><?php echo htmlspecialchars($audience, ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="he-home-faq he-audit-faq" aria-labelledby="audit-faq-title">
        <div class="auto-container">
            <div class="he-home-faq_heading">
                <p class="he-overline">FREQUENTLY ASKED QUESTIONS</p>
                <h2 id="audit-faq-title">Questions about <span class="he-h2-accent">website audits.</span></h2>
                <p>Understand the audit scope, findings, and what happens next.</p>
            </div>
            <div class="he-home-faq_list">
                <?php foreach ($sectionData['faqs'] as $faq): ?>
                <details>
                    <summary><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></summary>
                    <p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Related article -->
    <?php if (!empty($sectionData['related'])): ?>
    <section class="he-about-services he-audit-related">
        <div class="auto-container">
            <div class="he-about-section-heading">
                <p class="he-about-eyebrow">KEEP LEARNING</p>
                <h2>Related <span>SEO resources.</span></h2>
            </div>
            <div class="he-related-grid">
                <?php foreach ($sectionData['related'] as $relatedSlug):
                    $relatedPost = null;
                    foreach ($posts as $post) {
                        if ($post['slug'] === $relatedSlug) {
                            $relatedPost = $post;
                            break;
                        }
                    }
                    if ($relatedPost === null) continue;
                ?>
                <article class="he-related-card">
                    <h3><?php echo htmlspecialchars($relatedPost['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($relatedPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="he-green-link" href="<?php echo htmlspecialchars(post_url($relatedPost), ENT_QUOTES, 'UTF-8'); ?>">Read article <span aria-hidden="true">&#8594;</span></a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact CTA -->
    <section class="he-contact-ribbon he-audit-contact">
        <div class="auto-container he-contact-ribbon_inner">
            <div>
                <p class="he-overline">READY TO UNDERSTAND YOUR WEBSITE?</p>
                <h2>Start with a clearer view of your website.</h2>
                <p>Share your website URL and tell us what you would like to investigate.</p>
                <a class="he-ribbon-link" href="<?php echo SITE_URL; ?>/contact">Discuss your website audit <span aria-hidden="true">&#8594;</span></a>
            </div>
            <img src="<?php echo SITE_URL; ?>/assets/images/resource/story-2.optimized.webp"
                 alt="" loading="lazy" decoding="async">
        </div>
    </section>

</div>
