<!DOCTYPE html>
<html lang="es" class="h-full" data-palette="obsidian">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Ingresar · Facturación electrónica</title>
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
<body class="grid min-h-full place-items-center bg-bg px-4 text-fg antialiased">
    <div class="reveal w-full max-w-sm">
        <div class="mb-6 text-center">
            <span class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-accent font-bold text-accent-fg">FE</span>
            <h1 class="mt-3 text-lg font-semibold">Facturación electrónica</h1>
            <p class="text-sm text-muted">Acceso de demostración</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 rounded-xl border border-border bg-surface p-6 shadow-sm">
            @csrf
            @error('username')
                <p class="rounded-md border border-error/40 bg-error/10 px-3 py-2 text-sm text-error" role="alert">{{ $message }}</p>
            @enderror
            <label class="block text-sm">
                <span class="mb-1 block font-medium">Usuario</span>
                <input name="username" type="text" value="{{ old('username') }}" required autofocus class="w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-fg transition-colors focus:border-accent focus:outline-none">
            </label>
            <label class="block text-sm">
                <span class="mb-1 block font-medium">Contraseña</span>
                <input name="password" type="password" required class="w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-fg transition-colors focus:border-accent focus:outline-none">
            </label>
            <button type="submit" class="w-full rounded-md bg-accent px-4 py-2 text-sm font-medium text-accent-fg transition-colors hover:opacity-90">Ingresar</button>
        </form>
    </div>
</body>
</html>
