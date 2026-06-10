<?php 
// Startet die Session, falls sie nicht bereits aktiv ist, um auf den Warenkorb zuzugreifen
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prüft, ob das Formular per POST gesendet wurde und der Warenkorb nicht leer ist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $artikelListe = [];
    $total = 0;
    
    // Durchläuft alle Artikel im Warenkorb, um Namen zu sammeln und den Gesamtpreis zu berechnen
    foreach ($_SESSION['cart'] as $item) {
        $artikelListe[] = $item['name'];
        
        // Wandelt das deutsche Preisformat (z.B. "1.250,50") in eine berechenbare Fließkommazahl (Float) um
        $clean_price = str_replace('.', '', $item['preis']);
        $price = floatval(str_replace(',', '.', $clean_price));
        $total += $price;
    }

    // Erstellt ein Array mit den bereinigten Bestelldaten und schützt vor XSS mittels htmlspecialchars
    $neueBestellung = [
        'name'    => htmlspecialchars($_POST['name'] ?? ''),
        'email'   => htmlspecialchars($_POST['email'] ?? ''),
        'strasse' => htmlspecialchars($_POST['adresse'] ?? ''),
        'plz'     => htmlspecialchars($_POST['plz'] ?? ''),
        'stadt'   => htmlspecialchars($_POST['stadt'] ?? ''),
        'artikel' => implode(", ", $artikelListe), // Fügt die Artikelnamen als kommagetrennten Text zusammen
        'preis'   => number_format($total, 2, ',', '.') // Formatiert den Gesamtpreis zurück in das deutsche Format
    ];

    // Lädt bestehende Bestellungen aus der JSON-Datei und hängt die neue Bestellung an
    $datei = 'anfragen.json';
    $aktuelleDaten = [];
    if (file_exists($datei)) {
        $aktuelleDaten = json_decode(file_get_contents($datei), true);
    }
    $aktuelleDaten[] = $neueBestellung;
    
    // Speichert die aktualisierten Daten formatiert (PRETTY_PRINT) zurück in die JSON-Datei
    file_put_contents($datei, json_encode($aktuelleDaten, JSON_PRETTY_PRINT));
}

// Leitet Nutzer direkt auf die Startseite weiter, falls die Seite ohne POST-Formulardaten aufgerufen wird
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: start.php");
    exit();
}

// Holt Name und E-Mail für die personalisierte Erfolgsmeldung im HTML-Teil
$name = htmlspecialchars($_POST['name'] ?? 'Kunde');
$email = htmlspecialchars($_POST['email'] ?? '');

// Leert den Warenkorb nach erfolgreichem Kaufabschluss
unset($_SESSION['cart']);

// Bindet das Kopfzeilen-Layout der Website ein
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

<?php 
// Bindet das Fußzeilen-Layout der Website ein
include 'layouts/footer.php'; 
?>