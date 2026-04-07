<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased transition-colors duration-500 ease-in-out">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Toast Notifications -->
        @if(session('success'))
            <div id="toast-success" 
                 class="fixed bottom-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow-lg animate-fade-in">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div id="toast-error" 
                 class="fixed bottom-5 right-5 bg-red-600 text-white px-4 py-2 rounded shadow-lg animate-fade-in">
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div id="toast-warning" 
                 class="fixed bottom-5 right-5 bg-yellow-500 text-gray-900 px-4 py-2 rounded shadow-lg animate-fade-in">
                {{ session('warning') }}
            </div>
        @endif

        <script>
            // Auto-hide toast after 3 seconds
            setTimeout(() => {
                document.querySelectorAll('[id^="toast-"]').forEach(el => el.remove());
            }, 3000);
        </script>

        <style>
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in {
                animation: fade-in 0.3s ease-out;
            }
        </style>
    </body>
</html>