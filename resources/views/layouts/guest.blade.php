<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex">
    {{-- Bandeau gauche (branding) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-slate-800 text-white flex-col justify-between p-12">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Gestion Planning</h1>
            <p class="mt-2 text-slate-400 text-sm">Application de gestion des plannings d'équipe</p>
        </div>
        <div class="space-y-4 text-slate-400 text-sm">
            <p class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-white text-xs font-medium">1</span>
                Gérez vos équipes et utilisateurs
            </p>
            <p class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-white text-xs font-medium">2</span>
                Planifiez les tâches des employés
            </p>
            <p class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-white text-xs font-medium">3</span>
                Consultez votre planning en un clic
            </p>
        </div>
    </div>
    {{-- Zone formulaire --}}
    <div class="flex-1 flex flex-col justify-center items-center p-6 lg:p-12">
        <div class="w-full max-w-sm">
            @yield('content')
        </div>
    </div>
</body>
</html>
