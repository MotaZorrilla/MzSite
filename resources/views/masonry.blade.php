<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Archivo Masónico — Héctor Mota Zorrilla</title>
    <meta name="description" content="Archivo Masónico documental de Héctor Mota Zorrilla: piezas de arquitectura, trazados, planchas, galería y preguntas frecuentes organizadas por grado.">

    <!-- Favicons -->
    <link href="{{ asset('optimized/img/profile.webp') }}" rel="icon" type="image/webp">
    <link href="{{ asset('img/profile-img.jpeg') }}" rel="apple-touch-icon">

    <!-- Typography (Aligned with MzSite) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files (Trimmed Unused Swiper) -->
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; overflow-x: clip; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        #header .nav-menu { overflow-y: auto; }
        #hero::before { background: linear-gradient(105deg, rgba(4, 11, 20, 0.90) 0%, rgba(4, 11, 20, 0.78) 60%, rgba(4, 11, 20, 0.65) 100%); }
        #hero .hero-container { padding: 0 24px; max-width: 780px; width: 100%; }
        button.mobile-nav-toggle { border: 0; width: 44px; height: 44px; background-color: #0369a1; color: #fff; cursor: pointer; }
        .mz-masonry-brand { font-size: 22px; font-weight: 700; text-align: center; margin: 0; }
        .mz-masonry-brand a { color: #fff; text-decoration: none; }
        .mz-masonry-sub { font-size: 0.95rem; text-align: center; color: #cbd5e1; margin: 4px 0 0; }
        .social-links a { width: 44px !important; height: 44px !important; display: inline-flex !important; align-items: center; justify-content: center; }

        .card-title-truncate {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 2.5em;
        }

        .card-text-truncate {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .gallery-scroll-container {
            padding: 1em;
            border: 1px solid #e3e3e3;
            border-radius: 10px;
        }
    </style>

</head>

<body>

    <!-- ======= Mobile nav toggle button ======= -->
    <button type="button" class="bi bi-list mobile-nav-toggle d-xl-none" aria-label="Abrir menú de navegación" aria-expanded="false"></button>

    <!-- ======= Header ======= -->
    <header id="header">
        <div class="d-flex flex-column h-100">

            <div class="profile">
                <img src="{{ asset('optimized/img/profile.webp') }}" width="120" height="120" alt="Héctor Mota Zorrilla" class="img-fluid rounded-circle">
                <div class="mz-masonry-brand"><a href="{{ url('/masonry') }}">Archivo Masónico</a></div>
                <p class="mz-masonry-sub">Héctor Mota</p>
                <div class="social-links mt-3 text-center">
                    <a href="https://x.com/motazorrilla" target="_blank" rel="noopener noreferrer" class="twitter" aria-label="X (Twitter)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.6.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.875 11.633Z"/>
                        </svg>
                    </a>
                    <a href="https://facebook.com/MotaZorrilla" target="_blank" rel="noopener noreferrer" class="facebook" aria-label="Facebook"><i class="bx bxl-facebook" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/motazorrilla/" target="_blank" rel="noopener noreferrer" class="instagram" aria-label="Instagram"><i class="bx bxl-instagram" aria-hidden="true"></i></a>
                    <a href="https://www.linkedin.com/in/motazorrilla/" target="_blank" rel="noopener noreferrer" class="linkedin" aria-label="LinkedIn"><i class="bx bxl-linkedin" aria-hidden="true"></i></a>
                    <a href="{{ url('/') }}" class="website" aria-label="Volver al portafolio principal Mota Zorrilla"><i class="bx bx-globe" aria-hidden="true"></i></a>
                </div>
            </div>

            <nav id="navbar" class="nav-menu navbar align-items-start" aria-label="Navegación Archivo Masónico">
                <ul>
                    <li><a href="{{ url('/') }}" class="nav-link"><i class="bx bx-arrow-back" aria-hidden="true"></i> <span>Portafolio Principal</span></a></li>
                    <li><a href="#hero" class="nav-link scrollto active"><i class="bx bx-home" aria-hidden="true"></i> <span>Inicio</span></a></li>
                    <li><a href="#repository" class="nav-link scrollto"><i class="bx bx-book-content" aria-hidden="true"></i> <span>Archivo</span></a></li>
                    <li><a href="#about" class="nav-link scrollto"><i class="bx bx-user" aria-hidden="true"></i> <span>Acerca de</span></a></li>
                    <li><a href="#gallery" class="nav-link scrollto"><i class="bx bx-photo-album" aria-hidden="true"></i> <span>Galería</span></a></li>
                    <li><a href="#faq" class="nav-link scrollto"><i class="bx bx-question-mark" aria-hidden="true"></i> <span>FAQ</span></a></li>
                    <li role="separator" aria-hidden="true"><hr class="my-2"></li>
                    @guest
                        <li><a href="{{ route('login') }}" class="nav-link"><i class="bx bx-log-in"></i> <span>Iniciar Sesión</span></a></li>
                        <li><a href="{{ route('register') }}" class="nav-link"><i class="bx bx-user-plus"></i> <span>Registrarse</span></a></li>
                    @endguest
                    @auth
                        @if(Auth::user()->role === 'administrador')
                            <li><a href="{{ route('admin.documents') }}" class="nav-link"><i class="bx bx-cog"></i> <span>Panel Admin</span></a></li>
                        @endif
                        <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                            <i class="bx bx-log-out"></i> <span>Cerrar Sesión</span></a>
                        </li>
                    @endauth
                </ul>
            </nav><!-- .nav-menu -->
            @auth
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            @endauth
            <footer id="footer" class="mt-auto">
                <div class="container">
                    <div class="copyright">
                        &copy; Copyright <strong><span>MotaZorrilla</span></strong>
                    </div>
                </div>
            </footer><!-- End  Footer -->
        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
        <div class="hero-container" data-aos="fade-in">
            <h1>Archivo Masónico</h1>
            <p>Mis hermanos me reconocen <span class="typed" data-typed-items="como Aprendiz, como Compañero, como Maestro, como Masón, como Héctor Mota"></span></p>
        </div>
    </section><!-- End Hero -->

    <main id="main">

        <!-- ======= Repository Section ======= -->
        <section id="repository" class="portfolio section-bg" data-aos="fade-up">
            <div class="container">
                <div class="section-title">
                    <h2>Archivo Masónico</h2>
                    <p>Un repositorio de documentos donde encontrarás piezas de arquitectura, trazados, planchas, libros y más, organizados por grado para facilitar su estudio.</p>
                </div>

                @php
                    use Illuminate\Support\Str;

                    // Creamos un mapa ordenado de los grados presentes en los trabajos para mostrarlos en orden.
                    $degreeMap = $works->map(function($work) {
                        return $work->degree;
                    })
                    ->whereNotNull() // Filtramos grados nulos si existieran
                    ->unique('id')
                    ->sortBy('id')
                    ->pluck('name', 'id');

                    // Añadimos el grado público (0) al principio si hay trabajos públicos.
                    if ($works->where('is_public', true)->isNotEmpty()) {
                        $degreeMap->prepend('Público General', 0);
                    }
                @endphp

                @if($works->isEmpty())
                    <div class="alert alert-info mt-4">
                        <h4 class="alert-heading">Repositorio en Construcción</h4>
                        <p>Aún no hay documentos disponibles para visualización. Estamos trabajando para añadir contenido de valor para todos los hermanos.</p>
                    </div>
                @else
                    @foreach($degreeMap as $degreeId => $degreeName)
                        @php
                            // Obtenemos los trabajos para el grado actual y los agrupamos por fuente.
                            $worksInDegree = $works->where('required_degree', $degreeId);
                            $worksBySource = $worksInDegree->groupBy('source');
                            $degreeSlug = Str::slug($degreeName);
                        @endphp

                        @if($worksInDegree->isNotEmpty())
                            <h3 class="degree-title mt-5">{{ $degreeName }}</h3>

                            <ul class="nav nav-tabs" id="{{ $degreeSlug }}-tab" role="tablist">
                                @foreach($worksBySource as $source => $sourceWorks)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="{{ $degreeSlug }}-{{ Str::slug($source) }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $degreeSlug }}-{{ Str::slug($source) }}" type="button" role="tab" aria-controls="{{ $degreeSlug }}-{{ Str::slug($source) }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $source }}</button>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="tab-content" id="{{ $degreeSlug }}-tabContent">
                                @foreach($worksBySource as $source => $sourceWorks)
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $degreeSlug }}-{{ Str::slug($source) }}" role="tabpanel" aria-labelledby="{{ $degreeSlug }}-{{ Str::slug($source) }}-tab">
                                        <div class="row">
                                            @forelse($sourceWorks as $work)
                                                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4">
                                                    <div class="card w-100 h-100"><div class="card-body d-flex flex-column">
                                                        <h5 class="card-title card-title-truncate"><a href="{{ route('masonic_works.show', $work) }}" target="_blank">{{ $work->title }}</a></h5>
                                                        <p class="card-text flex-grow-1 card-text-truncate">{{ $work->description }}</p>
                                                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                                            <span class="badge bg-info text-dark">{{ $work->documentCategory->name ?? 'Sin Categoría' }}</span>
                                                            <a href="{{ route('masonic_works.show', $work) }}" target="_blank" class="btn btn-primary">Leer más</a>
                                                        </div>
                                                    </div></div>
                                                </div>
                                            @empty
                                                <p class="p-3">No hay documentos en esta sección.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </section><!-- End Repository Section -->


        <!-- ======= About Section ======= -->
        <section id="about" class="about" data-aos="fade-up">
            <div class="container">

                <div class="section-title">
                    <h2>Respetable Logia Simbólica Domingo Faustino Sarmiento N° 167</h2>
                    <p style="text-align: left;">Actualmente formo parte de la R∴L∴S∴ Domingo Faustino Sarmiento N° 167, adscrita a la Gran Logia de la República de Venezuela. Nuestro taller está ubicado en los templos masónicos de la Asociación Civil Armonía, en el Edificio Anacaona, Primer Piso, en Ciudad Guayana, Estado Bolívar, Venezuela. Practicamos el Rito Escocés Antiguo y Aceptado, reuniéndonos para nuestros trabajos todos los lunes a las 6:00 PM.</p>
                </div>

                <div class="row content mt-5">
                    <div class="col-lg-12">
                        <h4 style="color: #149ddd;">El Epónimo: Domingo Faustino Sarmiento</h4>
                        <p>Domingo Faustino Sarmiento (1811-1888) fue una de las figuras más determinantes de la historia argentina del siglo XIX. Reconocido como "el padre del aula", fue un visionario maestro, escritor, militar y estadista que llegó a la presidencia de la nación. Su vida estuvo marcada por una incansable lucha por la educación pública, el progreso y la libertad de pensamiento, valores que lo llevaron a iniciarse en la Masonería en 1854. Dentro de la orden, tuvo un ascenso notable, alcanzando el Grado 33 y siendo elegido Gran Maestre de la Gran Logia Argentina, consolidándose como un pilar fundamental de la masonería sudamericana.</p>

                        <h4 style="color: #149ddd;" class="mt-4">La Gran Logia de la República de Venezuela</h4>
                        <p>Es el cuerpo masónico de más alta jerarquía en el país. Fundada en 1824, la Gran Logia agrupa y gobierna a todas las logias simbólicas (que trabajan los tres primeros grados) de la jurisdicción, garantizando la regularidad y el apego a las antiguas tradiciones de la orden. A lo largo de su historia, ha contado entre sus filas a figuras ilustres de la historia de Venezuela. Para más información, puede visitar su sitio web oficial.</p>
                        <p class="text-center">
                            <a href="https://granlogia.org.ve/" class="btn btn-primary" target="_blank">Visitar Web de la Gran Logia</a>
                        </p>

                        <h4 style="color: #149ddd;" class="mt-4">El Rito Escocés Antiguo y Aceptado</h4>
                        <p>El R.E.A.A. es uno de los sistemas masónicos más practicados en el mundo. Se estructura en 33 grados que ofrecen un camino de profundización filosófica y moral. Su objetivo no es acumular grados, sino proporcionar al masón un conjunto de herramientas simbólicas y enseñanzas para su perfeccionamiento individual, con la misión de aplicar los valores de Libertad, Igualdad y Fraternidad en la construcción de una mejor sociedad.</p>
                    </div>
                </div>

            </div>
        </section><!-- End About Section -->

        <!-- ======= Gallery Section ======= -->
        <section id="gallery" class="portfolio section-bg" data-aos="fade-up">
            <div class="container">

                <div class="section-title">
                    <h2>Galería Masónica</h2>
                    <p>Un vistazo a nuestros encuentros, tenidas blancas, y momentos de fraternidad.</p>
                </div>

                <div class="row" data-aos="fade-up">
                    <div class="col-lg-12 d-flex justify-content-center">
                        <ul id="portfolio-flters">
                            <li data-filter="*" class="filter-active">Todas</li>
                            @foreach ($imageCategories as $category)
                                <li data-filter=".filter-{{ Str::slug($category->name) }}">{{ $category->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="gallery-scroll-container" id="gallery-container">
                    <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="100">

                        @forelse ($galleryImages as $image)
                        <div class="col-lg-4 col-md-6 portfolio-item filter-{{ Str::slug($image->imageCategory->name ?? '') }}">
                            <div class="portfolio-wrap">
                                <img src="{{ Storage::url($image->file_path) }}" class="img-fluid" alt="{{ $image->title }}">
                                <div class="portfolio-links">
                                    <a href="{{ Storage::url($image->file_path) }}" data-gallery="portfolioGallery" class="portfolio-lightbox" title="{{ $image->title }}"><i class="bx bx-plus"></i></a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <p class="text-center">No hay imágenes en la galería todavía.</p>
                        </div>
                        @endforelse

                    </div>
                </div>

            </div>
        </section><!-- End Gallery Section -->

        <!-- ======= Frequently Asked Questions Section ======= -->
        <section id="faq" class="faq" data-aos="fade-up">
            <div class="container">

                <div class="section-title">
                    <h2>Preguntas Frecuentes (FAQ)</h2>
                </div>

                <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-1" aria-expanded="true" aria-controls="faq-collapse-1">
                                <strong>¿Qué es la Masonería?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-1" class="accordion-collapse collapse show" aria-labelledby="faq-heading-1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Es una fraternidad universal que busca el desarrollo moral e intelectual de sus miembros, fomentando valores como la Libertad, la Igualdad y la Fraternidad. No es una religión ni una secta, sino un sistema de formación humana.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-2" aria-expanded="false" aria-controls="faq-collapse-2">
                                <strong>¿Es una sociedad secreta?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-heading-2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, es una sociedad discreta. Sus lugares de reunión son conocidos y los miembros son libres de revelar su pertenencia. Lo único que se mantiene en reserva son los modos de reconocimiento entre miembros y los detalles de sus ceremonias internas.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-3" aria-expanded="false" aria-controls="faq-collapse-3">
                                <strong>¿La Masonería es una religión?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-heading-3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No. La Masonería no es una religión y no tiene un dogma teológico. Acoge a hombres de cualquier creencia religiosa, siempre que crean en un principio creador universal, al que simbólicamente se le denomina "Gran Arquitecto del Universo".
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-4" aria-expanded="false" aria-controls="faq-collapse-4">
                                <strong>¿Qué hacen en sus reuniones?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-4" class="accordion-collapse collapse" aria-labelledby="faq-heading-4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Las reuniones, llamadas "Tenidas", son ceremonias donde se estudian símbolos y se presentan trabajos sobre filosofía, historia o ciencia, con el fin de promover el diálogo y el crecimiento personal. Están estrictamente prohibidos los debates sobre política partidista y religión dogmática para mantener la armonía.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-5" aria-expanded="false" aria-controls="faq-collapse-5">
                                <strong>¿Por qué usan símbolos como la escuadra y el compás?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-5" class="accordion-collapse collapse" aria-labelledby="faq-heading-5" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Estas herramientas provienen de los gremios de constructores medievales. En la masonería moderna (o "especulativa"), se usan de forma alegórica para enseñar lecciones de moral y conducta, como "medir nuestras acciones" (escuadra) o "mantener nuestros deseos dentro de límites" (compás).
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-6" aria-expanded="false" aria-controls="faq-collapse-6">
                                <strong>¿Las mujeres pueden ser masonas?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-6" class="accordion-collapse collapse" aria-labelledby="faq-heading-6" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Sí. Aunque la masonería tradicionalmente fue masculina, hoy existen obediencias y logias masónicas femeninas y mixtas en todo el mundo, que trabajan con los mismos principios y valores.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-7" aria-expanded="false" aria-controls="faq-collapse-7">
                                <strong>¿Cómo se puede ingresar?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-7" class="accordion-collapse collapse" aria-labelledby="faq-heading-7" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                El ingreso es voluntario y requiere que el candidato sea un hombre (o mujer, en logias femeninas/mixtas) libre, mayor de edad y de "buenas costumbres". El proceso inicia cuando el interesado contacta a una logia, seguido de entrevistas y una votación por parte de los miembros.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-8" aria-expanded="false" aria-controls="faq-collapse-8">
                                <strong>¿Los masones se ayudan entre sí para obtener poder o dinero?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-8" class="accordion-collapse collapse" aria-labelledby="faq-heading-8" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No. El objetivo es la ayuda mutua en el crecimiento moral y el apoyo en momentos de necesidad, no el tráfico de influencias ni la obtención de beneficios materiales. Usar la masonería para esos fines va en contra de sus principios fundamentales.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-9">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-9" aria-expanded="false" aria-controls="faq-collapse-9">
                                <strong>¿Es cierto que los masones controlan el mundo?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-9" class="accordion-collapse collapse" aria-labelledby="faq-heading-9" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, eso es un mito sin fundamento. Si bien muchos masones han sido figuras influyentes en la historia, actuaron a título personal, no como parte de una conspiración. La diversidad de opiniones dentro de la masonería haría imposible un plan de esa naturaleza.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-10">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-10" aria-expanded="false" aria-controls="faq-collapse-10">
                                <strong>¿Qué aporta la Masonería a la sociedad?</strong>
                            </button>
                        </h2>
                        <div id="faq-collapse-10" class="accordion-collapse collapse" aria-labelledby="faq-heading-10" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Fomenta la formación de ciudadanos libres, responsables y tolerantes, comprometidos con el progreso social y el bienestar de la humanidad. A lo largo de la historia, ha impulsado valores como la educación pública, la democracia y los derechos humanos.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section><!-- End Frequently Asked Questions Section -->

        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact" data-aos="fade-up">
            <div class="container text-center">

                <div class="section-title">
                    <h2>Contacto</h2>
                    <p>Si tienes alguna pregunta o deseas discutir algún tema en particular, no dudes en contactarme.</p>
                </div>

                <a href="https://wa.me/584148873615" class="btn btn-primary btn-lg" target="_blank" style="padding: 10px 40px; border-radius: 50px;">Enviar Mensaje por WhatsApp</a>

            </div>
        </section><!-- End Contact Section -->

    </main><!-- End #main -->

    

    <a href="#hero" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Volver arriba"><i class="bi bi-arrow-up-short" aria-hidden="true"></i></a>

    <div class="whatsapp-button">
        <a href="https://wa.me/584148873615" target="_blank" rel="noopener noreferrer" aria-label="Contactar por WhatsApp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>
    </div>

    <!-- Vendor JS Files (Trimmed Unused PureCounter, Swiper, Waypoints) -->
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('vendor/typed.js/typed.umd.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('js/main.js') }}?v=2026.50"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const galleryApiBase = @json(url('/api/gallery-images'));
        const storageBase = @json(url('/storage'));

        // Mount hero Typed.js safely respecting reduced motion
        const typedEl = document.querySelector('#hero .typed');
        if (typedEl) {
            const items = (typedEl.getAttribute('data-typed-items') || '').split(',').map(s => s.trim()).filter(Boolean);
            if (items.length && typeof Typed !== 'undefined' && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
                new Typed('#hero .typed', { strings: items, loop: true, typeSpeed: 80, backSpeed: 40, backDelay: 2000 });
            } else if (items.length) {
                typedEl.textContent = items[0];
            }
        }

        window.addEventListener('load', () => {
            const galleryContainer = document.querySelector('#gallery-container');
            const portfolioContainer = document.querySelector('.portfolio-container');

            if (!galleryContainer || !portfolioContainer) return;

            let iso = new Isotope(portfolioContainer, {
                itemSelector: '.portfolio-item',
                layoutMode: 'masonry'
            });

            let lightbox = GLightbox({ selector: '.portfolio-lightbox' });

            const filters = document.querySelectorAll('#portfolio-flters li');
            filters.forEach(function(filter) {
                filter.addEventListener('click', function() {
                    filters.forEach(f => f.classList.remove('filter-active'));
                    this.classList.add('filter-active');
                    iso.arrange({ filter: this.getAttribute('data-filter') });
                });
            });

            const statusEl = document.createElement('p');
            statusEl.setAttribute('role', 'status');
            statusEl.setAttribute('aria-live', 'polite');
            statusEl.className = 'text-center text-muted small mt-3 mb-0';
            galleryContainer.appendChild(statusEl);

            let page = 1;
            let lastPage = {{ $galleryImages->lastPage() }};
            let loading = false;

            const loadNextPage = () => {
                if (loading || page >= lastPage) return;
                loading = true;
                page++;
                statusEl.textContent = 'Cargando más imágenes...';

                fetch(`${galleryApiBase}?page=${page}`)
                    .then(response => {
                        if (!response.ok) throw new Error('HTTP ' + response.status);
                        return response.json();
                    })
                    .then(data => {
                        if (Array.isArray(data.data) && data.data.length > 0) {
                            const items = data.data.map(image => {
                                const rawCat = image.image_category && image.image_category.name ? String(image.image_category.name) : '';
                                const categorySlug = rawCat.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                                const safePath = String(image.file_path || '').replace(/^\/+/, '');
                                const imgUrl = `${storageBase}/${safePath}`;
                                const titleText = String(image.title || 'Imagen de galería');

                                const col = document.createElement('div');
                                col.className = `col-lg-4 col-md-6 portfolio-item filter-${categorySlug}`;

                                const wrap = document.createElement('div');
                                wrap.className = 'portfolio-wrap';

                                const img = document.createElement('img');
                                img.src = imgUrl;
                                img.className = 'img-fluid';
                                img.loading = 'lazy';
                                img.alt = titleText;

                                const links = document.createElement('div');
                                links.className = 'portfolio-links';

                                const anchor = document.createElement('a');
                                anchor.href = imgUrl;
                                anchor.setAttribute('data-gallery', 'portfolioGallery');
                                anchor.className = 'portfolio-lightbox';
                                anchor.title = titleText;
                                anchor.setAttribute('aria-label', titleText);

                                const icon = document.createElement('i');
                                icon.className = 'bx bx-plus';
                                icon.setAttribute('aria-hidden', 'true');

                                anchor.appendChild(icon);
                                links.appendChild(anchor);
                                wrap.appendChild(img);
                                wrap.appendChild(links);
                                col.appendChild(wrap);
                                return col;
                            });

                            iso.insert(items);
                            iso.layout();
                            lightbox.reload();
                        }
                        statusEl.textContent = '';
                        loading = false;
                    })
                    .catch(() => {
                        page--;
                        statusEl.textContent = 'No se pudieron cargar más imágenes en este momento.';
                        loading = false;
                    });
            };

            window.addEventListener('scroll', () => {
                if (loading || page >= lastPage) return;
                const rect = galleryContainer.getBoundingClientRect();
                if (rect.bottom <= window.innerHeight + 220) {
                    loadNextPage();
                }
            }, { passive: true });
        });
    });
    </script>

</body>

</html>