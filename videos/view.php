<?php /* videos/view.php - video player skeleton; reads ?file= query and sets video src via JS (client-side only) */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Bekijk video</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH</div>
    <nav class="main-nav">
      <a href="../index.php" class="btn">Home</a>
      <a href="../admin/manage.php" class="btn">Beheer</a>
    </nav>
  </header>

  <main class="container">
    <section class="player-card">
      <h2>Video Player</h2>
      <div class="player-wrapper">
        <video id="player" controls width="800" poster="../assets/img/placeholder.png">
          Your browser does not support the video tag.
        </video>
      </div>
      <p class="muted">Tip: voeg een video-url toe als query parameter <code>?file=https://...</code></p>
    </section>
  </main>

  <script>
    // Simple client-side wiring for demo: reads ?file= and sets video src
    function qs(name){
      const url = new URL(window.location.href);
      return url.searchParams.get(name);
    }
    const file = qs('file');
    if (file){
      document.getElementById('player').src = file;
    }
  </script>
</body>
</html>