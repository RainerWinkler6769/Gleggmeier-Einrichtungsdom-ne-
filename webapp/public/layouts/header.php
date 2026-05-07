<?php
$pageName = basename($_SERVER['SCRIPT_NAME'], '.php');
$pageStyles = [
    'index' => 'start',
    'start' => 'start',
    'katalog' => 'katalog',
    'kueche' => 'kueche',
    'wohnzimmer' => 'wohnzimmer',
    'kontakt' => 'kontakt',
    'impressum' => 'impressum',
    'kasse' => 'kasse',
    'warenkorb' => 'warenkorb',
    'bestellungen' => 'bestellungen',
    'bestellbestaetigung' => 'bestellbestaetigung',
    'rechner' => 'rechner',
];
$styleFile = $pageStyles[$pageName] ?? null;
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Poco Domäne</title>
    <link rel="stylesheet" href="/css/header.css" />
    <link rel="stylesheet" href="/css/footer.css" />
    <?php if ($styleFile && file_exists(__DIR__ . '/../css/' . $styleFile . '.css')): ?>
      <link rel="stylesheet" href="/css/<?php echo $styleFile; ?>.css" />
    <?php endif; ?>
    <script defer src="/theme.js"></script>
    <script defer src="/app.js"></script>
  </head>
  <body>
    <header>
      <a href="/index.php" class="logo">Poco Domäne</a>
    </header>
    <nav>
      <ul>
        <li><a href="/index.php">Start</a></li>
        <li><a href="/katalog.php">Katalog</a></li>
        <li><a href="/wohnzimmer.php">Wohnzimmer</a></li>
        <li><a href="/kueche.php">Küche</a></li>
        <li><a href="/rechner.php">Rechner</a></li>
        <li><a href="/kontakt.php">Kontakt</a></li>
        <li><a href="/bestellungen.php">Bestellungen</a></li>
        <li><a href="/warenkorb.php" class="nav-cart-link">Warenkorb</a></li>
        <li><button id="themeToggleBtn" class="theme-toggle-btn" type="button">Dark Mode</button></li>
      </ul>
    </nav>
