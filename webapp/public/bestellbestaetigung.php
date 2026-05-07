<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $artikelListe = [];
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $artikelListe[] = $item['name'];
        $clean_price = str_replace('.', '', $item['preis']);
        $price = floatval(str_replace(',', '.', $clean_price));
        $total += $price;
    }

    $neueBestellung = [
        'name'    => htmlspecialchars($_POST['name'] ?? ''),
        'email'   => htmlspecialchars($_POST['email'] ?? ''),
        'strasse' => htmlspecialchars($_POST['adresse'] ?? ''),
        'plz'     => htmlspecialchars($_POST['plz'] ?? ''),
        'stadt'   => htmlspecialchars($_POST['stadt'] ?? ''),
        'artikel' => implode(", ", $artikelListe),
        'preis'   => number_format($total, 2, ',', '.')
    ];

    $datei = 'anfragen.json';
    $aktuelleDaten = [];
    if (file_exists($datei)) {
        $aktuelleDaten = json_decode(file_get_contents($datei), true);
    }
    $aktuelleDaten[] = $neueBestellung;
    file_put_contents($datei, json_encode($aktuelleDaten, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: start.php");
    exit();
}

$name = htmlspecialchars($_POST['name'] ?? 'Kunde');
$email = htmlspecialchars($_POST['email'] ?? '');

unset($_SESSION['cart']);

include 'layouts/header.php';
?>

<main class="container">
    <div class="calculator-card order-success-card">
        <div class="success-icon-wrapper">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <h1 class="success-title">Vielen Dank, <?php echo $name; ?>!</h1>
        <p class="success-text">
            Deine Bestellung bei der Poco Domäne war erfolgreich.<br>
            Eine Bestätigung wurde an <strong><?php echo $email; ?></strong> gesendet.
        </p>
        <a href="start.php" class="btn success-btn">WEITER EINKAUFEN</a>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>