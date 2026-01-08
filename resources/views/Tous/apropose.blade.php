@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>THEEdu - À Propos</title>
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
          <a href="/categories" class="text-gray-600 hover:text-blue-600 transition">Catégories</a>
          <a href="/apropos" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">À propos</a>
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
    <!-- Hero Section À Propos -->
    <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">À Propos de THEEdu</h2>
        <p class="text-lg opacity-90">Une plateforme créée par des étudiants passionnés par le codage</p>
      </div>
    </section>

    <!-- Notre Histoire -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-12">
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Notre Histoire</h3>
          <p class="text-gray-600">
            THEEdu est né de la passion de trois étudiants en informatique qui voulaient créer 
            une plateforme d'apprentissage moderne et accessible. Notre objectif est de rendre 
            l'éducation en ligne plus interactive et adaptée aux besoins des étudiants d'aujourd'hui.
          </p>
        </div>

        <!-- L'Équipe - 3 Cartes -->
        <h3 class="text-2xl font-bold text-gray-900 text-center mb-8">L'Équipe Fondatrice</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
          <!-- Carte 1 : Otmane -->
          <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition hover:scale-[1.02]">
            <div class="p-8 text-center">
              <div class="w-32 h-32 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl">
                <i class="fas fa-code"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-2">Otmane Elouassouli</h4>
              <p class="text-blue-600 font-medium mb-3">Développeur Full-Stack</p>
              <p class="text-sm text-gray-500 mb-4">
                <i class="fas fa-graduation-cap mr-1"></i>
                Étudiant en Informatique - OFPPT
              </p>
              <p class="text-gray-600 mb-4">
                Spécialisé en développement web avec Laravel et Vue.js. 
                Passionné par les architectures back-end et les API REST.
              </p>
              <div class="flex justify-center space-x-4">
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-github text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-linkedin text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-blue-600">
                  <i class="fab fa-twitter text-xl"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Carte 2 : Tarik -->
          <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition hover:scale-[1.02]">
            <div class="p-8 text-center">
              <div class="w-32 h-32 bg-gradient-to-r from-green-500 to-green-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl">
                <i class="fas fa-database"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-2">Tarik Abdellah</h4>
              <p class="text-green-600 font-medium mb-3">Développeur Full-Stack</p>
              <p class="text-sm text-gray-500 mb-4">
                <i class="fas fa-graduation-cap mr-1"></i>
                Étudiant en Informatique - OFPPT
              </p>
              <p class="text-gray-600 mb-4">
                Expert en bases de données et administration système. 
                Passionné par le déploiement d'applications et l'optimisation des performances.
              </p>
              <div class="flex justify-center space-x-4">
                <a href="#" class="text-gray-400 hover:text-green-600">
                  <i class="fab fa-github text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-green-600">
                  <i class="fab fa-linkedin text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-green-600">
                  <i class="fab fa-stack-overflow text-xl"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Carte 3 : Hamdi -->
          <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition hover:scale-[1.02]">
            <div class="p-8 text-center">
              <div class="w-32 h-32 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-4xl">
                <i class="fas fa-mobile-alt"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-2">Abdelmouaiz Hamdi</h4>
              <p class="text-purple-600 font-medium mb-3">Développeur Front-End & Mobile</p>
              <p class="text-sm text-gray-500 mb-4">
                <i class="fas fa-graduation-cap mr-1"></i>
                Étudiant en Informatique - EST
              </p>
              <p class="text-gray-600 mb-4">
                Spécialiste en interfaces utilisateur et expérience utilisateur. 
                Passionné par React Native et les applications mobiles cross-platform.
              </p>
              <div class="flex justify-center space-x-4">
                <a href="#" class="text-gray-400 hover:text-purple-600">
                  <i class="fab fa-github text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-purple-600">
                  <i class="fab fa-linkedin text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-purple-600">
                  <i class="fab fa-dribbble text-xl"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Pourquoi THEEdu -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Pourquoi THEEdu ?</h3>
          <p class="text-gray-600 mb-8">
            THEEdu a été développé par des étudiants pour des étudiants. Nous comprenons 
            les défis de l'apprentissage en ligne et avons créé une plateforme qui répond 
            aux besoins spécifiques des apprenants du 21ème siècle.
          </p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
            <div class="bg-white p-6 rounded-xl shadow">
              <h4 class="font-bold text-gray-900 mb-3">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Interface Moderne
              </h4>
              <p class="text-gray-600">Une interface intuitive conçue avec les dernières technologies web.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow">
              <h4 class="font-bold text-gray-900 mb-3">
                <i class="fas fa-laptop-code text-blue-500 mr-2"></i>
                Contenu Pratique
              </h4>
              <p class="text-gray-600">Des cours axés sur la pratique avec des projets réels.</p>
            </div>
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
          <p class="text-gray-400">Plateforme d'apprentissage créée par des étudiants passionnés</p>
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
          <p class="text-gray-400 text-sm mt-2">Étudiants en Informatique</p>
        </div>
      </div>
      
      <!-- Bottom Bar -->
      <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
        <p>© 2026 THEEdu. Projet étudiant réalisé avec passion.</p>
        <p class="text-xs mt-2">Otmane Elouassouli • Tarik Abdellah • Abdelmouaiz Hamdi</p>
      </div>
    </div>
  </footer>
</body>
</html>