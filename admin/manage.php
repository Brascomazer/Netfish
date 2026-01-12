<?php /* admin/manage.php - admin overview skeleton (HTML only) */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Beheer overzicht</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH - Beheer</div>
    <nav class="main-nav">
      <a href="add_video.php" class="btn">Toevoegen</a>
      <a href="manage.php" class="btn">Overzicht</a>
      <a href="../index.php" class="btn">Terug naar site</a>
    </nav>
  </header>

  <main class="container admin-page">
    <h2>Video overzicht</h2>
    <table class="admin-table">
      <thead>
        <tr><th>Jaar</th><th>Titel</th><th>Actie</th></tr>
      </thead>
      <tbody>
        <?php for ($i=0;$i<10;$i++): ?>
        <tr>
          <td>1998</td>
          <td>Titanic</td>
          <td><a class="link" href="#">wijzigen</a> | <a class="link danger" href="#">verwijderen</a></td>
        </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>