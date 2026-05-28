@extends('layouts.admin')

@section('title', 'Nueva ubicación')
@section('page-title', 'Nueva ubicación')
@section('page-description', 'Registra una nueva área del centro de cómputo.')

@section('content')
<div class="max-w-3xl">
    <div class="rounded border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form action="{{ route('locations.store') }}" method="POST" class="space-y-7">
            @csrf

            <div class="space-y-2">
                <label for="name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Nombre de la ubicación
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                    placeholder="Ejemplo: Laboratorio de Redes"
                >

                @error('name')
                    <p class="text-sm font-medium text-red-600 dark:text-red-400">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="capacity" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Capacidad
                </label>

                <input
                    type="number"
                    id="capacity"
                    name="capacity"
                    value="{{ old('capacity') }}"
                    min="1"
                    class="w-full rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                    placeholder="Ejemplo: 30"
                >

                @error('capacity')
                    <p class="text-sm font-medium text-red-600 dark:text-red-400">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-7 dark:border-slate-800">
                <a href="{{ route('locations.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>

                    Cancelar
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h9l5 5v11a2 2 0 01-2 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3v6h10" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 21v-7h6v7" />
                    </svg>

                    Guardar ubicación
                </button>
            </div>
        </form>
    </div>
</div>
@endsection