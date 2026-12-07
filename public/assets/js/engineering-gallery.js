function engineeringGallery() {
    const assetBase = (window.MZ_ASSET_BASE || 'assets/').replace(/\/?$/, '/');
    const img = (name) => assetBase + 'optimized/img/' + name;
    const vid = (name) => assetBase + 'optimized/videos/' + name;
    const safeLang = () => { try { return localStorage.getItem('mz_lang') || 'es'; } catch (e) { return 'es'; } };

    // NN/g + The Crit Evidence Ladder Case Studies (Product -> Context -> Delivery -> Decision -> Reflection)
    const caseData = {
        es: [
            {
                id: 'pintura',
                category: 'SaaS Ingeniería · Protección Pasiva',
                title: 'Especificador Pintura Intumescente',
                summary: 'Cálculo normativo de masividad, espesores certificados y emisión de informes técnicos PDF con QR verificable.',
                type: 'image',
                image: img('media-lab.webp'),
                liveUrl: 'https://pinturaintumescente.cl/site',
                client: 'Pintura Intumescente Chile',
                role: 'Arquitecto y Desarrollador Full-Stack',
                year: '2025–2026',
                stack: 'Laravel, PHP 8.2, Motor Normativo Determinista, PDF + QR',
                description: 'Los ingenieros y vendedores técnicos calculaban manualmente el factor de masividad de perfiles metálicos en hojas de cálculo propensas a error y sin trazabilidad documental. El sistema unifica cálculo normativo y emisión de especificaciones listas para obra.',
                decisions: 'Se diseñó un motor de cálculo determinista separado de cualquier capa generativa para garantizar cero errores normativos, junto con generación de informes PDF firmados con código QR para verificación en campo.',
                reflection: 'Entregado de extremo a extremo en producción para el mercado chileno. Próximo paso: historial versionado por proyecto y exportación directa a formatos BIM.'
            },
            {
                id: 'ugma',
                category: 'Postgrado UGMA · openBIM',
                title: 'Aula UGMA · Gerencia de Obras',
                summary: 'Plataforma interactiva del Módulo V con evaluaciones en vivo, ISO 19650, Clash Detection 3D y planificación 4D/5D.',
                type: 'image',
                image: img('media-ugma.webp'),
                liveUrl: 'https://aula.motazorrilla.com/ugma-gerencia-obras/',
                client: 'Diplomado de Gerencia de Obras — UGMA',
                role: 'Docente Facilitador y Arquitecto de Plataforma',
                year: '2026',
                stack: 'HTML5/JS, Three.js / Visor 3D, Evaluaciones Interactivas, Docker',
                description: 'En formación de postgrado existía una brecha entre la teoría de gestión de obras y la práctica real con estándares openBIM (ISO 19650), detección de interferencias 3D y control de tiempo/costo (4D/5D).',
                decisions: 'Se construyó un aula web ligera operable desde teléfonos sin instalar software pesado, integrando casos prácticos guiados, simuladores de flujo CDE y evaluaciones en tiempo real en clase.',
                reflection: 'Validado en vivo con cohortes de ingenieros civiles y arquitectos en Oct–Nov 2026. Aprendizaje clave: bajar la fricción de acceso móvil duplicó la participación práctica en clase.'
            },
            {
                id: 'ciebo',
                category: 'CIEBO · IA & Virtual Staging',
                title: 'IA en el Mercado Inmobiliario',
                summary: 'Portal interactivo con expedientes reales de Guayana, virtual staging, calculadora CIEBO y diplomas con QR.',
                type: 'image',
                image: img('media-ciebo-portal.webp'),
                liveUrl: 'https://lab.motazorrilla.com/ia-inmobiliaria/',
                client: 'Cámara Inmobiliaria del Estado Bolívar (CIEBO)',
                role: 'Ponente y Creador Full-Stack',
                year: 'Oct 2026',
                stack: 'Laravel / Vanilla JS, Flujos IA Multimodal, Virtual Staging, QR',
                description: 'Los corredores inmobiliarios necesitaban aplicar IA de forma práctica sobre inmuebles reales de Ciudad Guayana (valoración, presentación visual y fichas comerciales) más allá de demostraciones genéricas.',
                decisions: 'Se estructuraron expedientes reales locales con comparativas antes/después de virtual staging, calculadora de criterios CIEBO y emisión instantánea de certificados digitales verificables por QR.',
                reflection: 'Usado en vivo durante la jornada presencial del Día del Corredor Inmobiliario. Demostró que casos locales reales generan mucha más adopción que demos abstractas.'
            },
            {
                id: 'mate',
                category: 'EdTech · Colegio Monte Carmelo',
                title: 'Matemáticas Recreativas (700 en banco)',
                summary: '22 mecánicas gamificadas de 1.° a 6.° grado alineadas al currículo MPPE (700 retos en banco; 120 activos por ciclo).',
                type: 'image',
                image: img('media-mate.webp'),
                liveUrl: 'https://aula.motazorrilla.com/matematicas/',
                client: 'U.E. Colegio Monte Carmelo',
                role: 'Creador, Docente y Desarrollador Full-Stack',
                year: '2026',
                stack: 'Laravel, Alpine.js, Docker, Panel Docente en Tiempo Real',
                description: 'Los docentes de primaria requerían práctica matemática diferenciada por grado con seguimiento inmediato, evitando ejercicios estáticos en papel.',
                decisions: 'Se separó el banco maestro de 700 retos en ciclos curados de 120 retos activos por período para evitar fatiga cognitiva, con 22 mecánicas interactivas y tablero docente en vivo.',
                reflection: 'Operando en entorno escolar real. La rotación por ciclos mantuvo el ritmo de avance sin saturar a estudiantes ni docentes.'
            },
            {
                id: 'canguro',
                category: 'STEM · Competencia Internacional',
                title: 'Olimpiadas Canguro Venezuela',
                summary: 'Simulacros cronometrados oficiales, archivo unificado de 503 PDFs verificados y entrenamiento lógico.',
                type: 'image',
                image: img('media-canguro.webp'),
                liveUrl: 'https://aula.motazorrilla.com/canguro/',
                client: 'Programa STEM / Club T.I.A.',
                role: 'Arquitecto y Curador Técnico',
                year: '2026',
                stack: 'PHP/Laravel, Índice Documental 503 PDFs, Temporizador Web',
                description: 'El material histórico de Olimpiadas Canguro estaba disperso en decenas de carpetas y años sin entorno de práctica cronometrada para estudiantes.',
                decisions: 'Se normalizaron y verificaron 503 documentos PDF en un archivo buscable por nivel y año, acoplado a simulacros cronometrados con retroalimentación inmediata.',
                reflection: 'Consolidar el archivo redujo a segundos la preparación de sesiones docentes y permitió práctica autónoma desde casa.'
            },
            {
                id: 'neotv',
                category: 'Streaming IPTV · Android & TV Box',
                title: 'NeoTV · Televisión Digital HD',
                summary: 'Plataforma de streaming con +1,000 canales en vivo, ligas deportivas, cine y series VOD con app Android/TV Box propia.',
                type: 'image',
                image: img('media-neotv.webp'),
                liveUrl: 'https://lab.motazorrilla.com/neotv/',
                client: 'Producto Propio · NeoTV',
                role: 'Creador, Infraestructura y Branding',
                year: '2024–2026',
                stack: 'Android APK (NeoTV 4.0), Listas M3U, Identidad Visual, Web Landing',
                description: 'Proyecto personal desarrollado para unificar televisión en vivo, deportes y catálogo bajo demanda en Android, Fire TV y TV Box con identidad visual propia y provisión remota de servicios.',
                decisions: 'Se separó el endpoint de provisión usado por los televisores de la vitrina comercial pública en el Laboratorio, optimizando flyers en WebP y descarga directa del APK.',
                reflection: 'En uso personal activo y continuo; rescatado e integrado al portafolio para mostrar la arquitectura completa del servicio y su aplicación móvil.'
            }
        ],
        en: [
            {
                id: 'pintura',
                category: 'Engineering SaaS · Passive Fire Protection',
                title: 'Intumescent Paint Specifier',
                summary: 'Normative section-factor calculation, certified film thickness, and QR-verified PDF technical reports.',
                type: 'image',
                image: img('media-lab.webp'),
                liveUrl: 'https://pinturaintumescente.cl/site',
                client: 'Pintura Intumescente Chile',
                role: 'Full-Stack Architect & Developer',
                year: '2025–2026',
                stack: 'Laravel, PHP 8.2, Deterministic Normative Engine, PDF + QR',
                description: 'Engineers and technical sales teams previously computed steel section factors manually in error-prone spreadsheets without document traceability. This platform unifies normative calculations and field-ready specs.',
                decisions: 'Built a strictly deterministic calculation engine decoupled from generative AI to guarantee normative accuracy, paired with QR-signed PDF reports for on-site verification.',
                reflection: 'Shipped end-to-end in production for the Chilean market. Next iteration: per-project version history and direct BIM schedule export.'
            },
            {
                id: 'ugma',
                category: 'UGMA Postgraduate · openBIM',
                title: 'UGMA Classroom · Construction Mgmt',
                summary: 'Interactive Module V classroom featuring live quizzes, ISO 19650 CDE, 3D Clash Detection, and 4D/5D planning.',
                type: 'image',
                image: img('media-ugma.webp'),
                liveUrl: 'https://aula.motazorrilla.com/ugma-gerencia-obras/',
                client: 'Construction Management Diploma — UGMA',
                role: 'Lead Facilitator & Platform Architect',
                year: '2026',
                stack: 'HTML5/JS, Three.js 3D Viewer, Live Assessments, Docker',
                description: 'Postgraduate engineering students faced a gap between construction management theory and hands-on practice with ISO 19650 openBIM workflows, 3D clash detection, and 4D/5D cost-schedule control.',
                decisions: 'Engineered a lightweight mobile-ready web classroom requiring zero desktop software installs, combining guided CDE exercises and live in-class quizzes.',
                reflection: 'Validated live with cohorts of civil engineers and architects in Oct–Nov 2026. Lowering mobile friction substantially increased hands-on class participation.'
            },
            {
                id: 'ciebo',
                category: 'CIEBO · AI & Virtual Staging',
                title: 'AI in Real Estate Market',
                summary: 'Interactive portal with real Guayana listings, virtual staging, CIEBO valuation calculator, and QR diplomas.',
                type: 'image',
                image: img('media-ciebo-portal.webp'),
                liveUrl: 'https://lab.motazorrilla.com/ia-inmobiliaria/',
                client: 'Bolívar Real Estate Chamber (CIEBO)',
                role: 'Speaker & Full-Stack Creator',
                year: 'Oct 2026',
                stack: 'Laravel / Vanilla JS, Multimodal AI Pipelines, Virtual Staging, QR',
                description: 'Real estate brokers needed practical AI workflows grounded in real local Guayana properties—covering valuation, visual staging, and commercial listing briefs.',
                decisions: 'Structured real local case dossiers with before/after virtual staging comparisons, a CIEBO criteria calculator, and instant QR-verifiable digital certificates.',
                reflection: 'Used live during the in-person Real Estate Broker Day workshop. Grounding AI in real local listings drove far higher adoption than abstract demos.'
            },
            {
                id: 'mate',
                category: 'EdTech · Colegio Monte Carmelo',
                title: 'Recreational Math (700-item bank)',
                summary: '22 gamified mechanics for grades 1–6 aligned with the national curriculum (700-item bank; 120 active per cycle).',
                type: 'image',
                image: img('media-mate.webp'),
                liveUrl: 'https://aula.motazorrilla.com/matematicas/',
                client: 'U.E. Colegio Monte Carmelo',
                role: 'Creator, Educator & Full-Stack Developer',
                year: '2026',
                stack: 'Laravel, Alpine.js, Docker, Real-Time Teacher Dashboard',
                description: 'Primary teachers needed grade-differentiated math practice with real-time progress tracking beyond static worksheets.',
                decisions: 'Split the 700-challenge master bank into curated 120-challenge active cycles to prevent cognitive overload, powered by 22 interactive mechanics and a live teacher panel.',
                reflection: 'Operating in a live school setting. Curated cycles sustained student engagement while keeping teacher oversight manageable.'
            },
            {
                id: 'canguro',
                category: 'STEM · International Competition',
                title: 'Kangaroo Math Olympiad Venezuela',
                summary: 'Timed mock exams, unified archive of 503 verified PDFs, and interactive logical reasoning practice.',
                type: 'image',
                image: img('media-canguro.webp'),
                liveUrl: 'https://aula.motazorrilla.com/canguro/',
                client: 'STEM Program / Club T.I.A.',
                role: 'Architect & Technical Curator',
                year: '2026',
                stack: 'PHP/Laravel, 503-PDF Searchable Archive, Timed Exam Engine',
                description: 'Historical Kangaroo Olympiad exams were scattered across unindexed folders with no timed practice environment for students.',
                decisions: 'Normalized and verified 503 PDF documents into a level-and-year searchable archive coupled with timed mock exams and instant feedback.',
                reflection: 'Unifying the archive cut teacher prep time to seconds and unlocked self-paced practice from home.'
            },
            {
                id: 'neotv',
                category: 'IPTV Streaming · Android & TV Box',
                title: 'NeoTV · HD Digital Television',
                summary: 'Streaming platform with 1,000+ live channels, live sports, movies, and VOD series powered by a custom Android/TV Box APK.',
                type: 'image',
                image: img('media-neotv.webp'),
                liveUrl: 'https://lab.motazorrilla.com/neotv/',
                client: 'In-House Product · NeoTV',
                role: 'Creator, Infrastructure & Branding',
                year: '2024–2026',
                stack: 'Android APK (NeoTV 4.0), M3U Streams, Brand Identity, Web Landing',
                description: 'Personal streaming product built to unify live TV, sports, and on-demand cinema across Android, Fire TV, and TV Box devices with custom branding and remote service provisioning.',
                decisions: 'Decoupled the remote provisioning endpoint used by TV clients from the public showcase landing in the Innovation Lab, optimizing WebP assets and direct APK delivery.',
                reflection: 'Actively running in daily personal use; now documented and showcased in the portfolio with its full service overview and downloadable APK.'
            }
        ]
    };

    const data = {
        es: [
            {
                title: 'Apartamento Alta Vista',
                category: 'Remodelación Residencial',
                type: 'video',
                image: img('desing-apartamento.webp'),
                videoUrl: vid('apartamento.mp4'),
                client: 'Cliente Privado · Alta Vista',
                role: 'Coordinación 3D e Ingeniería',
                year: '2023',
                stack: 'Modelado 3D, Renderizado, Planificación MEP',
                description: 'Propuesta de remodelación integral para un apartamento en obra gris ubicado en Alta Vista, Ciudad Guayana. El diseño busca modernizar los espacios aprovechando al máximo la luz natural.',
                challenge: 'Transformar una estructura básica de obra gris en un hogar moderno con acabados coordinados.',
                solution: 'Redistribución de espacios internos y selección de materiales coordinados mediante visualización 3D previa a obra.'
            },
            {
                title: 'Remodelación Townhouse Puerto Ordaz',
                category: 'Remodelación de Fachada',
                type: 'video',
                image: img('desing-remodelacion.webp'),
                videoUrl: vid('remodelacion.mp4'),
                client: 'Cliente Privado · Puerto Ordaz',
                role: 'Modelado 3D y Visualización',
                year: '2023',
                stack: 'Modelado 3D, Animación Arquitectónica',
                description: 'Proyecto de remodelación integral de fachada para un Townhouse en Puerto Ordaz con propuesta exterior e interior en animación 3D.',
                challenge: 'Modernizar la apariencia del inmueble manteniendo la armonía con el entorno y optimizando la funcionalidad.',
                solution: 'Desarrollo de una propuesta estética renovada mediante modelado 3D y recorrido animado para aprobación rápida.'
            },
            {
                title: 'Diseño de Fachadas',
                category: 'Diseño Arquitectónico',
                type: 'video',
                image: img('desing-fachada.webp'),
                videoUrl: vid('fachada.mp4'),
                client: 'Proyectos Comerciales y Residenciales',
                role: 'Visualización 3D',
                year: '2022–2023',
                stack: 'Modelado 3D, Evaluación de Materiales',
                description: 'Muestra de versatilidad en diseño de fachadas para centros comerciales y desarrollos residenciales personalizados.',
                challenge: 'Adaptar la estética visual a diferentes tipologías de edificios y requerimientos del cliente.',
                solution: 'Renderizado comparativo para evaluar múltiples opciones de materiales y volumetría.'
            },
            {
                title: 'Urbanismo & Posada',
                category: 'Arquitectura & Urbanismo',
                type: 'video',
                image: img('desing-posada.webp'),
                videoUrl: vid('posada.mp4'),
                client: 'Desarrollo Privado',
                role: 'Ingeniería MEP y Coordinación 3D',
                year: '2023',
                stack: 'Arquitectura 3D, Cálculo Eléctrico y MEP',
                description: 'Proyecto de replanteamiento urbanístico que integra dos Townhouses existentes con una nueva posada de 3 niveles, vialidad e instalaciones MEP.',
                challenge: 'Integrar armónicamente nuevas estructuras en un urbanismo consolidado mejorando los servicios existentes.',
                solution: 'Diseño integral desde volumetría hasta cálculo detallado de instalaciones mecánicas, eléctricas y sanitarias.'
            },
            {
                title: 'Local Comercial desde Cero',
                category: 'Construcción Civil',
                type: 'video',
                image: img('desing-local.webp'),
                videoUrl: vid('local.mp4'),
                client: 'Comercio Local · Puerto Ordaz',
                role: 'Gerencia de Obra Llave en Mano',
                year: '2022',
                stack: 'Diseño 3D, Supervisión Civil y Eléctrica',
                description: 'Proyecto ejecutado totalmente, desde el diseño inicial hasta la construcción final llave en mano.',
                challenge: 'Ejecución estricta de cronograma y gestión de materiales para entrega llave en mano.',
                solution: 'Supervisión constante en campo asegurando fidelidad total al diseño renderizado original.'
            },
            {
                title: 'Propuesta IA - Centro Comercial',
                category: 'Diseño con Inteligencia Artificial',
                type: 'video',
                image: img('desing-comercial.webp'),
                videoUrl: vid('comercial.mp4'),
                client: 'Estudio Conceptual ConTech',
                role: 'Flujo de Conceptualización IA',
                year: '2025',
                stack: 'Planos 2D, IA Generativa Visual, Animación',
                description: 'Innovación en el flujo de diseño utilizando IA para evolucionar planos de planta en modelos 3D dinámicos para toma de decisiones rápida.',
                challenge: 'Acelerar la conceptualización arquitectónica manteniendo viabilidad estructural.',
                solution: 'Integración de IA en el flujo de renderizado para generar visualizaciones realistas desde esquemas 2D.'
            }
        ],
        en: [
            {
                title: 'Alta Vista Apartment',
                category: 'Residential Remodeling',
                type: 'video',
                image: img('desing-apartamento.webp'),
                videoUrl: vid('apartamento.mp4'),
                client: 'Private Client · Alta Vista',
                role: '3D & Engineering Coordination',
                year: '2023',
                stack: '3D Modeling, Rendering, MEP Planning',
                description: 'Comprehensive remodeling proposal for a raw-shell apartment in Alta Vista, Ciudad Guayana, maximizing natural light and modern spatial flow.',
                challenge: 'Transforming a basic raw-shell unit into a refined modern home with coordinated finishes.',
                solution: 'Full interior space redistribution and material palette validated in 3D prior to construction.'
            },
            {
                title: 'Puerto Ordaz Townhouse Remodeling',
                category: 'Facade Renovation',
                type: 'video',
                image: img('desing-remodelacion.webp'),
                videoUrl: vid('remodelacion.mp4'),
                client: 'Private Client · Puerto Ordaz',
                role: '3D Modeling & Visualization',
                year: '2023',
                stack: '3D Modeling, Architectural Animation',
                description: 'Full facade and interior modernization for a Townhouse in Puerto Ordaz, showcased through 3D modeling and walkthrough animation.',
                challenge: 'Upgrading exterior identity while preserving neighborhood harmony and functional layout.',
                solution: '3D architectural modeling and animated visualization for clear client sign-off.'
            },
            {
                title: 'Architectural Facade Design',
                category: 'Architectural Design',
                type: 'video',
                image: img('desing-fachada.webp'),
                videoUrl: vid('fachada.mp4'),
                client: 'Commercial & Residential Projects',
                role: '3D Visualization',
                year: '2022–2023',
                stack: '3D Modeling, Material Palette Studies',
                description: 'Versatile facade proposals spanning commercial centers and custom residential developments.',
                challenge: 'Tailoring visual language across distinct building typologies and client goals.',
                solution: 'Comparative 3D rendering workflows evaluating material palettes and volumetric compositions.'
            },
            {
                title: 'Urban Planning & Boutique Inn',
                category: 'Architecture & Urbanism',
                type: 'video',
                image: img('desing-posada.webp'),
                videoUrl: vid('posada.mp4'),
                client: 'Private Development',
                role: 'MEP Engineering & 3D Coordination',
                year: '2023',
                stack: '3D Architecture, Electrical & MEP Engineering',
                description: 'Masterplan integrating two existing townhouses with a new 3-story boutique inn, internal roadways, and complete MEP engineering.',
                challenge: 'Seamlessly integrating new high-density structures into a consolidated residential complex.',
                solution: 'End-to-end architectural and MEP engineering coordination.'
            },
            {
                title: 'Commercial Space from Scratch',
                category: 'Civil Construction',
                type: 'video',
                image: img('desing-local.webp'),
                videoUrl: vid('local.mp4'),
                client: 'Local Retail · Puerto Ordaz',
                role: 'Turnkey Project Management',
                year: '2022',
                stack: '3D Design, Civil & Electrical Supervision',
                description: 'Turnkey project executed from initial architectural concept through full civil construction and final handover.',
                challenge: 'Strict schedule control and material logistics for a turnkey commercial delivery.',
                solution: 'Continuous on-site supervision keeping construction faithful to the 3D render.'
            },
            {
                title: 'AI Proposal — Shopping Center',
                category: 'AI-Assisted Architectural Design',
                type: 'video',
                image: img('desing-comercial.webp'),
                videoUrl: vid('comercial.mp4'),
                client: 'ConTech Conceptual Study',
                role: 'AI Visualization Pipeline',
                year: '2025',
                stack: '2D Floorplans, Generative Visual AI, Animation',
                description: 'AI-augmented design workflow evolving 2D floorplans into dynamic 3D concepts for faster executive decision-making.',
                challenge: 'Accelerating early-stage architectural iteration without sacrificing structural feasibility.',
                solution: 'Integrating AI visualization pipelines directly from technical 2D layouts.'
            }
        ]
    };

    const initialLang = safeLang();
    const tabOrder = ['eng', 'apps', 'media', 'web', 'arcade'];

    return {
        tab: window.innerWidth <= 767 ? '' : 'eng',
        lang: initialLang,
        caseStudies: caseData[initialLang] || caseData.es,
        projects: data[initialLang] || data.es,
        activeProject: null,
        lastTriggerEl: null,
        toggleTab(nextTab) {
            if (window.innerWidth <= 767) {
                this.tab = (this.tab === nextTab) ? '' : nextTab;
            } else {
                this.tab = nextTab;
            }
            this.$nextTick(() => {
                if (typeof AOS !== 'undefined') AOS.refresh();
            });
        },
        onWorkTabKey(e) {
            const idx = Math.max(0, tabOrder.indexOf(this.tab));
            let next = idx;
            if (e.key === 'ArrowRight') next = (idx + 1) % tabOrder.length;
            else if (e.key === 'ArrowLeft') next = (idx - 1 + tabOrder.length) % tabOrder.length;
            else if (e.key === 'Home') next = 0;
            else if (e.key === 'End') next = tabOrder.length - 1;
            else return;
            e.preventDefault();
            this.tab = tabOrder[next];
            this.$nextTick(() => {
                const btn = document.getElementById('wtab-' + tabOrder[next]);
                if (btn) btn.focus();
            });
        },
        init() {
            window.addEventListener('resize', () => {
                if (window.innerWidth > 767 && !this.tab) this.tab = 'eng';
            }, { passive: true });
            window.addEventListener('mz-lang-change', (e) => {
                this.lang = e.detail.lang;
                this.caseStudies = caseData[this.lang] || caseData.es;
                this.projects = data[this.lang] || data.es;
                if (this.activeProject) {
                    if (this.activeProject.id) {
                        const found = this.caseStudies.find(c => c.id === this.activeProject.id);
                        if (found) this.activeProject = found;
                    } else {
                        const idx = data.es.findIndex(p => p.image === this.activeProject.image);
                        if (idx >= 0) this.activeProject = this.projects[idx];
                    }
                }
            });
        },
        openProject(project, triggerEl) {
            this.lastTriggerEl = triggerEl || document.activeElement;
            this.activeProject = project;
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
            window.__mzModalOpen = true;
            window.dispatchEvent(new CustomEvent('mz-modal-toggle'));
            this.$nextTick(() => {
                const closeBtn = document.getElementById('mzModalCloseBtn');
                if (closeBtn) closeBtn.focus();
            });
        },
        closeProject() {
            this.activeProject = null;
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            window.__mzModalOpen = false;
            window.dispatchEvent(new CustomEvent('mz-modal-toggle'));
            if (this.lastTriggerEl && typeof this.lastTriggerEl.focus === 'function') {
                this.lastTriggerEl.focus();
            }
        },
        trapModalFocus(e) {
            const panel = this.$refs.modalPanel;
            if (!panel) return;
            const focusable = panel.querySelectorAll('a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])');
            if (!focusable.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    };
}
