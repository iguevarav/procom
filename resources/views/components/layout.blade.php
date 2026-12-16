@props(['title' => 'Resumen general', 'section' => 'Vista general'])
@php
$navigation = [
    'OPERACIÓN' => [['dashboard','Resumen general','home'],['orden_compra.index','Órdenes de compra','cart'],['productos.index','Productos','box']],
    'DIRECTORIO' => [['proveedores.index','Proveedores','truck'],['clientes.index','Clientes','users'],['empleados.index','Equipo','briefcase']],
    'CATÁLOGOS' => [['categorias.index','Categorías','tag'],['marcas.index','Marcas','brand'],['unidades.index','Unidades','ruler'],['cargos.index','Cargos','shield']],
];
$user = auth()->user();
@endphp
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#13243b">
    <title>{{ $title }} · Procom</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
</head>
<body class="procom-app" data-bs-theme="light">
<a href="#main-content" class="skip-link">Saltar al contenido</a>
<div class="page">
    <aside class="navbar navbar-vertical navbar-expand-lg procom-sidebar" data-bs-theme="dark" aria-label="Navegación principal">
        <div class="container-fluid">
            <a href="{{ route('dashboard') }}" class="navbar-brand procom-brand"><span class="brand-mark"><x-icon name="box" width="27" height="27" /></span><span class="brand-wordmark"><span class="brand-name">procom</span><span class="brand-caption">GESTIÓN DE COMPRAS</span></span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Abrir navegación"><x-icon name="menu" /></button>
            <div class="collapse navbar-collapse" id="sidebar-menu">
                <nav class="w-100">
                @foreach($navigation as $group => $items)
                    <div class="nav-section-label">{{ $group }}</div><ul class="navbar-nav">
                    @foreach($items as [$route, $label, $icon])
                    @php($active = $route === 'dashboard' ? request()->routeIs('dashboard','home') : request()->routeIs(explode('.', $route)[0].'.*'))
                    <li class="nav-item"><a href="{{ route($route) }}" class="nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif><span class="nav-link-icon"><x-icon :name="$icon" /></span><span class="nav-link-title">{{ $label }}</span></a></li>
                    @endforeach
                    </ul>
                @endforeach
                </nav>
                <div class="sidebar-note"><x-icon name="shield" /><div>Tu operación, en orden.<small>Compras y catálogos en un solo lugar.</small></div></div>
            </div>
        </div>
    </aside>
    <div class="page-wrapper">
        <header class="procom-topbar d-print-none"><div class="container-xl d-flex align-items-center justify-content-between gap-3">
            <div class="topbar-breadcrumb"><span>Espacio de trabajo</span><x-icon name="chevron-right" width="15" height="15" /><span class="text-dark">{{ $section }}</span></div>
            <div class="dropdown"><button type="button" class="user-menu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menú de usuario"><span class="avatar avatar-sm">{{ mb_strtoupper(mb_substr($user?->name ?? 'P',0,1)) }}</span><span class="d-none d-sm-block text-start"><span class="user-name">{{ $user?->name }}</span><span class="user-role">{{ $user?->isAdministrator() ? 'Administrador' : 'Operador' }}</span></span></button>
                <div class="dropdown-menu dropdown-menu-end"><div class="dropdown-header">{{ $user?->email }}</div><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="dropdown-item"><x-icon name="logout" class="me-2" />Cerrar sesión</button></form></div>
            </div>
        </div></header>
        <main class="page-body procom-main" id="main-content" tabindex="-1"><div class="container-xl"><x-feedback />{{ $slot }}</div></main>
        <footer class="procom-footer d-print-none"><div class="container-xl d-flex flex-wrap justify-content-between gap-2"><span>Procom / Sistema de gestión de compras</span><span>Un espacio para trabajar mejor.</span></div></footer>
    </div>
</div>
@stack('scripts')
</body></html>
