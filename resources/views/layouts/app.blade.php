<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hospital Billing System') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <x-nav.sidebar />

        <div class="lg:pl-72 flex flex-col min-h-screen">
            <x-nav.topbar />

            <main class="flex-1 py-10">
                <div class="max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-12">

                    @if (session('error'))
                        <x-alerts.error>
                            {{ session('error') }}
                        </x-alerts.error>
                    @endif

                    @if (session('success'))
                        <x-alerts.success>
                            {{ session('success') }}
                        </x-alerts.success>
                    @endif

                    @yield('content')
                </div>

            </main>

            <footer class="py-6 px-12 border-t border-slate-200 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">© 2026 RS Delta Surya Management System</p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>