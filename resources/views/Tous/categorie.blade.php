@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>THEEdu - Catégories</title>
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
          <a href="/" class="text-gray-600 hover:text-blue-600 transition">Accueil</a>
          <a href="/cours" class="text-gray-600 hover:text-blue-600 transition">Cours</a>
          <a href="/categories" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Catégories</a>
          <a href="/apropos" class="text-gray-600 hover:text-blue-600 transition">À propos</a>
          <a href="/contact" class="text-gray-600 hover:text-blue-600 transition">Contact</a>
        </nav>

        <!-- Actions -->
        <div class="flex items-center space-x-4">
          <a class="text-gray-600 hover:text-blue-600 px-4 py-2" href="{{ route('utilisateurs.signIn') }}">Connexion</a>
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
    <!-- Hero Section Catégories -->
    <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Parcourir par Catégorie</h2>
        <p class="text-lg opacity-90">Trouvez votre passion parmi nos différentes catégories de cours</p>
      </div>
    </section>

    <!-- Catégories Grid -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @php
          $categories = [
            ['nom' => 'Informatique & Tech', 'cours' => 45, 'icon' => 'fas fa-laptop-code', 'color' => 'blue'],
            ['nom' => 'Sciences & Mathématiques', 'cours' => 32, 'icon' => 'fas fa-flask', 'color' => 'green'],
            ['nom' => 'Langues', 'cours' => 28, 'icon' => 'fas fa-language', 'color' => 'yellow'],
            ['nom' => 'Design & Créativité', 'cours' => 24, 'icon' => 'fas fa-palette', 'color' => 'pink'],
            ['nom' => 'Business & Management', 'cours' => 36, 'icon' => 'fas fa-chart-line', 'color' => 'purple'],
            ['nom' => 'Santé & Bien-être', 'cours' => 19, 'icon' => 'fas fa-heartbeat', 'color' => 'red'],
            ['nom' => 'Arts & Musique', 'cours' => 21, 'icon' => 'fas fa-music', 'color' => 'indigo'],
            ['nom' => 'Développement Personnel', 'cours' => 26, 'icon' => 'fas fa-brain', 'color' => 'teal'],
            ['nom' => 'Marketing Digital', 'cours' => 30, 'icon' => 'fas fa-bullhorn', 'color' => 'orange'],
          ];
          @endphp
          
          @foreach ($categories as $categorie)
          @php
          $colors = [
            'blue' => 'bg-blue-100 text-blue-600',
            'green' => 'bg-green-100 text-green-600',
            'yellow' => 'bg-yellow-100 text-yellow-600',
            'pink' => 'bg-pink-100 text-pink-600',
            'purple' => 'bg-purple-100 text-purple-600',
            'red' => 'bg-red-100 text-red-600',
            'indigo' => 'bg-indigo-100 text-indigo-600',
            'teal' => 'bg-teal-100 text-teal-600',
            'orange' => 'bg-orange-100 text-orange-600',
          ];
          @endphp
          
          <a href="/cours" class="block">
            <div class="bg-white rounded-xl shadow-md p-8 hover:shadow-xl transition duration-300 hover:scale-[1.02]">
              <div class="flex items-start justify-between mb-6">
                <div class="p-4 {{ $colors[$categorie['color']] }} rounded-lg">
                  <i class="{{ $categorie['icon'] }} text-2xl"></i>
                </div>
                <span class="text-gray-500 text-sm">{{ $categorie['cours'] }} cours</span>
              </div>
              
              <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $categorie['nom'] }}</h3>
              <p class="text-gray-600 mb-4">
                Explorez notre collection complète de cours dans cette catégorie.
              </p>
              
              <div class="flex items-center text-blue-600 font-medium">
                <span>Voir les cours</span>
                <i class="fas fa-arrow-right ml-2"></i>
              </div>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-gradient-to-r from-gray-800 to-gray-900 text-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12">
          <h3 class="text-2xl font-bold mb-4">Pourquoi choisir THEEdu ?</h3>
          <p class="text-gray-300 max-w-2xl mx-auto">
            Avec des cours dans 9 catégories différentes, nous couvrons tous vos besoins d'apprentissage.
          </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
          <div>
            <p class="text-3xl font-bold mb-2">9</p>
            <p class="text-gray-300">Catégories</p>
          </div>
          <div>
            <p class="text-3xl font-bold mb-2">281</p>
            <p class="text-gray-300">Cours au total</p>
          </div>
          <div>
            <p class="text-3xl font-bold mb-2">75+</p>
            <p class="text-gray-300">Enseignants experts</p>
          </div>
          <div>
            <p class="text-3xl font-bold mb-2">5000+</p>
            <p class="text-gray-300">Étudiants satisfaits</p>
          </div>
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
            <li><a href="/" class="text-gray-400 hover:text-white transition">Accueil</a></li>
            <li><a href="/cours" class="text-gray-400 hover:text-white transition">Cours</a></li>
            <li><a href="/categories" class="text-gray-400 hover:text-white transition">Catégories</a></li>
            <li><a href="/apropos" class="text-gray-400 hover:text-white transition">À propos</a></li>
            <li><a href="/contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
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