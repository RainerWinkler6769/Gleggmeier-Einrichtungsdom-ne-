<?php include 'layouts/header.php'; ?>

<main class="container product-main">
    <section class="hero product-hero">
        <h1>Wohnzimmer-Highlights</h1>
        <p>Exklusive Angebote für dein Zuhause bei der Poco Domäne.</p>
    </section>

    <section class="search-sort-section">
        <form method="GET" action="wohnzimmer.php" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 200px;">
                <label for="q" style="display: block; font-weight: bold; margin-bottom: 5px;">Suchen:</label>
                <input type="text" id="q" name="q" placeholder="Z.B. 'Sofa' oder 'Eiche'..." 
                       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" 
                       style="width: 100%;">
            </div>
            
            <div style="min-width: 150px;">
                <label for="sort" style="display: block; font-weight: bold; margin-bottom: 5px;">Sortieren nach:</label>
                <select id="sort" name="sort" style="width: 100%;">
                    <option value="">Standard</option>
                    <option value="name_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_desc') ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="preis_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'preis_asc') ? 'selected' : ''; ?>>Preis (aufsteigend)</option>
                    <option value="preis_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'preis_desc') ? 'selected' : ''; ?>>Preis (absteigend)</option>
                </select>
            </div>
            
            <div style="margin-top: 25px;">
                <button type="submit" class="btn">Anwenden</button>
                <a href="wohnzimmer.php" class="btn">Zurücksetzen</a>
            </div>
        </form>
    </section>

    <div class="product-list">
        <?php
        $produkte = [
            ['name' => 'Ecksofa Cloud', 'desc' => 'Hochwertiges rotes Sofa, inkl. Schlaffunktion und Bettkasten für maximalen Komfort.', 'preis' => '499,00', 'img' => 'rotessofa.png'],
            ['name' => 'Couchtisch Rustic', 'desc' => 'Massive Eiche Nachbildung mit stabilen Metallbeinen im modernen Industrial-Look.', 'preis' => '79,99', 'img' => 'rustictisch.png'],
            ['name' => 'TV-Lowboard Style', 'desc' => 'Edles Design in Weiß Hochglanz mit viel Stauraum für deine Multimedia-Geräte.', 'preis' => '119,00', 'img' => 'tvtisch.png'],
            ['name' => 'Ohrensessel Sunny', 'desc' => 'Gemütlicher Sessel mit gelbem Stoffbezug und ergonomischer Rückenlehne.', 'preis' => '199,00', 'img' => 'gelberstuhl.png']
        ];

        // Suchbegriff und Sortierung aus der URL (GET) abrufen
        $suchbegriff = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sortierung = isset($_GET['sort']) ? $_GET['sort'] : '';
        
        $gefilterte_produkte = [];

        // Such-Algorithmus: Lineare Suche
        if ($suchbegriff !== '') {
            foreach ($produkte as $p) {
                // Prüfen ob der Begriff in Name oder Beschreibung vorkommt (Case-Insensitive)
                if (stripos($p['name'], $suchbegriff) !== false || stripos($p['desc'], $suchbegriff) !== false) {
                    $gefilterte_produkte[] = $p;
                }
            }
        } else {
            // Kein Suchbegriff -> alle Produkte anzeigen
            $gefilterte_produkte = $produkte;
        }

        // Sortier-Algorithmus: usort() für Custom Sorting
        if ($sortierung !== '') {
            usort($gefilterte_produkte, function($a, $b) use ($sortierung) {
                if ($sortierung === 'name_asc') {
                    return strcmp($a['name'], $b['name']);
                } 
                elseif ($sortierung === 'name_desc') {
                    return strcmp($b['name'], $a['name']);
                } 
                elseif ($sortierung === 'preis_asc' || $sortierung === 'preis_desc') {
                    // Preise für den Vergleich in Float umwandeln
                    $preisA = (float) str_replace(['.', ','], ['', '.'], $a['preis']);
                    $preisB = (float) str_replace(['.', ','], ['', '.'], $b['preis']);
                    
                    if ($sortierung === 'preis_asc') {
                        return $preisA <=> $preisB; // Spaceship-Operator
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
                $anchor = "produkt-" . $index;
                $rowClass = $isEven ? 'product-row' : 'product-row row-reverse';
        ?>
            <div id="<?php echo $anchor; ?>" class="<?php echo $rowClass; ?>">
                
                <div class="product-image-container">
                    <?php 
                    $imagePath = "img/" . $p['img'];
                    if (file_exists($imagePath)): ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="product-img">
                    <?php else: ?>
                        <div class="product-image-placeholder">
                            <p>Bild fehlt:<br><?php echo htmlspecialchars($p['img']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="product-details">
                    <h2 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h2>
                    <p class="product-desc"><?php echo htmlspecialchars($p['desc']); ?></p>
                    <div class="product-price"><?php echo htmlspecialchars($p['preis']); ?> €</div>
                    
                    <div class="product-actions">
                        <form method="post" action="warenkorb.php" class="form-buy">
                            <input type="hidden" name="p_name" value="<?php echo htmlspecialchars($p['name']); ?>">
                            <input type="hidden" name="p_preis" value="<?php echo htmlspecialchars($p['preis']); ?>">
                            <button type="submit" name="add" class="btn btn-buy">
                                JETZT KAUFEN
                            </button>
                        </form>

                        <form method="post" action="warenkorb.php?pos=<?php echo $anchor; ?>" class="form-cart-icon">
                            <input type="hidden" name="p_name" value="<?php echo htmlspecialchars($p['name']); ?>">
                            <input type="hidden" name="p_preis" value="<?php echo htmlspecialchars($p['preis']); ?>">
                            <button type="submit" name="add_silent" class="btn btn-icon-cart">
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