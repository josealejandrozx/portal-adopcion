<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PetHome') }} — Encuentra tu compañero ideal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange:     #E8621A;
            --orange-lt:  #FAE8D8;
            --orange-md:  #F5C4A0;
            --cream:      #FBF7F2;
            --warm-white: #FFFFFF;
            --charcoal:   #1E1A17;
            --gray:       #7A746E;
            --gray-lt:    #C4BDB6;
            --mint:       #3D8C72;
            --mint-lt:    #D4EDE5;
            --radius-sm:  6px;
            --radius-md:  14px;
            --radius-lg:  28px;
            --radius-pill:999px;
        }

        html, body {
            height: 100%;
            background: var(--cream);
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── NAV ── */
        nav.top {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 68px;
            background: rgba(251,247,242,0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(200,185,170,0.3);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--charcoal);
        }

        .nav-logo .paw {
            width: 34px;
            height: 34px;
            background: var(--orange);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-logo .paw svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .nav-logo span {
            font-family: 'DM Serif Display', serif;
            font-size: 1.25rem;
            letter-spacing: -0.01em;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-ghost {
            padding: 8px 20px;
            border-radius: var(--radius-pill);
            border: 1.5px solid var(--gray-lt);
            background: transparent;
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .btn-ghost:hover {
            border-color: var(--orange);
            background: var(--orange-lt);
        }

        .btn-primary {
            padding: 8px 22px;
            border-radius: var(--radius-pill);
            border: none;
            background: var(--orange);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-primary:hover {
            background: #C9561A;
            transform: translateY(-1px);
        }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 100px 2rem 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Decorative background circles */
        .hero::before {
            content: '';
            position: absolute;
            top: -120px; right: -160px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, var(--orange-lt) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -120px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, var(--mint-lt) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: var(--radius-pill);
            background: var(--orange-lt);
            color: var(--orange);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            animation: fadeUp 0.6s ease both;
        }

        .hero-badge svg {
            width: 14px; height: 14px;
            fill: var(--orange);
        }

        .hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--charcoal);
            max-width: 680px;
            margin-bottom: 1.25rem;
            animation: fadeUp 0.6s 0.1s ease both;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--orange);
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--gray);
            max-width: 480px;
            margin: 0 auto 2.5rem;
            font-weight: 300;
            line-height: 1.7;
            animation: fadeUp 0.6s 0.2s ease both;
        }

        .hero-cta {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeUp 0.6s 0.3s ease both;
        }

        .btn-hero {
            padding: 14px 32px;
            border-radius: var(--radius-pill);
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-hero-orange {
            background: var(--orange);
            color: white;
            border: none;
        }
        .btn-hero-orange:hover {
            background: #C9561A;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(232,98,26,0.3);
        }

        .btn-hero-outline {
            background: transparent;
            color: var(--charcoal);
            border: 1.5px solid var(--gray-lt);
        }
        .btn-hero-outline:hover {
            border-color: var(--charcoal);
            transform: translateY(-2px);
        }

        /* ── STATS STRIP ── */
        .stats {
            display: flex;
            justify-content: center;
            gap: 0;
            margin: 4rem auto 0;
            max-width: 640px;
            border: 1px solid rgba(200,185,170,0.5);
            border-radius: var(--radius-lg);
            background: var(--warm-white);
            overflow: hidden;
            animation: fadeUp 0.6s 0.4s ease both;
        }

        .stat-item {
            flex: 1;
            padding: 1.5rem 1rem;
            text-align: center;
            border-right: 1px solid rgba(200,185,170,0.4);
        }
        .stat-item:last-child { border-right: none; }

        .stat-num {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--charcoal);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--gray);
            font-weight: 400;
        }

        /* ── HOW IT WORKS ── */
        .section {
            max-width: 1080px;
            margin: 0 auto;
            padding: 6rem 2rem;
        }

        .section-tag {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 1rem;
        }

        .section-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--charcoal);
            max-width: 500px;
            margin-bottom: 3.5rem;
        }

        /* Steps */
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .step-card {
            background: var(--warm-white);
            border: 1px solid rgba(200,185,170,0.4);
            border-radius: var(--radius-md);
            padding: 2rem 1.75rem;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(30,26,23,0.08);
        }

        .step-num {
            font-family: 'DM Serif Display', serif;
            font-size: 3rem;
            color: var(--orange-md);
            line-height: 1;
            margin-bottom: 1rem;
        }

        .step-icon {
            width: 44px; height: 44px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .step-icon svg {
            width: 24px; height: 24px;
        }

        .step-card h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.15rem;
            font-weight: 400;
            margin-bottom: 0.6rem;
            color: var(--charcoal);
        }

        .step-card p {
            font-size: 0.9rem;
            color: var(--gray);
            line-height: 1.6;
        }

        /* ── USER TYPES ── */
        .roles {
            background: var(--charcoal);
            padding: 6rem 2rem;
        }

        .roles-inner {
            max-width: 1080px;
            margin: 0 auto;
        }

        .roles-header .section-tag { color: var(--orange-md); }

        .roles-header .section-title {
            color: white;
            margin-bottom: 3rem;
        }

        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .role-card {
            border-radius: var(--radius-md);
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .role-card:hover { transform: translateY(-4px); }

        .role-card.adopter {
            background: var(--orange);
        }

        .role-card.rescuer {
            background: var(--mint);
        }

        .role-card-label {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.7);
            margin-bottom: 1rem;
        }

        .role-card h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            font-weight: 400;
            color: white;
            margin-bottom: 0.75rem;
            line-height: 1.2;
        }

        .role-card p {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.8);
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .role-card .btn-role {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: var(--radius-pill);
            background: rgba(255,255,255,0.15);
            border: 1.5px solid rgba(255,255,255,0.4);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .role-card .btn-role:hover {
            background: rgba(255,255,255,0.25);
        }

        .role-card .btn-role svg {
            width: 16px; height: 16px;
            stroke: white;
            fill: none;
            stroke-width: 2;
            transition: transform 0.2s;
        }
        .role-card .btn-role:hover svg {
            transform: translateX(3px);
        }

        /* Decorative paw in role cards */
        .role-deco {
            position: absolute;
            bottom: -20px; right: -20px;
            width: 120px; height: 120px;
            opacity: 0.12;
        }
        .role-deco svg { width: 100%; height: 100%; fill: white; }

        /* ── FOOTER ── */
        footer {
            background: var(--cream);
            border-top: 1px solid rgba(200,185,170,0.4);
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .footer-inner {
            max-width: 1080px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        footer .logo-sm {
            font-family: 'DM Serif Display', serif;
            font-size: 1rem;
            color: var(--charcoal);
            text-decoration: none;
        }

        footer p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            nav.top { padding: 0 1.25rem; }
            .hero { padding: 90px 1.25rem 50px; }
            .stats { flex-direction: column; border-radius: var(--radius-md); }
            .stat-item { border-right: none; border-bottom: 1px solid rgba(200,185,170,0.4); }
            .stat-item:last-child { border-bottom: none; }
            .footer-inner { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    {{-- ── NAVIGATION ── --}}
    <nav class="top">
        <a href="/" class="nav-logo">
            <div class="paw">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 14c-3 0-6 2-6 5h12c0-3-3-5-6-5zm-4-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm8 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-4-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
                </svg>
            </div>
            <span>{{ config('app.name', 'PetHome') }}</span>
        </a>

        @if (Route::has('login'))
            <div class="nav-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">Mi panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">Registrarse</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    {{-- ── HERO ── --}}
    <section class="hero">
        <div class="hero-badge">
            <svg viewBox="0 0 24 24"><path d="M12 14c-3 0-6 2-6 5h12c0-3-3-5-6-5zm-4-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm8 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-4-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
            Portal de Adopción
        </div>

        <h1>Cada mascota merece<br>un <em>hogar con amor</em></h1>

        <p>Conectamos a rescatistas apasionados con familias que están listas para dar un nuevo comienzo. Encuentra tu compañero ideal o ayuda a salvar una vida.</p>

        <div class="hero-cta">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-hero btn-hero-orange">Quiero adoptar</a>
            @endif
            <a href="#como-funciona" class="btn-hero btn-hero-outline">Soy rescatista</a>
        </div>

        <div class="stats">
            <div class="stat-item">
                <div class="stat-num">1.2k+</div>
                <div class="stat-label">Mascotas en adopción</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">840</div>
                <div class="stat-label">Adoptadas este año</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">320</div>
                <div class="stat-label">Rescatistas activos</div>
            </div>
        </div>
    </section>

    {{-- ── HOW IT WORKS ── --}}
    <section class="section" id="como-funciona">
        <p class="section-tag">¿Cómo funciona?</p>
        <h2 class="section-title">Simple, rápido y lleno de amor 🐾</h2>

        <div class="steps">
            <div class="step-card">
                <div class="step-num">01</div>
                <h3>Crea tu perfil</h3>
                <p>Regístrate como adoptante o rescatista. Cuéntanos sobre ti y lo que buscas en menos de 2 minutos.</p>
            </div>
            <div class="step-card">
                <div class="step-num">02</div>
                <h3>Explora o publica</h3>
                <p>Adoptantes: navega perfiles de mascotas. Rescatistas: publica a tus animales con fotos y descripción.</p>
            </div>
            <div class="step-card">
                <div class="step-num">03</div>
                <h3>Conéctate</h3>
                <p>Cuando encuentres una coincidencia, contacta directamente al rescatista y coordina el proceso.</p>
            </div>
            <div class="step-card">
                <div class="step-num">04</div>
                <h3>¡Nuevo hogar!</h3>
                <p>La mascota llega a su familia para siempre. Tú hiciste posible esta historia de amor.</p>
            </div>
        </div>
    </section>

    {{-- ── ROLES ── --}}
    <section class="roles">
        <div class="roles-inner">
            <div class="roles-header">
                <p class="section-tag">Únete a la comunidad</p>
                <h2 class="section-title">¿Cuál es tu rol?</h2>
            </div>

            <div class="roles-grid">
                {{-- Adoptante --}}
                <div class="role-card adopter">
                    <p class="role-card-label">Para ti</p>
                    <h3>Quiero adoptar una mascota</h3>
                    <p>Encuentra al perro o gato que lleva tu nombre. Explora cientos de mascotas en busca de un hogar lleno de amor.</p>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-role">
                            Comenzar como adoptante
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <div class="role-deco">
                        <svg viewBox="0 0 24 24"><path d="M12 14c-3 0-6 2-6 5h12c0-3-3-5-6-5zm-4-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm8 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-4-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                    </div>
                </div>

                {{-- Rescatista --}}
                <div class="role-card rescuer">
                    <p class="role-card-label">Para ti</p>
                    <h3>Soy rescatista y quiero ayudar</h3>
                    <p>Gestiona tus animales rescatados, publica sus historias y encuéntrales una familia amorosa y responsable.</p>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-role">
                            Comenzar como rescatista
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <div class="role-deco">
                        <svg viewBox="0 0 24 24"><path d="M12 14c-3 0-6 2-6 5h12c0-3-3-5-6-5zm-4-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm8 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-4-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FOOTER ── --}}
    <footer>
        <div class="footer-inner">
            <a href="/" class="logo-sm">{{ config('app.name', 'PetHome') }} 🐾</a>
            <p>Hecho con amor para las mascotas que esperan su hogar.</p>
            @if (Route::has('login'))
                <div style="display:flex; gap:12px;">
                    @auth
                        <a href="{{ url('/dashboard') }}" style="font-size:0.8rem; color:var(--gray); text-decoration:none;">Mi panel</a>
                    @else
                        <a href="{{ route('login') }}" style="font-size:0.8rem; color:var(--gray); text-decoration:none;">Iniciar sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" style="font-size:0.8rem; color:var(--orange); text-decoration:none;">Registrarse</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </footer>

</body>
</html>