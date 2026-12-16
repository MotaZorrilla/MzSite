        <section id="about" class="about">
            <div class="container">

                <div class="section-title">
                    <h2 data-i18n="about.title">Perfil y Ecosistema</h2>
                    <p data-i18n="about.intro">Héctor Ramón Mota Zorrilla — Ingeniero Electricista (UCV), Arquitecto Full-Stack e IA y Docente ConTech/BIM en Ciudad Guayana, Venezuela.</p>
                </div>

                <div class="row align-items-center">
                    <div class="col-lg-4" data-aos="fade-right">
                        <img src="{{ asset('optimized/img/profile.webp') }}" width="420" height="420" loading="lazy" decoding="async" class="img-fluid rounded-4 shadow-sm" alt="Ing. Héctor Ramón Mota Zorrilla">
                    </div>
                    <div class="col-lg-8 pt-4 pt-lg-0 content" data-aos="fade-left" x-data="{ openDetails: false }">
                        <h3 data-i18n="about.role_title">Ingeniero Electricista · Arquitecto de Sistemas IA y Full-Stack</h3>
                        <p class="fst-italic" data-i18n="about.bio1">
                            Conecto el rigor de la ingeniería tradicional con Inteligencia Artificial aplicada, flujos openBIM y software full-stack en producción. Desde proyectos eléctricos y civiles hasta operar infraestructura Docker propia, transformo tecnología emergente en herramientas verificables.
                        </p>
                        <button type="button"
                                class="mz-mobile-accordion-btn d-md-none"
                                @click="openDetails = !openDetails"
                                :aria-expanded="openDetails ? 'true' : 'false'"
                                aria-controls="mzAboutDetails">
                            <span data-i18n="about.details_toggle">Ficha técnica y contacto</span>
                            <i class="bi" :class="openDetails ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                        </button>
                        <div id="mzAboutDetails" class="row mz-about-details" :class="{ 'is-open': openDetails }">
                            <div class="col-lg-6">
                                <ul>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong data-i18n="about.city_lbl">Ciudad:</strong> <span>Puerto Ordaz, Bolívar, Venezuela</span></li>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong data-i18n="about.role_lbl">Rol:</strong> <span>CTO @ NeoBranding · Dir. @ GuayanaIS</span></li>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong>Lab:</strong> <a href="https://lab.motazorrilla.com" target="_blank" rel="noopener noreferrer" class="mz-inline-link">lab.motazorrilla.com</a></li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong data-i18n="about.avail_lbl">Modalidad:</strong> <span data-i18n="about.avail_val">Remoto Global (GMT-4)</span></li>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong data-i18n="about.degree_lbl">Título:</strong> <span data-i18n="about.degree_val">Ingeniero Electricista (UCV)</span></li>
                                    <li><i class="bi bi-chevron-right" aria-hidden="true"></i> <strong data-i18n="about.email_lbl">Correo:</strong> <a href="mailto:hector@motazorrilla.com" class="mz-inline-link">hector@motazorrilla.com</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Auditable Proof Strip (Scope & Reference Year Explicit) -->
                        <div class="mz-metrics-strip">
                            <div class="mz-metric-pill">
                                <strong>15+</strong>
                                <span data-i18n="about.m1">Años en Ing. y Software (2011–2026)</span>
                            </div>
                            <div class="mz-metric-pill">
                                <strong>25+</strong>
                                <span data-i18n="about.m2">Apps y MVPs en Lab (2026)</span>
                            </div>
                            <div class="mz-metric-pill">
                                <strong>4+</strong>
                                <span data-i18n="about.m3">Años CTO @ NeoBranding</span>
                            </div>
                            <div class="mz-metric-pill">
                                <strong>UGMA</strong>
                                <span data-i18n="about.m4">Facilitador · Diplomado Gerencia de Obras (Mód. Tecnología)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Integrated Live Ecosystem Bento Grid (3 Unique Gateways) -->
                <div id="ecosystem" class="mz-bento-grid">
                    <div class="mz-eco-card featured" data-aos="fade-up">
                        <div>
                            <span class="mz-eco-badge lab"><i class="bi bi-cpu" aria-hidden="true"></i> <span data-i18n="eco.lab_badge">Infraestructura en Producción</span></span>
                            <h3 data-i18n="eco.lab_title">Laboratorio Mota Zorrilla</h3>
                            <p data-i18n="eco.lab_desc">Centro de innovación propio con 25+ plataformas activas: IA inmobiliaria (CIEBO), visores 3D/BIM, especificadores técnicos, finanzas y MVPs en Laravel y Docker.</p>
                        </div>
                        <a href="https://lab.motazorrilla.com" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                            <span data-i18n="eco.lab_cta">Explorar lab.motazorrilla.com</span> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="mz-eco-card" data-aos="fade-up" data-aos-delay="80">
                        <div>
                            <span class="mz-eco-badge aula"><i class="bi bi-mortarboard" aria-hidden="true"></i> <span data-i18n="eco.aula_badge">EdTech y Docencia</span></span>
                            <h3 data-i18n="eco.aula_title">Aula Virtual MZ</h3>
                            <p data-i18n="eco.aula_desc">Plataforma docente que impulsa el Diplomado UGMA (Módulo V), Club T.I.A., Matemáticas Recreativas (700 retos en banco; 120 activos por ciclo) y Olimpiadas Canguro.</p>
                        </div>
                        <a href="https://aula.motazorrilla.com" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                            <span data-i18n="eco.aula_cta">Visitar aula.motazorrilla.com</span> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="mz-eco-card" data-aos="fade-up" data-aos-delay="160">
                        <div>
                            <span class="mz-eco-badge gis"><i class="bi bi-globe-americas" aria-hidden="true"></i> <span data-i18n="eco.gis_badge">Ciudades Inteligentes · ODS</span></span>
                            <h3 data-i18n="eco.gis_title">Fundación Guayana IS</h3>
                            <p data-i18n="eco.gis_desc">Director Ejecutivo impulsando Ciudades Inteligentes y Sostenibles en Bolívar mediante conferencias openBIM, universidades y gremios.</p>
                        </div>
                        <a href="https://lab.motazorrilla.com/guayanais-v2/" target="_blank" rel="noopener noreferrer" class="mz-eco-link">
                            <span data-i18n="eco.gis_cta">Ver Propuesta Fundación</span> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

            </div>
        </section>
