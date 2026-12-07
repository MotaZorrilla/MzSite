    <header id="header">
        <div class="d-flex flex-column">

            <div class="profile">
                <img src="{{ asset('optimized/img/profile.webp') }}" width="120" height="120" alt="Ing. Héctor Mota Zorrilla" class="img-fluid rounded-circle">
                <div class="mz-brand-title"><a href="#hero">Mota Zorrilla</a></div>
                <div class="social-links mt-3 text-center">
                    <a href="https://www.linkedin.com/in/motazorrilla/" target="_blank" rel="noopener noreferrer" class="linkedin" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/motazorrilla_/" target="_blank" rel="noopener noreferrer" class="instagram" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                    <a href="https://github.com/MotaZorrilla" target="_blank" rel="noopener noreferrer" class="github" aria-label="GitHub"><i class="bi bi-github" aria-hidden="true"></i></a>
                    <a href="https://x.com/motazorrilla" target="_blank" rel="noopener noreferrer" class="twitter" aria-label="X (Twitter)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.6.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.875 11.633Z"/>
                        </svg>
                    </a>
                </div>
                <div class="mz-sidebar-controls">
                    <button type="button" id="mzThemeToggleBtn" class="mz-theme-toggle" onclick="mzToggleTheme()">
                        <i id="mzThemeIcon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                        <span id="mzThemeLabel">Modo Oscuro</span>
                    </button>
                    <div class="mz-sidebar-lang" role="group" aria-label="Selector de idioma" data-i18n-aria="a11y.lang_switch">
                        <button type="button" class="mz-lang-btn active" data-lang="es" aria-pressed="true" onclick="mzSetLang('es')">ES</button>
                        <button type="button" class="mz-lang-btn" data-lang="en" aria-pressed="false" onclick="mzSetLang('en')">EN</button>
                    </div>
                </div>
            </div>

            <nav id="navbar" class="nav-menu navbar" aria-label="Navegación principal" data-i18n-aria="a11y.main_nav">
                <ul>
                    <li><a href="#hero" class="nav-link scrollto active"><i class="bi bi-house" aria-hidden="true"></i> <span data-i18n="nav.home">Inicio</span></a></li>
                    <li><a href="#about" class="nav-link scrollto"><i class="bi bi-person" aria-hidden="true"></i> <span data-i18n="nav.about">Perfil y Lab</span></a></li>
                    <li><a href="#work" class="nav-link scrollto"><i class="bi bi-grid" aria-hidden="true"></i> <span data-i18n="nav.work">Casos y Proyectos</span></a></li>
                    <li><a href="#resume" class="nav-link scrollto"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> <span data-i18n="nav.resume">Trayectoria y Servicios</span></a></li>
                    <li><a href="#contact" class="nav-link scrollto"><i class="bi bi-envelope" aria-hidden="true"></i> <span data-i18n="nav.contact">Contacto</span></a></li>
                </ul>
            </nav>
        </div>
    </header>
