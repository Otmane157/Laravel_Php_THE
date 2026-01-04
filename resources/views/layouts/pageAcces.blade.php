<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'EduPlatform'))</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Sidebar Animation */
        .sidebar-collapsed {
            width: 70px;
        }
        .sidebar-expanded {
            width: 250px;
        }
        .sidebar-transition {
            transition: all 0.3s ease;
        }
        
        /* Active Menu Item */
        .menu-item.active {
            background-color: #3b82f6;
            color: white;
        }
        .menu-item.active:hover {
            background-color: #2563eb;
        }
        
        /* Content Animation */
        .content-transition {
            transition: margin-left 0.3s ease;
        }
        
        /* Scrollbar */
        .sidebar-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }
        .sidebar-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50 min-h-screen" x-data="{ sidebarOpen: false, sidebarCollapsed: false }">
    
    <!-- Top Header -->
    <header class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 right-0 z-30">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Left: Logo and Menu Toggle -->
            <div class="flex items-center space-x-4">
                <!-- Menu Toggle Button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 hidden sm:block">{{ config('app.name', 'EduPlatform') }}</h1>
                        <p class="text-xs text-gray-500">@yield('page-subtitle', 'Tableau de bord')</p>
                    </div>
                </div>
            </div>
            
            <!-- Right: User Info and Date -->
            <div class="flex items-center space-x-4">
                <!-- Current Date -->
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-gray-900" id="current-date">
                        {{ now()->format('l d F Y') }}
                    </p>
                    <p class="text-xs text-gray-500" id="current-time">
                        {{ now()->format('H:i') }}
                    </p>
                </div>
                
                <!-- User Profile -->
                <div class="relative group">
                    <button class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-semibold">
                            @auth
                                {{ strtoupper(substr(auth()->user()->prenom, 0, 1) . substr(auth()->user()->nom, 0, 1)) }}
                            @else
                                <i class="fas fa-user"></i>
                            @endauth
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-900">
                                @auth
                                    {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                                @else
                                    Invité
                                @endauth
                            </p>
                            <p class="text-xs text-gray-500">
                                @auth
                                    @php
                                        $roleLabels = [
                                            'admin' => 'Administrateur',
                                            'prof' => 'Enseignant',
                                            'etudiant' => 'Étudiant'
                                        ];
                                    @endphp
                                    {{ $roleLabels[auth()->user()->role] ?? auth()->user()->role }}
                                @endauth
                            </p>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-sm hidden md:block"></i>
                    </button>
                    
                    <!-- User Dropdown -->
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-40">
                        <a href="" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> Mon profil
                        </a>
                        <a href="" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-cog mr-2"></i> Paramètres
                        </a>
                        <hr class="my-2">
                        <form method="POST" action="">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Overlay for Mobile -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    <!-- Sidebar -->
    <aside :class="sidebarCollapsed ? 'sidebar-collapsed' : 'sidebar-expanded'" 
           class="sidebar-transition fixed top-16 left-0 h-[calc(100vh-4rem)] bg-white border-r border-gray-200 z-20 overflow-y-auto sidebar-scrollbar"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-300"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full">
        
        <!-- Sidebar Header -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-gray-900" :class="sidebarCollapsed ? 'hidden' : 'block'">
                    Navigation
                </h2>
                <button @click="sidebarCollapsed = !sidebarCollapsed" 
                        class="p-2 rounded-lg hover:bg-gray-100 text-gray-600 hover:text-gray-900">
                    <i :class="sidebarCollapsed ? 'fas fa-chevron-right' : 'fas fa-chevron-left'" class="text-sm"></i>
                </button>
            </div>
        </div>
        
        <!-- Sidebar Menu -->
        <nav class="p-4">
            <ul class="space-y-1">
                @yield('sidebar-menu')
            </ul>
        </nav>
        
        <!-- Sidebar Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            <div :class="sidebarCollapsed ? 'hidden' : 'block'">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-headset text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Support</p>
                        <p class="text-xs text-gray-500">24/7 disponible</p>
                    </div>
                </div>
                <a href="tel:+33123456789" class="text-sm text-blue-600 hover:text-blue-800 block">
                    <i class="fas fa-phone mr-1"></i> +33 1 23 45 67 89
                </a>
            </div>
            <div :class="sidebarCollapsed ? 'flex justify-center' : 'hidden'">
                <i class="fas fa-headset text-blue-600 text-xl"></i>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main :class="sidebarCollapsed ? 'lg:ml-[70px]' : 'lg:ml-[250px]'" 
          class="content-transition mt-16 p-4 lg:p-6">
        
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex text-sm text-gray-600">
                <a href="" class="hover:text-blue-600">
                    <i class="fas fa-home mr-1"></i> Accueil
                </a>
                @yield('breadcrumb')
            </nav>
        </div>
        
        <!-- Page Content -->
        <div class="bg-white rounded-xl shadow-sm p-4 lg:p-6">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer :class="sidebarCollapsed ? 'lg:ml-[70px]' : 'lg:ml-[250px]'" 
            class="content-transition bg-white border-t border-gray-200 py-4 px-6 mt-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <p class="text-gray-600 text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name', 'EduPlatform') }}. Tous droits réservés.
                </p>
            </div>
            <div class="flex space-x-6">
                <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Confidentialité</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Conditions</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Aide</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">
                    <i class="fas fa-question-circle"></i> FAQ
                </a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Live date and time
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            
            document.getElementById('current-date').textContent = 
                now.toLocaleDateString('fr-FR', options);
            
            document.getElementById('current-time').textContent = 
                now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        }
        
        // Update time every minute
        updateDateTime();
        setInterval(updateDateTime, 60000);
        
        // Auto-hide sidebar on mobile after click
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');
            mobileMenuItems.forEach(item => {
                item.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        Alpine.store('sidebarOpen', false);
                    }
                });
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>