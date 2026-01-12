<?php /* admin/add_video.php - add video skeleton form */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Video toevoegen</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH - Beheer</div>
    <nav class="main-nav">
      <a href="manage.php" class="btn">Overzicht</a>
      <a href="add_video.php" class="btn">Toevoegen</a>
    </nav>
  </header>

  <main class="container form-page">
    <section class="form-card">
      <h2>Video toevoegen</h2>
      <form action="#" method="post" class="form" enctype="multipart/form-data">
        <label>Titel:
          <input type="text" name="title">
        </label>
        <label>Video-Url:
          <input type="text" name="video_url" placeholder="https://...">
        </label>
        <label>Cover afbeelding:
          <input type="file" name="cover">
        </label>
        <label>Jaar:
          <input type="text" name="year">
        </label>
        <label>Beschrijving:
          <textarea name="description" rows="4"></textarea>
        </label>
        <div class="form-actions">
          <button class="btn primary">[TOEVOEGEN]</button>
        </div>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>