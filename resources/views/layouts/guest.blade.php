<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AbsensiKu') }} - Autentikasi</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-auth min-h-screen flex items-center justify-center p-4 sm:p-8">

        <div class="w-full max-w-[1000px] grid grid-cols-1 lg:grid-cols-2 auth-card relative z-10 animate-fade-in">
            
            <!-- Left Side: Branding/Visuals -->
            <div class="hidden lg:flex flex-col justify-between p-12 bg-blue-50/50 relative overflow-hidden border-r border-gray-100">
                <!-- Abstract decorative shapes -->
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-60"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-indigo-100 rounded-full blur-3xl opacity-60"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-gray-900 tracking-tight">AbsensiKu</span>
                    </div>
                    
                    <h1 class="text-4xl font-extrabold text-gray-900 leading-tight mb-5">
                        Sistem Absensi <br>
                        <span class="text-blue-600">Clean & Minimalist</span>
                    </h1>
                    <p class="text-gray-500 text-lg leading-relaxed max-w-sm">
                        Pantau kehadiran karyawan secara real-time dengan teknologi geofencing yang akurat dan antarmuka yang bersih.
                    </p>
                </div>

                <div class="relative z-10 mt-12 bg-white/60 backdrop-blur-md rounded-2xl p-6 border border-white shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-4">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=1" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=2" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=3" alt="">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-blue-50 flex items-center justify-center text-xs text-blue-700 font-bold">+1k</div>
                        </div>
                        <p class="text-sm text-gray-600 font-medium">Dipercaya oleh fasilitas kesehatan</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Auth Form -->
            <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center bg-white">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-3 mb-8 justify-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">AbsensiKu</span>
                </div>

                {{ $slot }}
            </div>
        </div>

    </body>
</html>
