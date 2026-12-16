@extends('adminlte::page')

@section('title', 'Préstamos')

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

        .filters { display: grid; grid-template-columns: 1fr; gap: 14px; }
        .f-actions { display: flex; gap: 10px; }
        .f-actions > * { flex: 1; }
        .search { position: relative; }
        .search svg { position: absolute; left: 14px; top: 50%; width: 16px; height: 16px; transform: translateY(-50%); color: #8793a1; pointer-events: none; }
        .search .inp { padding-left: 42px; }
        @media (min-width: 768px) {
            .filters { grid-template-columns: minmax(0, 2.2fr) minmax(0, 1.4fr) auto; align-items: end; }
            .f-actions > * { flex: none; }
        }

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
    </style>
@stop

@section('content_header')
    <div class="page-head">
        <h1>Gestión de préstamos</h1>
        <a href="{{ route('prestamos.create') }}" class="btn-new">
            <i class="fas fa-plus"></i> Nuevo préstamo / enganche
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
        </div>
    @endif

    {{-- Filtros --}}
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('prestamos.index') }}" method="GET" class="filters">
                <div class="fld">
                    <label for="buscar">Buscar por cliente o CI</label>
                    <div class="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="inp" placeholder="Nombre, apellido o CI">
                    </div>
                </div>
                <div class="fld">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="inp">
                        <option value="">Todos</option>
                        <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo (Al día)</option>
                        <option value="en_mora" {{ request('estado') === 'en_mora' ? 'selected' : '' }}>En Mora</option>
                        <option value="pagado" {{ request('estado') === 'pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="renovado" {{ request('estado') === 'renovado' ? 'selected' : '' }}>Renovado (Enganche)</option>
                    </select>
                </div>
                <div class="f-actions">
                    <button type="submit" class="btn-new">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                    <a href="{{ route('prestamos.index') }}" class="btn-ghost">Limpiar</a>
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
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th class="num">Capital</th>
                        <th class="num">Entregado</th>
                        <th>Cuotas</th>
                        <th>Vence</th>
                        <th class="num">Mora</th>
                        <th class="num">Saldo pendiente</th>
                        <th>Estado</th>
                        <th style="text-align:right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prestamos as $prestamo)
                        @php
                            $colores = ['activo' => 'info', 'en_mora' => 'danger', 'pagado' => 'success', 'renovado' => 'secondary', 'anulado' => 'dark'];
                        @endphp
                        <tr>
                            <td data-label="#" class="strong">#{{ $prestamo->id }}</td>
                            <td data-label="Cliente">
                                <div>
                                    <a href="{{ route('clientes.show', $prestamo->cliente) }}" class="cli">
                                        {{ $prestamo->cliente->nombre_completo }}
                                    </a>
                                    <span class="sub">CI: {{ $prestamo->cliente->ci }}</span>
                                </div>
                            </td>
                            <td data-label="Tipo">
                                @if ($prestamo->es_enganche)
                                    <span class="pill pill-warning">Enganche</span>
                                @else
                                    <span class="pill pill-secondary">Normal</span>
                                @endif
                            </td>
                            <td data-label="Capital" class="num">Bs {{ number_format($prestamo->monto_capital, 2) }}</td>
                            <td data-label="Entregado" class="num pos strong">Bs {{ number_format($prestamo->monto_entregado, 2) }}</td>
                            <td data-label="Cuotas">{{ $prestamo->numero_cuotas }} ({{ ucfirst($prestamo->frecuencia_pago) }})</td>
                            <td data-label="Vence">
                                <div>
                                    {{ $prestamo->fecha_vencimiento->format('d/m/Y') }}
                                    <span class="sub">Plazo: {{ $prestamo->plazo_dias }} días</span>
                                </div>
                            </td>
                            <td data-label="Mora" class="num">
                                @if ($prestamo->mora_acumulada > 0)
                                    <span class="neg strong">
                                        Bs {{ number_format($prestamo->mora_acumulada, 2) }} ({{ $prestamo->dias_mora }}d)
                                    </span>
                                @else
                                    <span class="muted">Bs 0.00</span>
                                @endif
                            </td>
                            <td data-label="Saldo pendiente" class="num strong">Bs {{ number_format($prestamo->saldo_pendiente, 2) }}</td>
                            <td data-label="Estado">
                                <span class="pill pill-{{ $colores[$prestamo->estado] ?? 'secondary' }}">
                                    {{ strtoupper(str_replace('_', ' ', $prestamo->estado)) }}
                                </span>
                            </td>
                            <td class="act-cell" style="text-align:right">
                                <div class="acts">
                                    <a href="{{ route('prestamos.show', $prestamo) }}" class="ico-btn ico-open">
                                        <i class="fas fa-eye"></i> Gestionar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty muted">No se encontraron préstamos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($prestamos->hasPages())
            <div class="panel-foot">
                {{ $prestamos->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@stop