<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. LOGIK: Produkte hinzufügen
if (isset($_POST['add']) || isset($_POST['add_silent'])) {
    $_SESSION['cart'][] = [
        'name' => $_POST['p_name'], 
        'preis' => $_POST['p_preis']
    ];
    if (isset($_POST['add_silent'])) {
        $url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'start.php';
        if (isset($_GET['pos'])) {
            $url = strtok($url, '#') . "#" . $_GET['pos'];
        }
        header("Location: " . $url);
        exit();
    }
}

// 2. LOGIK: Einzelnes Produkt löschen
if (isset($_POST['remove_item'])) {
    $indexToRemove = $_POST['item_index'];
    if (isset($_SESSION['cart'][$indexToRemove])) {
        unset($_SESSION['cart'][$indexToRemove]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: warenkorb.php");
    exit();
}

// 3. LOGIK: Ganzen Warenkorb leeren
if (isset($_POST['empty_cart'])) {
    unset($_SESSION['cart']);
    header("Location: warenkorb.php");
    exit();
}

include 'layouts/header.php'; 
?>

<main class="container cart-main">
    <div class="cart-card">
        <h2 class="cart-title">Dein Warenkorb</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="cart-content">
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $index => $item): 
                    $clean_price = str_replace('.', '', $item['preis']);
                    $price = floatval(str_replace(',', '.', $clean_price));
                    $total += $price;
                ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="cart-item-price"><?php echo $item['preis']; ?> €</span>
                        </div>
                        
                        <form method="post" class="cart-remove-form">
                            <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                            <button type="submit" name="remove_item" class="cart-remove-btn" title="Entfernen">
                                &times;
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>

                <div class="cart-summary">
                    Summe: <span class="cart-total-amount"><?php echo number_format($total, 2, ',', '.'); ?> €</span>
                </div>

                <div class="cart-footer-actions">
                    <form method="post" class="cart-form-empty">
                        <button type="submit" name="empty_cart" class="btn cart-btn-secondary">
                            ALLES LEEREN
                        </button>
                    </form>
                    
                    <a href="kasse.php" class="btn cart-btn-primary">
                        ZUR KASSE
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="cart-empty-state">
                <p>Dein Warenkorb ist aktuell noch leer.</p>
                <a href="start.php" class="btn cart-btn-back">ZURÜCK ZUM SHOP</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>