<!DOCTYPE html>
<html lang="es" class="h-full" data-palette="obsidian">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>@yield('title', 'Facturación electrónica') · HALLTEC</title>
    <meta name="description" content="Facturación electrónica con Laravel sobre la API de Factus: crea, valida y descarga facturas ante la DIAN.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Reto Factus — Facturación electrónica con Laravel">
    <meta property="og:description" content="Crea, valida y descarga facturas electrónicas colombianas a través de la API de Factus (sandbox).">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url('og-image-v2.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Reto Factus — Facturación electrónica con Laravel">
    <meta name="twitter:description" content="Crea, valida y descarga facturas electrónicas colombianas a través de la API de Factus (sandbox).">
    <meta name="twitter:image" content="{{ url('og-image-v2.png') }}">
    <script>
        (function () {
            try {
                var p = localStorage.getItem('palette') || 'obsidian';
                var m = localStorage.getItem('mode');
                if (!m) m = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-palette', p);
                if (m === 'dark') document.documentElement.classList.add('dark');
            } catch (e) { document.documentElement.classList.add('dark'); }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-bg text-fg antialiased">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-accent focus:px-4 focus:py-2 focus:text-accent-fg">Saltar al contenido</a>

    <header class="sticky top-0 z-30 border-b border-border bg-surface/80 backdrop-blur">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-4 px-4">
            <a href="{{ route('invoices.index') }}" class="flex items-center gap-2">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-accent text-sm font-bold text-accent-fg">FE</span>
                <span class="font-semibold">Facturación electrónica</span>
            </a>
            <nav class="ml-auto hidden items-center gap-5 text-sm font-medium sm:flex" aria-label="Principal">
                <a href="{{ route('invoices.index') }}" class="group flex items-center gap-1.5 text-muted transition-colors hover:text-fg @if(request()->routeIs('invoices.*') && !request()->routeIs('invoices.create')) text-fg @endif">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14h5"/></svg>Facturas
                </a>
                <a href="{{ route('invoices.create') }}" class="group flex items-center gap-1.5 text-muted transition-colors hover:text-fg @if(request()->routeIs('invoices.create')) text-fg @endif">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 5v14M5 12h14"/></svg>Nueva
                </a>
            </nav>
            <div class="ml-auto flex items-center gap-2 sm:ml-2">
                <label class="sr-only" for="palette-select">Paleta</label>
                <select id="palette-select" class="rounded-lg border border-border bg-surface px-2 py-1.5 text-xs font-medium text-muted transition-colors hover:text-fg">
                    <option value="obsidian">Obsidiana y latón</option>
                    <option value="forest">Bosque y bronce</option>
                    <option value="bordeaux">Burdeos y grafito</option>
                    <option value="midnight">Medianoche e índigo</option>
                </select>
                <button type="button" id="mode-toggle" aria-label="Cambiar modo" class="grid h-9 w-9 place-items-center rounded-lg border border-border text-muted transition-colors hover:text-fg">
                    <svg class="h-4 w-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="hidden h-4 w-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.4 1.4M17.6 17.6 19 19M19 5l-1.4 1.4M6.4 17.6 5 19"/></svg>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-surface-2">Salir</button>
                </form>
            </div>
        </div>
    </header>

    <main id="contenido" class="mx-auto w-full max-w-6xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-6xl px-4 py-8 text-xs text-muted">
        Integración con Factus (sandbox) · Facturación electrónica DIAN
    </footer>

    <div id="toasts" class="pointer-events-none fixed bottom-4 right-4 z-50 flex flex-col gap-2" aria-live="polite">
        @if (session('status'))
            <div class="toast pointer-events-auto flex items-center gap-2 rounded-lg border border-border bg-surface px-4 py-2.5 text-sm shadow-lg" data-toast="success">
                <svg class="h-4 w-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="toast pointer-events-auto flex items-center gap-2 rounded-lg border border-border bg-surface px-4 py-2.5 text-sm shadow-lg" data-toast="error">
                <svg class="h-4 w-4 text-error" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 8v5M12 16h.01"/><circle cx="12" cy="12" r="9"/></svg>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <script>
        (function () {
            var palette = document.getElementById('palette-select');
            palette.value = document.documentElement.getAttribute('data-palette') || 'obsidian';
            palette.addEventListener('change', function () {
                document.documentElement.setAttribute('data-palette', palette.value);
                try { localStorage.setItem('palette', palette.value); } catch (e) {}
            });
            document.getElementById('mode-toggle').addEventListener('click', function () {
                var dark = document.documentElement.classList.toggle('dark');
                try { localStorage.setItem('mode', dark ? 'dark' : 'light'); } catch (e) {}
            });
            document.querySelectorAll('[data-toast]').forEach(function (t) {
                setTimeout(function () { t.style.transition = 'opacity .3s'; t.style.opacity = '0'; setTimeout(function () { t.remove(); }, 300); }, 4000);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'n' && !/input|select|textarea/i.test(document.activeElement.tagName)) {
                    window.location = @json(route('invoices.create'));
                }
            });
        })();
    </script>
    @yield('scripts')
</body>
</html>
