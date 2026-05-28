@extends('layouts.admin')

@section('title', 'Detalle de mantenimiento')
@section('page-title', 'Detalle de mantenimiento')
@section('page-description', 'Consulta la información completa del servicio registrado.')

@section('content')
<div class="max-w-5xl">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-800">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        Mantenimiento {{ $maintenance->maintenance_type }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Equipo:
                        {{ $maintenance->equipment->brand ?? 'Sin marca' }}
                        {{ $maintenance->equipment->model ?? '' }}
                        —
                        Serie:
                        {{ $maintenance->equipment->serial_number ?? 'N/A' }}
                    </p>
                </div>

                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                    @if($maintenance->maintenance_type === 'Preventivo')
                        bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300
                    @else
                        bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300
                    @endif
                ">
                    {{ $maintenance->maintenance_type }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Equipo
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $maintenance->equipment->brand ?? 'Sin marca' }}
                    {{ $maintenance->equipment->model ?? '' }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Número de serie
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $maintenance->equipment->serial_number ?? 'N/A' }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Tipo de mantenimiento
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $maintenance->maintenance_type }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Fecha de mantenimiento
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ \Carbon\Carbon::parse($maintenance->maintenance_date)->format('d/m/Y') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 md:col-span-2 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Descripción de la falla
                </p>

                <p class="mt-2 text-sm leading-6 text-slate-700 dark:text-slate-300">
                    {{ $maintenance->failure_description }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 md:col-span-2 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Acciones realizadas
                </p>

                <p class="mt-2 text-sm leading-6 text-slate-700 dark:text-slate-300">
                    {{ $maintenance->actions_performed }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Fecha de registro
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $maintenance->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Última actualización
                </p>

                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $maintenance->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-5 dark:border-slate-800">
            <a href="{{ route('maintenances.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>

                Volver
            </a>

            <a href="{{ route('maintenances.edit', $maintenance) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2M6 19h12M7 16l9.5-9.5a2.121 2.121 0 013 3L10 19H7v-3z" />
                </svg>

                Editar mantenimiento
            </a>
        </div>
    </div>
</div>
@endsection