<footer class="site-footer">
    <div class="footer-links-container">
        <ul class="footer-nav">
            <li><a href="kontakt.php" class="footer-link">Kontakt</a></li>
            <li><a href="impressum.php" class="footer-link">Impressum & Datenschutz</a></li>
        </ul>
    </div>
    <p class="footer-copyright">
        &copy; 2026 Poco Domäne | Alle Rechte vorbehalten
    </p>
</footer>

<script>
// Darkmode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('theme-toggle');
    const htmlElement = document.documentElement;
    
    // Lade gespeichertes Theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        htmlElement.classList.add('theme-dark');
        themeToggle.textContent = '☀️';
    }
    
    // Toggle-Click-Handler
    themeToggle.addEventListener('click', function() {
        htmlElement.classList.toggle('theme-dark');
        const isDark = htmlElement.classList.contains('theme-dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        themeToggle.textContent = isDark ? '☀️' : '🌙';
    });
});
</script>

</body>
</html>