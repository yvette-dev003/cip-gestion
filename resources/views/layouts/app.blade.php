<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIP - Clinic Informatique Plus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <!-- NAVBAR + MENU -->
    <nav class="relative bg-white shadow-md overflow-hidden border-b border-blue-100">
        <!-- Décor animé -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">

            <div class="absolute -left-32 top-0 h-full w-32 bg-gradient-to-r from-transparent via-blue-300/40 to-transparent animate-pulse">
            </div>

        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 animate-fade">
            <div class="flex justify-between h-16">
                <!-- LOGO -->
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/logo-cip.png') }}"
                            class="h-20 w-auto transition duration-500 hover:scale-110 hover:rotate-3">                    
                    </a>                
                </div>

                <!-- MENU -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Dashboard</a>
                    <a href="{{ route('formations.index') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Formations</a>
                    <a href="{{ route('professeurs.index') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Professeurs</a>
                    <a href="{{ route('etudiants.index') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Etudiants</a>
                    <a href="{{ route('plannings.index') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Plannings</a>
                    <a href="{{ route('factures.index') }}" class="relative px-3 py-2 text-gray-700 font-medium transition-all duration-300 hover:text-blue-600 after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:w-0 after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full">Factures</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENU PRINCIPAL -->
    <main class="max-w-7xl mx-auto px-4 py-8">

        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>