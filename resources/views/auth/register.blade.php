<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Inscription</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
            
            <div class="flex flex-col items-center mb-6">
                <!-- Logo -->
                <svg class="h-16 w-16 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 4.5v-1.875a3.375 3.375 0 0 1 3.375-3.375h9.75a3.375 3.375 0 0 1 3.375 3.375v1.875m-17.25 4.5a3.375 3.375 0 0 0 3.375 3.375h9.75a3.375 3.375 0 0 0 3.375-3.375m-17.25 4.5L5.625 18h12.75l.625 2.25M5.625 18a3.375 3.375 0 0 1-3.375-3.375V6.75A3.375 3.375 0 0 1 5.625 3.375h12.75A3.375 3.375 0 0 1 21.75 6.75v8.125c0 1.86-1.514 3.375-3.375 3.375M12 12.75h.008v.008H12v-.008Z" />
                </svg>
                <h1 class="text-2xl font-bold mt-2">Créer un compte</h1>
            </div>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="relative mb-4">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.095a1.23 1.23 0 00.41-1.412A9.99 9.99 0 0010 12c-2.31 0-4.438.784-6.131 2.095z" /></svg></span>
                    <x-input id="name" class="block mt-1 w-full pl-10 bg-gray-700 border-gray-600 text-gray-200 focus:border-cyan-500 focus:ring-cyan-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nom complet" />
                </div>

                <div class="relative mt-4">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg></span>
                    <x-input id="email" class="block mt-1 w-full pl-10 bg-gray-700 border-gray-600 text-gray-200 focus:border-cyan-500 focus:ring-cyan-500" type="email" name="email" :value="old('email')" required placeholder="Email" />
                </div>

                <div class="relative mt-4">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 8a6 6 0 11-12 0 6 6 0 0112 0zM7 8a3 3 0 116 0 3 3 0 01-6 0z" clip-rule="evenodd" /></svg></span>
                    <select name="role" id="role" class="block mt-1 w-full pl-10 bg-gray-700 border-gray-600 text-gray-200 focus:border-cyan-500 focus:ring-cyan-500 rounded-md shadow-sm" required>
                        <option value="" disabled selected class="text-gray-400">Choisissez un rôle</option>
                        <option value="admin" class="text-gray-200 bg-gray-700">Admin</option>
                        <option value="chauffeur" class="text-gray-200 bg-gray-700">Chauffeur</option>
                        <option value="controlleur" class="text-gray-200 bg-gray-700">Contrôleur</option>
                        <option value="receveur" class="text-gray-200 bg-gray-700">Receveur</option>
                    </select>
                </div>

                <div class="relative mt-4">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg></span>
                    <x-input id="password" class="block mt-1 w-full pl-10 bg-gray-700 border-gray-600 text-gray-200 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password" required autocomplete="new-password" placeholder="Mot de passe" />
                </div>

                <div class="relative mt-4">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg></span>
                    <x-input id="password_confirmation" class="block mt-1 w-full pl-10 bg-gray-700 border-gray-600 text-gray-200 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirmer le mot de passe" />
                </div>

                <div class="flex flex-col items-center justify-end mt-6">
                    <x-button class="w-full justify-center bg-cyan-600 hover:bg-cyan-700">
                        {{ __('S\'inscrire') }}
                    </x-button>
                    
                    <a class="underline text-sm text-gray-400 hover:text-cyan-400 rounded-md mt-4" href="{{ route('login') }}">
                        {{ __('Déjà un compte ? Se connecter') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
