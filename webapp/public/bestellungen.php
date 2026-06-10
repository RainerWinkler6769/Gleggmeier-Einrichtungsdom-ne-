<?php 
// Startet die Session, falls sie nicht bereits aktiv ist
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    
    // Sicherheitsprüfung: Meldet den Nutzer ab (zerstört die Login-Session), wenn er von einer externen Seite kommt
    if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'bestellungen.php') === false) {
        unset($_SESSION['eingeloggt']);
    }
}

// Konfiguration für Login und Datenquelle
$geheimesPasswort = "fym";
$datei = 'anfragen.json';
$fehler = "";

// Logout-Logik: Zerstört die Session und leitet den Nutzer zurück, um die Seite zu bereinigen
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: bestellungen.php");
    exit;
}

// Lösch-Logik: Entfernt einen Eintrag anhand der übergebenen ID aus der JSON-Datei (nur für eingeloggte Admins)
if (isset($_GET['delete']) && isset($_SESSION['eingeloggt'])) {
    $id = $_GET['delete'];
    if (file_exists($datei)) {
        $daten = json_decode(file_get_contents($datei), true);
        unset($daten[$id]); // Entfernt das Element aus dem Array
        
        // Speichert das Array neu ab und setzt die Indizes mit array_values() zurück (0, 1, 2...)
        file_put_contents($datei, json_encode(array_values($daten), JSON_PRETTY_PRINT));
    }
    header("Location: bestellungen.php");
    exit;
}

// Login-Prüfung: Vergleicht das eingegebene Passwort mit dem geheimem Passwort
if (isset($_POST['passwort_eingabe'])) {
    if ($_POST['passwort_eingabe'] === $geheimesPasswort) {
        $_SESSION['eingeloggt'] = true; // Setzt den Login-Status auf aktiv
    } else {
        $fehler = "Falsches Passwort!"; // Erzeugt Fehlermeldung bei falscher Eingabe
    }
}

// Bindet das Kopfzeilen-Layout der Website ein
include 'layouts/header.php'; 
?>

<main class="container profil-login-page">
    
    <?php if (!isset($_SESSION['eingeloggt']) || $_SESSION['eingeloggt'] !== true): ?>
        <div class="rechner-card login-box-custom">
            <h2 class="rechner-title">Profil-Login</h2>
            
            <?php if ($fehler): ?>
                <p style="color: #e3000f; font-weight: bold; margin-bottom: 15px;"><?php echo $fehler; ?></p>
            <?php endif; ?>
            
            <form method="POST" action="bestellungen.php">
                <div class="input-group rechner-input-group">
                    <input type="password" name="passwort_eingabe" class="rechner-input" placeholder="Passwort" required style="text-align: center;">
                </div>
                <button type="submit" class="btn-login-poco">EINLOGGEN</button>
            </form>
        </div>
        
    <?php else: ?>
        <section class="rechner-card profil-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 class="rechner-title" style="margin: 0;">Meine Reservierungen</h2>
                <a href="?logout=1" class="btn-logout">Abmelden (X)</a>
            </div>
            
            <div class="table-wrapper">
                <table class="profil-table">
                    <thead>
                        <tr>
                            <th>Kunde</th>
                            <th>E-Mail</th>
                            <th>Adresse</th>
                            <th>Artikel</th>
                            <th style="text-align:right">Preis</th>
                            <th style="text-align:center">Aktion</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Prüft, ob die JSON-Datei existiert und Daten enthält
                        if (file_exists($datei)) {
                            $daten = json_decode(file_get_contents($datei), true);
                            
                            if (!empty($daten)) {
                                // Durchläuft jeden JSON-Eintrag und generiert eine Tabellenzeile
                                foreach ($daten as $id => $eintrag) {
                                    echo "<tr>";
                                    echo "<td><strong>" . htmlspecialchars($eintrag['name'] ?? '-') . "</strong></td>";
                                    echo "<td>" . htmlspecialchars($eintrag['email'] ?? '-') . "</td>";
                                    // Kombiniert Straße, PLZ und Stadt zu einer Tabellenzelle
                                    echo "<td>" . htmlspecialchars($eintrag['strasse'] ?? '-') . " " . htmlspecialchars($eintrag['plz'] ?? '-') . " " . htmlspecialchars($eintrag['stadt'] ?? '-') . "</td>";
                                    echo "<td>" . htmlspecialchars($eintrag['artikel'] ?? '-') . "</td>";
                                    echo "<td class='price-cell' style='text-align:right'>" . htmlspecialchars($eintrag['preis'] ?? '0') . " €</td>";
                                    // Lösch-Button mit JavaScript-Bestätigungsdialog vor der Ausführung
                                    echo "<td style='text-align:center'><a href='?delete=$id' class='btn-delete' onclick='return confirm(\"Wirklich löschen?\")'>🗑️</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                // Fallback: Datei existiert, ist aber leer
                                echo "<tr><td colspan='6' style='padding: 30px; text-align: center;'>Bisher keine Bestellungen vorhanden.</td></tr>";
                            }
                        } else {
                            // Fallback: JSON-Datei existiert noch gar nicht
                            echo "<tr><td colspan='6' style='padding: 30px; text-align: center;'>Bisher keine Bestellungen vorhanden.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php 
// Bindet das Fußzeilen-Layout der Website ein
include 'layouts/footer.php'; 
?>