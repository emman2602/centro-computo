@extends('layouts.admin')

@section('title', 'Detalle de equipo')
@section('page-title', 'Detalle de equipo')
@section('page-description', 'Consulta la información general y el historial de mantenimiento del equipo.')

@section('content')
<div class="space-y-6">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-800">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $equipment->brand }} {{ $equipment->model }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Número de serie: {{ $equipment->serial_number }}
                    </p>
                </div>

                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                    @if($equipment->status === 'Disponible')
                        bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300
                    @elseif($equipment->status === 'En uso')
                        bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300
                    @elseif($equipment->status === 'En mantenimiento')
                        bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300
                    @else
                        bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-300
                    @endif
                ">
                    {{ $equipment->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Tipo de equipo</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">{{ $equipment->equipment_type }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Marca</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">{{ $equipment->brand }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Modelo</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">{{ $equipment->model }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Ubicación</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $equipment->location->name ?? 'Sin ubicación' }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Fecha de registro</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $equipment->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Última actualización</p>
                <p class="mt-2 font-semibold text-slate-900 dark:text-white">
                    {{ $equipment->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 md:col-span-2 xl:col-span-3 dark:border-slate-800 dark:bg-slate-950">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Características</p>
                <p class="mt-2 text-sm leading-6 text-slate-700 dark:text-slate-300">
                    {{ $equipment->specifications }}
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-200 px-6 py-5 dark:border-slate-800">
            <a href="{{ route('equipment.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Volver
            </a>

            <a href="{{ route('equipment.edit', $equipment) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2M6 19h12M7 16l9.5-9.5a2.121 2.121 0 013 3L10 19H7v-3z" />
                </svg>
                Editar equipo
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5 dark:border-slate-800">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                    Historial de mantenimientos
                </h3>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Bitácora de servicios preventivos y correctivos del equipo.
                </p>
            </div>

            <a href="{{ route('maintenances.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Registrar mantenimiento
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-900/80">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">Tipo</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">Falla</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">Fecha</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($equipment->maintenances as $maintenance)
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">
                                {{ $maintenance->maintenance_type }}
                            </td>

                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                {{ $maintenance->failure_description }}
                            </td>

                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                                {{ \Carbon\Carbon::parse($maintenance->maintenance_date)->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <p class="font-medium text-slate-700 dark:text-slate-300">
                                    Este equipo no tiene mantenimientos registrados.
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                                    Cuando registres un mantenimiento, aparecerá en esta sección.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection