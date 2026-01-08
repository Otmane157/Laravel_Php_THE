@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Layout pour page d'accueil uniquement -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>THEEdu - Accueil</title>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
  <!-- HEADER -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
          <div class="text-2xl">📚</div>
          <h1 class="text-xl font-bold text-gray-900">THEEdu</h1>
        </div>

        <!-- Navigation Desktop -->
        <nav class="hidden md:flex items-center space-x-8">
          <a href="/" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Accueil</a>
          <a href="/cours" class="text-gray-600 hover:text-blue-600 transition">Cours</a>
          <a href="categories" class="text-gray-600 hover:text-blue-600 transition">Catégories</a>
          <a href="/apropos" class="text-gray-600 hover:text-blue-600 transition">À propos</a>
          <a href="/contact" class="text-gray-600 hover:text-blue-600 transition">Contact</a>
        </nav>

        <!-- Actions -->
        <div class="flex items-center space-x-4">
          <a class="text-gray-600 hover:text-blue-600 px-4 py-2" href="{{ route('utilisateurs.signIn' ) }}">Connexion</a>
          <a class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition" href="/inscrire">
            S'inscrire
          </a>
          <!-- Menu Mobile -->
          <button class="md:hidden text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENT -->
  <main class="flex-grow">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-12">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Apprenez sans limites</h2>
        <p class="text-gray-600 text-lg mb-8">Inscrivez-vous aux meilleurs cours en ligne</p>
        <div class="max-w-2xl mx-auto">
          <div class="flex">
            <input type="text" 
                   placeholder="Rechercher un cours, une catégorie..." 
                   class="flex-grow px-6 py-3 rounded-l-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button class="bg-blue-600 text-white px-6 py-3 rounded-r-lg hover:bg-blue-700 transition">
              🔍 Rechercher
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Courses -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <h3 class="text-2xl font-bold text-gray-900 mb-8">Cours populaires</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @php
          $tab = [1, 2, 3, 4, 5, 6]
          @endphp
          @foreach ($tab as $fois)
          <!-- Course Card  -->
          <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="p-6">
              <div class="flex justify-between items-start mb-4">
                <h4 class="text-lg font-semibold text-gray-900">Mathématiques Avancées({{ $fois }})</h4>
                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Nouveau</span>
              </div>
              <p class="text-gray-600 mb-4">Apprenez les concepts fondamentaux des mathématiques</p>
              <div class="flex items-center justify-between">
                <span class="text-yellow-500">⭐⭐⭐⭐☆</span>
                <span class="text-gray-500">15h</span>
              </div>
              <button  class="w-full mt-4  bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                <a href="{{route('utilisateurs.signIn')}}">Voir le cours</a> 
              </button>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 py-12">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Company Info -->
        <div>
          <div class="flex items-center space-x-2 mb-4">
            <div class="text-2xl">📚</div>
            <h2 class="text-xl font-bold">THEEdu</h2>
          </div>
          <p class="text-gray-400">Plateforme d'apprentissage en ligne de qualité</p>
        </div>

        <!-- Quick Links -->
        <div>
          <h3 class="text-lg font-semibold mb-4">Liens rapides</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition">Accueil</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Cours</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Catégories</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h3 class="text-lg font-semibold mb-4">Contact</h3>
          <p class="text-gray-400">contact@THEEdu.com</p>
          <p class="text-gray-400">+212 6 66 77 88 99</p>
        </div>
      </div>
      
      <!-- Bottom Bar -->
      <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
        <p>© 2026 THEEdu. Tous droits réservés.</p>
      </div>
    </div>
  </footer>
</body>
</html>