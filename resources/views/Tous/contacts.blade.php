@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>THEEdu - Contact</title>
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
          <a href="/apropos" class="text-gray-600 hover:text-blue-600 transition">À propos</a>
          <a href="/contact" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Contact</a>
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
    <!-- Hero Section Contact -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-16">
      <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Contactez-nous</h2>
        <p class="text-lg opacity-90">Nous sommes là pour vous aider. Posez-nous vos questions !</p>
      </div>
    </section>

    <!-- Contact Form & Info -->
    <section class="py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
          <!-- Contact Form -->
          <div class="bg-white rounded-xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Envoyez-nous un message</h3>
            
            <form class="space-y-6">
              <!-- Nom & Email -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                  <input type="text" 
                         required
                         class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                  <input type="email" 
                         required
                         class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
              </div>

              <!-- Sujet -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sujet</label>
                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Sélectionnez un sujet</option>
                  <option value="support">Support technique</option>
                  <option value="course">Question sur un cours</option>
                  <option value="payment">Problème de paiement</option>
                  <option value="other">Autre</option>
                </select>
              </div>

              <!-- Message -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                <textarea rows="5" 
                          required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Décrivez votre demande..."></textarea>
              </div>

              <!-- Submit Button -->
              <button type="submit" 
                      class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-paper-plane mr-2"></i>
                Envoyer le message
              </button>
            </form>
          </div>

          <!-- Contact Info -->
          <div>
            <!-- Info Cards -->
            <div class="mb-8">
              <h3 class="text-2xl font-bold text-gray-900 mb-6">Informations de contact</h3>
              
              <div class="space-y-6">
                <!-- Email -->
                <div class="flex items-start">
                  <div class="p-3 bg-blue-100 rounded-lg mr-4">
                    <i class="fas fa-envelope text-blue-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-900">Email</h4>
                    <p class="text-gray-600">contact@theedu.com</p>
                    <p class="text-gray-600">support@theedu.com</p>
                  </div>
                </div>

                <!-- Téléphone -->
                <div class="flex items-start">
                  <div class="p-3 bg-green-100 rounded-lg mr-4">
                    <i class="fas fa-phone text-green-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-900">Téléphone</h4>
                    <p class="text-gray-600">+212 6 66 77 88 99</p>
                    <p class="text-gray-600">Lun - Ven: 9h - 18h</p>
                  </div>
                </div>

                <!-- Adresse -->
                <div class="flex items-start">
                  <div class="p-3 bg-purple-100 rounded-lg mr-4">
                    <i class="fas fa-map-marker-alt text-purple-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-medium text-gray-900">Adresse</h4>
                    <p class="text-gray-600">Suisi,Rue zerhoune</p>
                    <p class="text-gray-600">Rabat, Maroc</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- FAQ -->
            <div class="bg-gray-50 rounded-xl p-6">
              <h4 class="font-bold text-gray-900 mb-4">
                <i class="fas fa-question-circle mr-2 text-blue-600"></i>
                Questions fréquentes
              </h4>
              <div class="space-y-3">
                <details class="border-b border-gray-200 pb-3">
                  <summary class="cursor-pointer font-medium text-gray-700">Comment m'inscrire à un cours ?</summary>
                  <p class="text-gray-600 mt-2">Cliquez sur "S'inscrire" en haut, créez un compte et choisissez vos cours.</p>
                </details>
                <details class="border-b border-gray-200 pb-3">
                  <summary class="cursor-pointer font-medium text-gray-700">Les cours sont-ils gratuits ?</summary>
                  <p class="text-gray-600 mt-2">Certains cours sont gratuits, d'autres sont payants avec certification.</p>
                </details>
                <details>
                  <summary class="cursor-pointer font-medium text-gray-700">Comment obtenir un certificat ?</summary>
                  <p class="text-gray-600 mt-2">Complétez tous les modules du cours avec une note supérieure à 70%.</p>
                </details>
              </div>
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