<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Facturación electrónica') · HALLTEC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 text-slate-900 antialiased">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-white">
        Saltar al contenido
    </a>

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 w-full max-w-5xl items-center gap-4 px-4">
            <a href="{{ route('invoices.index') }}" class="flex items-center gap-2">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-slate-900 text-sm font-bold text-white">FE</span>
                <span class="font-semibold">Facturación electrónica</span>
            </a>
            <nav class="ml-auto hidden items-center gap-5 text-sm font-medium sm:flex" aria-label="Principal">
                <a href="{{ route('invoices.index') }}" class="text-slate-600 hover:text-slate-900 @if(request()->routeIs('invoices.index')) text-slate-900 @endif">Facturas</a>
                <a href="{{ route('invoices.create') }}" class="text-slate-600 hover:text-slate-900 @if(request()->routeIs('invoices.create')) text-slate-900 @endif">Nueva factura</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="ml-auto sm:ml-0">
                @csrf
                <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-50">Salir</button>
            </form>
        </div>
    </header>

    <main id="contenido" class="mx-auto w-full max-w-5xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <p class="font-medium">{{ session('error') }}</p>
                @if (session('factus_errors'))
                    <ul class="mt-1 list-disc pl-5">
                        @foreach (session('factus_errors') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto w-full max-w-5xl px-4 py-8 text-xs text-slate-400">
        Integración con Factus (sandbox) · Facturación electrónica DIAN
    </footer>
</body>
</html>
