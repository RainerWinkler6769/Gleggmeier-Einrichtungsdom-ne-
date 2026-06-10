<?php 
// Bindet das Kopfzeilen-Layout der Website ein
include 'layouts/header.php'; 
?>

<main class="container">
    <section class="hero katalog-hero">
        <h1 class="katalog-title">Digitaler Prospekt</h1>
        <p class="katalog-subtitle">Klicke auf die Seite, um sie im Vollbildmodus zu öffnen.</p>
    </section>

    <div class="catalog-viewer">
        
        <div id="catalog-container" class="catalog-container">
            
            <?php
            // Holt die aktuelle Seitenzahl aus der URL (z.B. ?page=3), Standard ist Seite 1
            $currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
            
            // Begrenzt die Seitenzahl, damit sie sich immer zwischen 1 und 7 bewegt
            if ($currentPage < 1) $currentPage = 1;
            if ($currentPage > 7) $currentPage = 7;

            // Dynamischer Pfad zum Prospektbild (z.B. "img/p1.png")
            $imageName = "p" . $currentPage . ".png"; 
            $imagePath = "img/" . $imageName;
            ?>

            <a href="#open">
                <div class="catalog-preview">
                    <?php if (file_exists($imagePath)): ?>
                        <img src="<?php echo $imagePath; ?>" alt="Prospekt Seite <?php echo $currentPage; ?>" class="catalog-img">
                    <?php else: ?>
                        <div class="catalog-missing">
                            <strong>Bild nicht gefunden</strong><br>
                            <?php echo $imageName; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </a>

            <div id="open" class="lightbox">
                <a href="#close" class="close-button">&times;</a>
                <img src="<?php echo $imagePath; ?>" alt="Vollbild Ansicht">
            </div>

            <div class="catalog-pagination">
                <a href="katalog.php?page=<?php echo $currentPage - 1; ?>#catalog-container" 
                   class="btn btn-prev <?php echo ($currentPage <= 1) ? 'btn-disabled' : ''; ?>">
                    ← ZURÜCK
                </a>

                <span class="catalog-page-info">
                    <?php echo $currentPage; ?> / 7
                </span>

                <a href="katalog.php?page=<?php echo $currentPage + 1; ?>#catalog-container" 
                   class="btn btn-next <?php echo ($currentPage >= 7) ? 'btn-disabled' : ''; ?>">
                    WEITER →
                </a>
            </div>
        </div>
    </div>
</main>

<?php 
// Bindet das Fußzeilen-Layout der Website ein
include 'layouts/footer.php'; 
?>