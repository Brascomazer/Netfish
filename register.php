<?php /* register.php - registration form skeleton */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Registreren</title>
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
      <h2>Registreren</h2>
      <form action="#" method="post" class="form">
        <label>Naam:
          <input type="text" name="name">
        </label>
        <label>Gebruikersnaam:
          <input type="text" name="username">
        </label>
        <label>E-mail adres:
          <input type="email" name="email">
        </label>
        <label>Wachtwoord:
          <input type="password" name="password">
        </label>
        <label>Wachtwoord ter controle:
          <input type="password" name="password_confirm">
        </label>
        <div class="form-actions">
          <button class="btn primary">[REGISTREER]</button>
        </div>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>