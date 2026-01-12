<?php /* login.php - HTML/CSS skeleton; no auth logic */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>NETFISH - Inloggen</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="logo">NETFISH</div>
    <nav class="main-nav">
      <a href="index.php" class="btn">Home</a>
      <a href="register.php" class="btn">Registreren</a>
    </nav>
  </header>

  <main class="container form-page">
    <section class="form-card">
      <h2>Inloggen</h2>
      <?php if (!empty($_SESSION['login_error'])): ?>
        <div class="error" style="color:#ffdddd;background:#5a0a0a;padding:8px;border-radius:4px;margin-bottom:8px;"><?php echo htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?></div>
      <?php endif; ?>

      <form action="auth/login.php" method="post" class="form">
        <label>Gebruikersnaam:
          <input type="text" name="username" placeholder="gebruikersnaam">
        </label>
        <label>Wachtwoord:
          <input type="password" name="password" placeholder="wachtwoord">
        </label>
        <div class="form-actions">
          <button class="btn primary">[LOGIN]</button>
          <a class="link" href="forgot.php">Wachtwoord vergeten?</a>
        </div>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <small>&copy; <?= date('Y') ?> NETFISH</small>
  </footer>
</body>
</html>