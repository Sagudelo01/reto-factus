<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Ingresar · Facturación electrónica</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-full place-items-center bg-slate-50 px-4 text-slate-900 antialiased">
    <div class="w-full max-w-sm">
        <div class="mb-6 text-center">
            <span class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-slate-900 font-bold text-white">FE</span>
            <h1 class="mt-3 text-lg font-semibold">Facturación electrónica</h1>
            <p class="text-sm text-slate-500">Acceso de demostración</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @error('username')
                <p class="rounded-md bg-rose-50 px-3 py-2 text-sm text-rose-700" role="alert">{{ $message }}</p>
            @enderror

            <label class="block text-sm">
                <span class="mb-1 block font-medium">Usuario</span>
                <input name="username" type="text" value="{{ old('username') }}" required autofocus
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
            </label>

            <label class="block text-sm">
                <span class="mb-1 block font-medium">Contraseña</span>
                <input name="password" type="password" required
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
            </label>

            <button type="submit" class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                Ingresar
            </button>
        </form>
    </div>
</body>
</html>
