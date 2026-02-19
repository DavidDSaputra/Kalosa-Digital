<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Kalosa Digital Agency</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366f1',
                        dark: '#0f172a',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-dark text-white flex-shrink-0 hidden md:block">
            <div class="p-6 border-b border-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-white">Kalosa Admin</a>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary' : 'hover:bg-gray-700' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.services.index') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.services.*') ? 'bg-primary' : 'hover:bg-gray-700' }}">
                    Services
                </a>
                <a href="{{ route('admin.projects.index') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.projects.*') ? 'bg-primary' : 'hover:bg-gray-700' }}">
                    Projects
                </a>
                <a href="{{ route('admin.blogs.index') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.blogs.*') ? 'bg-primary' : 'hover:bg-gray-700' }}">
                    Blog Posts
                </a>
                <a href="{{ route('admin.testimonials.index') }}"
                    class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary' : 'hover:bg-gray-700' }}">
                    Testimonials
                </a>

                <div class="border-t border-gray-700 my-4"></div>

                <a href="{{ route('home') }}" target="_blank"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 text-gray-400">
                    View Website
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="w-full text-left py-2.5 px-4 rounded hover:bg-red-600 transition duration-200">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header (Mobile Toggle) -->
            <header class="bg-white shadow-sm z-10 md:hidden">
                <div class="flex items-center justify-between p-4">
                    <span class="font-bold text-xl">Kalosa Admin</span>
                    <button class="text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6"
                        role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                        <strong class="font-bold">Whoops!</strong>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>