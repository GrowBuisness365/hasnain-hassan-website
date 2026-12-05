<?php
$pageKey = 'blog';

// Load shared configuration and blog content before using $posts.
require __DIR__ . '/bootstrap.php';

$requestedTopic = isset($_GET['topic']) ? trim((string) $_GET['topic']) : '';
$searchQuery = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

$validTopics = array(
    'Architecture', 'Databases', 'Frontend', 'DevOps', 'Security',
    'Testing', 'Career', 'Programming', 'WordPress', 'SEO',
    'Web Development', 'HTML & CSS', 'JavaScript', 'Website Design',
    'Website Security', 'Website Performance', 'Digital Marketing'
);

$topic = '';

foreach ($validTopics as $candidateTopic) {
    if ($requestedTopic !== '' && strcasecmp($requestedTopic, $candidateTopic) === 0) {
        $topic = $candidateTopic;
        break;
    }
}

// Get blog posts safely.
$posts = isset($posts) && is_array($posts) ? $posts : array();

// Filter posts by topic and/or search.
$filteredPosts = $posts;

if ($topic !== '') {
    $filteredPosts = array_values(array_filter($filteredPosts, function ($post) use ($topic) {
        return isset($post['category']) && strcasecmp($post['category'], $topic) === 0;
    }));
}

if ($searchQuery !== '') {
    $filteredPosts = array_values(array_filter($filteredPosts, function ($post) use ($searchQuery) {
        $haystack = (isset($post['title']) ? $post['title'] : '') . ' '
            . (isset($post['excerpt']) ? $post['excerpt'] : '') . ' '
            . (isset($post['tags']) && is_array($post['tags']) ? implode(' ', $post['tags']) : '');

        return stripos($haystack, $searchQuery) !== false;
    }));
}

// Pagination.
$postsPerPage = 6;
$totalPages = max(1, (int) ceil(count($filteredPosts) / $postsPerPage));

$currentPage = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $postsPerPage;
$pagePosts = array_slice($filteredPosts, $offset, $postsPerPage);

if ($topic !== '') {
    $pageTitle = $topic . ' Articles';
    $pageDesc = 'Browse ' . $topic . ' articles from Webgrowth, with practical guidance, examples, and implementation details.';
    $canonical = SITE_URL . '/blog?topic=' . rawurlencode($topic);
    $crumbs = array(
        array('label' => 'Blog', 'file' => 'blog.php'),
        array('label' => $topic)
    );
} elseif ($searchQuery !== '') {
    $pageTitle = 'Search Results';
    $pageDesc = 'Search results for "' . $searchQuery . '" on Webgrowth.';
    $canonical = SITE_URL . '/blog?q=' . rawurlencode($searchQuery);
    $crumbs = array(
        array('label' => 'Blog', 'file' => 'blog.php'),
        array('label' => 'Search')
    );
} else {
    $pageTitle = 'Web Development and SEO Articles';
    $pageDesc = 'Explore practical articles on web development, WordPress, PHP, website performance, and SEO for business owners and developers.';
    $canonical = SITE_URL . '/blog';
    $crumbs = array(array('label' => 'Articles'));
}

?>

<?php include __DIR__ . '/components/page-title.php'; ?>

<style>
  .page-title h1,
  .page-title h2,
  .page-title h3,
  .page-title p,
  .he-page-title h1,
  .he-page-title h2,
  .he-page-title h3,
  .he-page-title p,
  .he-blog-page h1,
  .he-blog-page h2,
  .he-blog-page h3,
  .he-blog-page h4,
  .he-blog-page h5,
  .he-blog-page h6 {
    font-family: inherit !important;
    font-weight: 600 !important;
  }

  .page-title h1,
  .he-page-title h1 {
    font-size: clamp(40px, 45vw, 45px) !important;
    line-height: 1.08 !important;
    margin-bottom: 16px !important;
  }

  .page-title p:not(.he-overline),
  .he-page-title p:not(.he-overline) {
    font-size: 17px !important;
    line-height: 1.75 !important;
  }

  .page-title p:not(.he-overline),
  .he-page-title p:not(.he-overline) {
    margin-top: 16px !important;
    max-width: 560px;
  }

  .he-overline {
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: .12em !important;
    text-transform: uppercase !important;
  }

  /* Search bar */
  .he-blog-search {
    margin-bottom: 24px;
    display: flex;
    gap: 8px;
    max-width: 500px;
  }

  .he-blog-search input[type="search"] {
    flex: 1;
    padding: 10px 16px;
    border: 1px solid #EAF5EF;
    border-radius: 6px;
    font-size: 15px;
    font-family: inherit;
  }

  .he-blog-search button {
    padding: 10px 20px;
    border: 1px solid #145C3D;
    border-radius: 6px;
    background: #145C3D;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
  }

  .he-blog-search button:hover {
    background: #1A2A43;
    border-color: #1A2A43;
  }

  /* Pagination */
  .he-blog-pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 32px;
  }

  .he-blog-pagination a,
  .he-blog-pagination span {
    padding: 8px 16px;
    border: 1px solid #EAF5EF;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    color: #0B3828;
    text-decoration: none;
  }

  .he-blog-pagination a:hover {
    border-color: #145C3D;
    color: #145C3D;
  }

  .he-blog-pagination span.current {
    background: #145C3D;
    border-color: #145C3D;
    color: #ffffff;
  }
</style>

<main class="he-page-theme he-blog-page">
<section class="he-journal-preview he-blog-archive" aria-labelledby="blog-archive-title">
<div class="auto-container">

    <div class="he-catalog-heading">
        <div>
            <p class="he-overline">
                <?php echo $topic !== ''
                    ? htmlspecialchars($topic, ENT_QUOTES, 'UTF-8') . ' NOTES'
                    : ($searchQuery !== '' ? 'SEARCH RESULTS' : 'FROM THE JOURNAL'); ?>
            </p>
            <h2 id="blog-archive-title">
                <?php echo $topic !== ''
                    ? 'Writing on ' . htmlspecialchars($topic, ENT_QUOTES, 'UTF-8')
                    : ($searchQuery !== ''
                        ? 'Results for "' . htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') . '"'
                        : 'Practical ideas for building on the web.'); ?>
            </h2>
        </div>
        <p>Explore practical articles about building websites, working with modern web technologies, and improving search visibility.</p>
    </div>

    <?php if ($topic === ''): ?>
    <form class="he-blog-search" action="<?php echo SITE_URL; ?>/blog.php" method="get" aria-label="Search articles">
        <input
            type="search"
            name="q"
            value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Search articles..."
        >
        <button type="submit">Search</button>
    </form>
    <?php endif; ?>

    <nav class="he-blog-topics" aria-label="Filter articles by topic">
        <a class="<?php echo $topic === '' ? 'is-active' : ''; ?>" href="<?php echo SITE_URL; ?>/blog.php">All writing</a>

        <?php foreach ($validTopics as $blogTopic): ?>
            <a
                class="<?php echo strcasecmp($topic, $blogTopic) === 0 ? 'is-active' : ''; ?>"
                href="<?php echo SITE_URL; ?>/blog.php?topic=<?php echo rawurlencode($blogTopic); ?>"
            ><?php echo htmlspecialchars($blogTopic, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (empty($pagePosts)): ?>
        <p class="he-blog-empty">
            There are no articles matching your criteria.
            <a href="<?php echo SITE_URL; ?>/blog.php">Browse all writing</a>.
        </p>
    <?php else: ?>
        <div class="he-journal-grid">
            <?php foreach ($pagePosts as $post): ?>
            <article>
                <a class="he-journal-image" href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>">
                    <img
                        src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                        width="480"
                        height="360"
                        alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                    <span><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
                <div class="he-journal-content">
                    <p class="he-journal-meta">
                        <?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>
                        <span aria-hidden="true">&middot;</span>
                        <?php echo htmlspecialchars($post['read'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                    <h3>
                        <a href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h3>
                    <p><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="he-green-link" href="<?php echo htmlspecialchars(post_url($post), ENT_QUOTES, 'UTF-8'); ?>">
                        Read article <span aria-hidden="true">&#8594;</span>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="he-blog-pagination" aria-label="Pagination">

            <?php if ($currentPage > 1): ?>
                <a href="<?php echo SITE_URL; ?>/blog.php<?php echo $topic !== '' ? '?topic=' . rawurlencode($topic) : ''; ?><?php echo $searchQuery !== '' ? ($topic !== '' ? '&' : '?') . 'q=' . rawurlencode($searchQuery) : ''; ?><?php echo ($topic !== '' || $searchQuery !== '') ? '&' : '?'; ?>page=<?php echo $currentPage - 1; ?>">Previous</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $currentPage): ?>
                    <span class="current"><?php echo $p; ?></span>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/blog.php<?php echo $topic !== '' ? '?topic=' . rawurlencode($topic) : ''; ?><?php echo $searchQuery !== '' ? ($topic !== '' ? '&' : '?') . 'q=' . rawurlencode($searchQuery) : ''; ?><?php echo ($topic !== '' || $searchQuery !== '') ? '&' : '?'; ?>page=<?php echo $p; ?>"><?php echo $p; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?php echo SITE_URL; ?>/blog.php<?php echo $topic !== '' ? '?topic=' . rawurlencode($topic) : ''; ?><?php echo $searchQuery !== '' ? ($topic !== '' ? '&' : '?') . 'q=' . rawurlencode($searchQuery) : ''; ?><?php echo ($topic !== '' || $searchQuery !== '') ? '&' : '?'; ?>page=<?php echo $currentPage + 1; ?>">Next</a>
            <?php endif; ?>

        </nav>
    <?php endif; ?>

</div>
</section>
<?php include __DIR__ . '/components/page-cta.php'; ?>
</main>

<?php include __DIR__ . '/components/technology-slider.php'; ?>
<?php require __DIR__ . '/page-footer.php'; ?>
