@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduLearn - Tableau de bord</title>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <!-- Logo et Navigation -->
        <div class="flex items-center space-x-8">
          <!-- Logo -->
          <div class="flex items-center space-x-2">
            <div class="text-2xl">📚</div>
            <h1 class="text-xl font-bold text-gray-900">EduLearn</h1>
          </div>

          <!-- Navigation Desktop -->
          <nav class="hidden md:flex items-center space-x-6">
            <a href="/" class="text-gray-600 hover:text-blue-600 transition">Accueil</a>
            <a href="#" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Cours</a>
            <a href="#" class="text-gray-600 hover:text-blue-600 transition">Catégories</a>
            <a href="#" class="text-gray-600 hover:text-blue-600 transition">À propos</a>
          </nav>
        </div>

        <!-- User Menu -->
        <div class="flex items-center space-x-4">
          <!-- Notifications -->
          <button class="relative p-2 text-gray-600 hover:text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
          </button>

          <!-- User Profile -->
          <div class="relative group">
            <button class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
              <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                JD
              </div>
              <div class="hidden md:block text-left">
                <p class="text-sm font-medium text-gray-900">John Doe</p>
                <p class="text-xs text-gray-500">Étudiant</p>
              </div>
              <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            
            <!-- Dropdown -->
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
              <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Mon profil</a>
              <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Mes cours</a>
              <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Paramètres</a>
              <hr class="my-2">
              <a href="#" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Déconnexion</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- MAIN CONTAINER avec sidebar -->
  <div class="flex flex-1">
    <!-- SIDEBAR (Desktop) -->
    <aside class="hidden lg:block w-64 bg-white border-r border-gray-200">
      <div class="h-full flex flex-col">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Navigation</h2>
        </div>

        <!-- Sidebar Menu -->
        <nav class="flex-1 p-4 space-y-1">
          <a href="#" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-lg">
            <span class="text-lg">🏠</span>
            <span class="font-medium">Tableau de bord</span>
          </a>
          
          <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <span class="text-lg">📋</span>
            <span>Mes inscriptions</span>
          </a>
          
          <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <span class="text-lg">🎓</span>
            <span>Cours disponibles</span>
          </a>
          
          <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <span class="text-lg">📅</span>
            <span>Calendrier</span>
          </a>
          
          <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <span class="text-lg">📊</span>
            <span>Progression</span>
          </a>
          
          <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <span class="text-lg">⚙️</span>
            <span>Paramètres</span>
          </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-200">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
              JD
            </div>
            <div>
              <p class="text-sm font-medium text-gray-900">John Doe</p>
              <p class="text-xs text-gray-500">Étudiant Premium</p>
            </div>
          </div>
        </div>
      </div>
    </aside>

    <!-- CONTENT AREA -->
    <main class="flex-1 p-4 lg:p-6">
      <!-- Breadcrumb -->
      <div class="mb-6">
        <nav class="flex text-sm text-gray-600">
          <a href="#" class="hover:text-blue-600">Accueil</a>
          <span class="mx-2">/</span>
          <a href="#" class="hover:text-blue-600">Tableau de bord</a>
          <span class="mx-2">/</span>
          <span class="text-gray-900 font-medium">Mes inscriptions</span>
        </nav>
      </div>

      <!-- Page Header -->
      <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Mes inscriptions</h1>
        <p class="text-gray-600">Gérez vos cours et suivez votre progression</p>
      </div>

      <!-- Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Inscription Card 1 -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Mathématiques Avancées</h3>
              <p class="text-sm text-gray-500">Professeur: Dr. Martin Dupont</p>
            </div>
            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full">En cours</span>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-center text-gray-600">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span>15 Mars 2024 - 10h00</span>
            </div>
            
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"/>
                </svg>
                <span class="text-sm text-gray-600">Progression: 65%</span>
              </div>
              <span class="text-sm font-medium text-gray-900">#INS-2024-001</span>
            </div>
            
            <div class="pt-4 border-t border-gray-200">
              <div class="flex space-x-3">
                <button class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                  Continuer
                </button>
                <button class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-50 transition">
                  Détails
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Add more course cards... -->
      </div>
    </main>
  </div>

  <!-- FOOTER -->
  <footer class="bg-white border-t border-gray-200 py-6">
    <div class="container mx-auto px-4">
      <div class="flex flex-col md:flex-row justify-between items-center">
        <div class="mb-4 md:mb-0">
          <p class="text-gray-600">© 2024 EduLearn. Tous droits réservés.</p>
        </div>
        <div class="flex space-x-6">
          <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Confidentialité</a>
          <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Conditions</a>
          <a href="#" class="text-gray-600 hover:text-blue-600 text-sm">Aide</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Mobile Bottom Navigation (pour Layout 2 sur mobile) -->
  <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200">
    <div class="flex justify-around py-3">
      <a href="#" class="flex flex-col items-center text-blue-600">
        <span class="text-lg">🏠</span>
        <span class="text-xs mt-1">Accueil</span>
      </a>
      <a href="#" class="flex flex-col items-center text-gray-600">
        <span class="text-lg">📋</span>
        <span class="text-xs mt-1">Cours</span>
      </a>
      <a href="#" class="flex flex-col items-center text-gray-600">
        <span class="text-lg">📅</span>
        <span class="text-xs mt-1">Calendrier</span>
      </a>
      <a href="#" class="flex flex-col items-center text-gray-600">
        <span class="text-lg">👤</span>
        <span class="text-xs mt-1">Profil</span>
      </a>
    </div>
  </div>
</body>
</html>