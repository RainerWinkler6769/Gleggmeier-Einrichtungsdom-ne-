<?php include 'layouts/header.php'; ?>

<main class="container">
    <section class="hero kueche-hero">
        <h1>Küchen-Welt</h1>
        <p>Von der Single-Küche bis zur Luxus-Insel – Traumküchen der Poco Domäne.</p>
    </section>

    <section class="search-sort-section" style="margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 8px;">
        <form method="GET" action="kueche.php" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 200px;">
                <label for="q" style="display: block; font-weight: bold; margin-bottom: 5px;">Suchen:</label>
                <input type="text" id="q" name="q" placeholder="Z.B. 'Küche' oder 'Weiß'..." 
                       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" 
                       style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="min-width: 150px;">
                <label for="sort" style="display: block; font-weight: bold; margin-bottom: 5px;">Sortieren nach:</label>
                <select id="sort" name="sort" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Standard</option>
                    <option value="name_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_desc') ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="preis_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'preis_asc') ? 'selected' : ''; ?>>Preis (aufsteigend)</option>
                    <option value="preis_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'preis_desc') ? 'selected' : ''; ?>>Preis (absteigend)</option>
                </select>
            </div>
            
            <div style="margin-top: 25px;">
                <button type="submit" class="btn" style="padding: 9px 20px; background-color: #e3000f; color: white; border: none; border-radius: 4px; cursor: pointer;">Anwenden</button>
                <a href="kueche.php" class="btn" style="padding: 9px 20px; background-color: #ccc; color: black; text-decoration: none; border-radius: 4px; margin-left: 10px;">Zurücksetzen</a>
            </div>
        </form>
    </section>

    <div class="product-list kueche-list">
        <?php
        // 1. Datenstruktur: Array aus assoziativen Arrays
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

        // Suchbegriff und Sortierung aus der URL (GET) abrufen
        $suchbegriff = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sortierung = isset($_GET['sort']) ? $_GET['sort'] : '';
        
        $gefilterte_produkte = [];

        // 2. Such-Algorithmus: Lineare Suche (O(n))
        if ($suchbegriff !== '') {
            foreach ($produkte as $p) {
                // Überprüft fallunabhängig (stripos), ob der Suchbegriff in Name oder Beschreibung vorkommt
                if (stripos($p['name'], $suchbegriff) !== false || stripos($p['desc'], $suchbegriff) !== false) {
                    $gefilterte_produkte[] = $p;
                }
            }
        } else {
            // Wenn kein Suchbegriff eingegeben wurde, alle Produkte übernehmen
            $gefilterte_produkte = $produkte;
        }

        // 3. Sortier-Algorithmus: Benutzerdefiniertes Sortieren mit usort()
        if ($sortierung !== '') {
            usort($gefilterte_produkte, function($a, $b) use ($sortierung) {
                if ($sortierung === 'name_asc') {
                    return strcmp($a['name'], $b['name']);
                } 
                elseif ($sortierung === 'name_desc') {
                    return strcmp($b['name'], $a['name']);
                } 
                elseif ($sortierung === 'preis_asc' || $sortierung === 'preis_desc') {
                    // Datenvorbereitung: Preis-String in float umwandeln ("1.899,00" -> 1899.00)
                    $preisA = (float) str_replace(['.', ','], ['', '.'], $a['preis']);
                    $preisB = (float) str_replace(['.', ','], ['', '.'], $b['preis']);
                    
                    if ($sortierung === 'preis_asc') {
                        return $preisA <=> $preisB; // Spaceship Operator (PHP 7+)
                    } else {
                        return $preisB <=> $preisA;
                    }
                }
                return 0;
            });
        }

        // Ausgabe der gefilterten und sortierten Produkte
        if (empty($gefilterte_produkte)): ?>
            <div style="text-align: center; padding: 50px; width: 100%;">
                <h3>Leider keine Produkte für "<?php echo htmlspecialchars($suchbegriff); ?>" gefunden.</h3>
                <p>Versuche es mit einem anderen Begriff.</p>
            </div>
        <?php else:
            foreach ($gefilterte_produkte as $index => $p): 
                $isEven = ($index % 2 == 0);
                $anchor = "kueche-" . $index; 
        ?>
            <div id="<?php echo $anchor; ?>" class="product-row kueche-product-row" style="flex-direction: <?php echo $isEven ? 'row' : 'row-reverse'; ?>;">
                
                <div class="kueche-img-wrapper">
                    <?php 
                    $imagePath = "img/" . $p['img'];
                    if (file_exists($imagePath)): ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="kueche-img-actual">
                    <?php else: ?>
                        <div class="kueche-img-missing">
                            <p>Bild: <?php echo htmlspecialchars($p['img']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="kueche-details">
                    <h2 class="kueche-title"><?php echo htmlspecialchars($p['name']); ?></h2>
                    <p class="kueche-desc"><?php echo htmlspecialchars($p['desc']); ?></p>
                    <div class="kueche-price"><?php echo htmlspecialchars($p['preis']); ?> €</div>
                    
                    <div class="kueche-actions">
                        <form method="post" action="warenkorb.php" class="kueche-form-main">
                            <input type="hidden" name="p_name" value="<?php echo htmlspecialchars($p['name']); ?>">
                            <input type="hidden" name="p_preis" value="<?php echo htmlspecialchars($p['preis']); ?>">
                            <button type="submit" name="add" class="btn kueche-btn-buy">
                                JETZT KAUFEN
                            </button>
                        </form>

                        <form method="post" action="warenkorb.php?pos=<?php echo $anchor; ?>" class="kueche-form-silent">
                            <input type="hidden" name="p_name" value="<?php echo htmlspecialchars($p['name']); ?>">
                            <input type="hidden" name="p_preis" value="<?php echo htmlspecialchars($p['preis']); ?>">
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
        <?php 
            endforeach; 
        endif; 
        ?>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>