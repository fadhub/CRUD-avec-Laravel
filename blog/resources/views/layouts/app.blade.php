<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <meta name="description" content="@yield('description', 'Une application professionnelle construite avec Laravel et Tailwind CSS')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('head')
</head>
<body class="min-h-screen bg-gray-50 font-sans antialiased text-gray-800 leading-normal">
    <div id="app" class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <header class="sticky top-0 z-50 bg-white shadow-sm">
            <nav class="border-b border-gray-200">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ url('/') }}" class="flex items-center space-x-2">
                                <svg class="h-8 w-8 text-primary-600" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                </svg>
                                <span class="text-xl font-bold text-primary-700">{{ config('app.name', 'Laravel') }}</span>
                            </a>
                        </div>

                        <!-- Desktop Navigation -->
                        <div class="hidden md:ml-6 md:flex md:items-center md:space-x-8">
                            <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-500' : 'text-secondary-600 hover:text-primary-600' }}">
                                Accueil
                            </a>
@auth
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.dashboard') }}"
           class="text-sm font-medium text-gray-700 hover:text-gray-900">
            Admin
        </a>

        <div class="flex items-center space-x-3">
            <span class="text-sm text-gray-700">
                Bonjour, {{ Auth::user()->name }}
            </span>

            @if (Auth::user()->is_admin)
                <span class="inline-flex items-center rounded-full bg-red-600 px-2.5 py-0.5 text-xs font-semibold text-white">
                    Admin
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-sky-600 px-2.5 py-0.5 text-xs font-semibold text-white">
                    Auteur
                </span>
            @endif
        </div>
    </div>
@endauth

                            
                            <!-- Right Side Of Navbar -->
                            <div class="flex items-center space-x-4">
                                @guest
                                    @if (Route::has('login'))
                                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-secondary-600 hover:text-primary-600 transition-colors duration-200">
                                            Connexion
                                        </a>
                                    @endif

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;padding:.5rem 1rem;border-radius:.375rem;background:#0ea5e9;color:#fff;font-size:.875rem;font-weight:600;text-decoration:none;box-shadow:0 1px 2px rgba(0,0,0,0.05);transition:background .15s;" onmouseover="this.style.background='#0284c7'" onmouseout="this.style.background='#0ea5e9'">
                                            S'inscrire
                                        </a>
                                    @endif
                                @else
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                                            <span class="text-sm font-medium text-secondary-700">{{ Auth::user()->name }}</span>
                                            <svg class="h-5 w-5 text-secondary-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        
                                        <div x-show="open" 
                                             @click.away="open = false"
                                             x-transition:enter="transition ease-out duration-100"
                                             x-transition:enter-start="transform opacity-0 scale-95"
                                             x-transition:enter-end="transform opacity-100 scale-100"
                                             x-transition:leave="transition ease-in duration-75"
                                             x-transition:leave-start="transform opacity-100 scale-100"
                                             x-transition:leave-end="transform opacity-0 scale-95"
                                             class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                                            <div class="py-1">
                                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-secondary-700 hover:bg-gray-100">
                                                    Mon profil
                                                </a>
                                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                                    @csrf
                                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-secondary-700 hover:bg-gray-100">
                                                        {{ __('Déconnexion') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endguest
                            </div>
                        </div>

                        <!-- Mobile menu button -->
                        <div class="-mr-2 flex items-center md:hidden">
                            <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-secondary-400 hover:text-secondary-500 hover:bg-secondary-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500" aria-controls="mobile-menu" :aria-expanded="open">
                                <span class="sr-only">Ouvrir le menu principal</span>
                                <svg x-show="!open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <svg x-show="open" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div x-show="open" class="md:hidden" id="mobile-menu">
                    <div class="pt-2 pb-3 space-y-1">
                        <a href="{{ route('home') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('home') ? 'bg-primary-50 border-primary-500 text-primary-700' : 'border-transparent text-secondary-600 hover:bg-secondary-50 hover:border-secondary-300 hover:text-secondary-800' }}">
                            Accueil
                        </a>
                        @auth
                        <a href="{{ route('articles.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('articles.*') ? 'bg-primary-50 border-primary-500 text-primary-700' : 'border-transparent text-secondary-600 hover:bg-secondary-50 hover:border-secondary-300 hover:text-secondary-800' }}">
                            Articles
                        </a>
                        @endauth
                    </div>
                    @guest
                        <div class="pt-4 pb-3 border-t border-secondary-200">
                            <div class="space-y-1">
                                <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-secondary-600 hover:bg-secondary-50 hover:text-secondary-800">
                                    Connexion
                                </a>
                                <a href="{{ route('register') }}" class="block px-4 py-2 text-base font-medium text-secondary-600 hover:bg-secondary-50 hover:text-secondary-800">
                                    S'inscrire
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="pt-4 pb-3 border-t border-secondary-200">
                            <div class="flex items-center px-4">
                                <div class="flex-shrink-0">
                                    <svg class="h-10 w-10 rounded-full text-secondary-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <div class="text-base font-medium text-secondary-800">{{ Auth::user()->name }}</div>
                                    <div class="text-sm font-medium text-secondary-500">{{ Auth::user()->email }}</div>
                                </div>
                            </div>
                            <div class="mt-3 space-y-1">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-base font-medium text-secondary-600 hover:bg-secondary-50 hover:text-secondary-800">
                                    Mon profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-base font-medium text-secondary-600 hover:bg-secondary-50 hover:text-secondary-800">
                                        {{ __('Déconnexion') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </nav>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('status'))
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded-r">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h2a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    {{ session('status') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-gray-500 text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Tous droits réservés.
                </p>
            </div>
        </footer>
    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js" defer></script>
</body>
</html>