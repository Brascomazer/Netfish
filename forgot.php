<?php /* forgot.php - password reset skeleton */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Wachtwoord vergeten</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH</div>
    <nav class="main-nav">
      <a href="index.php" class="btn">Home</a>
      <a href="login.php" class="btn">Inloggen</a>
    </nav>
  </header>

  <main class="container form-page">
    <section class="form-card">
      <h2>Wachtwoord vergeten</h2>
      <form action="#" method="post" class="form">
        <label>Gebruikersnaam of e-mail adres:
          <input type="text" name="identity">
        </label>
        <div class="form-actions">
          <button class="btn primary">[RESET]</button>
        </div>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>