@extends('layouts.admin')

@section('title', 'Editar mantenimiento')
@section('page-title', 'Editar mantenimiento')
@section('page-description', 'Actualiza la información del mantenimiento seleccionado.')

@section('content')
<div class="max-w-5xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form action="{{ route('maintenances.update', $maintenance) }}" method="POST" class="space-y-7">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="space-y-2 md:col-span-2">
                    <label for="equipment_id" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Equipo
                    </label>

                    <select
                        id="equipment_id"
                        name="equipment_id"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Selecciona un equipo</option>

                        @foreach($equipments as $equipment)
                            <option value="{{ $equipment->id }}" {{ old('equipment_id', $maintenance->equipment_id) == $equipment->id ? 'selected' : '' }}>
                                {{ $equipment->serial_number }} - {{ $equipment->brand }} {{ $equipment->model }}
                            </option>
                        @endforeach
                    </select>

                    @error('equipment_id')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="maintenance_type" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Tipo de mantenimiento
                    </label>

                    <select
                        id="maintenance_type"
                        name="maintenance_type"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Selecciona un tipo</option>
                        <option value="Preventivo" {{ old('maintenance_type', $maintenance->maintenance_type) == 'Preventivo' ? 'selected' : '' }}>
                            Preventivo
                        </option>
                        <option value="Correctivo" {{ old('maintenance_type', $maintenance->maintenance_type) == 'Correctivo' ? 'selected' : '' }}>
                            Correctivo
                        </option>
                    </select>

                    @error('maintenance_type')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="maintenance_date" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Fecha de mantenimiento
                    </label>

                    <input
                        type="date"
                        id="maintenance_date"
                        name="maintenance_date"
                        value="{{ old('maintenance_date', $maintenance->maintenance_date) }}"
                        onclick="this.showPicker()"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >

                    @error('maintenance_date')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label for="failure_description" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Descripción de la falla
                    </label>

                    <textarea
                        id="failure_description"
                        name="failure_description"
                        rows="4"
                        class="w-full resize-none rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Describe la falla o motivo del mantenimiento"
                    >{{ old('failure_description', $maintenance->failure_description) }}</textarea>

                    @error('failure_description')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label for="actions_performed" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Acciones realizadas
                    </label>

                    <textarea
                        id="actions_performed"
                        name="actions_performed"
                        rows="4"
                        class="w-full resize-none rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Describe las acciones realizadas durante el servicio"
                    >{{ old('actions_performed', $maintenance->actions_performed) }}</textarea>

                    @error('actions_performed')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-7 dark:border-slate-800">
                <a href="{{ route('maintenances.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>

                    Cancelar
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
    
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>

                    Actualizar mantenimiento
                </button>
            </div>
        </form>
    </div>
</div>
@endsection