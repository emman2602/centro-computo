@extends('layouts.admin')

@section('title', 'Mantenimientos')
@section('page-title', 'Mantenimientos')
@section('page-description', 'Administra la bitácora de servicios preventivos y correctivos.')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
            Lista de mantenimientos
        </h3>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Consulta, registra y administra los mantenimientos de los equipos.
        </p>
    </div>

    <a href="{{ route('maintenances.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>

        Nuevo mantenimiento
    </a>
</div>

<form action="{{ route('maintenances.index') }}" method="GET" class="mb-6">
    <div class="flex items-center gap-3">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                </svg>
            </span>

            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Buscar por tipo, falla, acción, serie, marca o modelo..."
                class="w-full rounded-2xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500"
            >
        </div>

        <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
            </svg>

            Buscar
        </button>

        <a href="{{ route('maintenances.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>

            Limpiar
        </a>
    </div>
</form>

<div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-900/80">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">
                        Equipo
                    </th>

                    <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">
                        Tipo
                    </th>

                    <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">
                        Falla
                    </th>

                    <th class="px-6 py-4 text-left font-semibold text-slate-600 dark:text-slate-300">
                        Fecha
                    </th>

                    <th class="px-6 py-4 text-right font-semibold text-slate-600 dark:text-slate-300">
                        Acciones
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($maintenances as $maintenance)
                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-900 dark:text-slate-100">
                                {{ $maintenance->equipment->brand ?? 'Sin marca' }} {{ $maintenance->equipment->model ?? '' }}
                            </div>

                            <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                Serie: {{ $maintenance->equipment->serial_number ?? 'N/A' }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                @if($maintenance->maintenance_type === 'Preventivo')
                                    bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300
                                @else
                                    bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300
                                @endif
                            ">
                                {{ $maintenance->maintenance_type }}
                            </span>
                        </td>

                        <td class="max-w-xs px-6 py-4 text-slate-600 dark:text-slate-400">
                            <p class="truncate" title="{{ $maintenance->failure_description }}">
                                {{ $maintenance->failure_description }}
                            </p>
                        </td>

                        <td class="px-6 py-4 text-slate-600 dark:text-slate-400">
                            {{ \Carbon\Carbon::parse($maintenance->maintenance_date)->format('d/m/Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('maintenances.show', $maintenance) }}"
                                   title="Ver detalles"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-blue-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                <a href="{{ route('maintenances.edit', $maintenance) }}"
                                   title="Editar mantenimiento"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white transition hover:bg-amber-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2M6 19h12M7 16l9.5-9.5a2.121 2.121 0 013 3L10 19H7v-3z" />
                                    </svg>
                                </a>

                                <form action="{{ route('maintenances.destroy', $maintenance) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este mantenimiento?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            title="Eliminar mantenimiento"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-red-600 text-white transition hover:bg-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4a1 1 0 011 1v2H9V5a1 1 0 011-1z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <p class="font-medium text-slate-700 dark:text-slate-300">
                                    No hay mantenimientos registrados.
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                                    Registra un mantenimiento para iniciar la bitácora de servicios.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection