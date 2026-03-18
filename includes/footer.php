<?php $year = date('Y'); ?>
</main>
<footer class="footer glass-panel">
    <div>
        <strong><?= APP_NAME ?></strong>
        <p>Streamlined movie discovery, social ratings, and immersive booking in one colorful PHP + MySQL experience.</p>
    </div>
    <div class="footer-links">
        <a href="/movies.php?category=Sci-Fi">Sci-Fi</a>
        <a href="/movies.php?category=Horror">Horror</a>
        <a href="/movies.php?sort=new">New Releases</a>
        <a href="/movies.php?sort=top">Top Rated</a>
    </div>
    <div class="footer-copy">© <?= $year ?> <?= APP_NAME ?>. Designed with neon gradients and cinematic depth.</div>
</footer>
<script src="/assets/js/app.js"></script>
</body>
</html>
