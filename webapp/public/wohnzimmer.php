<?php include 'layouts/header.php'; ?>

<main class="container product-main">
    <section class="hero product-hero">
        <h1>Wohnzimmer-Highlights</h1>
        <p>Exklusive Angebote für dein Zuhause bei der Poco Domäne.</p>
    </section>

    <div class="product-list">
        <?php
        $produkte = [
            ['name' => 'Ecksofa Cloud', 'desc' => 'Hochwertiges rotes Sofa, inkl. Schlaffunktion und Bettkasten für maximalen Komfort.', 'preis' => '499,00', 'img' => 'rotessofa.png'],
            ['name' => 'Couchtisch Rustic', 'desc' => 'Massive Eiche Nachbildung mit stabilen Metallbeinen im modernen Industrial-Look.', 'preis' => '79,99', 'img' => 'rustictisch.png'],
            ['name' => 'TV-Lowboard Style', 'desc' => 'Edles Design in Weiß Hochglanz mit viel Stauraum für deine Multimedia-Geräte.', 'preis' => '119,00', 'img' => 'tvtisch.png'],
            ['name' => 'Ohrensessel Sunny', 'desc' => 'Gemütlicher Sessel mit gelbem Stoffbezug und ergonomischer Rückenlehne.', 'preis' => '199,00', 'img' => 'gelberstuhl.png']
        ];

        foreach ($produkte as $index => $p): 
            $isEven = ($index % 2 == 0);
            $anchor = "produkt-" . $index;
            $rowClass = $isEven ? 'product-row' : 'product-row row-reverse';
        ?>
            <div id="<?php echo $anchor; ?>" class="<?php echo $rowClass; ?>">
                
                <div class="product-image-container">
                    <?php 
                    $imagePath = "img/" . $p['img'];
                    if (file_exists($imagePath)): ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo $p['name']; ?>" class="product-img">
                    <?php else: ?>
                        <div class="product-image-placeholder">
                            <p>Bild fehlt:<br><?php echo $p['img']; ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="product-details">
                    <h2 class="product-name"><?php echo $p['name']; ?></h2>
                    <p class="product-desc"><?php echo $p['desc']; ?></p>
                    <div class="product-price"><?php echo $p['preis']; ?> €</div>
                    
                    <div class="product-actions">
                        <form method="post" action="warenkorb.php" class="form-buy">
                            <input type="hidden" name="p_name" value="<?php echo $p['name']; ?>">
                            <input type="hidden" name="p_preis" value="<?php echo $p['preis']; ?>">
                            <button type="submit" name="add" class="btn btn-buy">
                                JETZT KAUFEN
                            </button>
                        </form>

                        <form method="post" action="warenkorb.php?pos=<?php echo $anchor; ?>" class="form-cart-icon">
                            <input type="hidden" name="p_name" value="<?php echo $p['name']; ?>">
                            <input type="hidden" name="p_preis" value="<?php echo $p['preis']; ?>">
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
        <?php endforeach; ?>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>