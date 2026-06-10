<?php 
// Bindet das Kopfzeilen-Layout der Website ein
include 'layouts/header.php'; 
?>

<main class="container">
    <section class="hero kontakt-hero">
        <h1 class="kontakt-title">Kontakt & Service</h1>
        <p class="kontakt-subtitle">
            Hast du Fragen? Das Team der Poco Domäne hilft dir gerne weiter.
        </p>
    </section>

    <div class="kontakt-grid">
        
        <div class="kontakt-info-column">
            
            <div class="card kontakt-info-card">
                <div class="kontakt-icon-row">
                    <div class="kontakt-icon-red">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <h3 class="kontakt-info-title">Rufen Sie uns an</h3>
                </div>
                <p class="kontakt-info-text">Mo. - Sa. 09:00 - 20:00 Uhr</p>
                <a href="tel:+49123456789" class="kontakt-phone-link">+49 (0) 123 456 789</a>
            </div>

            <div class="card kontakt-info-card">
                <div class="kontakt-icon-row">
                    <div class="kontakt-icon-dark">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <h3 class="kontakt-info-title">Anfahrt</h3>
                </div>
                <p class="kontakt-info-text-multiline">
                    Poco Domäne Zentrale<br>
                    Gleggmeierstraße 67 88187 Kompletthausen
                </p>
                <a href="https://www.google.com/maps/place/N%C3%BCrburgring/@50.3394211,6.9357179,3981m/data=!3m1!1e3!4m10!1m2!2m1!1snordschleife!3m6!1s0x47bfad369010c559:0x80dbc21b73ca589a!8m2!3d50.3327834!4d6.9450234!15sCgxub3Jkc2NobGVpZmVaDiIMbm9yZHNjaGxlaWZlkgEOY2FyX3JhY2VfdHJhY2uaASRDaGREU1VoTk1HOW5TMFZKUTBGblNVTmxlblV6U1hSUlJSQULgAQD6AQQIKBBE!16s%2Fg%2F1yfp3mzg9?entry=ttu&g_ep=EgoyMDI2MDMyMy4xIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="kontakt-phone-link" style="font-size: 1rem; margin-top: 10px; display: inline-block;">Auf Google Maps öffnen</a>
            </div>
            
        </div>

        <div class="card kontakt-form-card">
            <h2 class="kontakt-form-title">Kontaktformular</h2>
            
            <?php 
            // Wenn das Formular per POST abgeschickt wurde, wird eine Erfolgsmeldung ausgegeben
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<div class='kontakt-success-msg'>Vielen Dank! Ihre Nachricht wurde erfolgreich versendet.</div>";
            }
            ?>

            <form action="kontakt.php" method="POST">
                <div class="kontakt-form-grid">
                    <div>
                        <label class="kontakt-label">VORNAME</label>
                        <input type="text" name="fname" required class="kontakt-input">
                    </div>
                    <div>
                        <label class="kontakt-label">NACHNAME</label>
                        <input type="text" name="lname" required class="kontakt-input">
                    </div>
                </div>

                <div class="kontakt-form-group">
                    <label class="kontakt-label">E-MAIL</label>
                    <input type="email" name="email" required class="kontakt-input">
                </div>

                <div class="kontakt-form-group">
                    <label class="kontakt-label">DEINE NACHRICHT</label>
                    <textarea name="message" rows="4" required class="kontakt-textarea"></textarea>
                </div>

                <button type="submit" class="kontakt-submit-btn">
                    Jetzt Nachricht senden
                </button>
            </form>
        </div>
    </div>
</main>

<?php 
// Bindet das Fußzeilen-Layout der Website ein
include 'layouts/footer.php'; 
?>