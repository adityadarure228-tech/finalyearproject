<?php
$pageTitle = 'Movies';
require_once __DIR__ . '/includes/header.php';

$category = $_GET['category'] ?? null;
$sort = $_GET['sort'] ?? null;
$search = trim($_GET['search'] ?? '');
$movies = fetch_movies($category ?: null, $sort ?: null, $search ?: null);
?>
<section class="section-header compact">
    <div>
        <span class="eyebrow">Movie library</span>
        <h1>Find sci-fi, horror, colorful new releases, and top-rated hits.</h1>
    </div>
</section>

<section class="glass-panel filter-panel">
    <form class="filter-form" method="get">
        <input type="text" name="search" placeholder="Search titles or themes" value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="">All categories</option>
            <?php foreach (['Sci-Fi', 'Horror', 'New Release', 'Top Rated'] as $option): ?>
                <option value="<?= $option ?>" <?= $category === $option ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort">
            <option value="">Featured order</option>
            <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Newest first</option>
            <option value="top" <?= $sort === 'top' ? 'selected' : '' ?>>Top rated</option>
        </select>
        <button class="btn btn-primary" type="submit">Filter</button>
    </form>
</section>

<section class="movie-grid">
    <?php if (!$movies): ?>
        <div class="glass-panel empty-state">
            <h3>No movies matched your search.</h3>
            <p>Try another keyword or seed the database with the provided sample catalog.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($movies as $movie): ?>
        <?php include __DIR__ . '/includes/movie-card.php'; ?>
    <?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
