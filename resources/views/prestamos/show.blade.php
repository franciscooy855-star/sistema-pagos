@extends('adminlte::page')

@section('title', 'Detalle de Préstamo #' . $prestamo->id)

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
        .page-head h1 { margin: 0; font-size: clamp(21px, 5.2vw, 30px); font-weight: 700; line-height: 1.25; letter-spacing: -.01em; color: var(--text); overflow-wrap: anywhere; }
        .page-sub { margin-top: 4px; font-size: 13.5px; color: var(--muted); }
        .head-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--blue); text-decoration: none; }
        .back-link:hover { color: var(--text); text-decoration: none; }

        /* Botones */
        .btn-new, .btn-ghost, .btn-warn, .btn-ok, .btn-red {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 42px; padding: 0 18px; border: 0; border-radius: 10px;
            font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: background .15s, transform .05s, border-color .15s;
        }
        .btn-new { color: #fff; background: var(--blue); box-shadow: 0 6px 14px -6px rgba(0, 123, 255, .7); }
        .btn-new:hover { color: #fff; text-decoration: none; background: #006fe6; }
        .btn-warn { color: #3d2e00; background: #ffc107; box-shadow: 0 6px 14px -6px rgba(255, 193, 7, .9); }
        .btn-warn:hover { color: #3d2e00; text-decoration: none; background: #f5b800; }
        .btn-ok { color: #fff; background: #28a745; box-shadow: 0 6px 14px -6px rgba(40, 167, 69, .8); }
        .btn-ok:hover { color: #fff; text-decoration: none; background: #218838; }
        .btn-red { color: #fff; background: #dc3545; box-shadow: 0 6px 14px -6px rgba(220, 53, 69, .8); }
        .btn-red:hover { color: #fff; text-decoration: none; background: #c82333; }
        .btn-ghost { color: #3d4b5c; background: var(--card); border: 1px solid #d5dce4; }
        .btn-ghost:hover { color: var(--text); text-decoration: none; background: #f4f6f9; border-color: #c2ccd7; }
        .btn-new:active, .btn-ghost:active, .btn-warn:active, .btn-ok:active, .btn-red:active { transform: translateY(1px); }
        .btn-new:focus-visible, .btn-ghost:focus-visible, .btn-warn:focus-visible, .btn-ok:focus-visible, .btn-red:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }
        .btn-new[disabled], .btn-ok[disabled], .btn-red[disabled] { opacity: .55; cursor: not-allowed; box-shadow: none; }

        /* Alertas */
        .alert { border-radius: 12px; border: 0; border-left: 4px solid; box-shadow: var(--shadow); }
        .alert-success { border-color: #28a745; }
        .alert-danger { border-color: #dc3545; }
        .alert ul { padding-left: 18px; }

        /* Paneles */
        .panel { margin-bottom: 18px; border-radius: 14px; border: 1px solid var(--line); background: var(--card); box-shadow: var(--shadow); overflow: hidden; }
        .panel-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-bottom: 1px solid var(--line); }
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

        /* Formularios */
        .fld label { display: block; margin-bottom: 6px; font-size: 13.5px; font-weight: 600; color: #3d4b5c; }
        .req { color: #dc3545; }
        .hint { display: block; margin-top: 6px; font-size: 12.5px; color: var(--muted); }
        .inp {
            width: 100%; height: 46px; padding: 0 14px;
            font: inherit; font-size: 16px; color: var(--text);
            background: #fff; border: 1px solid #d5dce4; border-radius: 10px;
            transition: border-color .15s, box-shadow .15s;
        }
        .inp::placeholder { color: #9aa6b2; }
        .inp:hover { border-color: #b8c3cf; }
        .inp:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0, 123, 255, .14); }
        select.inp {
            appearance: none; -webkit-appearance: none; padding-right: 38px; cursor: pointer; text-overflow: ellipsis;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236c7a89' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center;
        }

        .check { display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 14px; line-height: 1.45; color: #3d4b5c; }
        .check input {
            appearance: none; -webkit-appearance: none; flex: none; width: 20px; height: 20px; margin-top: 1px;
            display: grid; place-items: center; border: 1.5px solid #b3bdc8; border-radius: 6px; background: #fff; cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .check input::after { content: ""; width: 10px; height: 6px; border-left: 2px solid #fff; border-bottom: 2px solid #fff; transform: rotate(-45deg) translate(1px, -1px); opacity: 0; }
        .check input:checked { background: var(--blue); border-color: var(--blue); }
        .check input:checked::after { opacity: 1; }
        .check input:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }
        .check span { font-weight: 600; }

        .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px 18px; }

        @media (min-width: 576px) { .content-header { padding: 20px 1.2rem 8px; } }
        @media (min-width: 768px) {
            .form-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
            .span-6 { grid-column: 1 / -1; }
            .span-4 { grid-column: span 4; }
            .span-2 { grid-column: span 2; }
        }
        @media (max-width: 575.98px) {
            .head-actions { width: 100%; }
            .head-actions > * { flex: 1 1 100%; }
            .page-head > .btn-new { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }

        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .tbl { width: 100%; margin: 0; border-collapse: collapse; font-size: 14px; color: var(--text); }
        .tbl thead th { padding: 12px 14px; border: 0; border-bottom: 1px solid var(--line); background: #f8fafc; font-size: 12.5px; font-weight: 700; color: var(--muted); white-space: nowrap; }
        .tbl tbody td { padding: 13px 14px; border: 0; border-bottom: 1px solid #eef1f5; vertical-align: middle; white-space: nowrap; }
        .tbl-sm tbody td { padding: 10px 14px; }
        .tbl tbody tr:last-child td { border-bottom: 0; }
        .tbl tbody tr:hover { background: #f8fafc; }
        .tbl .num { text-align: right; font-variant-numeric: tabular-nums; }
        .tbl thead th.num { text-align: right; }
        .tbl .muted { color: var(--muted); }
        .tbl .strong { font-weight: 700; }
        .tbl .neg { color: #c82333; }
        .tbl .pos { color: #1e7e34; }
        .tbl .blue { color: #0062cc; }
        .tbl .sub { display: block; font-size: 12.5px; font-weight: 400; color: var(--muted); }
        .tbl a.cli { font-weight: 700; color: var(--blue); text-decoration: none; }
        .tbl a.cli:hover { text-decoration: underline; }

        .acts { display: inline-flex; gap: 8px; justify-content: flex-end; }
        .ico-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            min-width: 38px; height: 38px; padding: 0 12px; border: 0; border-radius: 9px;
            font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; transition: background .15s;
        }
        .ico-btn:hover { text-decoration: none; }
        .ico-btn:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }
        .ico-open { background: var(--blue); color: #fff; }
        .ico-open:hover { background: #006fe6; color: #fff; }
        .ico-pay { background: rgba(40, 167, 69, .15); color: #1e7e34; }
        .ico-pay:hover { background: rgba(40, 167, 69, .27); }

        .panel-foot { padding: 12px 16px; border-top: 1px solid var(--line); overflow-x: auto; }
        .panel-foot .pagination { margin: 0; flex-wrap: wrap; justify-content: center; }
        .panel-foot .page-link { margin: 2px; border: 1px solid var(--line); border-radius: 8px; color: var(--blue); }
        .panel-foot .page-item.active .page-link { background: var(--blue); border-color: var(--blue); color: #fff; }
        .panel-foot .page-item.disabled .page-link { color: #a3adb8; background: #f8fafc; }

        /* Celular: la tabla pasa a tarjetas */
        @media (max-width: 767.98px) {
            .tbl thead { display: none; }
            .tbl, .tbl tbody, .tbl tr, .tbl td { display: block; width: 100%; }
            .tbl tbody tr { padding: 12px 16px; border-bottom: 1px solid var(--line); }
            .tbl tbody tr:last-child { border-bottom: 0; }
            .tbl tbody tr:hover { background: transparent; }
            .tbl tbody td { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 5px 0; border: 0; text-align: right; white-space: normal; }
            .tbl-sm tbody td { padding: 5px 0; }
            .tbl tbody td::before { content: attr(data-label); flex: none; font-size: 12.5px; color: var(--muted); text-align: left; }
            .tbl td.empty { display: block; text-align: center; padding: 28px 0; }
            .tbl td.empty::before { display: none; }
            .tbl td.act-cell { display: block; margin-top: 8px; padding-top: 12px; border-top: 1px dashed var(--line); text-align: center; }
            .tbl td.act-cell::before { display: none; }
            .tbl td.act-empty { display: none !important; }
            .acts { display: flex; width: 100%; }
            .acts > * { flex: 1; width: 100%; }
        }

        .kpi-row { display: grid; grid-template-columns: 1fr; gap: 12px; margin-bottom: 18px; }
        .kpi {
            --c: #007bff; --c-soft: rgba(0, 123, 255, .12);
            position: relative; display: flex; align-items: center; gap: 14px; min-width: 0;
            padding: 16px 16px 16px 20px; border-radius: 14px; border: 1px solid var(--line);
            background: var(--card); box-shadow: var(--shadow); overflow: hidden;
        }
        .kpi::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--c); }
        .kpi-icon { width: 46px; height: 46px; flex: none; display: grid; place-items: center; border-radius: 12px; font-size: 18px; color: var(--c); background: var(--c-soft); }
        .kpi-label { font-size: 13.5px; color: var(--muted); }
        .kpi-value { font-size: clamp(21px, 5.6vw, 26px); font-weight: 700; line-height: 1.15; letter-spacing: -.02em; color: var(--text); overflow-wrap: anywhere; }
        .kpi-cap  { --c: #343a40; --c-soft: rgba(52, 58, 64, .1); }
        .kpi-ent  { --c: #28a745; --c-soft: rgba(40, 167, 69, .13); }
        .kpi-mora { --c: #dc3545; --c-soft: rgba(220, 53, 69, .12); }
        .kpi-sal  { --c: #007bff; --c-soft: rgba(0, 123, 255, .12); }
        @media (min-width: 576px) { .kpi-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 992px) { .kpi-row { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; } }

        .data-grid { display: grid; grid-template-columns: 1fr; gap: 16px 24px; margin: 0; }
        .data-grid dt { margin: 0 0 3px; font-size: 12.5px; font-weight: 600; color: var(--muted); }
        .data-grid dd { margin: 0; font-size: 15px; color: var(--text); overflow-wrap: anywhere; }
        @media (min-width: 576px) { .data-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .links-note { margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--line); font-size: 14px; color: var(--muted); }
        .links-note a { color: var(--blue); font-weight: 600; }
        .links-note + .links-note { margin-top: 10px; padding-top: 10px; }

        .two-col { display: grid; grid-template-columns: 1fr; gap: 0 18px; }
        @media (min-width: 992px) { .two-col { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); } }

        /* Modales */
        .modal-content { border: 0; border-radius: 16px; box-shadow: 0 24px 60px rgba(31, 45, 61, .35); overflow: hidden; }
        .mc-success { border-top: 4px solid #28a745; }
        .mc-danger { border-top: 4px solid #dc3545; }
        .modal-header { padding: 16px 20px; border-bottom: 1px solid var(--line); align-items: center; }
        .modal-title { font-size: 17px; font-weight: 700; color: var(--text); }
        .modal-body { padding: 18px 20px; }
        .modal-footer { gap: 10px; padding: 14px 20px; border-top: 1px solid var(--line); background: #fbfcfd; }
        .modal-footer > * { flex: 1; margin: 0; }
        .modal .fld { margin-bottom: 16px; }
        .modal .fld:last-child { margin-bottom: 0; }
        .modal-sum { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; padding: 12px 14px; border-radius: 10px; background: #f4f6f9; border: 1px solid var(--line); font-size: 14px; }
        .modal-sum strong { font-size: 16px; }
        .trato { margin-bottom: 16px; padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #f8fafc; }
        .trato .small-note { display: block; margin-top: 8px; font-size: 13px; color: var(--muted); }
        .two { display: grid; grid-template-columns: 1fr; gap: 12px; margin-top: 14px; }
        .note-warn { margin-top: 12px; padding: 10px 12px; border-radius: 10px; background: #fff8e1; border: 1px solid #ffe08a; color: #6b4b00; font-size: 14px; overflow-wrap: anywhere; }
        @media (min-width: 576px) { .two { grid-template-columns: 1fr 1fr; } .modal-footer > * { flex: none; } }
        @media (max-width: 575.98px) { .panel-head > .btn-red { width: 100%; } }
    </style>
@stop

@section('content_header')
    <a href="{{ route('prestamos.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Volver a préstamos</a>
    <div class="page-head">
        <h1>
            Préstamo #{{ $prestamo->id }} — {{ $prestamo->cliente->nombre_completo }}
            @if ($prestamo->es_enganche)
                <span class="pill pill-lg pill-warning ml-2">ENGANCHE</span>
            @endif
        </h1>
        <div class="head-actions">
            @if (in_array($prestamo->estado, ['activo', 'en_mora']))
                <a href="{{ route('prestamos.create', ['cliente_id' => $prestamo->cliente_id]) }}" class="btn-warn">
                    <i class="fas fa-sync-alt"></i> Hacer enganche / renovar
                </a>
            @endif
            <a href="{{ route('prestamos.index') }}" class="btn-ghost">Volver</a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
        </div>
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

    {{-- Tarjetas resumen --}}
    <div class="kpi-row">
        <div class="kpi kpi-cap">
            <div class="kpi-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div>
                <div class="kpi-label">
                    Capital ({{ $prestamo->porcentaje_interes }}% base
                    @if ($prestamo->semanas_extra > 0)
                        + Bs {{ number_format($prestamo->monto_interes_extra_semanas, 2) }} por {{ $prestamo->semanas_extra }} sem. extra
                    @endif
                    )
                </div>
                <div class="kpi-value">Bs {{ number_format($prestamo->monto_capital, 2) }}</div>
            </div>
        </div>
        <div class="kpi kpi-ent">
            <div class="kpi-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div>
                <div class="kpi-label">
                    Efectivo entregado
                    @if ($prestamo->monto_descontado_deuda > 0)
                        (Desc: Bs {{ number_format($prestamo->monto_descontado_deuda, 2) }})
                    @endif
                </div>
                <div class="kpi-value">Bs {{ number_format($prestamo->monto_entregado, 2) }}</div>
            </div>
        </div>
        <div class="kpi kpi-mora">
            <div class="kpi-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="kpi-label">Mora acumulada ({{ $prestamo->dias_mora }} días)</div>
                <div class="kpi-value">Bs {{ number_format($prestamo->mora_acumulada, 2) }}</div>
            </div>
        </div>
        <div class="kpi kpi-sal">
            <div class="kpi-icon"><i class="fas fa-wallet"></i></div>
            <div>
                <div class="kpi-label">Saldo total pendiente</div>
                <div class="kpi-value">Bs {{ number_format($prestamo->saldo_pendiente, 2) }}</div>
            </div>
        </div>
    </div>

    {{-- Información general y botón pagar mora --}}
    <div class="panel">
        <div class="panel-head">
            <h3>Información general</h3>
            @if ($prestamo->mora_acumulada > 0 && in_array($prestamo->estado, ['activo', 'en_mora']))
                <button type="button" class="btn-red" data-toggle="modal" data-target="#modalPagarMora">
                    <i class="fas fa-dollar-sign"></i> Cobrar mora (Bs {{ number_format($prestamo->mora_acumulada, 2) }})
                </button>
            @endif
        </div>
        <div class="panel-body">
            @php
                $colores = ['activo' => 'info', 'en_mora' => 'danger', 'pagado' => 'success', 'renovado' => 'secondary', 'anulado' => 'dark'];
            @endphp
            <dl class="data-grid">
                <div><dt>Fecha préstamo (BO)</dt><dd>{{ $prestamo->fecha_prestamo->format('d/m/Y H:i') }}</dd></div>
                <div><dt>Vence (plazo {{ $prestamo->plazo_dias }}d)</dt><dd>{{ $prestamo->fecha_vencimiento->format('d/m/Y') }}</dd></div>
                <div>
                    <dt>Estado</dt>
                    <dd>
                        <span class="pill pill-lg pill-{{ $colores[$prestamo->estado] ?? 'secondary' }}">
                            {{ strtoupper(str_replace('_', ' ', $prestamo->estado)) }}
                        </span>
                    </dd>
                </div>
            </dl>

            @if ($prestamo->prestamoAnterior)
                <div class="links-note">
                    Este préstamo renovó al <a href="{{ route('prestamos.show', $prestamo->prestamoAnterior) }}">Préstamo #{{ $prestamo->prestamoAnterior->id }}</a> descontando Bs {{ number_format($prestamo->monto_descontado_deuda, 2) }}.
                </div>
            @endif
            @if ($prestamo->prestamoRenovacion)
                <div class="links-note">
                    Este préstamo fue liquidado y renovado por el <a href="{{ route('prestamos.show', $prestamo->prestamoRenovacion) }}">Préstamo #{{ $prestamo->prestamoRenovacion->id }}</a>.
                </div>
            @endif
        </div>
    </div>

    {{-- Plan de Cuotas --}}
    <div class="panel">
        <div class="panel-head"><h3>Plan de cuotas (originales y tratos)</h3></div>
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Cuota</th>
                        <th>Tipo</th>
                        <th class="num">Monto base</th>
                        <th class="num">Interés extra</th>
                        <th class="num">Total cuota</th>
                        <th class="num">Pagado</th>
                        <th class="num">Saldo</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                        <th style="text-align:right">Cobrar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($prestamo->cuotas as $cuota)
                        @php
                            $colCuota = ['pendiente' => 'secondary', 'parcial' => 'warning', 'pagada' => 'success', 'vencida' => 'danger', 'reprogramada' => 'info'];
                            $puedeCobrar = in_array($cuota->estado, ['pendiente', 'parcial', 'vencida']) && in_array($prestamo->estado, ['activo', 'en_mora']);
                        @endphp
                        <tr>
                            <td data-label="Cuota" class="strong">#{{ $cuota->numero_cuota }}</td>
                            <td data-label="Tipo">
                                @if ($cuota->es_trato)
                                    <span class="pill pill-warning">Trato (de #{{ $cuota->cuotaOrigen?->numero_cuota }})</span>
                                @else
                                    <span class="pill pill-secondary">Original</span>
                                @endif
                            </td>
                            <td data-label="Monto base" class="num">Bs {{ number_format($cuota->monto_base, 2) }}</td>
                            <td data-label="Interés extra" class="num">
                                @if ($cuota->monto_interes_extra > 0)
                                    Bs {{ number_format($cuota->monto_interes_extra, 2) }} ({{ $cuota->porcentaje_interes_extra }}%)
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td data-label="Total cuota" class="num strong">Bs {{ number_format($cuota->monto_total, 2) }}</td>
                            <td data-label="Pagado" class="num pos">Bs {{ number_format($cuota->monto_pagado, 2) }}</td>
                            <td data-label="Saldo" class="num strong blue">Bs {{ number_format($cuota->saldo_cuota, 2) }}</td>
                            <td data-label="Vencimiento">{{ $cuota->fecha_vencimiento->format('d/m/Y') }}</td>
                            <td data-label="Estado">
                                <span class="pill pill-{{ $colCuota[$cuota->estado] ?? 'secondary' }}">
                                    {{ strtoupper($cuota->estado) }}
                                </span>
                            </td>
                            <td class="act-cell {{ ($puedeCobrar || $cuota->fecha_pago_completo) ? '' : 'act-empty' }}" style="text-align:right">
                                @if ($puedeCobrar)
                                    <div class="acts">
                                        <button type="button"
                                            class="ico-btn ico-pay btn-cobrar-cuota"
                                            data-url="{{ route('cuotas.pagar', $cuota) }}"
                                            data-numero="{{ $cuota->numero_cuota }}"
                                            data-saldo="{{ $cuota->saldo_cuota }}">
                                            <i class="fas fa-cash-register"></i> Cobrar
                                        </button>
                                    </div>
                                @elseif ($cuota->fecha_pago_completo)
                                    <small class="muted">{{ $cuota->fecha_pago_completo->format('d/m/Y H:i') }}</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Historial de Pagos y Moras --}}
    <div class="two-col">
        <div class="panel">
            <div class="panel-head"><h3>Historial de pagos (hora Bolivia)</h3></div>
            <div class="table-wrap">
                <table class="tbl tbl-sm">
                    <thead>
                        <tr>
                            <th>Fecha y hora</th>
                            <th>Tipo</th>
                            <th>Método</th>
                            <th class="num">Monto</th>
                            <th>Cobró</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prestamo->pagos as $pago)
                            <tr>
                                <td data-label="Fecha y hora">{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                <td data-label="Tipo">{{ ucfirst(str_replace('_', ' ', $pago->tipo_pago)) }}</td>
                                <td data-label="Método">{{ strtoupper($pago->metodo_pago) }}</td>
                                <td data-label="Monto" class="num pos strong">Bs {{ number_format($pago->monto_pagado, 2) }}</td>
                                <td data-label="Cobró">{{ $pago->usuario->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty muted">Sin pagos registrados aún.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h3>Detalle diario de mora</h3></div>
            <div class="table-wrap">
                <table class="tbl tbl-sm">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Día #</th>
                            <th class="num">Saldo base</th>
                            <th class="num">Mora día</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prestamo->registroMoras as $mora)
                            <tr>
                                <td data-label="Fecha">{{ $mora->fecha_mora->format('d/m/Y') }}</td>
                                <td data-label="Día #">Día {{ $mora->dias_retraso }}</td>
                                <td data-label="Saldo base" class="num">Bs {{ number_format($mora->saldo_base_calculo, 2) }}</td>
                                <td data-label="Mora día" class="num neg strong">+ Bs {{ number_format($mora->monto_mora_dia, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty muted">Sin registros de mora.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal para cobrar cuota (con opción de TRATO / nueva cuota con interés extra) --}}
    <div class="modal fade" id="modalPagarCuota" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <form id="formPagarCuota" method="POST" class="modal-content mc-success">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Cobrar cuota #<span id="modal_cuota_num"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="modal-sum">
                        <span>Saldo pendiente de esta cuota:</span>
                        <strong class="blue" style="color:#0062cc" id="modal_cuota_saldo_txt">Bs 0.00</strong>
                    </div>

                    <div class="fld">
                        <label for="modal_monto_pagado">Monto que paga el cliente (Bs) <span class="req">*</span></label>
                        <input type="number" step="0.01" min="1" inputmode="decimal" name="monto_pagado" id="modal_monto_pagado" class="inp" required>
                    </div>

                    <div class="fld">
                        <label for="metodo_pago_cuota">Método de pago <span class="req">*</span></label>
                        <select name="metodo_pago" id="metodo_pago_cuota" class="inp" required>
                            <option value="efectivo">Efectivo</option>
                            <option value="qr">QR</option>
                            <option value="transferencia">Transferencia</option>
                        </select>
                    </div>

                    {{-- Bloque de TRATO (solo aparece si paga menos que el saldo de la cuota) --}}
                    <div id="bloque_trato" class="trato d-none">
                        <label class="check">
                            <input type="checkbox" id="crear_trato" name="crear_trato" value="1">
                            <span>Crear nueva cuota (Trato) con el saldo restante</span>
                        </label>
                        <small class="small-note">
                            Saldo restante a mover: <strong id="trato_saldo_restante">Bs 0.00</strong>
                        </small>

                        <div id="campos_trato" class="d-none">
                            <div class="two">
                                <div class="fld" style="margin-bottom:0">
                                    <label for="porcentaje_interes_extra">Interés adicional (%) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0" inputmode="decimal" name="porcentaje_interes_extra" id="porcentaje_interes_extra" value="10" class="inp">
                                </div>
                                <div class="fld" style="margin-bottom:0">
                                    <label for="nueva_fecha_vencimiento">Nueva fecha límite <span class="req">*</span></label>
                                    <input type="date" name="nueva_fecha_vencimiento" id="nueva_fecha_vencimiento" min="{{ \Carbon\Carbon::today('America/La_Paz')->toDateString() }}" class="inp">
                                </div>
                            </div>
                            <div class="note-warn">
                                Nueva cuota a generar: <strong id="trato_total_nuevo">Bs 0.00</strong>
                            </div>
                        </div>
                    </div>

                    <div class="fld">
                        <label for="observacion_cuota">Observación (opcional)</label>
                        <input type="text" id="observacion_cuota" name="observacion" class="inp" placeholder="Ej. Pagó en efectivo">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-ok">
                        <i class="fas fa-check"></i> Registrar cobro
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal para cobrar mora --}}
    @if ($prestamo->mora_acumulada > 0)
        <div class="modal fade" id="modalPagarMora" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <form action="{{ route('prestamos.pagar-mora', $prestamo) }}" method="POST" class="modal-content mc-danger">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cobrar mora acumulada</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-sum">
                            <span>Mora pendiente total:</span>
                            <strong style="color:#c82333">Bs {{ number_format($prestamo->mora_acumulada, 2) }}</strong>
                        </div>
                        <div class="fld">
                            <label for="monto_mora">Monto a cobrar de mora (Bs) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="1" inputmode="decimal" max="{{ $prestamo->mora_acumulada }}" id="monto_mora" name="monto_pagado" value="{{ $prestamo->mora_acumulada }}" class="inp" required>
                        </div>
                        <div class="fld">
                            <label for="metodo_pago_mora">Método de pago <span class="req">*</span></label>
                            <select name="metodo_pago" id="metodo_pago_mora" class="inp" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="qr">QR</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                        </div>
                        <div class="fld">
                            <label for="observacion_mora">Observación</label>
                            <input type="text" id="observacion_mora" name="observacion" class="inp" placeholder="Opcional">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-ghost" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-red">Registrar pago de mora</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@stop

@section('js')
<script>
    $(function () {
        let saldoActualCuota = 0;

        function actualizarCalculoTrato() {
            const pagado = parseFloat($('#modal_monto_pagado').val()) || 0;
            const restante = Math.max(0, +(saldoActualCuota - pagado).toFixed(2));

            if (pagado > 0 && restante > 0) {
                $('#bloque_trato').removeClass('d-none');
                $('#trato_saldo_restante').text('Bs ' + restante.toFixed(2));
            } else {
                $('#bloque_trato').addClass('d-none');
                $('#crear_trato').prop('checked', false);
                $('#campos_trato').addClass('d-none');
                $('#nueva_fecha_vencimiento').prop('required', false);
            }

            if ($('#crear_trato').is(':checked') && restante > 0) {
                $('#campos_trato').removeClass('d-none');
                $('#nueva_fecha_vencimiento').prop('required', true);

                const pct = parseFloat($('#porcentaje_interes_extra').val()) || 0;
                const extra = Math.ceil(restante * (pct / 100));
                const totalNuevo = restante + extra;
                $('#trato_total_nuevo').text(`Bs ${totalNuevo.toFixed(2)} (Bs ${restante.toFixed(2)} + Bs ${extra.toFixed(2)} interés)`);
            } else {
                $('#campos_trato').addClass('d-none');
                $('#nueva_fecha_vencimiento').prop('required', false);
            }
        }

        $('.btn-cobrar-cuota').on('click', function () {
            const url = $(this).data('url');
            const numero = $(this).data('numero');
            saldoActualCuota = parseFloat($(this).data('saldo'));

            $('#formPagarCuota').attr('action', url);
            $('#modal_cuota_num').text(numero);
            $('#modal_cuota_saldo_txt').text('Bs ' + saldoActualCuota.toFixed(2));
            $('#modal_monto_pagado').attr('max', saldoActualCuota).val(saldoActualCuota);
            $('#crear_trato').prop('checked', false);

            actualizarCalculoTrato();
            $('#modalPagarCuota').modal('show');
        });

        $('#modal_monto_pagado, #porcentaje_interes_extra').on('input', actualizarCalculoTrato);
        $('#crear_trato').on('change', actualizarCalculoTrato);
    });
</script>
@stop