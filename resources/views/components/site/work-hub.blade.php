        <section id="work" class="portfolio section-bg" x-data="engineeringGallery()">
            <div class="container">
                <div class="section-title">
                    <h2 data-i18n="work.title">Casos de Estudio y Proyectos</h2>
                    <p data-i18n="work.intro">Explora sistemas IA y ConTech en producción con su arquitectura, obras 3D, ponencias, portales web y demos interactivos de ingeniería frontend.</p>
                </div>

                <!-- 5-Category Progressive Discovery Tabs (Engineering FIRST, Mobile In-Place Accordion) -->
                <p class="mz-mobile-tap-hint d-md-none" data-i18n="ui.tap_expand">Toca una categoría para desplegar los proyectos:</p>
                <div class="mz-accordion-hub">
                <div class="mz-tabs-bar" role="tablist" aria-label="Categorías de proyectos y medios" data-i18n-aria="a11y.work_tabs" @keydown="onWorkTabKey($event)">
                    <button type="button" id="wtab-eng" class="mz-tab-btn" :class="{ active: tab === 'eng' }" @click="toggleTab('eng')" role="tab" aria-controls="wpanel-eng" :aria-selected="tab === 'eng' ? 'true' : 'false'" :tabindex="tab === 'eng' || !tab ? 0 : -1">
                        <i class="bi bi-building" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="work.t1">Ingeniería &amp; 3D</span>
                        <span class="mz-tab-count">6</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="tab === 'eng' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="wtab-apps" class="mz-tab-btn" :class="{ active: tab === 'apps' }" @click="toggleTab('apps')" role="tab" aria-controls="wpanel-apps" :aria-selected="tab === 'apps' ? 'true' : 'false'" :tabindex="tab === 'apps' ? 0 : -1">
                        <i class="bi bi-cpu" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="work.t2">Casos &amp; Plataformas</span>
                        <span class="mz-tab-count">6</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="tab === 'apps' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="wtab-media" class="mz-tab-btn" :class="{ active: tab === 'media' }" @click="toggleTab('media')" role="tab" aria-controls="wpanel-media" :aria-selected="tab === 'media' ? 'true' : 'false'" :tabindex="tab === 'media' ? 0 : -1">
                        <i class="bi bi-mic" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="work.t_media">En Escena &amp; Medios</span>
                        <span class="mz-tab-count">5</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="tab === 'media' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="wtab-web" class="mz-tab-btn" :class="{ active: tab === 'web' }" @click="toggleTab('web')" role="tab" aria-controls="wpanel-web" :aria-selected="tab === 'web' ? 'true' : 'false'" :tabindex="tab === 'web' ? 0 : -1">
                        <i class="bi bi-globe2" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="work.t3">Web &amp; Diseño</span>
                        <span class="mz-tab-count">4</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="tab === 'web' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="wtab-arcade" class="mz-tab-btn" :class="{ active: tab === 'arcade' }" @click="toggleTab('arcade')" role="tab" aria-controls="wpanel-arcade" :aria-selected="tab === 'arcade' ? 'true' : 'false'" :tabindex="tab === 'arcade' ? 0 : -1">
                        <i class="bi bi-joystick" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="work.t4">Demos Interactivos</span>
                        <span class="mz-tab-count">4</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="tab === 'arcade' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                </div>

                <!-- TAB 1 (DEFAULT ON DESKTOP): Structural Design & 3D Engineering -->
                <div id="wpanel-eng" role="tabpanel" aria-labelledby="wtab-eng" x-show="tab === 'eng'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <template x-for="(project, index) in projects" :key="index">
                            <div class="col-lg-4 col-md-6">
                                <article class="mz-eng-card" @click="openProject(project, $el)" role="button" tabindex="0" @keydown.enter="openProject(project, $el)" @keydown.space.prevent="openProject(project, $el)">
                                    <img :src="project.image" width="800" height="520" loading="lazy" decoding="async" :alt="project.title">
                                    <div class="mz-eng-card-body">
                                        <div>
                                            <span class="mz-eng-cat" x-text="project.category"></span>
                                            <h3 x-text="project.title"></h3>
                                            <div class="mz-case-meta">
                                                <span class="mz-case-tag" x-text="project.role"></span>
                                                <span class="mz-case-tag" x-text="project.year"></span>
                                            </div>
                                        </div>
                                        <span class="mz-eco-link">
                                            <i class="bi bi-play-circle-fill" aria-hidden="true"></i>
                                            <span x-text="lang === 'en' ? 'Watch Project Details' : 'Ver detalles del proyecto'"></span>
                                        </span>
                                    </div>
                                </article>
                            </div>
                        </template>
                    </div>
                    <div class="text-center mt-4">
                        <a href="https://www.linkedin.com/in/motazorrilla/" target="_blank" rel="noopener noreferrer" class="mz-btn-primary">
                            <i class="bi bi-linkedin" aria-hidden="true"></i> <span data-i18n="work.more_li">Ver más proyectos en LinkedIn</span>
                        </a>
                    </div>
                </div>

                <!-- TAB 2: Live Systems & NN/g + The Crit Case Studies -->
                <div id="wpanel-apps" role="tabpanel" aria-labelledby="wtab-apps" x-show="tab === 'apps'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <template x-for="cs in caseStudies" :key="cs.id">
                            <div class="col-lg-4 col-md-6">
                                <article class="mz-eng-card is-static">
                                    <img :src="cs.image" width="800" height="520" loading="lazy" decoding="async" :alt="cs.title">
                                    <div class="mz-eng-card-body">
                                        <div>
                                            <span class="mz-eng-cat" x-text="cs.category"></span>
                                            <h3 x-text="cs.title"></h3>
                                            <p x-text="cs.summary"></p>
                                            <div class="mz-case-meta">
                                                <span class="mz-case-tag" x-text="cs.role"></span>
                                                <span class="mz-case-tag" x-text="cs.year"></span>
                                            </div>
                                        </div>
                                        <div class="mz-card-actions">
                                            <button type="button" class="mz-case-btn" @click="openProject(cs, $el)">
                                                <i class="bi bi-journal-code" aria-hidden="true"></i>
                                                <span x-text="lang === 'en' ? 'Case Study' : 'Caso técnico'"></span>
                                            </button>
                                            <a :href="cs.liveUrl" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                                <span x-text="lang === 'en' ? 'Open live' : 'Abrir app'"></span>
                                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- TAB 3: On Stage, Talks, Radio & Social Media (5 Unique Events) -->
                <div id="wpanel-media" role="tabpanel" aria-labelledby="wtab-media" x-show="tab === 'media'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <article class="mz-eng-card is-static">
                                <a href="{{ asset('optimized/img/media-ciebo.webp') }}" class="portfolio-lightbox" data-gallery="mediaGallery" title="CIEBO 2026 — IA Inmobiliaria">
                                    <img src="{{ asset('optimized/img/media-ciebo.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Taller IA aplicada al Ámbito Inmobiliario — CIEBO">
                                </a>
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="media.m1_d">Octubre 2026 · CIEBO</span>
                                        <h3 data-i18n="media.m1_t">Taller IA aplicada al Ámbito Inmobiliario</h3>
                                        <p data-i18n="media.m1_p">Jornada presencial del Día del Corredor Inmobiliario con casos reales, virtual staging y certificación digital.</p>
                                    </div>
                                    <a href="https://lab.motazorrilla.com/ia-inmobiliaria/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                        <span data-i18n="work.open_live">Abrir plataforma</span> <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <article class="mz-eng-card is-static">
                                <a href="{{ asset('optimized/img/media-cieb.webp') }}" class="portfolio-lightbox" data-gallery="mediaGallery" title="CIEB Ciudad Bolívar — Conferencia Metodología BIM">
                                    <img src="{{ asset('optimized/img/media-cieb.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Ing. Héctor Mota presentando Metodología BIM en el CIEB">
                                </a>
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="media.m2_d">Abril 2026 · Ciudad Bolívar (CIEB)</span>
                                        <h3 data-i18n="media.m2_t">Conferencia Metodología BIM</h3>
                                        <p data-i18n="media.m2_p">Ponencia invitada en el Centro de Ingenieros del Estado Bolívar rumbo al IV Simposio de Ciudades Inteligentes.</p>
                                    </div>
                                    <a href="https://www.instagram.com/motazorrilla_/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                        @motazorrilla_ <i class="bi bi-instagram" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <article class="mz-eng-card is-static">
                                <a href="{{ asset('optimized/img/media-radio.webp') }}" class="portfolio-lightbox" data-gallery="mediaGallery" title="Inmensa 95.1 FM — Así es la cosa (BIM)">
                                    <img src="{{ asset('optimized/img/media-radio.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Entrevista de radio en Inmensa 95.1 FM sobre BIM">
                                </a>
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="media.m3_d">Septiembre 2026 · Inmensa 95.1 FM</span>
                                        <h3 data-i18n="media.m3_t">Radio: BIM y Ciudades Inteligentes</h3>
                                        <p data-i18n="media.m3_p">Entrevista en "Así es la cosa" junto a Gustavo Montaña sobre eficiencia en obras y Fundación Guayana IS.</p>
                                    </div>
                                    <a href="https://www.instagram.com/motazorrilla_/p/DdC420glG7t/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                        Instagram <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <article class="mz-eng-card is-static">
                                <a href="{{ asset('optimized/img/media-reciclaje.webp') }}" class="portfolio-lightbox" data-gallery="mediaGallery" title="UCAB Guayana — Foro Día Mundial del Reciclaje 2026">
                                    <img src="{{ asset('optimized/img/media-reciclaje.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Foro Abierto Día Mundial del Reciclaje UCAB Guayana">
                                </a>
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="media.m5_d">Mayo 2026 · UCAB Guayana</span>
                                        <h3 data-i18n="media.m5_t">Foro Día Mundial del Reciclaje</h3>
                                        <p data-i18n="media.m5_p">Organizado junto a UCAB Sustentabilidad, Guayana IS y Fundamisredes sobre gestión sostenible.</p>
                                    </div>
                                    <a href="https://www.instagram.com/guayanais/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                        @guayanais <i class="bi bi-instagram" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <article class="mz-eng-card is-static">
                                <a href="{{ asset('optimized/img/media-bim.webp') }}" class="portfolio-lightbox" data-gallery="mediaGallery" title="Fundación Guayana IS — Metodología BIM y Alianzas">
                                    <img src="{{ asset('optimized/img/media-bim.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Flyer Metodología BIM Guayana IS">
                                </a>
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="media.m6_d">Guayana IS · +B / Gremios</span>
                                        <h3 data-i18n="media.m6_t">Transformación Digital e Innovación BIM</h3>
                                        <p data-i18n="media.m6_p">Alianzas activas con cámaras profesionales, colegios de ingenieros y programas educativos STEM.</p>
                                    </div>
                                    <a href="https://guayanais.com/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                                        guayanais.com <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: Web & Graphic Design -->
                <div id="wpanel-web" role="tabpanel" aria-labelledby="wtab-web" x-show="tab === 'web'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <div class="col-lg-6 col-md-6">
                            <article class="mz-eng-card is-static">
                                <img src="{{ asset('optimized/img/port-neobranding.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="NeoBranding">
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="web.w1_c">Agencia Digital · CTO</span>
                                        <h3>NeoBranding</h3>
                                        <p data-i18n="web.w1_d">Plataforma corporativa y ecosistema de servicios digitales, branding e ingeniería web.</p>
                                    </div>
                                    <a href="https://neobranding.cl" target="_blank" rel="noopener noreferrer" class="mz-eco-link">neobranding.cl <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <article class="mz-eng-card is-static">
                                <img src="{{ asset('optimized/img/port-pintura.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Pintura Intumescente Chile">
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="web.w2_c">Portal Técnico · Chile</span>
                                        <h3>Pintura Intumescente</h3>
                                        <p data-i18n="web.w2_d">Sitio web comercial e industrial especializado en protección pasiva contra incendios en acero.</p>
                                    </div>
                                    <a href="https://pinturaintumescente.cl/site" target="_blank" rel="noopener noreferrer" class="mz-eco-link">pinturaintumescente.cl/site <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <article class="mz-eng-card is-static">
                                <img src="{{ asset('optimized/img/port-metros.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Portal Inmobiliario Metros Cuadrados">
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eco-badge muted" data-i18n="work.archived">En migración · Arquitectura 2026</span>
                                        <h3>Metros Cuadrados</h3>
                                        <p data-i18n="web.w3_d">Portal inmobiliario desarrollado en Laravel — actualmente en migración hacia arquitectura 2026.</p>
                                    </div>
                                    <a href="{{ asset('optimized/img/port-metros.webp') }}" class="portfolio-lightbox mz-eco-link" data-gallery="webGallery" title="Metros Cuadrados">
                                        <span data-i18n="media.zoom">Ampliar foto</span> <i class="bi bi-zoom-in" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <article class="mz-eng-card is-static">
                                <img src="{{ asset('optimized/img/ad-1.webp') }}" width="800" height="520" loading="lazy" decoding="async" alt="Galería Gráfica y Campañas Publicitarias">
                                <div class="mz-eng-card-body">
                                    <div>
                                        <span class="mz-eng-cat" data-i18n="web.w4_c">Branding &amp; Redes Sociales</span>
                                        <h3 data-i18n="web.w4_t">Galería Gráfica (7 piezas)</h3>
                                        <p data-i18n="web.w4_d">Colección compactada de artes publicitarios y campañas digitales explorables en visor Lightbox.</p>
                                    </div>
                                    <a href="{{ asset('optimized/img/ad-1.webp') }}" class="portfolio-lightbox mz-eco-link" data-gallery="adsGallery" title="1 / 7">
                                        <span data-i18n="work.view_gallery">Abrir galería (7 piezas)</span> <i class="bi bi-images" aria-hidden="true"></i>
                                    </a>
                                    <div class="d-none" aria-hidden="true">
                                        <a href="{{ asset('optimized/img/ad-2.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="2 / 7"></a>
                                        <a href="{{ asset('optimized/img/ad-3.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="3 / 7"></a>
                                        <a href="{{ asset('optimized/img/ad-4.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="4 / 7"></a>
                                        <a href="{{ asset('optimized/img/ad-5.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="5 / 7"></a>
                                        <a href="{{ asset('optimized/img/ad-6.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="6 / 7"></a>
                                        <a href="{{ asset('optimized/img/ad-7.webp') }}" class="portfolio-lightbox" data-gallery="adsGallery" title="7 / 7"></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: Interactive Frontend Engineering Demos (Reframed Arcade — Finance moved to Lab) -->
                <div id="wpanel-arcade" role="tabpanel" aria-labelledby="wtab-arcade" x-show="tab === 'arcade'" x-cloak x-transition.opacity>
                    <p class="mz-arcade-intro" data-i18n="arc.intro">
                        Experimentos interactivos en Vanilla JS, Canvas 2D, Raycasting 3D nativo y persistencia de puntajes en Laravel — construidos sin motores externos.
                    </p>
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <article class="mz-game-card">
                                <div class="mz-game-thumb">
                                    <img src="{{ asset('optimized/img/game-plumber.webp') }}" width="160" height="104" loading="lazy" decoding="async" alt="Plumber Battle JS">
                                </div>
                                <div class="mz-game-body">
                                    <div>
                                        <span class="mz-eco-badge aula">Canvas 2D · Touch</span>
                                        <h3>Plumber Battle JS</h3>
                                        <p data-i18n="arc.g1_d">Motor de plataformas 2D con física propia, controles táctiles y tabla de puntajes.</p>
                                    </div>
                                    <a href="{{ url('/plumber') }}" target="_blank" rel="noopener noreferrer" class="mz-eco-link"><span data-i18n="work.play">Probar demo</span> <i class="bi bi-joystick" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <article class="mz-game-card">
                                <div class="mz-game-thumb">
                                    <img src="{{ asset('optimized/img/game-tetris.webp') }}" width="160" height="104" loading="lazy" decoding="async" alt="Tetris Web Game">
                                </div>
                                <div class="mz-game-body">
                                    <div>
                                        <span class="mz-eco-badge lab">JS · Laravel API</span>
                                        <h3>Tetris</h3>
                                        <p data-i18n="arc.g2_d">Clásico arcade con persistencia de récords vía backend Laravel.</p>
                                    </div>
                                    <a href="{{ url('/tetris') }}" target="_blank" rel="noopener noreferrer" class="mz-eco-link"><span data-i18n="work.play">Probar demo</span> <i class="bi bi-joystick" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <article class="mz-game-card">
                                <div class="mz-game-thumb">
                                    <img src="{{ asset('optimized/img/game-dash.webp') }}" width="160" height="104" loading="lazy" decoding="async" alt="Dash Racing Game">
                                </div>
                                <div class="mz-game-body">
                                    <div>
                                        <span class="mz-eco-badge lab">Canvas · Pseudo-3D</span>
                                        <h3>Dash</h3>
                                        <p data-i18n="arc.g3_d">Proyección pseudo-3D en navegador a 60 fps sin librerías externas.</p>
                                    </div>
                                    <a href="{{ url('/dash') }}" target="_blank" rel="noopener noreferrer" class="mz-eco-link"><span data-i18n="work.play">Probar demo</span> <i class="bi bi-joystick" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <article class="mz-game-card">
                                <div class="mz-game-thumb">
                                    <img src="{{ asset('optimized/img/game-labyrinth.webp') }}" width="160" height="104" loading="lazy" decoding="async" alt="Labyrinth 3D Raycaster">
                                </div>
                                <div class="mz-game-body">
                                    <div>
                                        <span class="mz-eco-badge gis">3D · Raycasting</span>
                                        <h3>Labyrinth</h3>
                                        <p data-i18n="arc.g4_d">Motor 3D en primera persona implementado con raycasting matemático nativo.</p>
                                    </div>
                                    <a href="{{ url('/ray') }}" target="_blank" rel="noopener noreferrer" class="mz-eco-link"><span data-i18n="work.play">Probar demo</span> <i class="bi bi-joystick" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
                </div>
            </div>

            <!-- Accessible Viewport-Centered Modal (Focus Trap, aria-describedby, Clean h3->h4 Hierarchy) -->
            <template x-teleport="body">
                <div>
                    <template x-if="activeProject">
                        <div class="mz-modal-backdrop"
                             @click.self="closeProject()"
                             @keydown.escape.window="if (activeProject) closeProject()"
                             @keydown.tab="trapModalFocus($event)">
                            <div class="mz-modal-panel" x-ref="modalPanel" role="dialog" aria-modal="true" aria-labelledby="mzModalTitle" aria-describedby="mzModalDesc">
                                <div class="mz-modal-head">
                                    <div>
                                        <span class="mz-eng-cat d-block mb-1" x-text="activeProject?.category"></span>
                                        <h3 id="mzModalTitle" x-text="activeProject?.title"></h3>
                                    </div>
                                    <button id="mzModalCloseBtn" type="button" @click="closeProject()" class="mz-modal-close" :aria-label="lang === 'en' ? 'Close dialog' : 'Cerrar ventana'">&times;</button>
                                </div>
                                <div class="mz-modal-body">
                                    <div class="mz-modal-media">
                                        <template x-if="activeProject?.type === 'video'">
                                            <video controls playsinline preload="metadata" class="mz-modal-asset" :src="activeProject.videoUrl" :poster="activeProject.image">
                                                <track kind="captions" srclang="es" label="Sin pista de audio narrada" default>
                                            </video>
                                        </template>
                                        <template x-if="activeProject?.type === 'image'">
                                            <img :src="activeProject?.image" class="mz-modal-asset" :alt="activeProject?.title">
                                        </template>
                                    </div>

                                    <!-- Metadata Bar (Client / Role / Year / Stack) -->
                                    <template x-if="activeProject?.client || activeProject?.role">
                                        <div class="mz-modal-meta">
                                            <span x-show="activeProject?.client"><strong x-text="lang === 'en' ? 'Client:' : 'Cliente:'"></strong> <span x-text="activeProject?.client"></span></span>
                                            <span x-show="activeProject?.role"><strong x-text="lang === 'en' ? 'Role:' : 'Rol:'"></strong> <span x-text="activeProject?.role"></span></span>
                                            <span x-show="activeProject?.year"><strong x-text="lang === 'en' ? 'Year:' : 'Año:'"></strong> <span x-text="activeProject?.year"></span></span>
                                            <span x-show="activeProject?.stack"><strong x-text="lang === 'en' ? 'Stack:' : 'Stack:'"></strong> <span x-text="activeProject?.stack"></span></span>
                                        </div>
                                    </template>

                                    <h4 class="mz-modal-subtitle" x-text="lang === 'en' ? 'Context & Problem' : 'Contexto y Problema'"></h4>
                                    <p id="mzModalDesc" x-text="activeProject?.description" class="mz-modal-text"></p>

                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6">
                                            <h4 class="mz-modal-subh4" x-text="activeProject?.decisions ? (lang === 'en' ? 'Key Engineering Decisions' : 'Decisiones Técnicas Clave') : (lang === 'en' ? 'The Challenge' : 'El Reto')"></h4>
                                            <p x-text="activeProject?.decisions || activeProject?.challenge" class="mz-modal-subtext"></p>
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="mz-modal-subh4" x-text="activeProject?.reflection ? (lang === 'en' ? 'Delivery & Reflection' : 'Entrega y Aprendizaje') : (lang === 'en' ? 'The Solution' : 'La Solución')"></h4>
                                            <p x-text="activeProject?.reflection || activeProject?.solution" class="mz-modal-subtext"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mz-modal-foot">
                                    <template x-if="activeProject?.liveUrl">
                                        <a :href="activeProject.liveUrl" target="_blank" rel="noopener noreferrer" class="mz-btn-primary">
                                            <span x-text="lang === 'en' ? 'Open live platform' : 'Abrir plataforma en vivo'"></span>
                                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    </template>
                                    <button type="button" @click="closeProject()" class="mz-modal-btn-close" x-text="lang === 'en' ? 'Close' : 'Cerrar'"></button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </section>
