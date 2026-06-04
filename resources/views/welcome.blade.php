<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PetHome') }} — Encuentra tu compañero ideal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange:      #E8621A;
            --orange-lt:   #FAE8D8;
            --orange-md:   #F5C4A0;
            --orange-dk:   #C9531A;
            --cream:       #FBF7F2;
            --warm-white:  #FFFFFF;
            --charcoal:    #1E1A17;
            --gray:        #7A746E;
            --gray-lt:     #C4BDB6;
            --gray-xlt:    #EDE7DF;
            --mint:        #3D8C72;
            --mint-lt:     #D4EDE5;
            --radius-sm:   6px;
            --radius-md:   16px;
            --radius-lg:   32px;
            --radius-pill: 999px;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--cream);
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ─── NOISE TEXTURE overlay (subtle grain) ─── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            opacity: 0.025;
            pointer-events: none;
            z-index: 0;
        }

        /* ─── NAV ─── */
        nav.top {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 64px;
            background: rgba(251,247,242,0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(196,189,182,0.25);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--charcoal);
        }

        .nav-logo .paw-badge {
            width: 36px; height: 36px;
            background: var(--charcoal);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .nav-logo:hover .paw-badge { background: var(--orange); }

        .nav-logo .paw-badge svg {
            width: 20px; height: 20px;
            fill: white;
        }

        .nav-logo span {
            font-family: 'DM Serif Display', serif;
            font-size: 1.2rem;
            letter-spacing: -0.01em;
        }

        .nav-cta {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-nav {
            padding: 9px 22px;
            border-radius: var(--radius-pill);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-nav-ghost {
            background: transparent;
            color: var(--gray);
            border: 1.5px solid var(--gray-xlt);
        }
        .btn-nav-ghost:hover {
            border-color: var(--orange-md);
            color: var(--charcoal);
            background: var(--orange-lt);
        }

        .btn-nav-solid {
            background: var(--charcoal);
            color: white;
            border: 1.5px solid var(--charcoal);
        }
        .btn-nav-solid:hover {
            background: var(--orange);
            border-color: var(--orange);
            transform: translateY(-1px);
        }

        /* ─── HERO ─── */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-rows: 1fr auto;
            padding: 64px 0 0;
            position: relative;
            overflow: hidden;
        }

        /* Big decorative blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(80px);
        }
        .blob-1 {
            width: 620px; height: 620px;
            top: -200px; right: -180px;
            background: radial-gradient(circle, #FAE8D8 0%, transparent 65%);
            animation: blobFloat 10s ease-in-out infinite;
        }
        .blob-2 {
            width: 480px; height: 480px;
            bottom: -100px; left: -140px;
            background: radial-gradient(circle, var(--mint-lt) 0%, transparent 65%);
            animation: blobFloat 13s ease-in-out infinite reverse;
        }
        .blob-3 {
            width: 260px; height: 260px;
            top: 40%; left: 50%;
            background: radial-gradient(circle, #FAE8D8 0%, transparent 65%);
            animation: blobFloat 8s ease-in-out infinite 3s;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            50%       { transform: translate(20px, -30px) scale(1.04); }
        }

        /* Scattered paw prints — decorative background */
        .paw-field {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .paw-field .paw-dot {
            position: absolute;
            opacity: 0.055;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 4rem 2rem 3rem;
            position: relative;
            z-index: 1;
        }

        /* Eyebrow tag */
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px 5px 8px;
            border-radius: var(--radius-pill);
            background: var(--warm-white);
            border: 1px solid var(--gray-xlt);
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--gray);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 2rem;
            animation: fadeUp 0.7s ease both;
        }

        .eyebrow-dot {
            width: 22px; height: 22px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .eyebrow-dot svg {
            width: 12px; height: 12px;
            fill: white;
        }

        .hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(3rem, 7vw, 5.6rem);
            font-weight: 400;
            line-height: 1.05;
            letter-spacing: -0.025em;
            color: var(--charcoal);
            max-width: 720px;
            margin-bottom: 1.5rem;
            animation: fadeUp 0.7s 0.12s ease both;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--orange);
        }

        .hero h1 .line-accent {
            display: inline-block;
            position: relative;
        }

        /* Underline brush stroke on last word */
        .hero h1 .line-accent::after {
            content: '';
            position: absolute;
            left: 0; bottom: -4px;
            width: 100%; height: 3px;
            background: var(--orange);
            border-radius: 2px;
            transform-origin: left;
            animation: drawLine 0.6s 0.8s ease both;
        }

        @keyframes drawLine {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }

        .hero-sub {
            font-size: 1.05rem;
            color: var(--gray);
            max-width: 440px;
            margin: 0 auto 2.5rem;
            font-weight: 300;
            line-height: 1.75;
            animation: fadeUp 0.7s 0.22s ease both;
        }

        /* ─── HERO PHRASES TICKER ─── */
        .hero-phrases {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-bottom: 2.8rem;
            animation: fadeUp 0.7s 0.32s ease both;
        }

        .phrase-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .phrase-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 16px;
            border-radius: var(--radius-pill);
            font-size: 0.85rem;
            font-weight: 400;
            color: var(--gray);
            background: var(--warm-white);
            border: 1px solid var(--gray-xlt);
            white-space: nowrap;
            transition: all 0.2s;
        }

        .phrase-pill:hover {
            border-color: var(--orange-md);
            color: var(--charcoal);
            background: var(--orange-lt);
            transform: translateY(-2px);
        }

        .phrase-pill .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .dot-orange { background: var(--orange); }
        .dot-mint   { background: var(--mint); }
        .dot-warm   { background: #D4B896; }

        /* ─── MAIN CTA ─── */
        .hero-action {
            animation: fadeUp 0.7s 0.42s ease both;
        }

        .cta-pair {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            padding: 15px 36px;
            border-radius: var(--radius-pill);
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .btn-cta-orange {
            background: var(--orange);
            color: white;
            box-shadow: 0 4px 20px rgba(232,98,26,0.25);
        }
        .btn-cta-orange:hover {
            background: var(--orange-dk);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(232,98,26,0.35);
        }

        .btn-cta-outline {
            background: transparent;
            color: var(--charcoal);
            border: 1.5px solid var(--gray-lt) !important;
        }
        .btn-cta-outline:hover {
            border-color: var(--charcoal) !important;
            transform: translateY(-2px);
        }

        .btn-cta svg {
            width: 18px; height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            transition: transform 0.2s;
        }
        .btn-cta:hover svg { transform: translateX(3px); }

        /* ─── DIVIDER MARQUEE ─── */
        .marquee-wrap {
            width: 100%;
            overflow: hidden;
            border-top: 1px solid rgba(196,189,182,0.3);
            border-bottom: 1px solid rgba(196,189,182,0.3);
            background: var(--charcoal);
            padding: 14px 0;
            position: relative;
            z-index: 1;
        }

        .marquee-track {
            display: flex;
            gap: 0;
            animation: marquee 28s linear infinite;
            white-space: nowrap;
        }

        .marquee-item {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0 2.5rem;
            font-family: 'DM Serif Display', serif;
            font-style: italic;
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
        }

        .marquee-item .sep {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--orange);
            flex-shrink: 0;
        }

        @keyframes marquee {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        /* ─── SECTION COMMON ─── */
        .section {
            max-width: 1080px;
            margin: 0 auto;
            padding: 7rem 2rem;
            position: relative;
            z-index: 1;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.73rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 1.2rem;
        }

        .section-tag::before {
            content: '';
            display: block;
            width: 20px; height: 1.5px;
            background: var(--orange);
            border-radius: 2px;
        }

        .section-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 400;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--charcoal);
            max-width: 540px;
            margin-bottom: 4rem;
        }

        /* ─── HOW IT WORKS ─── */
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .step-card {
            background: var(--warm-white);
            border: 1px solid var(--gray-xlt);
            border-radius: var(--radius-md);
            padding: 2.25rem 1.75rem;
            position: relative;
            transition: transform 0.25s, box-shadow 0.25s;
            overflow: hidden;
        }

        .step-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--orange-lt) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .step-card:hover::before { opacity: 1; }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(30,26,23,0.09);
        }

        .step-num {
            font-family: 'DM Serif Display', serif;
            font-size: 3.5rem;
            color: var(--orange-md);
            line-height: 1;
            margin-bottom: 1.25rem;
            position: relative;
        }

        .step-card h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 0.6rem;
            color: var(--charcoal);
            position: relative;
        }

        .step-card p {
            font-size: 0.875rem;
            color: var(--gray);
            line-height: 1.65;
            position: relative;
        }

        /* ─── QUOTE STRIP ─── */
        .quote-strip {
            background: var(--orange);
            padding: 5rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .quote-strip::before {
            content: '"';
            position: absolute;
            top: -40px; left: 40px;
            font-family: 'DM Serif Display', serif;
            font-size: 18rem;
            color: rgba(255,255,255,0.08);
            line-height: 1;
            pointer-events: none;
        }

        .quote-inner {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .quote-inner blockquote {
            font-family: 'DM Serif Display', serif;
            font-style: italic;
            font-size: clamp(1.6rem, 3vw, 2.4rem);
            color: white;
            line-height: 1.35;
            margin-bottom: 1.5rem;
            letter-spacing: -0.01em;
        }

        .quote-inner cite {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.65);
            font-style: normal;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-weight: 500;
        }

        /* ─── ROLES ─── */
        .roles {
            background: var(--charcoal);
            padding: 7rem 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Subtle grid pattern */
        .roles::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .roles-inner {
            max-width: 1080px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .roles .section-tag { color: var(--orange-md); }
        .roles .section-tag::before { background: var(--orange-md); }

        .roles .section-title {
            color: white;
        }

        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .role-card {
            border-radius: var(--radius-md);
            padding: 3rem 2.25rem;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }

        .role-card.adopter { background: var(--orange); }
        .role-card.rescuer { background: var(--mint); }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: var(--radius-pill);
            background: rgba(255,255,255,0.15);
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.8);
            margin-bottom: 1.25rem;
        }

        .role-pill .role-icon {
            width: 14px; height: 14px;
            fill: white;
        }

        .role-card h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.75rem;
            font-weight: 400;
            color: white;
            margin-bottom: 0.875rem;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .role-card > p {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.75);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .role-features {
            list-style: none;
            margin-bottom: 2.25rem;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .role-features li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.85);
        }

        .role-features li::before {
            content: '';
            width: 16px; height: 16px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            flex-shrink: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='10' height='8' viewBox='0 0 10 8' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 4l2.5 2.5L9 1' stroke='white' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
        }

        .btn-role {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            border-radius: var(--radius-pill);
            background: white;
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }
        .btn-role:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .btn-role svg {
            width: 16px; height: 16px;
            stroke: var(--charcoal);
            fill: none;
            stroke-width: 2;
            transition: transform 0.2s;
        }
        .btn-role:hover svg { transform: translateX(4px); }

        /* Decorative large paw */
        .role-deco {
            position: absolute;
            bottom: -30px; right: -30px;
            width: 140px; height: 140px;
            opacity: 0.1;
            fill: white;
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--cream);
            border-top: 1px solid rgba(196,189,182,0.35);
            padding: 3rem 2.5rem;
            position: relative;
            z-index: 1;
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

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--charcoal);
        }

        .footer-logo span {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
        }

        .footer-logo svg {
            width: 18px; height: 18px;
            fill: var(--orange);
        }

        footer p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        footer .footer-link {
            font-size: 0.8rem;
            color: var(--orange);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        footer .footer-link:hover { opacity: 0.7; }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Scroll-triggered reveal */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 640px) {
            nav.top { padding: 0 1.25rem; }
            .hero-content { padding: 3rem 1.25rem 2rem; }
            .phrase-row { gap: 7px; }
            .phrase-pill { font-size: 0.78rem; padding: 6px 12px; }
            .section { padding: 5rem 1.25rem; }
            .roles { padding: 5rem 1.25rem; }
            .footer-inner { flex-direction: column; text-align: center; }
            .quote-strip { padding: 3.5rem 1.25rem; }
        }
    </style>
</head>
<body>

    {{-- ── NAVIGATION ── --}}
    <nav class="top">
        <a href="/" class="nav-logo">
            <div class="paw-badge">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
                </svg>
            </div>
            <span>{{ config('app.name', 'PetHome') }}</span>
        </a>

        @if (Route::has('login'))
            <div class="nav-cta">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-nav btn-nav-solid">Mi panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn-nav btn-nav-ghost">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-nav btn-nav-solid">Únete</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    {{-- ── HERO ── --}}
    <section class="hero">

        {{-- Background blobs --}}
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        {{-- Scattered paw prints --}}
        <div class="paw-field" aria-hidden="true">
            <svg class="paw-dot" style="width:40px;top:18%;left:8%;" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--orange)"/></svg>
            <svg class="paw-dot" style="width:28px;top:72%;left:12%;transform:rotate(25deg);" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--mint)"/></svg>
            <svg class="paw-dot" style="width:50px;top:30%;right:7%;transform:rotate(-15deg);" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--orange)"/></svg>
            <svg class="paw-dot" style="width:22px;top:82%;right:15%;transform:rotate(40deg);" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--charcoal)"/></svg>
            <svg class="paw-dot" style="width:34px;top:55%;left:3%;transform:rotate(-30deg);" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--mint)"/></svg>
            <svg class="paw-dot" style="width:44px;top:10%;right:25%;transform:rotate(10deg);" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z" fill="var(--orange)"/></svg>
        </div>

        <div class="hero-content">
            <div class="eyebrow">
                <div class="eyebrow-dot">
                    <svg viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                </div>
                Portal de Adopción
            </div>

            <h1>
                Cada mascota merece<br>
                un <em>hogar con <span class="line-accent">amor</span></em>
            </h1>

            <p class="hero-sub">
                Conectamos rescatistas apasionados con familias que están listas para dar un nuevo comienzo.
            </p>

            {{-- Phrase pills --}}
            <div class="hero-phrases">
                <div class="phrase-row">
                    <span class="phrase-pill"><span class="dot dot-orange"></span> "Adoptar es la decisión más noble"</span>
                    <span class="phrase-pill"><span class="dot dot-mint"></span> "Cada huellazo cuenta"</span>
                </div>
                <div class="phrase-row">
                    <span class="phrase-pill"><span class="dot dot-warm"></span> "Salvar una vida te cambia la tuya"</span>
                    <span class="phrase-pill"><span class="dot dot-orange"></span> "Un hogar, una nueva historia"</span>
                    <span class="phrase-pill"><span class="dot dot-mint"></span> "Amor incondicional garantizado"</span>
                </div>
            </div>

            <div class="hero-action">
                <div class="cta-pair">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-cta btn-cta-orange">
                            Comenzar ahora
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <a href="#como-funciona" class="btn-cta btn-cta-outline">Ver cómo funciona</a>
                </div>
            </div>
        </div>

        {{-- Marquee divider --}}
        <div class="marquee-wrap">
            <div class="marquee-track">
                {{-- Duplicated for seamless loop --}}
                <span class="marquee-item"><span class="sep"></span> Adopta con amor</span>
                <span class="marquee-item"><span class="sep"></span> Rescata con propósito</span>
                <span class="marquee-item"><span class="sep"></span> Cada vida importa</span>
                <span class="marquee-item"><span class="sep"></span> Cambia una historia</span>
                <span class="marquee-item"><span class="sep"></span> Huellas que transforman</span>
                <span class="marquee-item"><span class="sep"></span> Tu familia te espera</span>
                <span class="marquee-item"><span class="sep"></span> Juntos somos más</span>
                <span class="marquee-item"><span class="sep"></span> Adopta con amor</span>
                <span class="marquee-item"><span class="sep"></span> Rescata con propósito</span>
                <span class="marquee-item"><span class="sep"></span> Cada vida importa</span>
                <span class="marquee-item"><span class="sep"></span> Cambia una historia</span>
                <span class="marquee-item"><span class="sep"></span> Huellas que transforman</span>
                <span class="marquee-item"><span class="sep"></span> Tu familia te espera</span>
                <span class="marquee-item"><span class="sep"></span> Juntos somos más</span>
            </div>
        </div>

    </section>

    {{-- ── HOW IT WORKS ── --}}
    <section class="section" id="como-funciona">
        <p class="section-tag">¿Cómo funciona?</p>
        <h2 class="section-title">Simple, rápido<br>y lleno de amor</h2>

        <div class="steps">
            <div class="step-card reveal">
                <div class="step-num">01</div>
                <h3>Crea tu perfil</h3>
                <p>Elige tu rol — adoptante o rescatista. Cuéntanos sobre ti en menos de 2 minutos.</p>
            </div>
            <div class="step-card reveal" style="transition-delay:0.1s">
                <div class="step-num">02</div>
                <h3>Explora o publica</h3>
                <p>Navega perfiles de mascotas o publica a los animales que rescataste con fotos y su historia.</p>
            </div>
            <div class="step-card reveal" style="transition-delay:0.2s">
                <div class="step-num">03</div>
                <h3>Conéctate</h3>
                <p>Cuando encuentres una coincidencia, manda una solicitud al rescatista y coordina el proceso juntos.</p>
            </div>
            <div class="step-card reveal" style="transition-delay:0.3s">
                <div class="step-num">04</div>
                <h3>¡Nuevo hogar!</h3>
                <p>La mascota llega a su familia. Tú hiciste posible esta historia de amor.</p>
            </div>
        </div>
    </section>

    {{-- ── QUOTE STRIP ── --}}
    <div class="quote-strip">
        <div class="quote-inner">
            <blockquote>"Hasta que no hayas amado a un animal, una parte de tu alma permanece dormida."</blockquote>
            <cite>— Anatole France</cite>
        </div>
    </div>

    {{-- ── ROLES ── --}}
    <section class="roles" id="roles">
        <div class="roles-inner">
            <p class="section-tag">Únete a la comunidad</p>
            <h2 class="section-title">¿Cuál es tu rol?</h2>

            <div class="roles-grid">

                {{-- Adoptante --}}
                <div class="role-card adopter reveal">
                    <div class="role-pill">
                        <svg class="role-icon" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                        Adoptante
                    </div>
                    <h3>Quiero adoptar una mascota</h3>
                    <p>Encuentra al perro o gato que lleva tu nombre. Explora cientos de mascotas buscando un hogar lleno de amor.</p>
                    <ul class="role-features">
                        <li>Explora perfiles con fotos y personalidad</li>
                        <li>Filtra por especie, edad y tamaño</li>
                        <li>Contacta directamente al rescatista</li>
                        <li>Seguimiento de tu proceso de adopción</li>
                    </ul>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-role">
                            Comenzar como adoptante
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <svg class="role-deco" viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                </div>

                {{-- Rescatista --}}
                <div class="role-card rescuer reveal" style="transition-delay:0.15s">
                    <div class="role-pill">
                        <svg class="role-icon" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        Rescatista
                    </div>
                    <h3>Soy rescatista y quiero ayudar</h3>
                    <p>Gestiona tus animales rescatados, publica sus historias y encuéntrales una familia responsable y amorosa.</p>
                    <ul class="role-features">
                        <li>Publica mascotas con fotos e historias</li>
                        <li>Gestiona solicitudes de adopción</li>
                        <li>Dashboard con métricas de impacto</li>
                        <li>Comunidad de rescatistas activos</li>
                    </ul>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-role">
                            Comenzar como rescatista
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                    <svg class="role-deco" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </div>

            </div>
        </div>
    </section>

    {{-- ── FOOTER ── --}}
    <footer>
        <div class="footer-inner">
            <a href="/" class="footer-logo">
                <svg viewBox="0 0 24 24"><path d="M12 14c-2.67 0-5 1.67-6 4h12c-1-2.33-3.33-4-6-4zm-5-4c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm10 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-5-2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/></svg>
                <span>{{ config('app.name', 'PetHome') }}</span>
            </a>
            <p>Hecho con amor para las mascotas que esperan su hogar. 🐾</p>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="footer-link">Mi panel →</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="footer-link">Únete gratis →</a>
                    @endif
                @endauth
            @endif
        </div>
    </footer>

    <script>
        // Scroll reveal
        const reveals = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => io.observe(el));
    </script>

</body>
</html>