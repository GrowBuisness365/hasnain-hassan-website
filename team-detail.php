<?php
/** Contributor profile selected from the CMS-backed contributor list. */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data/content.php';
require_once __DIR__ . '/includes/content-store.php';
content_store_apply();

$member = null;

// Resolve clean profile URLs by their stable contributor slug.
$authorSlug = isset($_GET['author_slug'])
    ? trim((string) $_GET['author_slug'])
    : '';

if ($authorSlug !== '') {
    foreach ($team as $candidate) {
        if (team_slug($candidate) === $authorSlug) {
            $member = $candidate;
            break;
        }
    }
}

// Permanently redirect valid legacy query-string profile URLs.
$legacyAuthor = isset($_GET['author'])
    ? trim((string) $_GET['author'])
    : '';

if ($member === null && $legacyAuthor !== '') {
    foreach ($team as $candidate) {
        if ($candidate['name'] === $legacyAuthor) {
            header('Location: ' . SITE_URL . '/team/' . rawurlencode(team_slug($candidate)), true, 301);
            exit;
        }
    }
}

$pageKey = 'team-detail';
$crumbs = array(array('label' => 'Our Team', 'file' => 'team'));

if ($member === null) {
    http_response_code(404);
    $pageKey = 'not-found';
    $pageTitle = 'Team member not found';
    $pageDesc = 'This team member profile could not be found. Browse the Webgrowth team page.';
    $canonical = SITE_URL . '/team';
    $crumbs[] = array('label' => 'Not found');
} else {
    $pageTitle = $member['name'];
    $pageDesc = $member['bio'];
    $canonical = SITE_URL . '/team/' . team_slug($member);
    $schema_image = $member['image'];
    $crumbs[] = array('label' => $member['name']);
}

require __DIR__ . '/bootstrap.php';
?>
<?php include __DIR__ . '/components/page-title.php'; ?>
<?php if ($member !== null): ?>
<main class="he-page-theme he-editorial-page hassan-contributor-profile">
	<section class="he-about-intro" aria-labelledby="team-profile-title">
		<div class="auto-container">
			<div class="row clearfix">
				<div class="team-detail_image-column col-lg-5 col-md-12">
					<div class="team-detail_image"><img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($member['image'], ENT_QUOTES, 'UTF-8'); ?>" width="400" height="400" alt="Portrait of <?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?>" fetchpriority="high"></div>
				</div>
				<div class="team-detail_content-column col-lg-7 col-md-12">
					<div class="team-detail_content-outer">
						<p class="he-overline">TEAM MEMBER</p>
						<h2 class="team-detail_title" id="team-profile-title">Role and focus</h2>
						<p class="team-detail_subtitle"><?php echo htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8'); ?></p>
						<p class="team-detail_text"><?php echo htmlspecialchars($member['bio'], ENT_QUOTES, 'UTF-8'); ?></p>
						<p><a href="mailto:<?php echo htmlspecialchars($member['email'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($member['email'], ENT_QUOTES, 'UTF-8'); ?></a></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php include __DIR__ . '/components/page-cta.php'; ?>
</main>
<?php endif; ?>
<?php require __DIR__ . '/page-footer.php'; ?>
