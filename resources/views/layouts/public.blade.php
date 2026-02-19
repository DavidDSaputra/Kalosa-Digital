<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'KALOSA DIGITAL') }} - @yield('title', 'Premium Digital Partner')</title>
    <meta name="description"
        content="@yield('meta_description', 'Kalosa is a premium digital agency specializing in branding, web design, and digital marketing.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        heading: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#050a08', // Deep Black/Green
                            green: '#0d2b26', // Rich Dark Green
                            accent: '#ebf0f0', // Off-white
                            gold: '#3b82f6', // Bright Blue (renamed from gold in concept, kept key for compatibility)
                        },
                        primary: '#3b82f6',
                        secondary: '#ebf0f0',
                    },
                    backgroundImage: {
                        'hero-gradient': 'linear-gradient(135deg, #050a08 0%, #0d2b26 100%)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Manrope', sans-serif;
            background-color: #050a08;
            color: #ebf0f0;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Playfair Display', serif;
        }

        .image-pill {
            border-radius: 9999px;
            object-fit: cover;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-brand-dark text-brand-accent antialiased selection:bg-brand-green selection:text-white">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic',
        });
    </script>
    @stack('scripts')
</body>

</html>