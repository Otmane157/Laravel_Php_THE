@extends('layouts.pageAcces')

@section('title', 'Tableau de bord - Administrateur')

@section('page-subtitle', 'Administrateur')

@section('sidebar-menu')
    <!-- Dashboard -->
    <li>
        <a href="#" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100  ">
            <i class="fas fa-tachometer-alt"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Dashboard</span>
        </a>
    </li>
    
    <!-- Gestion Utilisateurs -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-users-cog"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Utilisateurs</span>
        </a>
    </li>
    
    <!-- Cours -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-book"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Cours</span>
        </a>
    </li>
    
    <!-- Enseignants -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-chalkboard-teacher"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Enseignants</span>
        </a>
    </li>
    
    <!-- Étudiants -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-user-graduate"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Étudiants</span>
        </a>
    </li>
    
    <!-- Inscriptions -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-clipboard-check"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Inscriptions</span>
        </a>
    </li>
    
    <!-- Paiements -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-credit-card"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Paiements</span>
        </a>
    </li>
    
    <!-- Rapports -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100">
            <i class="fas fa-chart-bar"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Rapports</span>
        </a>
    </li>
    
    <!-- Paramètres -->
    <li class="mt-8">
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-cog"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Paramètres</span>
        </a>
    </li>
    
    <!-- Logs -->
    <li>
        <a href="" 
           class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-100 ">
            <i class="fas fa-history"></i>
            <span :class="sidebarCollapsed ? 'hidden' : 'block'">Journal</span>
        </a>
    </li>
@endsection

@section('breadcrumb')
    <span class="mx-2">/</span>
    <span class="text-gray-900 font-medium">Administration</span>
@endsection

@section('content')
    <!-- Welcome Message -->
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">
            Bienvenue,  Test!
        </h1>
        <p class="text-gray-600">Voici un aperçu des statistiques de la plateforme</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-600 font-medium">Utilisateurs totaux</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_users'] ?? 0 }}</p>
                    <p class="text-xs text-blue-600 mt-2">+12% ce mois</p>
                </div>
                <div class="bg-blue-500 p-3 rounded-lg">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-600 font-medium">Cours actifs</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['active_courses'] ?? 0 }}</p>
                    <p class="text-xs text-green-600 mt-2">+5 nouveaux</p>
                </div>
                <div class="bg-green-500 p-3 rounded-lg">
                    <i class="fas fa-book-open text-white text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-purple-600 font-medium">Revenus mensuels</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', ' ') }} €</p>
                    <p class="text-xs text-purple-600 mt-2">+8% vs dernier mois</p>
                </div>
                <div class="bg-purple-500 p-3 rounded-lg">
                    <i class="fas fa-euro-sign text-white text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border border-yellow-200 rounded-xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-yellow-600 font-medium">Taux d'occupation</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['occupancy_rate'] ?? 0 }}%</p>
                    <p class="text-xs text-yellow-600 mt-2">Performance optimale</p>
                </div>
                <div class="bg-yellow-500 p-3 rounded-lg">
                    <i class="fas fa-chart-pie text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Actions rapides</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:border-blue-300 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Ajouter utilisateur</p>
                        <p class="text-sm text-gray-500">Créer un nouveau compte</p>
                    </div>
                </div>
            </a>
            
            <a href="" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:border-green-300 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-green-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-plus text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Créer un cours</p>
                        <p class="text-sm text-gray-500">Nouvelle session</p>
                    </div>
                </div>
            </a>
            
            <a href="" 
               class="bg-white border border-gray-200 rounded-lg p-4 hover:border-purple-300 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-file-export text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Générer rapport</p>
                        <p class="text-sm text-gray-500">Mensuel/Trimestriel</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Activités récentes</h2>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 text-center">
            <a href="s="text-blue-600 hover:text-blue-800 font-medium">
                Voir toutes les activités
            </a>
        </div>
    </div>
@endsection