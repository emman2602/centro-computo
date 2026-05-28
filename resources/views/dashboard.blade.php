@extends('layouts.admin')

@section('title', 'Panel principal')
@section('page-title', 'Panel principal')
@section('page-description', 'Resumen general del inventario del centro de cómputo.')

@section('content')
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Ubicaciones
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $locationsCount }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
            Áreas registradas dentro del centro.
        </p>
    </div>

    <div class="rounded border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Equipos
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $equipmentCount }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M4 5h16v10H4V5z" />
                </svg>
            </div>
        </div>

        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
            Hardware registrado en inventario.
        </p>
    </div>

    <div class="rounded border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    En mantenimiento
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $equipmentInMaintenanceCount }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317a1 1 0 011.35-.936l1.49.596a1 1 0 00.94-.064l1.365-.79a1 1 0 011.366.366l1 1.732a1 1 0 01-.064 1.118l-.94 1.253a1 1 0 00-.115.962l.596 1.49a1 1 0 01-.936 1.35H14.9a1 1 0 00-.832.445l-.832 1.248a1 1 0 01-1.664 0l-.832-1.248a1 1 0 00-.832-.445H8.431a1 1 0 01-.936-1.35l.596-1.49a1 1 0 00-.115-.962l-.94-1.253a1 1 0 01-.064-1.118l1-1.732a1 1 0 011.366-.366l1.365.79a1 1 0 00.94.064l1.49-.596z" />
                </svg>
            </div>
        </div>

        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
            Equipos actualmente en revisión.
        </p>
    </div>

    <div class="rounded border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Mantenimientos
                </p>

                <p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $maintenanceCount }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                </svg>
            </div>
        </div>

        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
            Servicios registrados en la bitácora.
        </p>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-3">
    <div class="xl:col-span-2 rounded border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    Accesos rápidos
                </h3>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Crea registros principales desde el panel.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <a href="{{ route('locations.create') }}"
               class="group rounded border border-slate-200 bg-slate-50 p-5 transition hover:border-blue-500 hover:bg-blue-50 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-blue-500/60 dark:hover:bg-blue-500/10">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>

                <h4 class="font-semibold text-slate-900 dark:text-white">
                    Nueva ubicación
                </h4>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Registra una nueva área.
                </p>
            </a>

            <a href="{{ route('equipment.create') }}"
               class="group rounded border border-slate-200 bg-slate-50 p-5 transition hover:border-blue-500 hover:bg-blue-50 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-blue-500/60 dark:hover:bg-blue-500/10">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M4 5h16v10H4V5z" />
                    </svg>
                </div>

                <h4 class="font-semibold text-slate-900 dark:text-white">
                    Nuevo equipo
                </h4>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Agrega hardware al inventario.
                </p>
            </a>

            <a href="{{ route('maintenances.create') }}"
               class="group rounded border border-slate-200 bg-slate-50 p-5 transition hover:border-blue-500 hover:bg-blue-50 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-blue-500/60 dark:hover:bg-blue-500/10">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                    </svg>
                </div>

                <h4 class="font-semibold text-slate-900 dark:text-white">
                    Registrar mantenimiento
                </h4>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Agrega una bitácora de servicio.
                </p>
            </a>
        </div>
    </div>

    <div class="rounded border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
            Estado del sistema
        </h3>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Resumen operativo del inventario.
        </p>

        <div class="mt-6 space-y-4">
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 dark:bg-slate-950">
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    Módulos activos
                </span>

                <span class="text-sm font-bold text-slate-900 dark:text-white">
                    3
                </span>
            </div>

            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 dark:bg-slate-950">
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    Base de datos
                </span>

                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                    Activa
                </span>
            </div>

            
        </div>
    </div>
</div>
@endsection