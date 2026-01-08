@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THEEdu - Mes Cours</title>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- Sidebar Enseignant (identique à votre code) -->
        <div class="w-64 bg-gray-800 text-white min-h-screen">
            <!-- Logo et profil -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold">{{ $information->prenom }} {{ $information->nom }}</h2>
                        <p class="text-sm text-gray-300">Enseignant</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('Enseignant.Profile') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-user w-6"></i>
                            <span class="ml-3">Mon Profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('Enseignant.MesCours') }}"
                            class="flex items-center p-3 rounded-lg bg-blue-600">
                            <i class="fas fa-book w-6"></i>
                            <span class="ml-3">Mes Cours</span>
                        </a>
                    </li>

                </ul>

                <!-- Déconnexion -->
                <div class="mt-8 pt-4 border-t border-gray-700">
                    <form action="{{ route('utilisateurs.signIn') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-red-700">
                            <i class="fas fa-sign-out-alt w-6"></i>
                            <span class="ml-3">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Mes Cours</h1>
                <p class="text-gray-600">Gérez vos cours et consultez les étudiants inscrits</p>
            </div>

            <!-- Statistiques -->
            <div class="mb-8">
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-book text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Cours</p>
                            <p class="text-2xl font-bold">{{ count($cours) }}</p>
                        </div>
                    </div>
                </div>

                

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cours as $coursItem)
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="px-3 py-1 {{ $coursItem->actif ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} rounded-full text-sm font-medium">
                                        {{ $coursItem->actif ? 'Actif' : 'Inactif' }}
                                    </span>
                                    <h3 class="text-lg font-bold mt-2">{{ $coursItem->code }}</h3>
                                    <p class="text-gray-700 font-medium">{{ $coursItem->titre }}</p>
                                </div>
                                <div class="text-right">
                                    @if($coursItem->prix == 0)
                                        <p class="text-lg font-bold text-green-600">Gratuit</p>
                                    @else
                                        <p class="text-lg font-bold text-blue-600">
                                            {{ number_format($coursItem->prix, 0, ',', ' ') }} DH
                                        </p>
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
                                    <i class="fas fa-clock text-yellow-500 w-5"></i>
                                    <span class="ml-2">{{ $coursItem->duree }} heures</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-users text-green-500 w-5"></i>
                                    <span class="ml-2">
                                        {{ $coursItem->nombre_etudiants ?? 0 }} étudiants inscrits
                                    </span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-star text-yellow-400 w-5"></i>
                                    <span class="ml-2">Note: {{ $coursItem->note ?? 'N/A' }}/5</span>
                                </div>
                            </div>

                            <!-- Boutons d'action avec Voir Étudiant -->
                            <div class="flex space-x-3">
                                <a 
                                    href="{{ route('Enseignant.ListEtud', ["coursId"=>$coursItem->id])}}"
                                    class="flex-1 text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium">
                                    <i class="fas fa-user-graduate mr-2"></i>
                                    Voir Étudiants
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Message si aucun cours -->
            @if(count($cours) == 0)
            <div class="text-center py-12">
                <div class="inline-block p-6 bg-blue-50 rounded-full mb-4">
                    <i class="fas fa-book-open text-blue-600 text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun cours créé</h3>

            </div>
            @endif
        </div>
    </div>



</body>
</html>