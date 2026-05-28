@extends('layouts.admin')

@section('title', 'Editar equipo')
@section('page-title', 'Editar equipo')
@section('page-description', 'Actualiza la información del equipo seleccionado.')

@section('content')
<div class="max-w-5xl">
    <div class="rounded border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form action="{{ route('equipment.update', $equipment) }}" method="POST" class="space-y-7">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="equipment_type" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Tipo de equipo
                    </label>

                    <select
                        id="equipment_type"
                        name="equipment_type"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Selecciona un tipo</option>
                        <option value="PC" {{ old('equipment_type', $equipment->equipment_type) == 'PC' ? 'selected' : '' }}>PC</option>
                        <option value="Laptop" {{ old('equipment_type', $equipment->equipment_type) == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                        <option value="Monitor" {{ old('equipment_type', $equipment->equipment_type) == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                        <option value="Impresora" {{ old('equipment_type', $equipment->equipment_type) == 'Impresora' ? 'selected' : '' }}>Impresora</option>
                        <option value="Periférico" {{ old('equipment_type', $equipment->equipment_type) == 'Periférico' ? 'selected' : '' }}>Periférico</option>
                    </select>

                    @error('equipment_type')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="serial_number" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Número de serie
                    </label>

                    <input
                        type="text"
                        id="serial_number"
                        name="serial_number"
                        value="{{ old('serial_number', $equipment->serial_number) }}"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Ejemplo: SN-HP-001"
                    >

                    @error('serial_number')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="brand" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Marca
                    </label>

                    <input
                        type="text"
                        id="brand"
                        name="brand"
                        value="{{ old('brand', $equipment->brand) }}"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Ejemplo: HP"
                    >

                    @error('brand')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="model" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Modelo
                    </label>

                    <input
                        type="text"
                        id="model"
                        name="model"
                        value="{{ old('model', $equipment->model) }}"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Ejemplo: EliteDesk 800"
                    >

                    @error('model')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Estado
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Selecciona un estado</option>
                        <option value="Disponible" {{ old('status', $equipment->status) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="En uso" {{ old('status', $equipment->status) == 'En uso' ? 'selected' : '' }}>En uso</option>
                        <option value="En mantenimiento" {{ old('status', $equipment->status) == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                        <option value="Dado de baja" {{ old('status', $equipment->status) == 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
                    </select>

                    @error('status')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="location_id" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Ubicación
                    </label>

                    <select
                        id="location_id"
                        name="location_id"
                        class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Selecciona una ubicación</option>

                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('location_id', $equipment->location_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('location_id')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label for="specifications" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Características
                    </label>

                    <textarea
                        id="specifications"
                        name="specifications"
                        rows="5"
                        class="w-full resize-none rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                        placeholder="Ejemplo: RAM 8GB, Intel Core i5, SSD 256GB"
                    >{{ old('specifications', $equipment->specifications) }}</textarea>

                    @error('specifications')
                        <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-7 dark:border-slate-800">
                <a href="{{ route('equipment.index') }}"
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

                    Actualizar equipo
                </button>
            </div>
        </form>
    </div>
</div>
@endsection