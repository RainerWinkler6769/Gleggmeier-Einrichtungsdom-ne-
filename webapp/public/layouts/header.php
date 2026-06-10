<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Darkmode Toggle Logik
if (isset($_GET['toggle_theme'])) {
    $_SESSION['theme'] = ($_SESSION['theme'] ?? 'light') === 'dark' ? 'light' : 'dark';
    // Leitet zur aktuellen Datei zurück ohne den Theme-Parameter in der URL
    $clean_url = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: $clean_url");
    exit();
}

$current_theme = $_SESSION['theme'] ?? 'light';

if (isset($_POST['accept_cookies'])) {
    $_SESSION['cookies_accepted'] = true;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poco Domäne | Wohnen zum Bestpreis</title>
    <link rel="shortcut icon" href="img/Logo.png" type="image/png">
    
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/styles.css">
    
    <?php 
    // Lädt automatisch das CSS, das so heißt wie die aktuelle Datei
    $current_file = basename($_SERVER['PHP_SELF'], '.php');
    if (file_exists("css/$current_file.css")) {
        echo '<link rel="stylesheet" href="css/' . $current_file . '.css">';
    }
    ?>

    <style>
        html { background-color: <?php echo ($current_theme === 'dark') ? '#0f172a' : '#f8fafc'; ?>; }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(() => {
                document.body.classList.add('theme-transitions');
            }, 100);
        });
    </script>
</head>
<body class="theme-<?php echo $current_theme; ?>">

<?php if (!isset($_SESSION['cookies_accepted'])): ?>
    <div class="cookie-overlay">
        <span class="cookie-title">Privatsphäre-Einstellungen 🍪</span>
        <p class="cookie-text">Wir bei der Poco Domäne möchten deinen Aufenthalt so angenehm wie möglich gestalten.</p>
        <form method="post" class="cookie-options cookie-form">
            <button type="submit" name="accept_cookies" class="cookie-btn-secondary">NUR NOTWENDIGE</button>
            <button type="submit" name="accept_cookies" class="cookie-btn-primary">ALLE AKZEPTIEREN</button>
        </form>
    </div>
<?php endif; ?>

    <header>
        <a href="start.php" class="logo">Poco Domäne</a>
    </header>
    
    <nav>
        <ul>
            <li><a href="start.php">Start</a></li>
            <li><a href="wohnzimmer.php">Wohnzimmer</a></li>
            <li><a href="kueche.php">Küche</a></li>
            <li><a href="katalog.php">Katalog</a></li>
            <li><a href="rechner.php">Rechner</a></li>
            <li><a href="kontakt.php">Kontakt</a></li>
            <li><a href="bestellungen.php">Profil</a></li>
            <li>
                <a href="?toggle_theme=1" class="theme-toggle-btn">
                    <?php echo $current_theme === 'dark' ? '☀️ Hell' : '🌙 Dunkel'; ?>
                </a>
            </li>
            <li>
                <a href="warenkorb.php" class="nav-cart-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    Warenkorb 
                    <span class="cart-badge">
                        <?php echo !empty($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>
                    </span>
                </a>
            </li>
        </ul>
    </nav>