<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#05070a">
    <title>Configuración inicial | Sistema de Pagos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        @property --hue { syntax: '<number>'; inherits: true; initial-value: 182; }
        @property --sat { syntax: '<percentage>'; inherits: true; initial-value: 88%; }

        :root {
            --hue: 182;             /* turquesa para el registro */
            --sat: 88%;
            --a: hsl(var(--hue) var(--sat) 62%);
            --a-strong: hsl(var(--hue) var(--sat) 52%);
            --a-soft: hsl(var(--hue) var(--sat) 62% / .16);
            --a-line: hsl(var(--hue) var(--sat) 62% / .38);
            --bg: #05070a;
            --muted: #7d8a90;
            --serif: 'Playfair Display', Georgia, 'Times New Roman', serif;
            --sans: 'Inter', 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
            transition: --hue .7s ease, --sat .7s ease;
        }
        html.off { --sat: 0%; }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { -webkit-text-size-adjust: 100%; background: var(--bg); }

        body {
            position: relative;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: calc(26px + env(safe-area-inset-top, 0px)) 18px calc(32px + env(safe-area-inset-bottom, 0px));
            font-family: var(--sans);
            color: #e7ecee;
            background: var(--bg);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(420px 360px at 50% 26%, hsl(var(--hue) var(--sat) 50% / .16), transparent 70%),
                radial-gradient(520px 420px at 90% 0%, hsl(var(--hue) var(--sat) 50% / .07), transparent 70%);
        }
        @media (min-width: 860px) {
            body::before {
                background:
                    radial-gradient(520px 480px at 27% 52%, hsl(var(--hue) var(--sat) 50% / .16), transparent 70%),
                    radial-gradient(520px 420px at 90% 0%, hsl(var(--hue) var(--sat) 50% / .07), transparent 70%);
            }
        }

        .title, .stage { position: relative; z-index: 1; }

        /* ---------- Título ---------- */
        .title { text-align: center; }
        .title h1 {
            font-family: var(--serif);
            font-weight: 500;
            font-size: clamp(26px, 6.5vw, 36px);
            letter-spacing: .04em;
            color: var(--a);
        }
        .title .sub {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-top: 8px;
            font-size: 11px;
            letter-spacing: .28em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .title .sub::before, .title .sub::after {
            content: "";
            width: clamp(24px, 9vw, 64px);
            height: 1px;
            background: rgba(255, 255, 255, .14);
        }

        /* ---------- Escenario ---------- */
        .stage {
            width: 100%;
            max-width: 980px;
            flex: 1;
            display: grid;
            grid-template-columns: 1fr;
            justify-items: center;
            align-content: center;
            gap: 6px;
            margin-top: 10px;
        }

        .lamp-wrap { width: min(190px, 50vw); text-align: center; }
        .lamp { display: block; width: 100%; height: auto; overflow: visible; }
        .lamp-hint { margin-top: 2px; font-size: 12px; color: var(--muted); }

        .lamp .metal { fill: #0b0f12; }
        .lamp .metal-line { stroke: #0b0f12; fill: none; stroke-linecap: round; }
        .lamp .metal-hi { stroke: #1d262b; fill: none; stroke-linecap: round; }
        .lamp .glow-stroke { stroke: var(--a); fill: none; }
        .lamp .rim { filter: drop-shadow(0 0 5px var(--a)); }
        .lamp .cone, .lamp .pool, .lamp .bulb { transition: opacity .5s ease; }
        html.off .lamp .cone, html.off .lamp .pool, html.off .lamp .bulb { opacity: 0; }
        html.off .lamp .rim { filter: none; }

        .cord { cursor: pointer; transition: transform .12s ease-out; outline: none; }
        .cord.pulled { transform: translateY(16px); }
        .cord:focus-visible .cord-ring { stroke-width: 4; }
        .cord-ring { fill: var(--bg); stroke: var(--a); stroke-width: 2.5; }

        /* ---------- Tarjeta ---------- */
        .card {
            position: relative;
            width: 100%;
            max-width: 420px;
            padding: 24px 20px 22px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, .08);
            background: linear-gradient(180deg, rgba(19, 24, 27, .88), rgba(10, 13, 15, .92));
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, .55), 0 0 60px -22px var(--a-line);
        }
        .card::before {
            content: "";
            position: absolute;
            top: -1px; left: 18%; right: 18%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--a), transparent);
        }

        .eyebrow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .24em;
            text-transform: uppercase;
            color: var(--a);
        }
        .eyebrow i {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--a);
            box-shadow: 0 0 9px var(--a);
        }

        .card h2 {
            margin-top: 10px;
            font-family: var(--serif);
            font-weight: 500;
            font-size: 36px;
            line-height: 1.1;
            color: #fff;
        }
        .lead { margin-top: 8px; font-size: 14px; line-height: 1.5; color: var(--muted); }

        .tabs {
            display: flex;
            gap: 24px;
            margin-top: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }
        .tab {
            position: relative;
            padding: 12px 0;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
        }
        .tab:hover { color: #cfd8dc; }
        .tab.active { color: #fff; }
        .tab.active::after {
            content: "";
            position: absolute;
            left: 0; right: 0; bottom: -1px;
            height: 2px;
            border-radius: 2px;
            background: var(--a);
        }

        .alert {
            margin-top: 18px;
            padding: 11px 13px;
            border-radius: 10px;
            border-left: 3px solid;
            font-size: 13.5px;
            line-height: 1.45;
        }
        .alert-error { background: rgba(239, 68, 68, .12); color: #fca5a5; border-color: #ef4444; }
        .alert-success { background: rgba(34, 197, 94, .12); color: #86efac; border-color: #22c55e; }

        form { margin-top: 18px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: 600; color: #cdd6da; }

        .control { position: relative; }
        .control .ic {
            position: absolute;
            left: 14px; top: 50%;
            width: 16px; height: 16px;
            transform: translateY(-50%);
            color: #66737a;
            pointer-events: none;
        }
        .control input {
            width: 100%;
            height: 50px;
            padding: 0 14px 0 42px;
            font: inherit;
            font-size: 16px; /* evita zoom en iOS */
            color: #eef3f5;
            background: #0a0e10;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 12px;
            transition: border-color .15s, box-shadow .15s;
        }
        .control input::placeholder { color: #5b676d; }
        .control input:hover { border-color: rgba(255, 255, 255, .18); }
        .control input:focus { outline: none; border-color: var(--a); box-shadow: 0 0 0 4px var(--a-soft); }
        .control input:-webkit-autofill {
            -webkit-text-fill-color: #eef3f5;
            box-shadow: 0 0 0 1000px #0a0e10 inset;
            caret-color: #eef3f5;
        }
        .control.has-toggle input { padding-right: 50px; }

        .toggle {
            position: absolute;
            top: 50%; right: 5px;
            width: 40px; height: 40px;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #66737a;
            cursor: pointer;
        }
        .toggle:hover { color: #e7ecee; }
        .toggle:focus-visible { outline: 2px solid var(--a); }
        .toggle svg { width: 18px; height: 18px; }
        .toggle .icon-hide { display: none; }
        .toggle[aria-pressed="true"] .icon-show { display: none; }
        .toggle[aria-pressed="true"] .icon-hide { display: block; }

        .check {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin-bottom: 8px;
            font-size: 14px;
            color: #9aa7ad;
            cursor: pointer;
        }
        .check input {
            appearance: none;
            -webkit-appearance: none;
            flex: none;
            width: 19px; height: 19px;
            display: grid;
            place-items: center;
            border: 1.5px solid #4a565c;
            border-radius: 6px;
            background: #0a0e10;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .check input::after {
            content: "";
            width: 9px; height: 5px;
            border-left: 2px solid #0b0d0f;
            border-bottom: 2px solid #0b0d0f;
            transform: rotate(-45deg) translate(1px, -1px);
            opacity: 0;
        }
        .check input:checked { background: var(--a); border-color: var(--a); }
        .check input:checked::after { opacity: 1; }
        .check input:focus-visible { outline: 2px solid var(--a); outline-offset: 2px; }

        .btn {
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 12px;
            font: inherit;
            font-size: 16px;
            font-weight: 700;
            color: #0b0d0f;
            cursor: pointer;
            background: linear-gradient(180deg, var(--a), var(--a-strong));
            box-shadow: 0 10px 26px -10px var(--a), inset 0 1px 0 rgba(255, 255, 255, .4);
            transition: filter .15s, transform .05s;
        }
        .btn:hover { filter: brightness(1.07); }
        .btn:active { transform: translateY(1px); }
        .btn:focus-visible { outline: 3px solid var(--a-line); outline-offset: 3px; }
        .btn[disabled] { opacity: .7; cursor: progress; }

        .setup {
            margin-top: 18px;
            padding: 14px;
            border: 1px dashed rgba(255, 255, 255, .16);
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #9aa7ad;
        }
        .setup a { display: inline-block; margin-top: 6px; padding: 4px 0; color: var(--a); font-weight: 600; text-decoration: none; }
        .setup a:hover { text-decoration: underline; }


        .notice {
            display: flex;
            gap: 11px;
            align-items: flex-start;
            margin-top: 18px;
            padding: 12px 13px;
            border-radius: 12px;
            border: 1px solid var(--a-line);
            background: var(--a-soft);
            font-size: 13.5px;
            line-height: 1.5;
            color: #cfe0dc;
        }
        .notice svg { flex: none; width: 18px; height: 18px; margin-top: 1px; color: var(--a); }
        .alert-error ul { list-style: none; display: grid; gap: 3px; }
        .hint { font-weight: 400; color: var(--muted); }
        .btn { height: auto; min-height: 52px; padding: 12px 16px; line-height: 1.25; }
        .back-link { margin-top: 14px; text-align: center; font-size: 14px; }
        .back-link a { display: inline-block; padding: 10px 6px; color: var(--a); font-weight: 600; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }

        /* ---------- Escritorio ---------- */
        @media (min-width: 860px) {
            body { padding-top: calc(40px + env(safe-area-inset-top, 0px)); }
            .stage { grid-template-columns: 1fr 420px; gap: 56px; margin-top: 0; }
            .lamp-wrap { width: min(340px, 100%); }
            .card { padding: 28px 26px 26px; }
        }

        @media (prefers-reduced-motion: reduce) {
            :root, .cord, .lamp .cone, .lamp .pool, .lamp .bulb { transition: none !important; }
        }
    </style>
</head>
<body>
    <header class="title">
        <h1>SistemaPagos</h1>
        <div class="sub">Panel de administración</div>
    </header>

    <main class="stage">
        <div class="lamp-wrap">
            <svg class="lamp" viewBox="0 0 360 470" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="coneGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" style="stop-color:hsl(var(--hue) var(--sat) 62%);stop-opacity:.6"/>
                        <stop offset="1" style="stop-color:hsl(var(--hue) var(--sat) 62%);stop-opacity:0"/>
                    </linearGradient>
                    <linearGradient id="domeGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#1b2327"/>
                        <stop offset="1" stop-color="#070a0c"/>
                    </linearGradient>
                    <filter id="soft" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur stdDeviation="8"/></filter>
                </defs>

                <polygon class="cone" points="76,132 224,132 304,440 -4,440" fill="url(#coneGrad)"/>
                <ellipse class="pool" cx="150" cy="432" rx="150" ry="22" style="fill:var(--a);opacity:.28" filter="url(#soft)"/>

                <!-- base -->
                <ellipse class="metal" cx="150" cy="430" rx="72" ry="13"/>
                <ellipse class="glow-stroke" cx="150" cy="424" rx="13" ry="4.5" stroke-width="2"/>

                <!-- brazos -->
                <path class="metal-line" d="M150 424 L100 305" stroke-width="12"/>
                <path class="metal-hi" d="M147 420 L97 303" stroke-width="2.5"/>
                <path class="metal-line" d="M100 305 L146 140" stroke-width="12"/>
                <path class="metal-hi" d="M97 302 L143 138" stroke-width="2.5"/>
                <circle class="metal" cx="100" cy="305" r="10"/>
                <circle class="glow-stroke" cx="100" cy="305" r="10" stroke-width="2"/>

                <!-- cabeza -->
                <path d="M80 128 A70 62 0 0 1 220 128 Z" fill="url(#domeGrad)"/>
                <ellipse class="bulb" cx="150" cy="130" rx="68" ry="9" style="fill:var(--a);opacity:.55"/>
                <ellipse class="rim glow-stroke" cx="150" cy="128" rx="78" ry="13" stroke-width="3"/>

                <!-- cordón -->
                <g class="cord" id="cord" role="button" tabindex="0" aria-label="Tirar del cordón para cambiar el color de la lámpara">
                    <line x1="214" y1="134" x2="214" y2="232" stroke="#2b353a" stroke-width="2.5"/>
                    <circle class="cord-ring" cx="214" cy="242" r="9"/>
                    <circle cx="214" cy="242" r="24" fill="transparent"/>
                </g>
            </svg>
            <p class="lamp-hint">Tira del cordón para cambiar el color</p>
        </div>

        <section class="card">
            <div class="eyebrow"><span>Registro único</span><i></i></div>
            <h2>Crear administrador</h2>
            <p class="lead">Esta cuenta será la primera del sistema (usuario #1).</p>

            <nav class="tabs" aria-label="Acceso">
                <a class="tab" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="tab active" href="{{ route('register') }}" aria-current="page">Registro</a>
            </nav>

            <div class="notice">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>
                <span>Al completar el registro, esta pantalla se bloqueará automáticamente. Solo el administrador podrá crear nuevos usuarios.</span>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" id="auth-form">
                @csrf

                <div class="field">
                    <label for="name">Nombre completo</label>
                    <div class="control">
                        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ej. Francisco Ortiz" autocomplete="name" autocapitalize="words" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <div class="control">
                        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sistema.com" autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Contraseña <span class="hint">(mínimo 6 caracteres)</span></label>
                    <div class="control has-toggle">
                        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Crea una contraseña" autocomplete="new-password" required>
                        <button type="button" class="toggle" aria-label="Mostrar contraseña" aria-pressed="false" data-target="password">
                            <svg class="icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a17.6 17.6 0 0 1 4.1-4.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a17.7 17.7 0 0 1-2.2 3.2M1 1l22 22"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <div class="control has-toggle">
                        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" placeholder="Repite la contraseña" autocomplete="new-password" required>
                        <button type="button" class="toggle" aria-label="Mostrar contraseña" aria-pressed="false" data-target="password_confirmation">
                            <svg class="icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a17.6 17.6 0 0 1 4.1-4.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a17.7 17.7 0 0 1-2.2 3.2M1 1l22 22"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn" id="submit-btn">Registrar administrador y bloquear acceso</button>
            </form>

            <div class="back-link">
                <a href="{{ route('login') }}">← Volver al inicio de sesión</a>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var root = document.documentElement;
            var base = 182; /* tono inicial de esta pantalla */
            var order = [base].concat([45, 182, 345, 150, 220].filter(function (h) { return h !== base; }));
            var step = 0;
            var cord = document.getElementById('cord');

            function pull() {
                step = (step + 1) % (order.length + 1);
                if (step < order.length) {
                    root.classList.remove('off');
                    root.style.setProperty('--hue', order[step]);
                } else {
                    root.classList.add('off');
                }
                cord.classList.add('pulled');
                setTimeout(function () { cord.classList.remove('pulled'); }, 180);
            }

            cord.addEventListener('click', pull);
            cord.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pull(); }
            });

            document.querySelectorAll('.toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var input = document.getElementById(btn.dataset.target);
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
                });
            });

            document.getElementById('auth-form').addEventListener('submit', function () {
                var b = document.getElementById('submit-btn');
                b.disabled = true;
                b.textContent = 'Creando cuenta…';
            });
        })();
    </script>
</body>
</html>