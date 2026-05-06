<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'bestellungen.php') === false) {
    unset($_SESSION['eingeloggt']);
}
}

$geheimesPasswort = "fym";
$datei = 'anfragen.json';
$fehler = "";

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: bestellungen.php");
    exit;
}

if (isset($_GET['delete']) && isset($_SESSION['eingeloggt'])) {
    $id = $_GET['delete'];
    if (file_exists($datei)) {
        $daten = json_decode(file_get_contents($datei), true);
        unset($daten[$id]);
        file_put_contents($datei, json_encode(array_values($daten), JSON_PRETTY_PRINT));
    }
    header("Location: bestellungen.php");
    exit;
}

if (isset($_POST['passwort_eingabe'])) {
    if ($_POST['passwort_eingabe'] === $geheimesPasswort) {
        $_SESSION['eingeloggt'] = true;
    } else {
        $fehler = "Falsches Passwort!";
    }
}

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
                        if (file_exists($datei)) {
                            $daten = json_decode(file_get_contents($datei), true);
                            if (!empty($daten)) {
                                foreach ($daten as $id => $eintrag) {
                                    echo "<tr>";
                                    echo "<td><strong>" . htmlspecialchars($eintrag['name'] ?? '-') . "</strong></td>";
                                    echo "<td>" . htmlspecialchars($eintrag['email'] ?? '-') . "</td>";
                                    echo "<td>" . htmlspecialchars($eintrag['strasse'] ?? '-') . " " . htmlspecialchars($eintrag['plz'] ?? '-') . " " . htmlspecialchars($eintrag['stadt'] ?? '-') . "</td>";
                                    echo "<td>" . htmlspecialchars($eintrag['artikel'] ?? '-') . "</td>";
                                    echo "<td class='price-cell' style='text-align:right'>" . htmlspecialchars($eintrag['preis'] ?? '0') . " €</td>";
                                    echo "<td style='text-align:center'><a href='?delete=$id' class='btn-delete' onclick='return confirm(\"Wirklich löschen?\")'>🗑️</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='padding: 30px; text-align: center;'>Bisher keine Bestellungen vorhanden.</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='padding: 30px; text-align: center;'>Bisher keine Bestellungen vorhanden.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include 'layouts/footer.php'; ?>