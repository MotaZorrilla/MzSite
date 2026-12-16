<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="color-scheme" content="light dark">
    <script>try{var t=localStorage.getItem('mz_theme');if(t==='dark'||(!t&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');var m=document.querySelector('meta[name="color-scheme"]');if(m)m.setAttribute('content','dark');}}catch(e){}</script>

    <title>Ing. Héctor Mota Zorrilla — AI, ConTech, BIM &amp; Full-Stack Architect</title>
    <meta name="description" content="Portafolio oficial del Ing. Héctor Mota Zorrilla: Ingeniería Eléctrica, Arquitectura de Sistemas con IA, openBIM, Laboratorio Mota Zorrilla y Aula Virtual.">
    <meta name="keywords" content="Héctor Mota Zorrilla, MotaZorrilla, Ingeniería, Inteligencia Artificial, BIM, ConTech, Laravel, Ciudad Guayana, GuayanaIS">
    <link rel="canonical" href="{{ rtrim(url('/'), '/') }}/">

    <!-- Open Graph / WhatsApp / LinkedIn -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Mota Zorrilla">
    <meta property="og:locale" content="es_VE">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:title" content="Ing. Héctor Mota Zorrilla — AI, ConTech, BIM &amp; Full-Stack Architect">
    <meta property="og:description" content="Laboratorio Mota Zorrilla, Aula Virtual, Ingeniería openBIM y Soluciones con Inteligencia Artificial en producción.">
    <meta property="og:url" content="{{ rtrim(url('/'), '/') }}/">
    <meta property="og:image" content="{{ asset('img/og-motazorrilla.jpg') }}?v=2026.5">
    <meta property="og:image:alt" content="Ing. Héctor Mota Zorrilla — Arquitectura de Sistemas IA, openBIM y Full-Stack">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ing. Héctor Mota Zorrilla — AI, ConTech, BIM &amp; Full-Stack">
    <meta name="twitter:description" content="Laboratorio Mota Zorrilla, Aula Virtual, openBIM e Ingeniería Aplicada.">
    <meta name="twitter:image" content="{{ asset('img/og-motazorrilla.jpg') }}?v=2026.5">
    <meta name="twitter:image:alt" content="Ing. Héctor Mota Zorrilla — Arquitectura de Sistemas IA, openBIM y Full-Stack">

    <!-- Favicons (Official MZ Cube Icon) -->
    <link href="{{ asset('optimized/img/favicon-mz.webp') }}?v=2026.58" rel="icon" type="image/webp">
    <link href="{{ asset('img/favicon-mz.png') }}?v=2026.58" rel="alternate icon" type="image/png">
    <link href="{{ asset('img/apple-touch-icon-mz.png') }}?v=2026.58" rel="apple-touch-icon">

    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Essential Vendor CSS -->
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Template Main CSS + Mota Zorrilla Ingeniería Dual Theme v5.3 -->
    <link href="{{ asset('css/style.min.css') }}?v=2026.60" rel="stylesheet">
    <link href="{{ asset('css/modern-refresh.min.css') }}?v=2026.60" rel="stylesheet">

    <noscript><style>[data-aos]{opacity:1!important;transform:none!important;}</style></noscript>
</head>

<body>
    <a href="#main" class="mz-skip-link" data-i18n="a11y.skip">Saltar al contenido principal</a>

    <!-- Hero-Scoped Constellation Particles Canvas (Pauses automatically below the fold) -->
    <canvas id="mz-global-particles" aria-hidden="true"></canvas>

    <!-- Mobile nav toggle button -->
    <button type="button" class="bi bi-list mobile-nav-toggle d-xl-none" aria-label="Abrir menú de navegación" data-i18n-aria="a11y.nav_toggle" aria-expanded="false" aria-controls="header"></button>

    <x-site.header/>

    <!-- Chapter 1: Hero (5-Second B2B Value Proposition) -->
    <x-site.hero/>

    <main id="main">

        <!-- Chapter 2: Profile, Auditable Proof & Live Ecosystem Bento -->
        <x-site.about/>

        <!-- Chapter 3: 5-Tab Case Studies, Projects & Interactive Demos Hub -->
        <x-site.work-hub/>

        <!-- Chapter 4: 5-Tab Background, Services & Promoted Testimonials Hub -->
        <x-site.resume/>

        <!-- Chapter 5: Direct B2B Contact & Location -->
        <x-site.contact/>

    </main>

    <x-site.footer/>

    <a href="#hero" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Volver arriba" data-i18n-aria="a11y.back_top">
        <i class="bi bi-arrow-up-short" aria-hidden="true"></i>
    </a>

    <!-- Compact Non-Occluding Floating Dock + Accessible AI Chatbot -->
    <div x-data="chatBot()">
        <x-site.chat-window />
        <div class="mz-floating-dock" :class="{ 'is-hidden': showChat }">
            <x-site.chat-trigger />
            <a href="https://wa.me/584148873615" target="_blank" rel="noopener noreferrer" class="mz-dock-btn wa" aria-label="Escribir por WhatsApp" data-i18n-aria="a11y.wa_chat">
                <i class="bi bi-whatsapp" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <!-- Essential Vendor JS -->
    <script defer src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script defer src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script defer src="{{ asset('vendor/typed.js/typed.umd.js') }}"></script>

    <!-- Template & Feature JS Files (Define Alpine components before Alpine boots) -->
    <script>window.MZ_ASSET_BASE = @json(asset(''));</script>
    <script defer src="{{ asset('js/engineering-gallery.min.js') }}?v=2026.55"></script>
    <script defer src="{{ asset('js/main.min.js') }}?v=2026.54"></script>
    <script defer src="{{ asset('js/modern-refresh.min.js') }}?v=2026.61"></script>
    <script defer src="{{ asset('js/mz-i18n.min.js') }}?v=2026.63"></script>

    <script>
        function chatBot() {
            const chatEndpoint = "{{ url('/api/chat') }}";
            const getLang = () => { try { return localStorage.getItem('mz_lang') || 'es'; } catch (e) { return 'es'; } };
            const welcomeText = (l) => l === 'en'
                ? 'Hello! Ask me about Héctor, his AI/openBIM case studies, Lab, or Virtual Classroom.'
                : '¡Hola! Pregúntame sobre Héctor, sus casos IA/openBIM, el Laboratorio o el Aula Virtual.';

            const getPrompts = (l) => l === 'en'
                ? ['BIM & UGMA projects', 'Intumescent Specifier', 'CIEBO Real Estate AI', 'Contact Héctor']
                : ['Proyectos BIM / UGMA', 'Especificador Cloud', 'CIEBO IA Inmobiliaria', 'Contactar a Héctor'];

            let nextMsgId = 2;

            return {
                showChat: false,
                loading: false,
                newMessage: '',
                quickPrompts: getPrompts(getLang()),
                messages: [
                    { id: 1, from: 'ai', text: welcomeText(getLang()) }
                ],

                init() {
                    window.addEventListener('mz-lang-change', (e) => {
                        this.quickPrompts = getPrompts(e.detail.lang);
                        if (this.messages.length === 1 && this.messages[0].id === 1) {
                            this.messages[0].text = welcomeText(e.detail.lang);
                        }
                    });
                },

                askPrompt(promptText) {
                    if (this.loading) return;
                    this.newMessage = promptText;
                    this.sendMessage();
                },

                openChat() {
                    this.showChat = true;
                    this.$nextTick(() => {
                        if (this.$refs.chatInput) this.$refs.chatInput.focus();
                    });
                },

                closeChat() {
                    this.showChat = false;
                    this.$nextTick(() => {
                        if (this.$refs.chatTrigger) this.$refs.chatTrigger.focus();
                    });
                },

                trapChatFocus(e) {
                    const drawer = document.getElementById('mzChatDrawer');
                    if (!drawer) return;
                    const focusable = drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])');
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
                },

                sendMessage() {
                    const userMessage = this.newMessage.trim();
                    if (this.loading || userMessage === '') return;

                    this.messages.push({ id: nextMsgId++, from: 'user', text: userMessage });
                    this.scrollToBottom();

                    this.loading = true;
                    this.newMessage = '';
                    const lang = getLang();
                    const isEn = lang === 'en';
                    const controller = new AbortController();
                    const timer = setTimeout(() => controller.abort(), 12000);

                    fetch(chatEndpoint, {
                        method: 'POST',
                        signal: controller.signal,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ message: userMessage, lang: lang })
                    })
                    .then(async (response) => {
                        clearTimeout(timer);
                        if (!response.ok) {
                            throw new Error(
                                response.status === 429
                                    ? (isEn ? 'Too many messages. Please wait a moment.' : 'Demasiados mensajes. Espera un momento.')
                                    : (isEn ? 'Connection error. Your message was restored below.' : 'Error de conexión. Tu mensaje se restauró abajo.')
                            );
                        }
                        return response.json();
                    })
                    .then(data => {
                        this.loading = false;
                        this.messages.push({
                            id: nextMsgId++,
                            from: 'ai',
                            text: data.reply || (isEn ? 'Thanks for your message!' : '¡Gracias por tu mensaje!')
                        });
                        this.scrollToBottom();
                    })
                    .catch(error => {
                        clearTimeout(timer);
                        this.loading = false;
                        this.newMessage = userMessage;
                        const msg = error.name === 'AbortError'
                            ? (isEn ? 'Request timed out. Your message was restored below.' : 'Tiempo de espera agotado. Tu mensaje se restauró abajo.')
                            : (error.message || (isEn ? 'Unable to connect right now.' : 'No fue posible conectar en este momento.'));
                        this.messages.push({ id: nextMsgId++, from: 'ai', text: msg });
                        this.scrollToBottom();
                    });
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        if (this.$refs.messageContainer) {
                            this.$refs.messageContainer.scrollTop = this.$refs.messageContainer.scrollHeight;
                        }
                    });
                }
            };
        }
    </script>

    <!-- Self-Hosted Alpine.js (Loads after engineeringGallery & chatBot are defined) -->
    <script defer src="{{ asset('vendor/alpine/alpine.min.js') }}"></script>

</body>

</html>
