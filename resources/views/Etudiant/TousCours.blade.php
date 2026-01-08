@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THEEdu - Tous les Cours</title>
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="flex">
        <!-- Sidebar (identique à celle fournie) -->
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
                        <a href="{{route('Etudiant.Profile')}}" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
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
                        <a href="{{route('Etudiant.TousCours')}}" class="flex items-center p-3 rounded-lg bg-blue-600">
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
                <h1 class="text-3xl font-bold text-gray-800">Tous les Cours</h1>
                <p class="text-gray-600">Découvrez et inscrivez-vous à de nouveaux cours</p>
            </div>

            <!-- Grille des cours -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cours as $coursItem)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <!-- En-tête du cours -->
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                    {{ $coursItem->categorie }}
                                </span>
                                <h3 class="text-lg font-bold mt-2">{{ $coursItem->code }}</h3>
                                <p class="text-gray-700 font-medium">{{ $coursItem->titre }}</p>
                            </div>
                            <div class="text-right">
                                @if($coursItem->prix == 0)
                                    <p class="text-lg font-bold text-green-600">Gratuit</p>
                                @else
                                    <p class="text-lg font-bold text-blue-600">{{ number_format($coursItem->prix, 0, ',', ' ') }} DH</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            {{ Str::limit($coursItem->description, 100) }}
                        </p>
                        
                        <!-- Informations détaillées -->
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-chalkboard-teacher text-blue-500 w-5"></i>
                                <span class="ml-2">
                                    
                                    Enseignant: {{ $coursItem->enseignantId ?? 'Non assigné' }}
                                </span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-clock text-yellow-500 w-5"></i>
                                <span class="ml-2">{{ $coursItem->duree }} heures</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-star text-yellow-400 w-5"></i>
                                <span class="ml-2">Note: {{ $coursItem->note }}/5</span>
                            </div>
                        </div>
                        
                        <!-- Boutons d'action -->
                        <div class="flex space-x-3">
                            <button onclick="showDetails('{{ $coursItem->code }}', '{{ $coursItem->titre }}')"
                                    class="flex-1 border border-blue-600 text-blue-600 py-2 rounded-lg hover:bg-blue-50 font-medium">
                                <i class="fas fa-info-circle mr-2"></i>
                                Détails
                            </button>
                            <form action="{{ route('Inscription') }}" method="post">
                                @csrf
                                <input type="hidden" name="coursId" value="{{ $coursItem->id }}">
                                <input type="hidden" name="etudiantId" value="{{ $information['id'] }}">
                                
                                <input type="hidden" name="dateInscription" value="{{  date('Y-m-d') }}">
                                <button type="submit"
                                        class="min-w-[230px] bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium">
                                    <i class="fas fa-bookmark mr-2"></i>
                                    S'inscrire
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination (si nécessaire) -->
            @if($cours->hasPages())
            <div class="mt-8 flex justify-center">
                <nav class="flex items-center space-x-2">
                    @if($cours->onFirstPage())
                        <span class="px-4 py-2 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $cours->previousPageUrl() }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif
                    
                    @foreach(range(1, $cours->lastPage()) as $page)
                        @if($page == $cours->currentPage())
                            <span class="px-4 py-2 bg-blue-600 text-white rounded-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $cours->url($page) }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">{{ $page }}</a>
                        @endif
                    @endforeach
                    
                    @if($cours->hasMorePages())
                        <a href="{{ $cours->nextPageUrl() }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span class="px-4 py-2 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif
                </nav>
            </div>
            @endif
        </div>
    </div>

    <script>
        // Fonction pour afficher les détails d'un cours
        function showDetails(code, titre) {
            alert(`Détails du cours:\n\nCode: ${code}\nTitre: ${titre}\n\nTâche en cours de création...`);
        }




    </script>
</body>
</html>