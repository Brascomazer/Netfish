<?php /* index.php - HTML/CSS skeleton for NETFISH home */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Home</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH</div>
    <nav class="main-nav">
      <a href="videos/view.php" class="btn">Video's</a>
      <a href="admin/manage.php" class="btn">Beheer</a>
      <a href="login.php" class="btn">Inloggen</a>
    </nav>
  </header>

  <main class="container">
    <section class="hero">
      <div class="hero-player">
        <!-- Placeholder for main player (use HTML5 <video> or embed later) -->
        <div class="player-placeholder">Plaats hier videoplayer</div>
      </div>
    </section>

    <section class="gallery">
      <h2>Populaire video's</h2>
      <div class="thumbs">
        <!-- thumbnails (static placeholders) -->
        <?php for ($i=0;$i<8;$i++): ?>
        <a class="thumb" href="videos/view.php">
          <div class="thumb-cover">Afbeelding</div>
          <div class="thumb-title">Titel <?= $i+1 ?></div>
        </a>
        <?php endfor; ?>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>