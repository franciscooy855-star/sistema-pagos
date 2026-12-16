@extends('adminlte::page')

@section('title', 'Editar Usuario')

@section('css')
    <style>
        :root {
            --bg: #f4f6f9;
            --card: #ffffff;
            --line: #e3e8ee;
            --text: #1f2d3d;
            --muted: #6c7a89;
            --blue: #007bff;
            --shadow: 0 1px 2px rgba(31, 45, 61, .05), 0 6px 18px -8px rgba(31, 45, 61, .12);
        }

        /* Sin blanco al arrastrar/scroll fuera de los límites */
        html, body { background: var(--bg); overscroll-behavior: none; overflow-x: clip; }

        /* Solo el área interna: el marco de AdminLTE no se toca */
        .content-wrapper { overflow-x: clip; }
        .content-header { padding: 16px .85rem 6px; }
        .content { padding-bottom: 26px; }

        .page-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 16px; }
        .page-head h1 { margin: 0; font-size: clamp(22px, 5.5vw, 30px); font-weight: 700; line-height: 1.2; letter-spacing: -.01em; color: var(--text); }
        .page-sub { margin-top: 4px; font-size: 13.5px; color: var(--muted); }
        .back-link { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--blue); text-decoration: none; }
        .back-link:hover { color: var(--text); text-decoration: none; }

        /* Botones */
        .btn-new, .btn-ghost, .btn-warn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 42px; padding: 0 18px; border: 0; border-radius: 10px;
            font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: background .15s, transform .05s, border-color .15s;
        }
        .btn-new { color: #fff; background: var(--blue); box-shadow: 0 6px 14px -6px rgba(0, 123, 255, .7); }
        .btn-new:hover { color: #fff; text-decoration: none; background: #006fe6; }
        .btn-warn { color: #3d2e00; background: #ffc107; box-shadow: 0 6px 14px -6px rgba(255, 193, 7, .9); }
        .btn-warn:hover { color: #3d2e00; text-decoration: none; background: #f5b800; }
        .btn-ghost { color: #3d4b5c; background: var(--card); border: 1px solid #d5dce4; }
        .btn-ghost:hover { color: var(--text); text-decoration: none; background: #f4f6f9; border-color: #c2ccd7; }
        .btn-new:active, .btn-ghost:active, .btn-warn:active { transform: translateY(1px); }
        .btn-new:focus-visible, .btn-ghost:focus-visible, .btn-warn:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }
        .btn-new[disabled], .btn-warn[disabled] { opacity: .7; cursor: progress; }

        /* Alertas */
        .alert { border-radius: 12px; border: 0; border-left: 4px solid; box-shadow: var(--shadow); }
        .alert-success { border-color: #28a745; }
        .alert-danger { border-color: #dc3545; }
        .alert ul { padding-left: 18px; }

        /* Paneles */
        .panel { margin-bottom: 18px; border-radius: 14px; border: 1px solid var(--line); background: var(--card); box-shadow: var(--shadow); overflow: hidden; }
        .panel-body { padding: 18px; }

        /* Etiquetas */
        .pill { --c: #6c757d; --c-soft: rgba(108, 117, 125, .13); display: inline-block; padding: 3px 10px; border-radius: 999px; background: var(--c-soft); color: var(--c); font-size: 11.5px; font-weight: 700; letter-spacing: .03em; }
        .pill-primary { --c: #0062cc; --c-soft: rgba(0, 123, 255, .13); }
        .pill-info    { --c: #117a8b; --c-soft: rgba(23, 162, 184, .15); }
        .pill-success { --c: #1e7e34; --c-soft: rgba(40, 167, 69, .15); }
        .pill-danger  { --c: #c82333; --c-soft: rgba(220, 53, 69, .13); }
        .pill-dark    { --c: #fff; --c-soft: #343a40; }

        /* Avatar */
        .av { width: 36px; height: 36px; flex: none; display: grid; place-items: center; border-radius: 50%; font-size: 14px; font-weight: 700; color: #0062cc; background: rgba(0, 123, 255, .12); }
        .av-cobrador { color: #117a8b; background: rgba(23, 162, 184, .15); }
        .av-lg { width: 48px; height: 48px; font-size: 18px; }

        /* Formularios */
        .fld label { display: block; margin-bottom: 6px; font-size: 13.5px; font-weight: 600; color: #3d4b5c; }
        .req { color: #dc3545; }
        .inp {
            width: 100%; height: 46px; padding: 0 14px;
            font: inherit; font-size: 16px; color: var(--text);
            background: #fff; border: 1px solid #d5dce4; border-radius: 10px;
            transition: border-color .15s, box-shadow .15s;
        }
        .inp::placeholder { color: #9aa6b2; }
        .inp:hover { border-color: #b8c3cf; }
        .inp:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0, 123, 255, .14); }
        .inp[disabled] { background: #f1f4f8; color: #8793a1; cursor: not-allowed; }
        select.inp {
            appearance: none; -webkit-appearance: none; padding-right: 38px; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236c7a89' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center;
        }
        .hint { display: block; margin-top: 6px; font-size: 12.5px; color: var(--muted); }

        .pw { position: relative; }
        .pw .inp { padding-right: 48px; }
        .toggle { position: absolute; top: 50%; right: 4px; width: 40px; height: 40px; transform: translateY(-50%); display: grid; place-items: center; border: 0; border-radius: 8px; background: transparent; color: #8793a1; cursor: pointer; }
        .toggle:hover { color: var(--text); background: #f1f4f8; }
        .toggle:focus-visible { outline: 2px solid var(--blue); }
        .toggle svg { width: 18px; height: 18px; }
        .toggle .icon-hide { display: none; }
        .toggle[aria-pressed="true"] .icon-show { display: none; }
        .toggle[aria-pressed="true"] .icon-hide { display: block; }

        .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px 18px; }
        .form-actions { display: flex; flex-wrap: wrap; gap: 10px; padding: 16px 18px; border-top: 1px solid var(--line); background: #fbfcfd; }
        .form-actions > * { flex: 1 1 100%; }

        @media (min-width: 576px) {
            .content-header { padding: 20px 1.2rem 8px; }
            .form-actions > * { flex: none; }
        }
        @media (min-width: 768px) {
            .form-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
            .span-3 { grid-column: span 3; }
            .span-2 { grid-column: span 2; }
        }
        @media (max-width: 575.98px) {
            .page-head .btn-new { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }

        .who-strip { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border-bottom: 1px solid var(--line); background: #fbfcfd; }
        .who-strip .nm { font-weight: 700; color: var(--text); line-height: 1.2; overflow-wrap: anywhere; }
        .who-strip .em { font-size: 13px; color: var(--muted); overflow-wrap: anywhere; }
    </style>
@stop

@section('content_header')
    <a href="{{ route('usuarios.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Volver a usuarios</a>
    <div class="page-head">
        <div>
            <h1>Editar usuario: {{ $usuario->name }}</h1>
            <div class="page-sub">Deja la contraseña vacía si no quieres cambiarla.</div>
        </div>
    </div>
@stop

@section('content')
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <div class="who-strip">
            <span class="av av-lg {{ $usuario->rol === 'admin' ? '' : 'av-cobrador' }}">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
            <div>
                <div class="nm">{{ $usuario->name }}</div>
                <div class="em">{{ $usuario->email }}</div>
            </div>
            @if ($usuario->id === 1)
                <span class="pill pill-dark" style="margin-left:auto">Principal</span>
            @endif
        </div>

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST" id="user-form">
            @csrf
            @method('PUT')
            <div class="panel-body">
                <div class="form-grid">
                    <div class="fld span-3">
                        <label for="name">Nombre completo <span class="req">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}" class="inp" autocomplete="name" required>
                    </div>
                    <div class="fld span-3">
                        <label for="email">Correo electrónico <span class="req">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" class="inp" autocomplete="email" inputmode="email" autocapitalize="none" required>
                    </div>
                    <div class="fld span-2">
                        <label for="rol">Rol <span class="req">*</span></label>
                        <select id="rol" name="rol" class="inp" {{ $usuario->id === 1 ? 'disabled' : '' }}>
                            <option value="cobrador" {{ old('rol', $usuario->rol) === 'cobrador' ? 'selected' : '' }}>Cobrador</option>
                            <option value="admin" {{ old('rol', $usuario->rol) === 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @if ($usuario->id === 1)
                            <input type="hidden" name="rol" value="admin">
                            <small class="hint">El rol del administrador principal no puede cambiarse.</small>
                        @endif
                    </div>
                <div class="fld span-2">
                    <label for="password">Nueva contraseña <span class="hint" style="display:inline;font-weight:400">(opcional)</span></label>
                    <div class="pw">
                        <input type="password" id="password" name="password" class="inp" placeholder="Dejar vacío para no cambiar" autocomplete="new-password">
                        <button type="button" class="toggle" aria-label="Mostrar contraseña" aria-pressed="false" data-target="password">
                            <svg class="icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a17.6 17.6 0 0 1 4.1-4.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a17.7 17.7 0 0 1-2.2 3.2M1 1l22 22"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>
                <div class="fld span-2">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <div class="pw">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="inp" autocomplete="new-password">
                        <button type="button" class="toggle" aria-label="Mostrar contraseña" aria-pressed="false" data-target="password_confirmation">
                            <svg class="icon-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="icon-hide" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a17.6 17.6 0 0 1 4.1-4.9M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a17.7 17.7 0 0 1-2.2 3.2M1 1l22 22"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-warn" id="submit-btn">
                    <i class="fas fa-save"></i> Actualizar usuario
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
@stop

@section('js')
    <script>
        document.querySelectorAll('.toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                btn.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
            });
        });
        var f = document.getElementById('user-form');
        if (f) f.addEventListener('submit', function () {
            var b = document.getElementById('submit-btn');
            b.disabled = true;
            b.textContent = 'Guardando…';
        });
    </script>
@stop