@extends('layouts.admin')

@section('title', 'Detalle de ubicación')
@section('page-title', 'Detalle de ubicación')
@section('page-description', 'Consulta la información del área seleccionada.')

@section('content')
<div class="max-w-4xl">
    <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $location->name }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Información general de la ubicación.
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
            <div class="rounded border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Nombre
                </p>

                <p class="mt-2 text-base font-semibold text-slate-900 dark:text-white">
                    {{ $location->name }}
                </p>
            </div>

            <div class="rounded border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Capacidad
                </p>

                <p class="mt-2 text-base font-semibold text-slate-900 dark:text-white">
                    {{ $location->capacity }} equipos
                </p>
            </div>

            <div class="rounded border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Fecha de registro
                </p>

                <p class="mt-2 text-base font-semibold text-slate-900 dark:text-white">
                    {{ $location->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="rounded border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Última actualización
                </p>

                <p class="mt-2 text-base font-semibold text-slate-900 dark:text-white">
                    {{ $location->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-5 dark:border-slate-800">
            <a href="{{ route('locations.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>

                Volver
            </a>

            <a href="{{ route('locations.edit', $location) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2M6 19h12M7 16l9.5-9.5a2.121 2.121 0 013 3L10 19H7v-3z" />
                </svg>

                Editar ubicación
            </a>
        </div>
    </div>
</div>
@endsection