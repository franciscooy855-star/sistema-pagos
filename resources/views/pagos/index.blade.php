@extends('adminlte::page')

@section('title', 'Historial de Pagos')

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

        /* Botones */
        .btn-new, .btn-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 46px; padding: 0 18px; border: 0; border-radius: 10px;
            font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: background .15s, transform .05s, border-color .15s;
        }
        .btn-new { color: #fff; background: var(--blue); box-shadow: 0 6px 14px -6px rgba(0, 123, 255, .7); }
        .btn-new:hover { color: #fff; text-decoration: none; background: #006fe6; }
        .btn-ghost { color: #3d4b5c; background: var(--card); border: 1px solid #d5dce4; }
        .btn-ghost:hover { color: var(--text); text-decoration: none; background: #f4f6f9; border-color: #c2ccd7; }
        .btn-new:active, .btn-ghost:active { transform: translateY(1px); }
        .btn-new:focus-visible, .btn-ghost:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }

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

        /* Formularios y filtros */
        .fld label { display: block; margin-bottom: 6px; font-size: 13.5px; font-weight: 600; color: #3d4b5c; }
        .inp {
            width: 100%; height: 46px; padding: 0 14px;
            font: inherit; font-size: 16px; color: var(--text);
            background: #fff; border: 1px solid #d5dce4; border-radius: 10px;
            transition: border-color .15s, box-shadow .15s;
        }
        .inp::placeholder { color: #9aa6b2; }
        .inp:hover { border-color: #b8c3cf; }
        .inp:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(0, 123, 255, .14); }

        .filter-grid { display: grid; grid-template-columns: 1fr; gap: 14px 16px; align-items: end; }
        .filter-actions { display: flex; gap: 10px; }
        .filter-actions > * { flex: 1; }

        @media (min-width: 576px) { .content-header { padding: 20px 1.2rem 8px; } }
        @media (min-width: 768px) {
            .filter-grid { grid-template-columns: minmax(0, 5fr) minmax(0, 4fr) auto; }
            .filter-actions > * { flex: none; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }

        /* Tabla */
        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .tbl { width: 100%; margin: 0; border-collapse: collapse; font-size: 14px; color: var(--text); }
        .tbl thead th { padding: 12px 14px; border: 0; border-bottom: 1px solid var(--line); background: #f8fafc; font-size: 12.5px; font-weight: 700; color: var(--muted); white-space: nowrap; }
        .tbl tbody td { padding: 13px 14px; border: 0; border-bottom: 1px solid #eef1f5; vertical-align: middle; white-space: nowrap; }
        .tbl tbody tr:last-child td { border-bottom: 0; }
        .tbl tbody tr:hover { background: #f8fafc; }
        .tbl .num { text-align: right; font-variant-numeric: tabular-nums; }
        .tbl thead th.num { text-align: right; }
        .tbl .muted { color: var(--muted); }
        .tbl .strong { font-weight: 700; }
        .tbl .neg { color: #c82333; }
        .tbl .pos { color: #1e7e34; }
        .tbl .sub { display: block; font-size: 12.5px; font-weight: 400; color: var(--muted); }
        .tbl a.cli { font-weight: 700; color: var(--blue); text-decoration: none; }
        .tbl a.cli:hover { text-decoration: underline; }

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
            .tbl tbody td::before { content: attr(data-label); flex: none; font-size: 12.5px; color: var(--muted); text-align: left; }
            .tbl td.empty { display: block; text-align: center; padding: 28px 0; }
            .tbl td.empty::before { display: none; }
        }
    </style>
@stop

@section('content_header')
    <div class="page-head">
        <div>
            <h1>Historial general de pagos</h1>
            <div class="page-sub">Registro cronológico de todos los cobros realizados en hora boliviana.</div>
        </div>
    </div>
@stop

@section('content')
    {{-- Filtros --}}
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('pagos.index') }}" method="GET" class="filter-grid">
                <div class="fld">
                    <label for="buscar">Buscar cliente (CI, nombre o apellido)</label>
                    <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="inp" placeholder="Ej. María o 7845123">
                </div>
                <div class="fld">
                    <label for="fecha">Filtrar por fecha exacta</label>
                    <input type="date" id="fecha" name="fecha" value="{{ request('fecha') }}" class="inp">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-new">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                    <a href="{{ route('pagos.index') }}" class="btn-ghost">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="panel">
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Fecha y hora (BO)</th>
                        <th>Cliente</th>
                        <th>Préstamo</th>
                        <th>Tipo de pago</th>
                        <th>Método</th>
                        <th class="num">A cuota</th>
                        <th class="num">A mora</th>
                        <th class="num">Total pagado</th>
                        <th>Registró</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        @php
                            $badgeTipo = [
                                'cuota_completa' => 'success',
                                'pago_parcial' => 'warning',
                                'solo_mora' => 'danger',
                                'liquidacion_enganche' => 'info',
                            ];
                        @endphp
                        <tr>
                            <td data-label="Fecha y hora (BO)">{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                            <td data-label="Cliente" class="strong">{{ $pago->prestamo->cliente->nombre_completo }}</td>
                            <td data-label="Préstamo">
                                <div>
                                    <a href="{{ route('prestamos.show', $pago->prestamo) }}" class="cli">
                                        Préstamo #{{ $pago->prestamo_id }}
                                    </a>
                                    @if ($pago->cuota)
                                        <span class="sub">Cuota #{{ $pago->cuota->numero_cuota }}</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Tipo de pago">
                                <span class="pill pill-{{ $badgeTipo[$pago->tipo_pago] ?? 'secondary' }}">
                                    {{ strtoupper(str_replace('_', ' ', $pago->tipo_pago)) }}
                                </span>
                            </td>
                            <td data-label="Método">{{ strtoupper($pago->metodo_pago) }}</td>
                            <td data-label="A cuota" class="num">Bs {{ number_format($pago->monto_a_cuota, 2) }}</td>
                            <td data-label="A mora" class="num {{ $pago->monto_a_mora > 0 ? 'neg strong' : 'muted' }}">
                                Bs {{ number_format($pago->monto_a_mora, 2) }}
                            </td>
                            <td data-label="Total pagado" class="num pos strong">Bs {{ number_format($pago->monto_pagado, 2) }}</td>
                            <td data-label="Registró">{{ $pago->usuario->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty muted">No hay pagos registrados con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pagos->hasPages())
            <div class="panel-foot">
                {{ $pagos->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@stop