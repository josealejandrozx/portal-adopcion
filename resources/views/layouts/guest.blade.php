<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Huellas') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --orange:      #E8621A;
            --orange-light:#F07A38;
            --orange-pale: #FDE8D8;
            --cream:       #FBF7F2;
            --cream-dark:  #F3EDE4;
            --carbon:      #1E1A17;
            --carbon-soft: #3D3530;
            --muted:       #9C8E86;
            --mint:        #6BBF96;
            --mint-pale:   #E0F4EB;
            --border:      #EDE6DC;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--carbon);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ── Left decorative panel ── */
        .auth-panel {
            display: none;
            width: 44%;
            flex-shrink: 0;
            background: var(--carbon);
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .auth-panel { display: flex; flex-direction: column; justify-content: space-between; padding: 48px; }
        }

        /* Warm gradient overlay */
        .auth-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 80%, rgba(232,98,26,0.35) 0%, transparent 70%),
                radial-gradient(ellipse 50% 40% at 80% 20%, rgba(107,191,150,0.12) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Scattered paw prints */
        .auth-panel .paws {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .paw {
            position: absolute;
            opacity: 0.07;
        }

        .auth-panel .panel-logo {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-logo-icon {
            width: 42px;
            height: 42px;
            background: var(--orange);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .panel-logo-icon svg { width: 22px; height: 22px; fill: white; }

        .panel-logo-text {
            font-family: 'DM Serif Display', serif;
            font-style: italic;
            font-size: 1.4rem;
            color: white;
            letter-spacing: -0.01em;
        }

        .panel-logo-text span { color: var(--orange-light); }

        /* Panel content */
        .panel-content {
            position: relative;
            z-index: 1;
        }

        .panel-content .panel-tagline {
            font-family: 'DM Serif Display', serif;
            font-style: italic;
            font-size: 2.6rem;
            line-height: 1.15;
            color: white;
            margin-bottom: 20px;
        }

        .panel-content .panel-tagline em {
            font-style: normal;
            color: var(--orange-light);
        }

        .panel-content .panel-sub {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.5);
            line-height: 1.6;
            max-width: 280px;
        }

        /* Stats row */
        .panel-stats {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 28px;
        }

        .stat-item .stat-number {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            color: white;
        }

        .stat-item .stat-label {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-top: 2px;
        }

        .stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.1);
        }

        /* ── Right form area ── */
        .auth-form-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            overflow-y: auto;
            background: var(--cream);
            position: relative;
        }

        /* Subtle paw watermark top-right */
        .auth-form-area::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 200px;
            height: 200px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cellipse cx='50' cy='65' rx='22' ry='18' fill='%23E8621A' opacity='0.06'/%3E%3Cellipse cx='28' cy='40' rx='10' ry='12' fill='%23E8621A' opacity='0.06'/%3E%3Cellipse cx='72' cy='40' rx='10' ry='12' fill='%23E8621A' opacity='0.06'/%3E%3Cellipse cx='18' cy='20' rx='7' ry='9' fill='%23E8621A' opacity='0.06'/%3E%3Cellipse cx='82' cy='20' rx='7' ry='9' fill='%23E8621A' opacity='0.06'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            pointer-events: none;
        }

        /* Mobile-only logo */
        .mobile-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
            animation: fadeUp 0.5s ease both;
        }

        @media (min-width: 1024px) {
            .mobile-logo { display: none; }
        }

        .mobile-logo-icon {
            width: 36px;
            height: 36px;
            background: var(--orange);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-logo-icon svg { width: 20px; height: 20px; fill: white; }

        .mobile-logo-text {
            font-family: 'DM Serif Display', serif;
            font-style: italic;
            font-size: 1.2rem;
            color: var(--carbon);
        }

        .mobile-logo-text span { color: var(--orange); }

        /* Card */
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 4px 24px rgba(30,26,23,0.07);
            position: relative;
            z-index: 1;
            animation: fadeUp 0.5s ease 0.1s both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Orange accent line at top of card */
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 32px; right: 32px;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--orange-light));
            border-radius: 0 0 4px 4px;
        }

        /* Slot content — override Breeze defaults */
        .auth-card :where(h2, .auth-card-title) {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            color: var(--carbon);
            margin-bottom: 6px;
        }

        .auth-card :where(p.text-sm.text-gray-600) {
            font-size: 0.875rem;
            color: var(--muted);
            margin-bottom: 20px;
        }

        /* Inputs */
        .auth-card input[type="text"],
        .auth-card input[type="email"],
        .auth-card input[type="password"] {
            width: 100%;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--carbon);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }

        .auth-card input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px var(--orange-pale);
            background: white;
        }

        /* Labels */
        .auth-card label {
            display: block;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--carbon-soft);
            margin-bottom: 6px;
            letter-spacing: 0.01em;
        }

        /* Primary button */
        .auth-card button[type="submit"],
        .auth-card .btn-primary {
            background: var(--orange);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 2px 8px rgba(232,98,26,0.25);
        }

        .auth-card button[type="submit"]:hover {
            background: var(--orange-light);
            box-shadow: 0 4px 16px rgba(232,98,26,0.35);
            transform: translateY(-1px);
        }

        .auth-card button[type="submit"]:active {
            transform: translateY(0);
        }

        /* Links */
        .auth-card a {
            color: var(--orange);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.15s;
        }

        .auth-card a:hover {
            color: var(--orange-light);
            text-decoration: underline;
        }

        /* Checkbox */
        .auth-card input[type="checkbox"] {
            accent-color: var(--orange);
            width: 15px;
            height: 15px;
        }

        /* Error messages */
        .auth-card .text-red-600,
        .auth-card [class*="error"] {
            color: #C0392B;
            font-size: 0.8rem;
            margin-top: 4px;
        }

        /* Status / success */
        .auth-card .text-green-600 {
            color: #3A8F66;
        }
    </style>
</head>
<body>

    {{-- ── Left decorative panel ── --}}
    <aside class="auth-panel">

        {{-- Scattered paw prints --}}
        <div class="paws">
            <svg class="paw" style="width:90px;top:15%;left:10%;" viewBox="0 0 100 100"><ellipse cx="50" cy="65" rx="22" ry="18" fill="white"/><ellipse cx="28" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="72" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="18" cy="20" rx="7" ry="9" fill="white"/><ellipse cx="82" cy="20" rx="7" ry="9" fill="white"/></svg>
            <svg class="paw" style="width:55px;top:38%;right:12%;transform:rotate(30deg);" viewBox="0 0 100 100"><ellipse cx="50" cy="65" rx="22" ry="18" fill="white"/><ellipse cx="28" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="72" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="18" cy="20" rx="7" ry="9" fill="white"/><ellipse cx="82" cy="20" rx="7" ry="9" fill="white"/></svg>
            <svg class="paw" style="width:40px;bottom:22%;left:30%;transform:rotate(-15deg);" viewBox="0 0 100 100"><ellipse cx="50" cy="65" rx="22" ry="18" fill="white"/><ellipse cx="28" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="72" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="18" cy="20" rx="7" ry="9" fill="white"/><ellipse cx="82" cy="20" rx="7" ry="9" fill="white"/></svg>
            <svg class="paw" style="width:70px;bottom:8%;right:8%;transform:rotate(20deg);opacity:0.04;" viewBox="0 0 100 100"><ellipse cx="50" cy="65" rx="22" ry="18" fill="white"/><ellipse cx="28" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="72" cy="40" rx="10" ry="12" fill="white"/><ellipse cx="18" cy="20" rx="7" ry="9" fill="white"/><ellipse cx="82" cy="20" rx="7" ry="9" fill="white"/></svg>
        </div>

        {{-- Logo --}}
        <div class="panel-logo">
            <div class="panel-logo-icon">
                <svg viewBox="0 0 24 24"><ellipse cx="12" cy="16" rx="5.5" ry="4.5"/><ellipse cx="6.5" cy="10.5" rx="2.5" ry="3"/><ellipse cx="17.5" cy="10.5" rx="2.5" ry="3"/><ellipse cx="4" cy="5" rx="2" ry="2.5"/><ellipse cx="20" cy="5" rx="2" ry="2.5"/></svg>
            </div>
            <span class="panel-logo-text">Hue<span>llas</span></span>
        </div>

        {{-- Tagline --}}
        <div class="panel-content">
            <h2 class="panel-tagline">
                Cada <em>huella</em><br>cuenta una<br>historia de amor.
            </h2>
            <p class="panel-sub">
                Conectamos mascotas rescatadas con familias que las esperan. Un hogar para cada uno.
            </p>
        </div>

        {{-- Stats --}}
        <div class="panel-stats">
            <div class="stat-item">
                <div class="stat-number">entra</div>
                <div class="stat-label"></div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-number">adopta o publica</div>
                <div class="stat-label"></div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-number">ayuda a un animalito</div>
                <div class="stat-label"></div>
            </div>
        </div>

    </aside>

    {{-- ── Right: form area ── --}}
    <main class="auth-form-area">

        {{-- Mobile logo (hidden on desktop) --}}
        <div class="mobile-logo">
            <div class="mobile-logo-icon">
                <svg viewBox="0 0 24 24"><ellipse cx="12" cy="16" rx="5.5" ry="4.5"/><ellipse cx="6.5" cy="10.5" rx="2.5" ry="3"/><ellipse cx="17.5" cy="10.5" rx="2.5" ry="3"/><ellipse cx="4" cy="5" rx="2" ry="2.5"/><ellipse cx="20" cy="5" rx="2" ry="2.5"/></svg>
            </div>
            <span class="mobile-logo-text">Hue<span>llas</span></span>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>

    </main>

</body>
</html>