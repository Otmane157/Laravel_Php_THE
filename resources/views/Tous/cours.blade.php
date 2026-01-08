@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>THEEdu - Cours</title>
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
          <a href="/cours" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Cours</a>
          <a href="/categories" class="text-gray-600 hover:text-blue-600 transition">Catégories</a>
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

   
    <!-- Liste des Cours -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @php
          $cours = [
            ['code' => 'MAT101', 'titre' => 'Mathématiques Avancées', 'categorie' => 'Sciences', 'note' => 4.5, 'duree' => '15h', 'prix' => 'Gratuit'],
            ['code' => 'INF202', 'titre' => 'Programmation Web Laravel', 'categorie' => 'Informatique', 'note' => 4.8, 'duree' => '20h', 'prix' => '199 DH'],
            ['code' => 'PHY103', 'titre' => 'Physique Quantique', 'categorie' => 'Sciences', 'note' => 4.3, 'duree' => '12h', 'prix' => '149 DH'],
            ['code' => 'ANG104', 'titre' => 'Anglais Technique', 'categorie' => 'Langues', 'note' => 4.6, 'duree' => '18h', 'prix' => 'Gratuit'],
            ['code' => 'ECO105', 'titre' => 'Économie Numérique', 'categorie' => 'Économie', 'note' => 4.4, 'duree' => '14h', 'prix' => '179 DH'],
            ['code' => 'DES106', 'titre' => 'Design UI/UX', 'categorie' => 'Design', 'note' => 4.7, 'duree' => '16h', 'prix' => '229 DH'],
            ['code' => 'MAR107', 'titre' => 'Marketing Digital', 'categorie' => 'Marketing', 'note' => 4.5, 'duree' => '22h', 'prix' => '249 DH'],
            ['code' => 'DEV108', 'titre' => 'Développement Mobile', 'categorie' => 'Informatique', 'note' => 4.8, 'duree' => '25h', 'prix' => '299 DH'],
            ['code' => 'GES109', 'titre' => 'Gestion de Projet', 'categorie' => 'Management', 'note' => 4.6, 'duree' => '18h', 'prix' => '199 DH'],
          ];
          @endphp
          
          @foreach ($cours as $c)
          <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
            <!-- Badge -->
            <div class="px-6 pt-6">
              <span class="px-3 py-1 text-xs font-medium rounded-full 
                {{ $c['prix'] == 'Gratuit' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                {{ $c['prix'] }}
              </span>
            </div>
            
            <!-- Contenu -->
            <div class="p-6">
              <div class="flex justify-between items-start mb-4">
                <div>
                  <h4 class="text-lg font-bold text-gray-900">{{ $c['titre'] }}</h4>
                  <p class="text-sm text-gray-500 mt-1">{{ $c['code'] }} • {{ $c['categorie'] }}</p>
                </div>
              </div>
              
              <p class="text-gray-600 mb-4">
                Cours complet sur le sujet avec exercices pratiques et projets réels.
              </p>
              
              <!-- Infos -->
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                  <div class="text-yellow-400 mr-1">
                    @for ($i = 1; $i <= 5; $i++)
                      @if ($i <= floor($c['note']))
                        <i class="fas fa-star"></i>
                      @elseif ($i - 0.5 <= $c['note'])
                        <i class="fas fa-star-half-alt"></i>
                      @else
                        <i class="far fa-star"></i>
                      @endif
                    @endfor
                  </div>
                  <span class="text-sm text-gray-600 ml-1">{{ $c['note'] }}</span>
                </div>
                <div class="flex items-center text-gray-500">
                  <i class="far fa-clock mr-2"></i>
                  <span>{{ $c['duree'] }}</span>
                </div>
              </div>
              
              <!-- Bouton -->
              <a href="{{ route('utilisateurs.signIn') }}" 
                 class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                Voir le cours
              </a>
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