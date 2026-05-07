<?php 
include 'layouts/header.php'; 
?>

<main class="container">
    <section class="hero-banner index-hero">
        <div class="hero-bg-circle"></div>
        
        <div class="hero-content">
            <span class="hero-badge">NEUE KOLLEKTION 2026</span>
            <h1 class="hero-title">Wohnen zum <br><span class="highlight-text">Bestpreis.</span></h1>
            <p class="hero-text">
                Entdecke die neuesten Trends für Wohnzimmer, Küche und mehr. Hochwertige Qualität muss nicht teuer sein.
            </p>
            <div class="hero-buttons">
                <a href="wohnzimmer.php" class="btn btn-primary">JETZT SHOPPEN</a>
                <a href="katalog.php" class="btn btn-light">KATALOG ANSEHEN</a>
            </div>
        </div>
    </section>

    <section class="departments-section">
        <h2 class="section-title">Unsere Abteilungen</h2>
        <div class="departments-grid">
            
            <a href="wohnzimmer.php" class="card-link">
                <div class="card department-card">
                    <div class="card-icon-wrapper">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 11v5a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-5"></path>
                            <path d="M2 11V8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v3"></path>
                            <path d="M2 11h20"></path>
                            <path d="M7 18v-2"></path>
                            <path d="M17 18v-2"></path>
                        </svg>
                        <h3 class="icon-title">Wohnzimmer</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-subtitle">Sofas, Tische & Regale</p>
                    </div>
                </div>
            </a>

            <a href="kueche.php" class="card-link">
                <div class="card department-card">
                    <div class="card-icon-wrapper">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6z"></path>
                            <path d="M3 10h18"></path>
                            <path d="M9 10v10"></path>
                            <path d="M15 14h2"></path>
                            <path d="M15 17h2"></path>
                        </svg>
                        <h3 class="icon-title">Küchenwelt</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-subtitle">Einbauküchen & Geräte</p>
                    </div>
                </div>
            </a>

            <a href="rechner.php" class="card-link">
                <div class="card department-card">
                    <div class="card-icon-wrapper">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                            <line x1="8" y1="6" x2="16" y2="6"></line>
                            <line x1="16" y1="14" x2="16" y2="18"></line>
                            <line x1="8" y1="10" x2="8" y2="10"></line>
                            <line x1="12" y1="10" x2="12" y2="10"></line>
                            <line x1="16" y1="10" x2="16" y2="10"></line>
                            <line x1="8" y1="14" x2="8" y2="14"></line>
                            <line x1="12" y1="14" x2="12" y2="14"></line>
                            <line x1="8" y1="18" x2="8" y2="18"></line>
                            <line x1="12" y1="18" x2="12" y2="18"></line>
                        </svg>
                        <h3 class="icon-title">Boden-Rechner</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-subtitle">Plane deine Bodenfläche präzise</p>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <section class="features-section">
        <div>
            <div class="feature-icon">🚚</div>
            <h4 class="feature-title">Schnelle Lieferung</h4>
            <p class="feature-text">Viele Artikel sofort lieferbar oder zum Mitnehmen.</p>
        </div>
        <div>
            <div class="feature-icon">💰</div>
            <h4 class="feature-title">Bestpreis Garantie</h4>
            <p class="feature-text">Wir schlagen jeden Preis in der Region.</p>
        </div>
        <div>
            <div class="feature-icon">🛠️</div>
            <h4 class="feature-title">Montage Service</h4>
            <p class="feature-text">Unsere Profis bauen deine Möbel direkt auf.</p>
        </div>
    </section>
</main>

<?php include 'layouts/footer.php'; ?>