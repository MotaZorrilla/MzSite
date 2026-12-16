    <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
        <!-- Dual Cross-Fade Hero Background Layers (Smooth Light <-> Dark Transition) -->
        <div class="mz-hero-bg-layer mz-hero-bg-light" aria-hidden="true"></div>
        <div class="mz-hero-bg-layer mz-hero-bg-dark" aria-hidden="true"></div>

        <!-- Non-Sticky Hero Utility Bar (Theme Toggle on Desktop & Mobile + ES/EN Switcher) -->
        <div class="mz-hero-topbar">
            <button type="button" class="mz-mobile-theme-btn" onclick="mzToggleTheme()" aria-label="Cambiar tema" data-i18n-aria="a11y.theme_toggle">
                <i id="mzMobileThemeIcon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                <span id="mzTopThemeLabel" class="mz-top-theme-label">Modo Oscuro</span>
            </button>
            <div class="mz-lang-switch" role="group" aria-label="Selector de idioma" data-i18n-aria="a11y.lang_switch">
                <button type="button" class="mz-lang-btn active" data-lang="es" aria-pressed="true" onclick="mzSetLang('es')">ES</button>
                <button type="button" class="mz-lang-btn" data-lang="en" aria-pressed="false" onclick="mzSetLang('en')">EN</button>
            </div>
        </div>

        <div class="hero-container">
            <div class="mz-hero-eyebrow">
                <span class="dot" aria-hidden="true"></span>
                <span data-i18n="hero.eyebrow">ConTech · openBIM · Sistemas IA</span>
            </div>
            <h1>Héctor Mota Zorrilla</h1>
            <p class="mz-hero-typed">
                <span data-i18n="hero.iam">Soy</span>
                <span id="mzTypedTarget" class="typed">Ingeniero Electricista</span>
            </p>
            <p class="mz-hero-subtitle" data-i18n="hero.value_prop">
                Transformo flujos técnicos de ingeniería, openBIM e Inteligencia Artificial en plataformas en producción.
            </p>
            <div class="mz-hero-actions">
                <a href="#work" class="mz-btn-primary scrollto">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i> <span data-i18n="hero.btn_cases">Ver Casos de Estudio</span>
                </a>
                <a href="#contact" class="mz-btn-glass scrollto">
                    <i class="bi bi-chat-dots-fill" aria-hidden="true"></i> <span data-i18n="hero.btn_contact">Consultar Proyecto</span>
                </a>
            </div>
        </div>
    </section>
