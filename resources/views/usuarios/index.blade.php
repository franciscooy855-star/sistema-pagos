@extends('adminlte::page')

@section('title', 'Usuarios')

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

        /* Filtros */
        .filters { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .f-search, .f-actions { grid-column: 1 / -1; }
        .f-actions { display: flex; gap: 10px; }
        .f-actions > * { flex: 1; }
        .search { position: relative; }
        .search svg { position: absolute; left: 14px; top: 50%; width: 16px; height: 16px; transform: translateY(-50%); color: #8793a1; pointer-events: none; }
        .search .inp { padding-left: 42px; }

        /* Tabla */
        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .tbl { width: 100%; margin: 0; border-collapse: collapse; font-size: 14px; color: var(--text); }
        .tbl thead th { padding: 12px 16px; border: 0; border-bottom: 1px solid var(--line); background: #f8fafc; font-size: 12.5px; font-weight: 700; color: var(--muted); white-space: nowrap; }
        .tbl tbody td { padding: 13px 16px; border: 0; border-bottom: 1px solid #eef1f5; vertical-align: middle; white-space: nowrap; }
        .tbl tbody tr:last-child td { border-bottom: 0; }
        .tbl tbody tr:hover { background: #f8fafc; }
        .tbl .muted { color: var(--muted); }
        .who { display: flex; align-items: center; gap: 12px; font-weight: 600; }
        .who .pill { margin-left: 2px; }

        .acts { display: inline-flex; gap: 8px; justify-content: flex-end; }
        .acts form { margin: 0; }
        .ico-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            min-width: 38px; height: 38px; padding: 0 11px; border: 0; border-radius: 9px;
            font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: background .15s;
        }
        .ico-btn:hover { text-decoration: none; }
        .ico-btn:focus-visible { outline: 3px solid rgba(0, 123, 255, .35); outline-offset: 2px; }
        .ico-edit { background: rgba(255, 193, 7, .22); color: #8a6100; }
        .ico-edit:hover { background: rgba(255, 193, 7, .38); color: #6b4b00; }
        .ico-off { background: rgba(220, 53, 69, .12); color: #c82333; }
        .ico-off:hover { background: rgba(220, 53, 69, .22); }
        .ico-on { background: rgba(40, 167, 69, .15); color: #1e7e34; }
        .ico-on:hover { background: rgba(40, 167, 69, .26); }
        .btn-text { display: none; }

        /* Paginación */
        .panel-foot { padding: 12px 16px; border-top: 1px solid var(--line); overflow-x: auto; }
        .panel-foot .pagination { margin: 0; flex-wrap: wrap; justify-content: center; }
        .panel-foot .page-link { margin: 2px; border: 1px solid var(--line); border-radius: 8px; color: var(--blue); }
        .panel-foot .page-item.active .page-link { background: var(--blue); border-color: var(--blue); color: #fff; }
        .panel-foot .page-item.disabled .page-link { color: #a3adb8; background: #f8fafc; }

        @media (min-width: 768px) {
            .filters { grid-template-columns: minmax(0, 2.4fr) minmax(0, 1fr) minmax(0, 1fr) auto; align-items: end; }
            .f-search, .f-actions { grid-column: auto; }
            .f-actions > * { flex: none; }
        }

        /* Celular: la tabla pasa a tarjetas */
        @media (max-width: 767.98px) {
            .tbl thead { display: none; }
            .tbl, .tbl tbody, .tbl tr, .tbl td { display: block; width: 100%; }
            .tbl tbody tr { padding: 12px 16px; border-bottom: 1px solid var(--line); }
            .tbl tbody tr:last-child { border-bottom: 0; }
            .tbl tbody tr:hover { background: transparent; }
            .tbl tbody td { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 6px 0; border: 0; text-align: right; white-space: normal; }
            .tbl tbody td::before { content: attr(data-label); flex: none; font-size: 12.5px; color: var(--muted); text-align: left; }
            .tbl td.empty { display: block; text-align: center; padding: 28px 0; }
            .tbl td.empty::before { display: none; }
            .tbl td.act-cell { display: block; margin-top: 8px; padding-top: 12px; border-top: 1px dashed var(--line); }
            .tbl td.act-cell::before { display: none; }
            .acts { display: flex; width: 100%; }
            .acts > *, .acts form { flex: 1; }
            .acts .ico-btn { width: 100%; }
            .btn-text { display: inline; }
        }
    </style>
@stop

@section('content_header')
    <div class="page-head">
        <h1>Gestión de usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="btn-new">
            <i class="fas fa-user-plus"></i> Nuevo usuario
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">&times;</button>
        </div>
    @endif

    {{-- Filtros de búsqueda --}}
    <div class="panel">
        <div class="panel-body">
            <form action="{{ route('usuarios.index') }}" method="GET" class="filters">
                <div class="fld f-search">
                    <label for="buscar">Buscar por nombre o correo</label>
                    <div class="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="inp" placeholder="Ej. Juan o correo@...">
                    </div>
                </div>
                <div class="fld">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" class="inp">
                        <option value="">Todos</option>
                        <option value="admin" {{ request('rol') === 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="cobrador" {{ request('rol') === 'cobrador' ? 'selected' : '' }}>Cobrador</option>
                    </select>
                </div>
                <div class="fld">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="inp">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Desactivado</option>
                    </select>
                </div>
                <div class="f-actions">
                    <button type="submit" class="btn-new">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                    <a href="{{ route('usuarios.index') }}" class="btn-ghost">Limpiar</a>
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
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Creado por</th>
                        <th style="text-align:right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td data-label="ID" class="muted">{{ $usuario->id }}</td>
                            <td data-label="Nombre">
                                <div class="who">
                                    <span class="av {{ $usuario->rol === 'admin' ? '' : 'av-cobrador' }}">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
                                    <span>{{ $usuario->name }}</span>
                                    @if ($usuario->id === 1)
                                        <span class="pill pill-dark">Principal</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Correo">{{ $usuario->email }}</td>
                            <td data-label="Rol">
                                <span class="pill pill-{{ $usuario->rol === 'admin' ? 'primary' : 'info' }}">
                                    {{ strtoupper($usuario->rol) }}
                                </span>
                            </td>
                            <td data-label="Estado">
                                <span class="pill pill-{{ $usuario->estado ? 'success' : 'danger' }}">
                                    {{ $usuario->estado ? 'ACTIVO' : 'DESACTIVADO' }}
                                </span>
                            </td>
                            <td data-label="Creado por" class="muted">{{ $usuario->creador?->name ?? 'Registro Inicial' }}</td>
                            <td class="act-cell" style="text-align:right">
                                <div class="acts">
                                    <a href="{{ route('usuarios.edit', $usuario) }}" class="ico-btn ico-edit" title="Editar">
                                        <i class="fas fa-edit"></i><span class="btn-text">Editar</span>
                                    </a>

                                    @if ($usuario->id !== 1 && $usuario->id !== auth()->id())
                                        <form action="{{ route('usuarios.toggle-estado', $usuario) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="ico-btn {{ $usuario->estado ? 'ico-off' : 'ico-on' }}"
                                                title="{{ $usuario->estado ? 'Desactivar' : 'Activar' }}"
                                                onclick="return confirm('¿Seguro que deseas cambiar el estado de este usuario?')">
                                                <i class="fas fa-{{ $usuario->estado ? 'user-slash' : 'user-check' }}"></i>
                                                <span class="btn-text">{{ $usuario->estado ? 'Desactivar' : 'Activar' }}</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty muted">No se encontraron usuarios con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($usuarios->hasPages())
            <div class="panel-foot">
                {{ $usuarios->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@stop