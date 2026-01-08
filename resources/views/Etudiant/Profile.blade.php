@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THEEdu - Mon Profil</title>
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white min-h-screen">
            <!-- Logo et profil -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold">{{ $information['nom'] }}</h2>
                        <p class="text-sm text-gray-300">Étudiant - ETU{{ $information['id'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{route('Etudiant.Profile')}}" class="flex items-center p-3 rounded-lg bg-blue-600">
                            <i class="fas fa-user w-6"></i>
                            <span class="ml-3">Mon Profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{route('Etudiant.MesCours')}}" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-book w-6"></i>
                            <span class="ml-3">Mes Cours Inscrits</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{route('Etudiant.TousCours')}}" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-list w-6"></i>
                            <span class="ml-3">Tous les Cours</span>
                        </a>
                    </li>
                </ul>

                <!-- Déconnexion -->
                <div class="mt-8 pt-4 border-t border-gray-700">
                    <a href="/inscrire/signIn" class="flex items-center p-3 rounded-lg hover:bg-red-700">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span class="ml-3">Déconnexion</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Mon Profil</h1>
                <p class="text-gray-600">Gérez vos informations personnelles</p>
            </div>
        <!-- Contenu principal -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Mon Profil</h1>
                <p class="text-gray-600">Gérez vos informations personnelles</p>
            </div>

            {{-- Alert --}}
            @if(session('Alert'))
            <div id="success-message" class="fixed top-4 right-4 z-50 animate-slide-in">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 shadow-lg max-w-sm">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="font-medium text-green-800">Modification réussie</p>
                            <p class="text-green-600 text-sm mt-1">{{ session('Alert') }}</p>
                        </div>
                        <button onclick="closeMessage()" class="ml-4 text-green-400 hover:text-green-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            {{-- Fin Alert  --}}
        <script>
            function closeMessage() {
                document.getElementById('success-message').style.display = 'none';
            }
            
            setTimeout(() => {
                const msg = document.getElementById('success-message');
                if (msg) msg.style.display = 'none';
            }, 5000);
        </script>

        <style>
            .animate-slide-in {
                animation: slideIn 0.3s ease-out;
            }
            
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        </style>
        @endif

            <!-- Formulaire de profil -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-user mr-2 text-blue-600"></i>
                        Informations Personnelles
                    </h2>
                </div>
                <div class="p-6">
                    <form class="space-y-6"  method="post" action="{{ route('Etudiant.Profile.miseAjour') }}">
                        @method('put')
                        @csrf
                        <div class="flex items-center space-x-6 mb-6">
                            <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-graduate text-blue-600 text-3xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold">{{ $information['nom'] }}</h3>
                                <p class="text-gray-500">Étudiant - Etu_{{ $information['id'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nom
                                </label>
                                <input 
                                    type="text" 
                                    name="nom"
                                    value="{{ $information['nom'] }}"
                                    class="w-full border border-gray-300 rounded-lg p-3">
                                </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Prenom
                                </label>
                                <input 
                                        type="text" 
                                        name="prenom"
                                        value="{{ $information['prenom'] }}"
                                        class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>
                                <input type="email" 
                                       value="{{ $information['email'] }}"
                                       name="email"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Date de naissance
                                </label>
                                <input type="date" 
                                       value="2000-05-15"
                                       name="dateNaissance"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                        </div>



                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nouveau mot de passe
                                </label>
                                <input type="password" 
                                        name='pwd'
                                        value="{{ $information['pwd']}}"
                                       placeholder="Laisser vide pour ne pas changer"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Confirmer le mot de passe
                                </label>
                                <input type="password" 
                                       placeholder="Confirmer le nouveau mot de passe"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <button type="button" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                                Annuler
                            </button>
                            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>