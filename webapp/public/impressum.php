<?php 
// Bindet das Kopfzeilen-Layout der Website ein
include 'layouts/header.php'; 
?>

<main class="container">
    <div class="calculator-card impressum-card">
        
        <h1 class="impressum-title">Impressum & Rechtliches</h1>
        
        <section class="impressum-section">
            <h2 class="impressum-subtitle">Angaben gemäß § 5 TMG</h2>
            <p class="impressum-text">
                Poco Domäne Zentrale<br>
                Gleggmeierstraße 67<br>
                88187 Kompletthausen
            </p>
        </section>

        <section class="impressum-section">
            <h2 class="impressum-subtitle">Kontakt</h2>
            <p class="impressum-text">
                Telefon: +49 (0) 123 445566<br>
                E-Mail: info@poco-domaene.de
            </p>
        </section>

        <section class="impressum-section">
            <h2 class="impressum-subtitle">Haftungsausschluss</h2>
            <p class="impressum-text-small">
                <strong>Haftung für Inhalte:</strong> Die Inhalte dieser Seiten wurden mit größter Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität der Inhalte kann jedoch keine Gewähr übernommen werden. Als Diensteanbieter sind wir gemäß § 7 Abs.1 TMG für eigene Inhalte auf diesen Seiten nach den allgemeinen Gesetzen verantwortlich.<br><br>
                <strong>Haftung für Links:</strong> Unser Angebot enthält Links zu externen Webseiten Dritter, auf deren Inhalte wir keinen Einfluss haben. Deshalb können wir für diese fremden Inhalte auch keine Gewähr übernehmen.
            </p>
        </section>

        <section class="impressum-section">
            <h2 class="impressum-subtitle">Datenschutz</h2>
            <p class="impressum-text-small">
                Die Nutzung dieser Webseite ist in der Regel ohne Angabe personenbezogener Daten möglich. Soweit im Rahmen des Warenkorbs oder der Kasse Daten (Name, Anschrift) erhoben werden, erfolgt dies nur zur Simulation der Bestellvorgänge innerhalb dieses Schulprojekts. Es findet keine dauerhafte Speicherung oder Weitergabe der Daten an Dritte statt.
            </p>
        </section>

        <section class="impressum-section" style="border-top: 1px solid var(--border-color); padding-top: 20px; margin-top: 30px;">
            <h2 class="impressum-subtitle">Hinweis zu KI-Inhalten</h2>
            <p class="impressum-text-small" style="font-style: italic;">
                <strong>Zitation:</strong> Teile des Programmcodes  (CSS, PHP), die logische Struktur sowie die Erstellung und Optimierung der Texte wurden unter Unterstützung Künstlicher Intelligenz (Modell: Google Gemini) erstellt. Alle Inhalte wurden manuell geprüft, angepasst und in das Gesamtprojekt integriert.
            </p>
        </section>

    </div>
</main>

<?php 
// Bindet das Fußzeilen-Layout der Website ein
include 'layouts/footer.php'; 
?>