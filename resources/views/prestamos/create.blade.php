@extends('adminlte::page')

@section('title', 'Nuevo Préstamo')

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
        .panel-open { overflow: visible; }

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

        /* Buscador de cliente */
        .cli-picker { position: relative; }
        .cli-input-wrap { position: relative; }
        .cli-input-wrap .cli-ico {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-size: 14px; pointer-events: none;
        }
        .cli-input-wrap .inp { padding-left: 38px; padding-right: 40px; }
        .cli-input-wrap.is-selected .inp { border-color: #28a745; background: #f8fff9; }
        .cli-input-wrap.is-selected .cli-ico { color: #28a745; }
        .cli-clear {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            width: 30px; height: 30px; border: 0; border-radius: 8px;
            background: transparent; color: var(--muted); font-size: 14px;
            display: grid; place-items: center; cursor: pointer; transition: background .15s, color .15s;
        }
        .cli-clear:hover { background: #eef1f5; color: var(--text); }
        .cli-menu {
            position: absolute; left: 0; right: 0; top: calc(100% + 6px); z-index: 40;
            background: var(--card); border: 1px solid var(--line); border-radius: 12px;
            box-shadow: 0 14px 32px -8px rgba(31, 45, 61, .22);
            max-height: 290px; overflow-y: auto; -webkit-overflow-scrolling: touch;
        }
        .cli-item {
            width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 11px 14px; border: 0; border-bottom: 1px solid #eef1f5;
            background: transparent; text-align: left; cursor: pointer; font: inherit;
            transition: background .1s;
        }
        .cli-item:last-child { border-bottom: 0; }
        .cli-item:hover, .cli-item.is-active { background: rgba(0, 123, 255, .08); }
        .cli-item-main { min-width: 0; }
        .cli-item-name { display: block; font-size: 14.5px; font-weight: 600; color: var(--text); overflow-wrap: anywhere; }
        .cli-item-meta { display: block; font-size: 12.5px; color: var(--muted); margin-top: 2px; }
        .cli-empty, .cli-more { padding: 12px 14px; text-align: center; font-size: 13px; color: var(--muted); }
        .cli-more { background: #f8fafc; border-top: 1px solid #eef1f5; font-size: 12px; }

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

        .loan-layout { display: grid; grid-template-columns: 1fr; gap: 18px; align-items: start; }
        @media (min-width: 992px) {
            .loan-layout { grid-template-columns: minmax(0, 1fr) 360px; }
            .summary { position: sticky; top: 76px; }
        }
        .loan-layout .panel { margin-bottom: 0; }

        .enganche { padding: 14px 16px; border-radius: 12px; background: #fff8e1; border: 1px solid #ffe08a; color: #6b4b00; }
        .enganche .check { color: #5b4300; }
        .enganche .fld { margin-top: 14px; }
        .enganche .hint { color: #7a5c0a; }

        .extra-sem { padding: 14px 16px; border-radius: 12px; background: rgba(0, 123, 255, .07); border: 1px solid rgba(0, 123, 255, .24); color: #004a99; }
        .extra-sem-grid { display: grid; grid-template-columns: 1fr; gap: 12px 16px; align-items: center; }
        .extra-sem p { margin: 5px 0 0; font-size: 13px; color: #3d4b5c; line-height: 1.45; }
        .extra-sem .fld label { color: #004a99; font-size: 13px; }
        @media (min-width: 768px) { .extra-sem-grid { grid-template-columns: minmax(0, 1fr) 230px; } }

        @media (min-width: 768px) { #grupo_valor_mora.d-none + .obs { grid-column: 1 / -1; } }

        .sum-list { list-style: none; margin: 0; padding: 0; }
        .sum-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding: 11px 0; border-bottom: 1px solid #eef1f5; font-size: 14px; }
        .sum-row span { color: var(--muted); }
        .sum-row strong { text-align: right; color: var(--text); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
        .sum-row.neg span, .sum-row.neg strong { color: #c82333; }
        .sum-row.info span, .sum-row.info strong { color: #0062cc; }
        .sum-row.last { border-bottom: 0; }
        .sum-hl { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 10px 0; padding: 13px 14px; border-radius: 12px; }
        .sum-hl span { font-size: 14px; font-weight: 600; }
        .sum-hl strong { font-size: 20px; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; text-align: right; }
        .sum-green { background: rgba(40, 167, 69, .1); }
        .sum-green span, .sum-green strong { color: #1e7e34; }
        .sum-blue { background: rgba(0, 123, 255, .09); }
        .sum-blue span, .sum-blue strong { color: #0062cc; }
        .sum-actions { display: grid; gap: 10px; margin-top: 16px; }
        .sum-actions .btn-new, .sum-actions .btn-ghost { width: 100%; }
        .alert.d-none { display: none !important; }
    </style>
@stop

@section('content_header')
    <a href="{{ route('prestamos.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Volver a préstamos</a>
    <div class="page-head">
        <div>
            <h1>Registrar nuevo préstamo / enganche</h1>
            <div class="page-sub">Los campos con <span class="req">*</span> son obligatorios.</div>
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

    @php
        $clientesData = $clientes->map(function ($c) {
            return [
                'id' => $c->id,
                'nombre' => $c->nombre_completo,
                'ci' => (string) $c->ci,
                'telefono' => (string) ($c->telefono ?? ''),
                'deuda' => (float) $c->prestamosActivos->sum('saldo_pendiente'),
                'prestamos' => $c->prestamosActivos->map(fn ($p) => [
                    'id' => $p->id,
                    'saldo' => (float) $p->saldo_pendiente,
                    'mora' => (float) $p->mora_acumulada,
                    'estado' => $p->estado,
                ])->values()->all(),
            ];
        })->values();

        $clienteInicialId = old('cliente_id', $clienteSeleccionado);
        $prestamoAnteriorInicial = old('prestamo_anterior_id');
    @endphp

    <form action="{{ route('prestamos.store') }}" method="POST" id="form_prestamo">
        @csrf
        <div class="loan-layout">
            {{-- Formulario principal --}}
            <div class="panel panel-open">
                <div class="panel-head"><h3>Datos del acuerdo</h3></div>
                <div class="panel-body">
                    <div class="form-grid">
                        <div class="fld span-6">
                            <label for="cliente_buscar">Cliente <span class="req">*</span></label>
                            <div class="cli-picker" id="cli_picker">
                                <input type="hidden" name="cliente_id" id="cliente_id" value="{{ $clienteInicialId }}">
                                <div class="cli-input-wrap" id="cli_input_wrap">
                                    <i class="fas fa-search cli-ico" id="cli_ico"></i>
                                    <input type="text"
                                        id="cliente_buscar"
                                        class="inp"
                                        placeholder="Buscar por nombre, apellido, CI o teléfono..."
                                        autocomplete="off"
                                        required>
                                    <button type="button" id="cliente_limpiar" class="cli-clear d-none" title="Cambiar cliente" aria-label="Limpiar selección">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="cli-menu d-none" id="cliente_lista" role="listbox"></div>
                            </div>
                            <small class="hint">Escribe para filtrar y selecciona el cliente de la lista ({{ $clientes->count() }} activos).</small>
                        </div>

                        {{-- Caja de Enganche (aparece si el cliente tiene préstamos pendientes) --}}
                        <div id="bloque_enganche" class="enganche span-6 d-none">
                            <label class="check">
                                <input type="checkbox" id="es_enganche" name="es_enganche" value="1" {{ old('es_enganche') ? 'checked' : '' }}>
                                <span>Hacer enganche / renovación (descontar deuda pendiente del nuevo capital)</span>
                            </label>
                            <div id="selector_prestamo_anterior" class="fld d-none">
                                <label for="prestamo_anterior_id">Préstamo pendiente a liquidar:</label>
                                <select name="prestamo_anterior_id" id="prestamo_anterior_id" class="inp"></select>
                                <small class="hint">
                                    El interés correrá sobre el <strong>capital total</strong> del nuevo préstamo, pero solo entregarás en efectivo la diferencia.
                                </small>
                            </div>
                        </div>

                        <div class="fld span-2">
                            <label for="monto_capital">Monto a prestar (Bs) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="1" inputmode="decimal" name="monto_capital" id="monto_capital" value="{{ old('monto_capital', 500) }}" class="inp" required>
                        </div>
                        <div class="fld span-2">
                            <label for="porcentaje_interes">Interés base 3 cuotas (%) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="0" inputmode="decimal" name="porcentaje_interes" id="porcentaje_interes" value="{{ old('porcentaje_interes', 20) }}" class="inp" required>
                            <small class="hint">Cubre las 3 primeras cuotas (21 días).</small>
                        </div>
                        <div class="fld span-2">
                            <label for="numero_cuotas">Cantidad de cuotas (mín. 3) <span class="req">*</span></label>
                            <input type="number" min="3" max="100" inputmode="numeric" name="numero_cuotas" id="numero_cuotas" value="{{ old('numero_cuotas', 3) }}" class="inp" required>
                            <small class="hint">Desde 4 cuotas suma interés extra por semana.</small>
                        </div>

                        {{-- Bloque automático cuando son 4 o más cuotas --}}
                        <div id="bloque_semanas_extra" class="extra-sem span-6 d-none">
                            <div class="extra-sem-grid">
                                <div>
                                    <strong><i class="fas fa-calendar-plus"></i> Interés por semanas adicionales (<span id="txt_semanas_extra">1</span> sem. extra)</strong>
                                    <p>
                                        Por defecto calcula el proporcional a 21 días (<code>Interés base ÷ 3</code> por cada semana extra).
                                        Si deseas cobrar otro porcentaje por semana extra, escríbelo aquí:
                                    </p>
                                </div>
                                <div class="fld">
                                    <label for="porcentaje_interes_extra_semana">% Extra por semana (opcional)</label>
                                    <input type="number" step="0.01" min="0" max="100" inputmode="decimal"
                                        name="porcentaje_interes_extra_semana"
                                        id="porcentaje_interes_extra_semana"
                                        value="{{ old('porcentaje_interes_extra_semana') }}"
                                        class="inp"
                                        placeholder="Vacío = auto (6.67%/sem)">
                                </div>
                            </div>
                        </div>

                        <div class="fld span-2">
                            <label for="frecuencia_pago">Frecuencia de cobro <span class="req">*</span></label>
                            <select name="frecuencia_pago" id="frecuencia_pago" class="inp" required>
                                <option value="semanal" {{ old('frecuencia_pago', 'semanal') === 'semanal' ? 'selected' : '' }}>Semanal (cada 7 días)</option>
                                <option value="diario" {{ old('frecuencia_pago') === 'diario' ? 'selected' : '' }}>Diario</option>
                                <option value="quincenal" {{ old('frecuencia_pago') === 'quincenal' ? 'selected' : '' }}>Quincenal (cada 15 días)</option>
                                <option value="mensual" {{ old('frecuencia_pago') === 'mensual' ? 'selected' : '' }}>Mensual (cada 30 días)</option>
                            </select>
                        </div>
                        <div class="fld span-2">
                            <label for="plazo_dias">Plazo límite (días) <span class="req">*</span></label>
                            <input type="number" min="1" inputmode="numeric" name="plazo_dias" id="plazo_dias" value="{{ old('plazo_dias', 21) }}" class="inp" required>
                            <small class="hint">Al día siguiente corre mora (ej. día 22 o 29).</small>
                        </div>
                        <div class="fld span-2">
                            <label for="tipo_mora">Tipo de mora diaria <span class="req">*</span></label>
                            <select name="tipo_mora" id="tipo_mora" class="inp" required>
                                <option value="proporcional_interes" {{ old('tipo_mora', 'proporcional_interes') === 'proporcional_interes' ? 'selected' : '' }}>Proporcional al interés</option>
                                <option value="porcentaje_diario" {{ old('tipo_mora') === 'porcentaje_diario' ? 'selected' : '' }}>Porcentaje diario (%)</option>
                                <option value="monto_fijo_diario" {{ old('tipo_mora') === 'monto_fijo_diario' ? 'selected' : '' }}>Monto fijo diario (Bs)</option>
                            </select>
                        </div>

                        <div class="fld span-2 d-none" id="grupo_valor_mora">
                            <label for="valor_mora_diaria" id="label_valor_mora">Valor mora diaria</label>
                            <input type="number" step="0.01" min="0" inputmode="decimal" name="valor_mora_diaria" id="valor_mora_diaria" value="{{ old('valor_mora_diaria', 0) }}" class="inp">
                        </div>
                        <div class="fld span-4 obs">
                            <label for="observaciones">Observaciones</label>
                            <input type="text" id="observaciones" name="observaciones" value="{{ old('observaciones') }}" class="inp" placeholder="Opcional">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Resumen calculado en tiempo real --}}
            <aside class="panel summary">
                <div class="panel-head">
                    <h3><i class="fas fa-calculator mr-1"></i> Simulación en vivo</h3>
                </div>
                <div class="panel-body">
                    <ul class="sum-list">
                        <li class="sum-row">
                            <span>Capital (base interés):</span>
                            <strong id="res_capital">Bs 0.00</strong>
                        </li>
                        <li class="sum-row neg">
                            <span>Descuento deuda anterior:</span>
                            <strong id="res_descuento">- Bs 0.00</strong>
                        </li>
                    </ul>
                    <div class="sum-hl sum-green">
                        <span>Efectivo a entregar</span>
                        <strong id="res_entregado">Bs 0.00</strong>
                    </div>
                    <ul class="sum-list">
                        <li class="sum-row">
                            <span>Interés base (3 cuotas):</span>
                            <strong id="res_interes_base">Bs 0.00</strong>
                        </li>
                        <li class="sum-row info d-none" id="fila_interes_extra">
                            <span>Interés extra (<span id="res_sem_extra_lbl">0</span> sem.):</span>
                            <strong id="res_interes_extra">+ Bs 0.00</strong>
                        </li>
                        <li class="sum-row last">
                            <span>Cuota exacta:</span>
                            <strong class="text-muted" id="res_cuota_exacta" style="font-weight:500">Bs 0.00</strong>
                        </li>
                    </ul>
                    <div class="sum-hl sum-blue">
                        <span>Cuota redondeada (entero)</span>
                        <strong id="res_cuota_redondeada">Bs 0.00</strong>
                    </div>
                    <ul class="sum-list">
                        <li class="sum-row last">
                            <span>Total a cobrar al cliente:</span>
                            <strong id="res_total_final">Bs 0.00</strong>
                        </li>
                    </ul>

                    <div id="alerta_enganche_invalido" class="alert alert-danger mt-3 d-none">
                        El capital nuevo debe ser mayor a la deuda pendiente a descontar.
                    </div>

                    <div class="sum-actions">
                        <button type="submit" id="btn_guardar" class="btn-new">
                            <i class="fas fa-check-circle"></i> Registrar préstamo
                        </button>
                        <a href="{{ route('prestamos.index') }}" class="btn-ghost">Cancelar</a>
                    </div>
                </div>
            </aside>
        </div>
    </form>
@stop

@section('js')
<script>
    $(function () {
        const CLIENTES = @json($clientesData);
        const CLIENTE_INICIAL_ID = @json($clienteInicialId);
        const PRESTAMO_ANTERIOR_INICIAL = @json($prestamoAnteriorInicial);
        const MAX_RESULTADOS = 40;

        let clienteActual = null;
        let resultadosVisibles = [];
        let indiceActivo = -1;

        const $inputBuscar = $('#cliente_buscar');
        const $inputHidden = $('#cliente_id');
        const $wrap = $('#cli_input_wrap');
        const $ico = $('#cli_ico');
        const $btnLimpiar = $('#cliente_limpiar');
        const $menu = $('#cliente_lista');

        function normalizar(texto) {
            return String(texto || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        }

        function escaparHtml(texto) {
            return String(texto || '').replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        // Precalcula texto buscable para que filtrar 1,000+ clientes sea instantáneo
        CLIENTES.forEach(c => {
            c._busqueda = normalizar(`${c.nombre} ${c.ci} ${c.telefono}`);
        });

        function renderLista(termino) {
            const q = normalizar(termino);
            const tokens = q ? q.split(/\s+/) : [];

            const coincidencias = tokens.length === 0
                ? CLIENTES
                : CLIENTES.filter(c => tokens.every(t => c._busqueda.includes(t)));

            resultadosVisibles = coincidencias.slice(0, MAX_RESULTADOS);
            indiceActivo = resultadosVisibles.length > 0 ? 0 : -1;

            if (resultadosVisibles.length === 0) {
                $menu.html('<div class="cli-empty">No se encontraron clientes que coincidan.</div>');
            } else {
                let html = resultadosVisibles.map((c, idx) => {
                    const meta = [`CI: ${escaparHtml(c.ci)}`];
                    if (c.telefono) meta.push(`Tel: ${escaparHtml(c.telefono)}`);

                    const deudaHtml = c.deuda > 0
                        ? `<span class="pill pill-warning">Deuda: Bs ${c.deuda.toFixed(2)}</span>`
                        : '';

                    return `
                        <button type="button" class="cli-item ${idx === 0 ? 'is-active' : ''}" data-idx="${idx}" role="option">
                            <span class="cli-item-main">
                                <span class="cli-item-name">${escaparHtml(c.nombre)}</span>
                                <span class="cli-item-meta">${meta.join(' · ')}</span>
                            </span>
                            ${deudaHtml}
                        </button>
                    `;
                }).join('');

                if (coincidencias.length > MAX_RESULTADOS) {
                    html += `<div class="cli-more">Mostrando ${MAX_RESULTADOS} de ${coincidencias.length} clientes. Escribe más para afinar la búsqueda.</div>`;
                }

                $menu.html(html);
            }

            $menu.removeClass('d-none');
        }

        function cerrarLista() {
            $menu.addClass('d-none');
            indiceActivo = -1;
        }

        function seleccionarCliente(cliente, esCargaInicial = false) {
            clienteActual = cliente;
            $inputHidden.val(cliente.id);
            $inputBuscar.val(`${cliente.nombre} (CI: ${cliente.ci})`);
            $inputBuscar[0].setCustomValidity('');
            $wrap.addClass('is-selected');
            $ico.removeClass('fa-search').addClass('fa-user-check');
            $btnLimpiar.removeClass('d-none');
            cerrarLista();
            actualizarEngancheCliente(esCargaInicial);
        }

        function limpiarSeleccion(enfocar = false) {
            clienteActual = null;
            $inputHidden.val('');
            $wrap.removeClass('is-selected');
            $ico.removeClass('fa-user-check').addClass('fa-search');
            if (enfocar) {
                $inputBuscar.val('').focus();
                $btnLimpiar.addClass('d-none');
                $inputBuscar[0].setCustomValidity('');
                renderLista('');
            }
            actualizarEngancheCliente(false);
        }

        function actualizarItemActivo() {
            const $items = $menu.find('.cli-item');
            $items.removeClass('is-active');
            if (indiceActivo >= 0 && indiceActivo < $items.length) {
                const $activo = $items.eq(indiceActivo).addClass('is-active');
                $activo[0].scrollIntoView({ block: 'nearest' });
            }
        }

        $inputBuscar.on('focus', function () {
            renderLista(clienteActual ? '' : $(this).val());
        });

        $inputBuscar.on('input', function () {
            const texto = $(this).val();
            if (clienteActual) {
                limpiarSeleccion(false);
            }
            $btnLimpiar.toggleClass('d-none', texto.length === 0);
            this.setCustomValidity(texto.trim() ? 'Selecciona un cliente de la lista.' : '');
            renderLista(texto);
        });

        $inputBuscar.on('keydown', function (e) {
            if ($menu.hasClass('d-none')) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    renderLista(clienteActual ? '' : $(this).val());
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (resultadosVisibles.length > 0) {
                    indiceActivo = (indiceActivo + 1) % resultadosVisibles.length;
                    actualizarItemActivo();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (resultadosVisibles.length > 0) {
                    indiceActivo = (indiceActivo - 1 + resultadosVisibles.length) % resultadosVisibles.length;
                    actualizarItemActivo();
                }
            } else if (e.key === 'Enter') {
                if (indiceActivo >= 0 && resultadosVisibles[indiceActivo]) {
                    e.preventDefault();
                    seleccionarCliente(resultadosVisibles[indiceActivo]);
                }
            } else if (e.key === 'Escape') {
                cerrarLista();
            }
        });

        $menu.on('click', '.cli-item', function () {
            const idx = parseInt($(this).data('idx'), 10);
            if (resultadosVisibles[idx]) {
                seleccionarCliente(resultadosVisibles[idx]);
            }
        });

        $btnLimpiar.on('click', function () {
            limpiarSeleccion(true);
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#cli_picker').length) {
                cerrarLista();
            }
        });

        $('#form_prestamo').on('submit', function (e) {
            if (!$inputHidden.val()) {
                e.preventDefault();
                $inputBuscar[0].setCustomValidity('Selecciona un cliente válido de la lista.');
                $inputBuscar[0].reportValidity();
                $inputBuscar.focus();
            }
        });

        // --- Cálculos del préstamo, enganche y mora ---
        function actualizarPlazoSugerido() {
            const cuotas = Math.max(3, parseInt($('#numero_cuotas').val()) || 3);
            const freq = $('#frecuencia_pago').val();
            const multiplicador = { diario: 1, semanal: 7, quincenal: 15, mensual: 30 }[freq] || 7;
            $('#plazo_dias').val(cuotas * multiplicador);
        }

        function actualizarTipoMora() {
            const tipo = $('#tipo_mora').val();
            if (tipo === 'proporcional_interes') {
                $('#grupo_valor_mora').addClass('d-none');
                $('#valor_mora_diaria').val(0);
            } else {
                $('#grupo_valor_mora').removeClass('d-none');
                $('#label_valor_mora').text(tipo === 'porcentaje_diario' ? 'Porcentaje diario (%)' : 'Monto fijo por día (Bs)');
            }
        }

        function actualizarEngancheCliente(usarAnteriorInicial = false) {
            const prestamos = clienteActual ? clienteActual.prestamos : [];

            if (prestamos.length > 0) {
                $('#bloque_enganche').removeClass('d-none');
                const selectAnterior = $('#prestamo_anterior_id');
                selectAnterior.empty();

                prestamos.forEach(p => {
                    const selected = usarAnteriorInicial && String(p.id) === String(PRESTAMO_ANTERIOR_INICIAL) ? 'selected' : '';
                    selectAnterior.append(
                        `<option value="${p.id}" data-saldo="${p.saldo}" ${selected}>
                            Préstamo #${p.id} — Saldo pendiente: Bs ${p.saldo.toFixed(2)} (${p.estado.toUpperCase()})
                        </option>`
                    );
                });
            } else {
                $('#bloque_enganche').addClass('d-none');
                $('#es_enganche').prop('checked', false);
                $('#selector_prestamo_anterior').addClass('d-none');
            }
            recalcular();
        }

        function recalcular() {
            const capital = parseFloat($('#monto_capital').val()) || 0;
            const porcentaje = parseFloat($('#porcentaje_interes').val()) || 0;
            const cuotasRaw = parseInt($('#numero_cuotas').val()) || 3;
            const cuotas = Math.max(3, cuotasRaw);
            const semanasExtra = Math.max(0, cuotas - 3);

            let descuento = 0;
            if ($('#es_enganche').is(':checked')) {
                $('#selector_prestamo_anterior').removeClass('d-none');
                descuento = parseFloat($('#prestamo_anterior_id option:selected').data('saldo')) || 0;
            } else {
                $('#selector_prestamo_anterior').addClass('d-none');
            }

            const entregado = capital - descuento;
            const interesBase = capital * (porcentaje / 100);

            let interesExtra = 0;
            if (semanasExtra > 0) {
                $('#bloque_semanas_extra').removeClass('d-none');
                $('#txt_semanas_extra').text(semanasExtra);
                $('#fila_interes_extra').removeClass('d-none');
                $('#res_sem_extra_lbl').text(semanasExtra);

                const extraManualRaw = $('#porcentaje_interes_extra_semana').val();
                if (extraManualRaw !== '' && !isNaN(parseFloat(extraManualRaw))) {
                    interesExtra = (capital * (parseFloat(extraManualRaw) / 100)) * semanasExtra;
                } else {
                    // Regla proporcional 21 días: (interesBase / 3) por semana extra
                    interesExtra = (interesBase / 3) * semanasExtra;
                }
            } else {
                $('#bloque_semanas_extra').addClass('d-none');
                $('#fila_interes_extra').addClass('d-none');
            }

            const totalBase = capital + interesBase + interesExtra;
            const cuotaExacta = totalBase / cuotas;
            const cuotaRedondeada = Math.ceil(cuotaExacta);
            const totalFinal = cuotaRedondeada * cuotas;

            $('#res_capital').text('Bs ' + capital.toFixed(2));
            $('#res_descuento').text('- Bs ' + descuento.toFixed(2));
            $('#res_entregado').text('Bs ' + entregado.toFixed(2));
            $('#res_interes_base').text('Bs ' + interesBase.toFixed(2));
            $('#res_interes_extra').text('+ Bs ' + interesExtra.toFixed(2));
            $('#res_cuota_exacta').text('Bs ' + cuotaExacta.toFixed(2));
            $('#res_cuota_redondeada').text('Bs ' + cuotaRedondeada.toFixed(2));
            $('#res_total_final').text('Bs ' + totalFinal.toFixed(2));

            const engancheInvalido = $('#es_enganche').is(':checked') && entregado <= 0;
            $('#alerta_enganche_invalido').toggleClass('d-none', !engancheInvalido);
            $('#btn_guardar').prop('disabled', engancheInvalido || cuotasRaw < 3);
        }

        $('#es_enganche, #prestamo_anterior_id').on('change', recalcular);
        $('#monto_capital, #porcentaje_interes, #porcentaje_interes_extra_semana').on('input', recalcular);
        $('#numero_cuotas, #frecuencia_pago').on('change input', function () {
            actualizarPlazoSugerido();
            recalcular();
        });
        $('#tipo_mora').on('change', actualizarTipoMora);

        // Inicialización (incluye preselección si viene ?cliente_id= o tras error de validación)
        actualizarTipoMora();
        if (CLIENTE_INICIAL_ID) {
            const encontrado = CLIENTES.find(c => String(c.id) === String(CLIENTE_INICIAL_ID));
            if (encontrado) {
                seleccionarCliente(encontrado, true);
            } else {
                actualizarEngancheCliente(false);
            }
        } else {
            actualizarEngancheCliente(false);
        }
    });
</script>
@stop