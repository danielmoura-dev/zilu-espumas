<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Zilu Espumas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-primary-700 mb-2">Painel Administrativo</h1>
        <p class="text-gray-500 mb-6">Olá, {{ auth()->user()->name }}! O painel está sendo construído.</p>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button class="bg-red-500 text-white px-6 py-2 rounded-xl hover:bg-red-600 transition">
                Sair
            </button>
        </form>
    </div>
</body>
</html>