<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$featuredMovies = fetch_featured_movies();
$recommendations = fetch_recommendations($user['id'] ?? null);
?>
<section class="hero glass-panel">
    <div class="hero-copy">
        <span class="eyebrow">Cinematic recommendation engine</span>
        <h1>Discover bold sci-fi, chilling horror, and colorful new releases with immersive 3D motion.</h1>
        <p>Browse trending stories, watch a quick opening clip on every movie page, leave ratings, and reserve your seat in minutes.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/movies.php">Explore Movies</a>
            <a class="btn btn-secondary" href="/register.php">Create User Account</a>
        </div>
        <div class="hero-stats">
            <article><strong>120+</strong><span>Curated titles</span></article>
            <article><strong>4.9/5</strong><span>Audience delight</span></article>
            <article><strong>10 min</strong><span>Auto-playing opening clips</span></article>
        </div>
    </div>
    <div class="hero-stage">
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>
        <div class="orb orb-three"></div>
        <div class="movie-stack">
            <?php foreach (array_slice($featuredMovies, 0, 3) as $index => $movie): ?>
                <article class="stack-card stack-card-<?= $index + 1 ?>">
                    <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?> poster">
                    <div>
                        <h3><?= htmlspecialchars($movie['title']) ?></h3>
                        <p><?= htmlspecialchars($movie['tagline']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="category-strip">
    <a class="category-card sci-fi" href="/movies.php?category=Sci-Fi">
        <h3>Sci‑Fi</h3>
        <p>Futuristic worlds, AI mysteries, cosmic travel.</p>
    </a>
    <a class="category-card horror" href="/movies.php?category=Horror">
        <h3>Horror</h3>
        <p>Dark atmospheres, supernatural scares, cult thrillers.</p>
    </a>
    <a class="category-card new-release" href="/movies.php?sort=new">
        <h3>New Releases</h3>
        <p>Fresh arrivals with dazzling visuals and modern sound.</p>
    </a>
    <a class="category-card top-rated" href="/movies.php?sort=top">
        <h3>Top Rated</h3>
        <p>Fan favorites with glowing reviews and high scores.</p>
    </a>
</section>

<section class="section-header">
    <div>
        <span class="eyebrow">Featured now</span>
        <h2>Movies picked for your next colorful night out.</h2>
    </div>
    <a class="btn btn-ghost" href="/movies.php">View all</a>
</section>
<section class="movie-grid">
    <?php foreach ($featuredMovies as $movie): ?>
        <?php include __DIR__ . '/includes/movie-card.php'; ?>
    <?php endforeach; ?>
</section>

<section class="split-panel glass-panel">
    <div>
        <span class="eyebrow">Smart recommendations</span>
        <h2><?= $user ? 'Because you rate adventurous cinema highly' : 'Sign in for personalized recommendations' ?></h2>
        <p>Our lightweight PHP + MySQL engine groups your interests from ratings and surfaces similar genres, best-reviewed titles, and currently bookable showtimes.</p>
    </div>
    <div class="movie-mini-grid">
        <?php foreach ($recommendations as $movie): ?>
            <a class="mini-movie-card" href="/movie.php?id=<?= (int) $movie['id'] ?>">
                <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?> poster">
                <span><?= htmlspecialchars($movie['title']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
