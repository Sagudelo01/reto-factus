<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Facturación electrónica') · HALLTEC</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                if (t === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 text-slate-900 antialiased transition-colors dark:bg-slate-950 dark:text-slate-100">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-indigo-600 focus:px-4 focus:py-2 focus:text-white">
        Saltar al contenido
    </a>

    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80">
        <div class="mx-auto flex h-16 w-full max-w-5xl items-center gap-4 px-4">
            <a href="{{ route('invoices.index') }}" class="flex items-center gap-2">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-indigo-600 text-sm font-bold text-white">FE</span>
                <span class="font-semibold">Facturación electrónica</span>
            </a>
            <nav class="ml-auto hidden items-center gap-5 text-sm font-medium sm:flex" aria-label="Principal">
                <a href="{{ route('invoices.index') }}" class="text-slate-500 transition-colors hover:text-slate-900 @if(request()->routeIs('invoices.index')) text-slate-900 dark:text-white @endif dark:text-slate-400 dark:hover:text-white">Facturas</a>
                <a href="{{ route('invoices.create') }}" class="text-slate-500 transition-colors hover:text-slate-900 @if(request()->routeIs('invoices.create')) text-slate-900 dark:text-white @endif dark:text-slate-400 dark:hover:text-white">Nueva factura</a>
            </nav>
            <button type="button" id="theme-toggle" aria-label="Cambiar tema" class="ml-auto grid h-9 w-9 place-items-center rounded-lg border border-slate-300 text-slate-500 transition-colors hover:text-slate-900 sm:ml-0 dark:border-slate-700 dark:text-slate-400 dark:hover:text-white">
                <svg class="h-4 w-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                <svg class="hidden h-4 w-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.4 1.4M17.6 17.6 19 19M19 5l-1.4 1.4M6.4 17.6 5 19"/></svg>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium transition-colors hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">Salir</button>
            </form>
        </div>
    </header>

    <main id="contenido" class="mx-auto w-full max-w-5xl px-4 py-8">
        @if (session('status'))
            <div class="reveal mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-5xl px-4 py-8 text-xs text-slate-400 dark:text-slate-600">
        Integración con Factus (sandbox) · Facturación electrónica DIAN
    </footer>

    <script>
        document.getElementById('theme-toggle').addEventListener('click', function () {
            var dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        });
    </script>
</body>
</html>
