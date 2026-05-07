<?php include 'layouts/header.php'; ?>

<main class="container">
    <section class="hero kueche-hero">
        <h1>Küchen-Welt</h1>
        <p>Von der Single-Küche bis zur Luxus-Insel – Traumküchen der Poco Domäne.</p>
    </section>

    <div class="product-list kueche-list">
        <?php
        $produkte = [
            ['name' => 'Einbauküche Speed', 'desc' => 'Moderne Küche in Alpinweiß. Inklusive hochwertiger Elektrogeräte und Soft-Close-System.', 'preis' => '1.899,00', 'img' => 'speed.png'],
            ['name' => 'Küchenzeile Start', 'desc' => 'Platzsparende Lösung in Eiche Nachbildung. Ideal für kleine Wohnungen, 270 cm Breite.', 'preis' => '799,00', 'img' => 'start.png'],
            ['name' => 'Inselküche Lux', 'desc' => 'Das Highlight für Kochprofis: Großzügige Kochinsel in Beton-Optik mit LED-Beleuchtung.', 'preis' => '3.499,00', 'img' => 'lux.png'],
            ['name' => 'Küchenwagen Move', 'desc' => 'Flexibler Beistellwagen aus nachhaltigem Bambus. Mit Rollen und praktischen Fächern.', 'preis' => '49,99', 'img' => 'move.png'],
            ['name' => 'Kühl-Gefrier-Kombi Nitro', 'desc' => 'Energieeffiziente Kombination in Edelstahl-Optik. Mit No-Frost Technologie.', 'preis' => '449,00', 'img' => 'nitro.png'],
            ['name' => 'Mikrowelle Digit', 'desc' => '800 Watt Leistung, 20 Liter Garraum und 8 Automatikprogramme für schnelles Erhitzen.', 'preis' => '89,95', 'img' => 'mikro.png'],
            ['name' => 'Esstisch Family', 'desc' => 'Ausziehbarer Esstisch in Weiß Hochglanz. Platz für bis zu 8 Personen.', 'preis' => '159,00', 'img' => 'essfa.png'],
            ['name' => 'Schwingstuhl Comfort', 'desc' => 'Moderner Freischwinger mit Kunstlederbezug in Grau und verchromtem Gestell.', 'preis' => '39,00', 'img' => 'sstuhl.png'],
            ['name' => 'Heißluftfritteuse Air', 'desc' => 'Gesundes Frittieren ohne Öl. 4 Liter Fassungsvermögen und digitale Anzeige.', 'preis' => '69,00', 'img' => 'heißfri.png'],
            ['name' => 'Kaffeemaschine Aroma', 'desc' => 'Filterkaffeemaschine mit integriertem Mahlwerk für maximale Frische am Morgen.', 'preis' => '119,00', 'img' => 'jahn.png']
        ];

        foreach ($produkte as $index => $p): 
            $isEven = ($index % 2 == 0);
            $anchor = "kueche-" . $index; 
        ?>
            <div id="<?php echo $anchor; ?>" class="product-row kueche-product-row" style="flex-direction: <?php echo $isEven ? 'row' : 'row-reverse'; ?>;">
                
                <div class="kueche-img-wrapper">
                    <?php 
                    $imagePath = "img/" . $p['img'];
                    if (file_exists($imagePath)): ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo $p['name']; ?>" class="kueche-img-actual">
                    <?php else: ?>
                        <div class="kueche-img-missing">
                            <p>Bild: <?php echo $p['img']; ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="kueche-details">
                    <h2 class="kueche-title"><?php echo $p['name']; ?></h2>
                    <p class="kueche-desc"><?php echo $p['desc']; ?></p>
                    <div class="kueche-price"><?php echo $p['preis']; ?> €</div>
                    
                    <div class="kueche-actions">
                        <form method="post" action="warenkorb.php" class="kueche-form-main">
                            <input type="hidden" name="p_name" value="<?php echo $p['name']; ?>">
                            <input type="hidden" name="p_preis" value="<?php echo $p['preis']; ?>">
                            <button type="submit" name="add" class="btn kueche-btn-buy">
                                JETZT KAUFEN
                            </button>
                        </form>

                        <form method="post" action="warenkorb.php?pos=<?php echo $anchor; ?>" class="kueche-form-silent">
                            <input type="hidden" name="p_name" value="<?php echo $p['name']; ?>">
                            <input type="hidden" name="p_preis" value="<?php echo $p['preis']; ?>">
                            <button type="submit" name="add_silent" class="btn kueche-btn-silent">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>