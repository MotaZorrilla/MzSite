        <section id="resume" class="resume" x-data="{
            rtab: window.innerWidth <= 767 ? '' : 'h2026',
            tabs: ['h2026', 'skills', 'srv', 'exp', 'test'],
            init() {
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 767 && !this.rtab) this.rtab = 'h2026';
                }, { passive: true });
            },
            toggleRtab(t) {
                if (window.innerWidth <= 767) {
                    this.rtab = (this.rtab === t) ? '' : t;
                } else {
                    this.rtab = t;
                }
                this.$nextTick(() => { if (typeof AOS !== 'undefined') AOS.refresh(); });
            },
            onTabKey(e) {
                const idx = Math.max(0, this.tabs.indexOf(this.rtab));
                let next = idx;
                if (e.key === 'ArrowRight') next = (idx + 1) % this.tabs.length;
                else if (e.key === 'ArrowLeft') next = (idx - 1 + this.tabs.length) % this.tabs.length;
                else if (e.key === 'Home') next = 0;
                else if (e.key === 'End') next = this.tabs.length - 1;
                else return;
                e.preventDefault();
                this.rtab = this.tabs[next];
                this.$nextTick(() => {
                    const btn = document.getElementById('rtab-' + this.tabs[next]);
                    if (btn) btn.focus();
                });
            }
        }">
            <div class="container">

                <div class="section-title">
                    <h2 data-i18n="resume.title">Trayectoria, Servicios y Voces</h2>
                    <p data-i18n="resume.intro">Descubre cada bloque interactivo: hitos 2026, capacidades técnicas, servicios, experiencia y testimonios.</p>
                </div>

                <!-- 5-Tab Interactive Discovery Bar (Mobile In-Place Accordion, Desktop Tabs) -->
                <p class="mz-mobile-tap-hint d-md-none" data-i18n="ui.tap_resume">Toca una sección para desplegar su contenido:</p>
                <div class="mz-accordion-hub">
                <div class="mz-tabs-bar" role="tablist" aria-label="Secciones de trayectoria y servicios" data-i18n-aria="a11y.resume_tabs" @keydown="onTabKey($event)">
                    <button type="button" id="rtab-h2026" class="mz-tab-btn" :class="{ active: rtab === 'h2026' }" @click="toggleRtab('h2026')" role="tab" aria-controls="rpanel-h2026" :aria-selected="rtab === 'h2026' ? 'true' : 'false'" :tabindex="rtab === 'h2026' || !rtab ? 0 : -1">
                        <i class="bi bi-trophy" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="resume.tab_2026">Hitos 2026</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="rtab === 'h2026' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="rtab-skills" class="mz-tab-btn" :class="{ active: rtab === 'skills' }" @click="toggleRtab('skills')" role="tab" aria-controls="rpanel-skills" :aria-selected="rtab === 'skills' ? 'true' : 'false'" :tabindex="rtab === 'skills' ? 0 : -1">
                        <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="resume.tab_skills">Capacidades</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="rtab === 'skills' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="rtab-srv" class="mz-tab-btn" :class="{ active: rtab === 'srv' }" @click="toggleRtab('srv')" role="tab" aria-controls="rpanel-srv" :aria-selected="rtab === 'srv' ? 'true' : 'false'" :tabindex="rtab === 'srv' ? 0 : -1">
                        <i class="bi bi-layers" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="resume.tab_srv">Servicios</span>
                        <span class="mz-tab-count">6</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="rtab === 'srv' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="rtab-exp" class="mz-tab-btn" :class="{ active: rtab === 'exp' }" @click="toggleRtab('exp')" role="tab" aria-controls="rpanel-exp" :aria-selected="rtab === 'exp' ? 'true' : 'false'" :tabindex="rtab === 'exp' ? 0 : -1">
                        <i class="bi bi-briefcase" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="resume.tab_exp">Experiencia y Educación</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="rtab === 'exp' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                    <button type="button" id="rtab-test" class="mz-tab-btn" :class="{ active: rtab === 'test' }" @click="toggleRtab('test')" role="tab" aria-controls="rpanel-test" :aria-selected="rtab === 'test' ? 'true' : 'false'" :tabindex="rtab === 'test' ? 0 : -1">
                        <i class="bi bi-chat-quote" aria-hidden="true"></i>
                        <span class="mz-tab-label" data-i18n="resume.tab_test">Testimonios</span>
                        <span class="mz-tab-count">4</span>
                        <i class="bi mz-tab-chevron d-md-none" :class="rtab === 'test' ? 'bi-chevron-up' : 'bi-chevron-down'" aria-hidden="true"></i>
                    </button>
                </div>

                <!-- TAB 1: 2026 Highlights & Talks (100% Bilingual) -->
                <div id="rpanel-h2026" role="tabpanel" aria-labelledby="rtab-h2026" x-show="rtab === 'h2026'" x-cloak x-transition.opacity>
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="h2026.col1_t">Ponencias, Docencia y Medios (2026)</h3>
                                <p class="mz-resume-year">2026</p>
                                <ul>
                                    <li data-i18n="h2026.i1">Facilitador — Módulo V: Tecnología y Sostenibilidad, Diplomado de Planificación y Gerencia de Obras, UGMA · Oct–Nov 2026</li>
                                    <li data-i18n="h2026.i2">Ponente — "Inteligencia Artificial aplicada al Ámbito Inmobiliario", Cámara Inmobiliaria del Estado Bolívar (CIEBO) · 22 Oct 2026</li>
                                    <li data-i18n="h2026.i3">Entrevista de Radio — BIM y Ciudades Inteligentes, "Así es la cosa", Inmensa 95.1 FM · 8 Sep 2026</li>
                                    <li data-i18n="h2026.i4">Coorganizador — Foro Abierto Día Mundial del Reciclaje, UCAB Guayana · GuayanaIS · Fundamisredes · 15 May 2026</li>
                                    <li data-i18n="h2026.i5">Entrevista de Radio — Finanzas Digitales, "Marchan al Contacto", Inmensa 95.1 FM · 12 May 2026</li>
                                    <li data-i18n="h2026.i6">Ponente Invitado — "Introducción a la Metodología BIM", Centro de Ingenieros del Estado Bolívar (CIEB), Ciudad Bolívar · Abr 2026</li>
                                    <li data-i18n="h2026.i7">Creador y Docente — Club T.I.A., Matemáticas Recreativas y Olimpiadas Canguro, U.E. Colegio Monte Carmelo · 2026</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="h2026.col2_t">Conferencias 2023–2025</h3>
                                <p class="mz-resume-year">2023 - 2025</p>
                                <ul>
                                    <li data-i18n="h2026.p3">"Introducción a la Metodología BIM" — UGMA (Oct 2023) y VII Jornadas de Ingeniería Civil, UCAB Guayana (Jun 2023)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Core Capabilities -->
                <div id="rpanel-skills" role="tabpanel" aria-labelledby="rtab-skills" x-show="rtab === 'skills'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-stars" aria-hidden="true"></i></div>
                                    <h3 data-i18n="skills.s1_t">Sistemas de IA y Flujos Agénticos</h3>
                                </div>
                                <p data-i18n="skills.s1_d">Flujos orientados a objetivos, automatización multimedia, virtual staging y asistentes educativos.</p>
                                <div class="mz-pill-row">
                                    <span class="mz-pill" title="Ingeniería de prompts y flujos orientados a objetivos">Goal Engineering</span>
                                    <span class="mz-pill" title="Desarrollo guiado por especificaciones verificables">OpenSpec</span>
                                    <span class="mz-pill">Multimodal AI</span>
                                    <span class="mz-pill">Python &amp; FFmpeg</span>
                                    <span class="mz-pill">Neural TTS</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-code-square" aria-hidden="true"></i></div>
                                    <h3 data-i18n="skills.s2_t">Ingeniería Web Full-Stack y Producto</h3>
                                </div>
                                <p data-i18n="skills.s2_d">Laravel con Clean Architecture, UX Mobile-First, pruebas automatizadas y visores 3D web.</p>
                                <div class="mz-pill-row">
                                    <span class="mz-pill">Laravel 11 / 12</span>
                                    <span class="mz-pill">PHP 8.2+</span>
                                    <span class="mz-pill">JavaScript / Alpine.js</span>
                                    <span class="mz-pill">Tailwind &amp; Bootstrap</span>
                                    <span class="mz-pill">Three.js / GLB</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-hdd-network" aria-hidden="true"></i></div>
                                    <h3 data-i18n="skills.s3_t">Infraestructura Propia y DevOps</h3>
                                </div>
                                <p data-i18n="skills.s3_d">Servidores Ubuntu, contenedores Docker, gateways Nginx y túneles Cloudflare Zero-Trust.</p>
                                <div class="mz-pill-row">
                                    <span class="mz-pill">Ubuntu Server</span>
                                    <span class="mz-pill">Docker Compose</span>
                                    <span class="mz-pill">Nginx &amp; CasaOS</span>
                                    <span class="mz-pill">Cloudflare Tunnels</span>
                                    <span class="mz-pill">Tailscale VPN</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-building-gear" aria-hidden="true"></i></div>
                                    <h3 data-i18n="skills.s4_t">Ingeniería Eléctrica, ConTech y openBIM</h3>
                                </div>
                                <p data-i18n="skills.s4_d">Sistemas de potencia, entorno común de datos ISO 19650, detección de interferencias 3D, planificación 4D/5D y criterios ESG.</p>
                                <div class="mz-pill-row">
                                    <span class="mz-pill" title="Estándar internacional de gestión de información BIM">openBIM / ISO 19650</span>
                                    <span class="mz-pill">Clash Detection 3D</span>
                                    <span class="mz-pill" title="Tiempo (4D), Costo (5D) y Valor Ganado (EVM)">4D / 5D &amp; EVM</span>
                                    <span class="mz-pill">Blender 3D</span>
                                    <span class="mz-pill" title="Criterios Ambientales, Sociales y de Gobernanza">Solar &amp; ESG</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: Services (6 Focused Offerings) -->
                <div id="rpanel-srv" role="tabpanel" aria-labelledby="rtab-srv" x-show="rtab === 'srv'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-stars" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s1_t">Sistemas de IA y Automatización</h3>
                                </div>
                                <p data-i18n="srv.s1_d">Asistentes inteligentes, procesamiento documental, virtual staging y flujos operativos con retorno medible.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-laptop" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s2_t">Laravel Full-Stack e Ingeniería MVP</h3>
                                </div>
                                <p data-i18n="srv.s2_d">Desde prototipos rápidos validados hasta plataformas Laravel 12 endurecidas Mobile-First.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-mortarboard" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s3_t">Formación Técnica y Talleres</h3>
                                </div>
                                <p data-i18n="srv.s3_d">Talleres corporativos, módulos universitarios y aulas virtuales interactivas en IA y BIM.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-building-gear" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s4_t">Consultoría BIM y ConTech</h3>
                                </div>
                                <p data-i18n="srv.s4_d">Entornos ISO 19650, clash detection 3D, planificación 4D/5D y visores 3D para obra.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-hdd-network" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s5_t">Infraestructura Propia y Docker</h3>
                                </div>
                                <p data-i18n="srv.s5_d">Servidores privados, despliegues Docker, Nginx y túneles Cloudflare Zero-Trust.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="mz-skill-card">
                                <div class="mz-skill-head">
                                    <div class="mz-skill-icon"><i class="bi bi-vector-pen" aria-hidden="true"></i></div>
                                    <h3 data-i18n="srv.s6_t">Modernización UX/UI</h3>
                                </div>
                                <p data-i18n="srv.s6_d">Renovación de portales web hacia interfaces veloces, accesibles y listas para WhatsApp/redes.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: Leadership, Experience & Education (100% Bilingual, Consistent Chronology) -->
                <div id="rpanel-exp" role="tabpanel" aria-labelledby="rtab-exp" x-show="rtab === 'exp'" x-cloak x-transition.opacity>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="exp.r1_t">CTO y Arquitecto de Sistemas — NeoBranding</h3>
                                <p class="mz-resume-year" data-i18n="exp.r1_y">2022 - Presente</p>
                                <p><em><span data-i18n="exp.r1_d">Ingeniería Web Full-Stack, Flujos de IA y Transformación Digital</span> (<a href="https://neobranding.cl" target="_blank" rel="noopener noreferrer">neobranding.cl</a>)</em></p>
                            </div>
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="exp.r2_t">Director Ejecutivo — Fundación Guayana Inteligente y Sostenible</h3>
                                <p class="mz-resume-year" data-i18n="exp.r2_y">2022 - Presente</p>
                                <p><em data-i18n="exp.r2_d">Ciudades Inteligentes (ODS), Adopción openBIM y Alianzas Institucionales</em></p>
                            </div>
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="exp.r3_t">Trayectoria en Ingeniería y Gerencia de Proyectos</h3>
                                <p class="mz-resume-year">2012 - 2022</p>
                                <ul>
                                    <li data-i18n="exp.r3_1">Coordinador de Proyectos Especiales — II Simposio Venezolano de Ciudades Inteligentes y Sostenibles (Ciudad Guayana, 2021)</li>
                                    <li data-i18n="exp.r3_2">Gerente General — Dennys Zorrilla Investments C.A. · Inversiones y Operaciones (Puerto Ordaz, 2019–2022)</li>
                                    <li data-i18n="exp.r3_3">Gerente General — AD Dinners · Servicios Cambiarios (Cúcuta, 2018–2019)</li>
                                    <li data-i18n="exp.r3_4">Gerente de Proyectos — Construcciones Bachacos C.A. · Obras Civiles y Eléctricas (Maturín, 2013–2015)</li>
                                    <li data-i18n="exp.r3_5">Ingeniero de Proyectos — CEPI C.A. · Ingeniería Eléctrica (Maturín, 2012–2013)</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="exp.edu_t">Ingeniería Eléctrica (Sistemas de Potencia)</h3>
                                <p class="mz-resume-year">2003 - 2009</p>
                                <p><em data-i18n="exp.edu_s">Universidad Central de Venezuela (UCV), Caracas</em></p>
                            </div>
                            <div class="resume-item">
                                <h3 class="mz-resume-h3" data-i18n="exp.cert_t">Certificaciones y Especialización Continua</h3>
                                <ul>
                                    <li data-i18n="exp.c1">Ciberseguridad y Hacking Ético — BIG school (2026)</li>
                                    <li data-i18n="exp.c2">Desarrollo con Inteligencia Artificial — BIG school (Oct 2025)</li>
                                    <li data-i18n="exp.c3">BIM Roles Bootcamp — Cámara Venezolana de la Construcción / BIM Forum VE (Nov 2023)</li>
                                    <li data-i18n="exp.c4">Full-Stack PHP, Laravel, React, Docker y REST APIs (2021–2022)</li>
                                    <li data-i18n="exp.c5">Lean Production — Innovalo Learn (2020)</li>
                                    <li data-i18n="exp.c6">Inspección de Obras Civiles y Gerencia de Proyectos — Colegio de Ingenieros de Venezuela (CIV, 2011)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: Client & Partner Testimonials (Transparent Relationship Disclosure) -->
                <div id="rpanel-test" role="tabpanel" aria-labelledby="rtab-test" x-show="rtab === 'test'" x-cloak x-transition.opacity>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="mz-quote-card">
                                <blockquote data-i18n="test.q1">"Trabajar con Héctor ha marcado un antes y un después para nuestro negocio. Su dominio técnico y dedicación para entregar resultados excepcionales superaron nuestras expectativas."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-rene.webp') }}" width="52" height="52" loading="lazy" alt="René Ambiado">
                                    <div>
                                        <strong>René Ambiado</strong>
                                        <span data-i18n="test.r1">CEO, NeoBranding (Agencia asociada)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mz-quote-card">
                                <blockquote data-i18n="test.q2">"La experiencia y profesionalismo de Héctor han sido clave en el éxito de nuestros proyectos en Neo TV. Su capacidad para convertir una visión en realidad es sobresaliente."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-simon.webp') }}" width="52" height="52" loading="lazy" alt="Simón Boada">
                                    <div>
                                        <strong>Simón Boada</strong>
                                        <span data-i18n="test.r2">CFO, Neo TV (Ecosistema NeoBranding)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mz-quote-card">
                                <blockquote data-i18n="test.q3">"Como redactora creativa he colaborado con Héctor en varios proyectos. Su profesionalismo, creatividad y atención al detalle siempre resultan inspiradores."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-liz.webp') }}" width="52" height="52" loading="lazy" alt="Liz Ruiz">
                                    <div>
                                        <strong>Liz Ruiz</strong>
                                        <span data-i18n="test.r3">Redactora Creativa · Colaboradora externa</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mz-quote-card">
                                <blockquote data-i18n="test.q4">"Su asesoría estratégica y capacidad para abordar retos complejos con claridad han aportado un enorme valor a nuestra organización. Totalmente recomendado."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-omar.webp') }}" width="52" height="52" loading="lazy" alt="Omar Martínez">
                                    <div>
                                        <strong>Omar Martínez</strong>
                                        <span data-i18n="test.r4">Abogado · Fundación GuayanaIS (Alianza)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>

                <!-- Promoted Social Proof Strip (Desktop Only — Hidden when Testimonios tab is active) -->
                <div class="d-none d-md-block">
                    <div class="mz-featured-voices mt-4" x-show="rtab !== 'test'" x-cloak>
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div class="mz-quote-card compact">
                                <blockquote data-i18n="test.q1">"Trabajar con Héctor ha marcado un antes y un después para nuestro negocio. Su dominio técnico y dedicación para entregar resultados excepcionales superaron nuestras expectativas."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-rene.webp') }}" width="44" height="44" loading="lazy" alt="René Ambiado">
                                    <div>
                                        <strong>René Ambiado</strong>
                                        <span data-i18n="test.r1">CEO, NeoBranding (Agencia asociada)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mz-quote-card compact">
                                <blockquote data-i18n="test.q4">"Su asesoría estratégica y capacidad para abordar retos complejos con claridad han aportado un enorme valor a nuestra organización. Totalmente recomendado."</blockquote>
                                <div class="mz-quote-author">
                                    <img src="{{ asset('optimized/img/test-omar.webp') }}" width="44" height="44" loading="lazy" alt="Omar Martínez">
                                    <div>
                                        <strong>Omar Martínez</strong>
                                        <span data-i18n="test.r4">Abogado · Fundación GuayanaIS (Alianza)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>

            </div>
        </section>
