<article class="movie-card glass-panel tilt-card">
    <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?> poster" class="movie-poster">
    <div class="movie-card-body">
        <div class="movie-meta-row">
            <span class="pill"><?= htmlspecialchars($movie['category']) ?></span>
            <span class="pill pill-rating">⭐ <?= number_format((float) $movie['average_rating'], 1) ?></span>
        </div>
        <h3><?= htmlspecialchars($movie['title']) ?></h3>
        <p><?= htmlspecialchars($movie['tagline']) ?></p>
        <div class="movie-card-footer">
            <span><?= (int) $movie['release_year'] ?></span>
            <a class="btn btn-secondary" href="/movie.php?id=<?= (int) $movie['id'] ?>">Details</a>
        </div>
    </div>
</article>
