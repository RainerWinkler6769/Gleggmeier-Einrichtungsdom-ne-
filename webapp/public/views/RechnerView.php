<main class="container rechner-main">
    <div class="calculator-card rechner-card">
        <h2 class="rechner-title">Bodenflächen-Planer</h2>
        <p class="rechner-subtitle">Präzise Berechnung für die Poco Domäne.</p>

        <form method="post" action="">
            <div class="input-group rechner-input-group">
                <label class="rechner-label">Raumlänge</label>
                <div class="input-wrapper rechner-input-wrapper">
                    <input type="number" step="0.01" min="0" name="laenge" required 
                           value="<?php echo htmlspecialchars($laenge ?? ''); ?>"
                           class="rechner-input">
                    <span class="unit-badge rechner-unit-badge">m</span>
                </div>
            </div>

            <div class="input-group rechner-input-group" style="margin-bottom: 25px;">
                <label class="rechner-label">Raumbreite</label>
                <div class="input-wrapper rechner-input-wrapper">
                    <input type="number" step="0.01" min="0" name="breite" required 
                           value="<?php echo htmlspecialchars($breite ?? ''); ?>"
                           class="rechner-input">
                    <span class="unit-badge rechner-unit-badge">m</span>
                </div>
            </div>

            <button type="submit" name="submit_calc" class="btn rechner-btn">Fläche berechnen</button>
        </form>

        <?php if (isset($ergebnis)): ?>
            <div class='modern-result rechner-result-box'>
                <span class='rechner-result-label'>Gesamtfläche:</span>
                <strong class='rechner-result-value'>
                    <?php echo number_format($ergebnis, 2, ',', '.'); ?> m²
                </strong>
            </div>
        <?php endif; ?>
    </div>
</main>