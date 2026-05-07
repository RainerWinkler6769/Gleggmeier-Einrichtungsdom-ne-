<?php 
session_start();
include 'layouts/header.php'; 

if (empty($_SESSION['cart'])) {
    header("Location: wohnzimmer.php");
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
   $clean_price = str_replace('.', '', $item['preis']);
   $price = floatval(str_replace(',', '.', $clean_price));
   $total += $price;
}
?>

<main class="container kasse-main">
    <div class="kasse-grid">
        
        <div class="kasse-card">
            <h2 class="kasse-title">Lieferadresse</h2>
            <form action="bestellbestaetigung.php" method="post">
                <div class="kasse-input-group">
                    <label class="kasse-label">Vollständiger Name</label>
                    <input type="text" name="name" required class="kasse-input">
                </div>
                
                <div class="kasse-input-group">
                    <label class="kasse-label">Straße & Hausnummer</label>
                    <input type="text" name="adresse" required class="kasse-input">
                </div>
                
                <div class="kasse-input-row">
                    <div class="kasse-input-group">
                        <label class="kasse-label">PLZ</label>
                        <input type="text" name="plz" required class="kasse-input">
                    </div>
                    <div class="kasse-input-group" style="flex: 2;">
                        <label class="kasse-label">Stadt</label>
                        <input type="text" name="stadt" required class="kasse-input">
                    </div>
                </div>

                <div class="kasse-input-group">
                    <label class="kasse-label">E-Mail Adresse</label>
                    <input type="email" name="email" required class="kasse-input">
                </div>

                <button type="submit" class="kasse-submit-btn">JETZT ZAHLUNGSPFLICHTIG BESTELLEN</button>
            </form>
        </div>

        <div class="kasse-card kasse-summary">
            <h3 class="kasse-title">Bestellübersicht</h3>
            
            <div class="kasse-table-wrapper">
                <table class="kasse-table">
                    <thead>
                        <tr>
                            <th>Artikel</th>
                            <th style="text-align: right;">Preis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td class="kasse-item-price"><?php echo $item['preis']; ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="kasse-total-wrapper">
                <span class="kasse-total-label">Gesamtsumme (inkl. MwSt.):</span><br>
                <strong class="kasse-total-value"><?php echo number_format($total, 2, ',', '.'); ?> €</strong>
            </div>
            
            <p class="kasse-agb">
                Mit deiner Bestellung akzeptierst du die AGB der Poco Domäne.
            </p>
        </div>

    </div>
</main>


<?php include 'layouts/footer.php'; ?>