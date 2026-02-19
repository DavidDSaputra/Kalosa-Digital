<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kalosa') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#050a08', // Deep Black/Green
                            green: '#0d2b26', // Rich Dark Green
                            accent: '#ebf0f0', // Off-white
                            gold: '#3b82f6', // Bright Blue
                        }
                    }
                }
            }
        }
    </script>
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body class="font-sans text-brand-accent antialiased bg-brand-dark">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
        <!-- Ambient Background -->
        <div class="absolute inset-0 z-0">
            <div
                class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-brand-green/20 rounded-full blur-[100px] animate-pulse">
            </div>
            <div class="absolute bottom-1/4 right-1/4 w-[600px] h-[600px] bg-brand-green/10 rounded-full blur-[120px]"
                style="animation-delay: 2s"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-[0.03]">
            </div>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-8 py-10 bg-brand-dark/50 backdrop-blur-xl border border-white/10 shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden sm:rounded-2xl relative z-10 transition-all duration-500 hover:border-white/20">
            <div class="mb-8 text-center">
                <a href="/" class="text-4xl font-serif font-bold text-white tracking-tight">
                    Kalosa<span class="text-brand-gold">.</span>
                </a>
                <p class="text-gray-400 text-sm mt-2">Welcome back, please login to your account.</p>
            </div>
            {{ $slot }}
        </div>
    </div>
</body>

</html>