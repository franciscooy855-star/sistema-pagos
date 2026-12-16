@extends('adminlte::page')

@section('title', 'Editar Cliente')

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
        .page-head h1 { margin: 0; font-size: clamp(22px, 5.5vw, 30px); font-weight: 700; line-height: 1.25; letter-spacing: -.01em; color: var(--text); overflow-wrap: anywhere; }
        .page-sub { margin-top: 4px; font-size: 13.5px; color: var(--muted); }
        .head-actions { display: flex; flex-wrap: wrap; gap: 10px; }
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
        .panel-head { padding: 14px 18px; border-bottom: 1px solid var(--line); }
        .panel-head h3 { margin: 0; font-size: 16px; font-weight: 700; color: var(--text); }
        .panel-body { padding: 18px; }

        /* Etiquetas */
        .pill { --c: #6c757d; --c-soft: rgba(108, 117, 125, .13); display: inline-block; padding: 3px 10px; border-radius: 999px; background: var(--c-soft); color: var(--c); font-size: 11.5px; font-weight: 700; letter-spacing: .03em; }
        .pill-primary   { --c: #0062cc; --c-soft: rgba(0, 123, 255, .13); }
        .pill-info      { --c: #117a8b; --c-soft: rgba(23, 162, 184, .15); }
        .pill-success   { --c: #1e7e34; --c-soft: rgba(40, 167, 69, .15); }
        .pill-danger    { --c: #c82333; --c-soft: rgba(220, 53, 69, .13); }
        .pill-warning   { --c: #8a6100; --c-soft: rgba(255, 193, 7, .26); }
        .pill-secondary { --c: #545b62; --c-soft: rgba(108, 117, 125, .14); }
        .pill-dark      { --c: #fff; --c-soft: #343a40; }
        .pill-lg { font-size: 12.5px; padding: 4px 12px; vertical-align: middle; }

        /* Avatar */
        .av { width: 36px; height: 36px; flex: none; display: grid; place-items: center; border-radius: 50%; font-size: 14px; font-weight: 700; color: #0062cc; background: rgba(0, 123, 255, .12); }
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
        textarea.inp { height: auto; min-height: 92px; padding: 12px 14px; line-height: 1.5; resize: vertical; }
        .inp::placeholder { color: #9aa6b2; }
        .inp:hover { border-color: #b8c3cf; }
        .inp:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0, 123, 255, .14); }
        select.inp {
            appearance: none; -webkit-appearance: none; padding-right: 38px; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236c7a89' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center;
        }

        .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px 18px; }
        .form-actions { display: flex; flex-wrap: wrap; gap: 10px; padding: 16px 18px; border-top: 1px solid var(--line); background: #fbfcfd; }
        .form-actions > * { flex: 1 1 100%; }

        @media (min-width: 576px) {
            .content-header { padding: 20px 1.2rem 8px; }
            .form-actions > * { flex: none; }
        }
        @media (min-width: 768px) {
            .form-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
            .span-4 { grid-column: span 4; }
            .span-3 { grid-column: span 3; }
            .span-2 { grid-column: span 2; }
        }
        @media (max-width: 575.98px) {
            .head-actions { width: 100%; }
            .head-actions > * { flex: 1 1 100%; }
            .page-head > .btn-new { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }

        .who-strip { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border-bottom: 1px solid var(--line); background: #fbfcfd; }
        .who-strip .nm { font-weight: 700; color: var(--text); line-height: 1.2; overflow-wrap: anywhere; }
        .who-strip .em { font-size: 13px; color: var(--muted); }
    </style>
@stop

@section('content_header')
    <a href="{{ route('clientes.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Volver a clientes</a>
    <div class="page-head">
        <div>
            <h1>Editar cliente: {{ $cliente->nombre_completo }}</h1>
            <div class="page-sub">Los campos con <span class="req">*</span> son obligatorios.</div>
        </div>
    </div>
@stop

@section('content')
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
            <span class="av av-lg">{{ mb_strtoupper(mb_substr($cliente->nombre_completo, 0, 1)) }}</span>
            <div>
                <div class="nm">{{ $cliente->nombre_completo }}</div>
                <div class="em">CI {{ $cliente->ci }}</div>
            </div>
            <span class="pill pill-{{ $cliente->estado ? 'success' : 'secondary' }}" style="margin-left:auto">
                {{ $cliente->estado ? 'ACTIVO' : 'DESACTIVADO' }}
            </span>
        </div>

        <form action="{{ route('clientes.update', $cliente) }}" method="POST" id="cliente-form">
            @csrf
            @method('PUT')
            <div class="panel-body">
                <div class="form-grid">
                    <div class="fld span-2">
                        <label for="ci">Carnet de identidad (CI) <span class="req">*</span></label>
                        <input type="text" id="ci" name="ci" value="{{ old('ci', $cliente->ci) }}" class="inp" autocomplete="off" required>
                    </div>
                    <div class="fld span-2">
                        <label for="nombres">Nombres <span class="req">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $cliente->nombres) }}" class="inp" autocomplete="given-name" autocapitalize="words" required>
                    </div>
                    <div class="fld span-2">
                        <label for="apellidos">Apellidos <span class="req">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}" class="inp" autocomplete="family-name" autocapitalize="words" required>
                    </div>
                    <div class="fld span-2">
                        <label for="telefono">Teléfono / Celular</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="inp" inputmode="tel" autocomplete="tel">
                    </div>
                    <div class="fld span-4">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" class="inp" autocomplete="street-address">
                    </div>
                    <div class="fld span-3">
                        <label for="referencia">Referencia / Garante</label>
                        <input type="text" id="referencia" name="referencia" value="{{ old('referencia', $cliente->referencia) }}" class="inp">
                    </div>
                    <div class="fld span-3">
                        <label for="observaciones">Observaciones</label>
                        <textarea id="observaciones" name="observaciones" rows="2" class="inp">{{ old('observaciones', $cliente->observaciones) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-warn" id="submit-btn">
                    <i class="fas fa-save"></i> Actualizar datos
                </button>
                <a href="{{ route('clientes.index') }}" class="btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
@stop

@section('js')
    <script>
        var f = document.getElementById('cliente-form');
        if (f) f.addEventListener('submit', function () {
            var b = document.getElementById('submit-btn');
            b.disabled = true;
            b.textContent = 'Guardando…';
        });
    </script>
@stop