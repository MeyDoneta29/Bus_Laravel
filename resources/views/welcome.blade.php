<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>BusConnect - Gestion de Transport</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative min-h-screen bg-slate-900 flex flex-col items-center justify-center px-6 lg:px-8">

            @if (Route::has('login'))
                <header class="absolute top-0 right-0 p-6 text-right w-full z-10">
                    <div class="max-w-7xl mx-auto flex justify-end items-center space-x-6">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-white hover:text-gray-300">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-white hover:text-gray-300 transition duration-300">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white font-semibold py-2 px-5 rounded-md shadow-lg hover:bg-blue-700 transition duration-300">Inscription</a>
                            @endif
                        @endauth
                    </div>
                </header>
            @endif

            <main class="relative z-10 text-center">
                <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 md:p-12 lg:p-16 shadow-2xl border border-white/10">
                    <div class="flex flex-col items-center max-w-lg">
                        <svg class="h-16 w-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 4.5v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-6.75c0-.621.504-1.125 1.125-1.125h16.5c.621 0 1.125.504 1.125 1.125v6.75c0 .621-.504 1.125-1.125 1.125h-1.5a3.375 3.375 0 0 0-3.375 3.375v1.875" />
                        </svg>
                        <h1 class="mt-4 text-4xl md:text-5xl font-bold tracking-tight text-white">
                            Bienvenue sur BusConnect
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-gray-300">
                            La plateforme intelligente pour une gestion optimisée de votre réseau de transport par bus.
                        </p>
                        <div class="mt-10">
                            <a href="{{ Route::has('register') ? route('register') : route('login') }}" class="inline-block bg-blue-500 text-white font-bold py-3 px-10 rounded-lg shadow-xl hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-slate-900 transition duration-300 ease-in-out transform hover:scale-105">
                                Commencez maintenant
                            </a>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="absolute bottom-0 p-6 text-center text-sm text-gray-400 w-full z-10">
                BusConnect &copy; {{ date('Y') }}
            </footer>
        </div>
    </body>
</html>
