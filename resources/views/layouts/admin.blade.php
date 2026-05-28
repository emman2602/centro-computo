<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Inventario')</title>

    <script>
        if (
            localStorage.theme === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen flex">
        <aside class="fixed inset-y-0 left-0 z-40 w-72 border-r border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950">
            <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6 dark:border-slate-800">
                

                <div>
                    <h1 class="text-lg font-bold text-slate-900 dark:text-white">
                        Inventario ITVO
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Centro de Cómputo
                    </p>
                </div>
            </div>

            <nav class="px-4 py-6">
                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                    Menú
                </p>

                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10" />
                        </svg>
                        Panel principal
                    </a>

                    <a href="{{ route('locations.index') }}"
                       class="flex items-center gap-3 rounded px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Ubicaciones
                    </a>

                    <a href="{{ route('equipment.index') }}"
                       class="flex items-center gap-3 rounded px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M4 5h16v10H4V5z" />
                        </svg>
                        Equipos
                    </a>

                    <a href="{{ route('maintenances.index') }}"
                       class="flex items-center gap-3 rounded px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317a1 1 0 011.35-.936l1.49.596a1 1 0 00.94-.064l1.365-.79a1 1 0 011.366.366l1 1.732a1 1 0 01-.064 1.118l-.94 1.253a1 1 0 00-.115.962l.596 1.49a1 1 0 01-.936 1.35H14.9a1 1 0 00-.832.445l-.832 1.248a1 1 0 01-1.664 0l-.832-1.248a1 1 0 00-.832-.445H8.431a1 1 0 01-.936-1.35l.596-1.49a1 1 0 00-.115-.962l-.94-1.253a1 1 0 01-.064-1.118l1-1.732a1 1 0 011.366-.366l1.365.79a1 1 0 00.94.064l1.49-.596z" />
                        </svg>
                        Mantenimientos
                    </a>
                </div>
            </nav>

            
        </aside>

        <div class="flex min-h-screen flex-1 flex-col pl-72">
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/80 px-8 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/80">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        @yield('page-title', 'Panel principal')
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        @yield('page-description', 'Administra la información del inventario.')
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="theme-toggle"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 text-slate-600 transition hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800"
                        title="Cambiar tema"
                    >
                        <svg id="theme-icon-sun" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-13.66l-.7.7M4.04 19.96l-.7.7M21 12h-1M4 12H3m16.96 7.96l-.7-.7M4.04 4.04l-.7-.7M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>

                        <svg id="theme-icon-moon" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                        </svg>
                    </button>

                    <div class="hidden h-11 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 md:flex dark:border-slate-800 dark:bg-slate-900">
                        <div class="h-8 w-8 rounded-full bg-blue-600"></div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Admin
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Inventario
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-8">
                @if(session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const sunIcon = document.getElementById('theme-icon-sun');
        const moonIcon = document.getElementById('theme-icon-moon');

        function updateThemeIcon() {
            if (document.documentElement.classList.contains('dark')) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        updateThemeIcon();

        themeToggle.addEventListener('click', function () {
            document.documentElement.classList.toggle('dark');

            if (document.documentElement.classList.contains('dark')) {
                localStorage.theme = 'dark';
            } else {
                localStorage.theme = 'light';
            }

            updateThemeIcon();
        });
    </script>
</body>
</html>