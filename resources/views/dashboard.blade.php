@extends('adminlte::page')

@section('title', 'Panel Principal')

@section('css')
    <style>
        :root {
            --bg: #f4f6f9;          /* mismo gris de fondo de AdminLTE */
            --card: #ffffff;
            --line: #e3e8ee;
            --text: #1f2d3d;
            --muted: #6c7a89;
            --shadow: 0 1px 2px rgba(31, 45, 61, .05), 0 6px 18px -8px rgba(31, 45, 61, .12);
        }

        /* ===== Sin blanco al arrastrar/scroll fuera de los límites ===== */
        html,
        body {
            background: var(--bg);
            overscroll-behavior: none;
            overflow-x: clip;
        }

        /* Solo el área interna: el marco de AdminLTE no se toca */
        .content-wrapper { overflow-x: clip; }
        .content-header { padding: 16px .85rem 6px; }
        .content { padding-bottom: 26px; }

        /* ===== Encabezado ===== */
        .page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 16px;
        }
        .page-head h1 {
            margin: 0;
            font-size: clamp(24px, 5.5vw, 30px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -.01em;
            color: var(--text);
        }
        .clock-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--card);
            box-shadow: var(--shadow);
            font-size: 13px;
            font-weight: 600;
            color: #3d4b5c;
            font-variant-numeric: tabular-nums;
        }
        .clock-chip i { color: #007bff; font-size: 12px; }

        /* ===== Alerta de éxito ===== */
        .alert-success { border-radius: 12px; border: 0; border-left: 4px solid #28a745; box-shadow: var(--shadow); }

        /* ===== Indicadores ===== */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .kpi {
            --c: #007bff;
            --c-soft: rgba(0, 123, 255, .12);
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 16px 16px 4px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: var(--card);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .kpi::before {
            content: "";
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            background: var(--c);
        }
        .kpi-icon {
            width: 42px; height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 17px;
            color: var(--c);
            background: var(--c-soft);
        }
        .kpi-value {
            margin: 14px 0 2px;
            font-size: clamp(24px, 6.2vw, 32px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -.02em;
            color: var(--text);
            overflow-wrap: anywhere;
        }
        .kpi-label { font-size: 13.5px; color: var(--muted); }
        .kpi-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 44px;
            margin-top: auto;
            font-size: 13px;
            font-weight: 600;
            color: var(--c);
            text-decoration: none;
        }
        .kpi-link:hover { color: var(--text); text-decoration: none; }
        .kpi-link i { font-size: 11px; transition: transform .15s; }
        .kpi-link:hover i { transform: translateX(3px); }

        .kpi-clientes { --c: #007bff; --c-soft: rgba(0, 123, 255, .12); }
        .kpi-activos  { --c: #17a2b8; --c-soft: rgba(23, 162, 184, .13); }
        .kpi-mora     { --c: #dc3545; --c-soft: rgba(220, 53, 69, .12); }
        .kpi-cobrado  { --c: #28a745; --c-soft: rgba(40, 167, 69, .13); }

        .kpi .dot {
            position: absolute;
            top: 16px; right: 16px;
            width: 9px; height: 9px;
            border-radius: 50%;
            background: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, .15);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse { 50% { opacity: .35; } }

        /* ===== Panel de la tabla ===== */
        .panel {
            border-radius: 14px;
            border: 1px solid var(--line);
            background: var(--card);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid var(--line);
        }
        .panel-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }
        .btn-new {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            border: 0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            background: #007bff;
            box-shadow: 0 6px 14px -6px rgba(0, 123, 255, .7);
            transition: background .15s, transform .05s;
        }
        .btn-new:hover { color: #fff; text-decoration: none; background: #006fe6; }
        .btn-new:active { transform: translateY(1px); }
        .btn-new:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }

        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        .tbl {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
            font-size: 14px;
            color: var(--text);
        }
        .tbl thead th {
            padding: 12px 16px;
            border: 0;
            border-bottom: 1px solid var(--line);
            background: #f8fafc;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--muted);
            white-space: nowrap;
        }
        .tbl tbody td {
            padding: 13px 16px;
            border: 0;
            border-bottom: 1px solid #eef1f5;
            vertical-align: middle;
            white-space: nowrap;
        }
        .tbl tbody tr:last-child td { border-bottom: 0; }
        .tbl tbody tr:hover { background: #f8fafc; }
        .tbl .num { text-align: right; font-variant-numeric: tabular-nums; }
        .tbl thead th.num { text-align: right; }
        .tbl a { color: #007bff; font-weight: 600; text-decoration: none; }
        .tbl a:hover { text-decoration: underline; }
        .tbl .saldo { font-weight: 700; color: var(--text); }
        .tbl .muted { color: var(--muted); }

        /* Etiquetas de estado / tipo */
        .pill {
            --c: #6c757d;
            --c-soft: rgba(108, 117, 125, .13);
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--c-soft);
            color: var(--c);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .03em;
        }
        .pill-info      { --c: #117a8b; --c-soft: rgba(23, 162, 184, .15); }
        .pill-danger    { --c: #c82333; --c-soft: rgba(220, 53, 69, .13); }
        .pill-success   { --c: #1e7e34; --c-soft: rgba(40, 167, 69, .15); }
        .pill-warning   { --c: #9a6b00; --c-soft: rgba(255, 193, 7, .25); }
        .pill-secondary { --c: #545b62; --c-soft: rgba(108, 117, 125, .14); }
        .pill-dark      { --c: #ffffff; --c-soft: #343a40; }

        /* ===== Tablet ===== */
        @media (min-width: 576px) {
            .content-header { padding: 20px 1.2rem 8px; }
        }

        /* ===== Escritorio ===== */
        @media (min-width: 992px) {
            .kpi-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 22px; }
            .kpi { padding: 18px 18px 4px; }
        }

        /* ===== Celular: indicador de cobro a todo el ancho ===== */
        @media (max-width: 575.98px) {
            .kpi-cobrado { grid-column: 1 / -1; }
            .panel-head .btn-new { width: 100%; }
        }

        /* ===== Celular / tablet chica: tabla convertida en tarjetas ===== */
        @media (max-width: 767.98px) {
            .tbl thead { display: none; }
            .tbl, .tbl tbody, .tbl tr, .tbl td { display: block; width: 100%; }
            .tbl tbody tr { padding: 12px 16px; border-bottom: 1px solid var(--line); }
            .tbl tbody tr:last-child { border-bottom: 0; }
            .tbl tbody tr:hover { background: transparent; }
            .tbl tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                padding: 6px 0;
                border: 0;
                text-align: right;
                white-space: normal;
            }
            .tbl tbody td::before {
                content: attr(data-label);
                flex: none;
                font-size: 12.5px;
                color: var(--muted);
                text-align: left;
            }
            .tbl .num { text-align: right; }
            .tbl td.empty { display: block; text-align: center; padding: 28px 0; }
            .tbl td.empty::before { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .kpi .dot { animation: none; }
            .kpi-link i { transition: none; }
        }
    </style>
@stop

@section('content_header')
    <div class="page-head">
        <h1>Panel Principal</h1>
        <span class="clock-chip">
            <i class="far fa-clock"></i>
            <span>Hora Bolivia: <span id="hora-bolivia">{{ \Carbon\Carbon::now('America/La_Paz')->format('d/m/Y H:i') }}</span></span>
        </span>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
        </div>
    @endif

    <div class="kpi-grid">
        <div class="kpi kpi-clientes">
            <div class="kpi-icon"><i class="fas fa-users"></i></div>
            <div class="kpi-value">{{ $totalClientes }}</div>
            <div class="kpi-label">Clientes activos</div>
            <a href="{{ route('clientes.index') }}" class="kpi-link">
                Ver clientes <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="kpi kpi-activos">
            <div class="kpi-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="kpi-value">{{ $prestamosActivos }}</div>
            <div class="kpi-label">Préstamos al día</div>
            <a href="{{ route('prestamos.index', ['estado' => 'activo']) }}" class="kpi-link">
                Ver activos <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="kpi kpi-mora">
            @if ($prestamosEnMora > 0)
                <span class="dot" title="Hay préstamos en mora"></span>
            @endif
            <div class="kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="kpi-value">{{ $prestamosEnMora }}</div>
            <div class="kpi-label">Préstamos en mora</div>
            <a href="{{ route('prestamos.index', ['estado' => 'en_mora']) }}" class="kpi-link">
                Revisar moras <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="kpi kpi-cobrado">
            <div class="kpi-icon"><i class="fas fa-cash-register"></i></div>
            <div class="kpi-value">Bs {{ number_format($cobradoHoy, 2) }}</div>
            <div class="kpi-label">Cobrado hoy</div>
            <a href="{{ route('pagos.index', ['fecha' => \Carbon\Carbon::today('America/La_Paz')->toDateString()]) }}" class="kpi-link">
                Ver pagos de hoy <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>Últimos préstamos registrados</h3>
            <a href="{{ route('prestamos.create') }}" class="btn-new">
                <i class="fas fa-plus"></i> Nuevo préstamo
            </a>
        </div>

        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th class="num">Capital</th>
                        <th class="num">Entregado</th>
                        <th class="num">Saldo pendiente</th>
                        <th>Estado</th>
                        <th>Fecha (BO)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ultimosPrestamos as $prestamo)
                        <tr>
                            <td data-label="#" class="muted">{{ $prestamo->id }}</td>
                            <td data-label="Cliente">
                                <a href="{{ route('prestamos.show', $prestamo) }}">
                                    {{ $prestamo->cliente->nombre_completo }}
                                </a>
                            </td>
                            <td data-label="Tipo">
                                @if ($prestamo->es_enganche)
                                    <span class="pill pill-warning">Enganche</span>
                                @else
                                    <span class="pill pill-secondary">Normal</span>
                                @endif
                            </td>
                            <td data-label="Capital" class="num">Bs {{ number_format($prestamo->monto_capital, 2) }}</td>
                            <td data-label="Entregado" class="num">Bs {{ number_format($prestamo->monto_entregado, 2) }}</td>
                            <td data-label="Saldo pendiente" class="num saldo">Bs {{ number_format($prestamo->saldo_pendiente, 2) }}</td>
                            <td data-label="Estado">
                                @php
                                    $colores = ['activo' => 'info', 'en_mora' => 'danger', 'pagado' => 'success', 'renovado' => 'secondary', 'anulado' => 'dark'];
                                @endphp
                                <span class="pill pill-{{ $colores[$prestamo->estado] ?? 'secondary' }}">
                                    {{ strtoupper(str_replace('_', ' ', $prestamo->estado)) }}
                                </span>
                            </td>
                            <td data-label="Fecha (BO)" class="muted">{{ $prestamo->fecha_prestamo->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty text-center muted py-4">Aún no hay préstamos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
    <script>
        (function () {
            /* Reloj de Bolivia en vivo (America/La_Paz) */
            var el = document.getElementById('hora-bolivia');
            if (!el || !window.Intl) return;
            var fmt = new Intl.DateTimeFormat('es-BO', {
                timeZone: 'America/La_Paz',
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: '2-digit', minute: '2-digit', hourCycle: 'h23'
            });
            function tick() {
                var p = {};
                fmt.formatToParts(new Date()).forEach(function (x) { p[x.type] = x.value; });
                el.textContent = p.day + '/' + p.month + '/' + p.year + ' ' + p.hour + ':' + p.minute;
            }
            tick();
            setInterval(tick, 15000);
        })();
    </script>
@stop