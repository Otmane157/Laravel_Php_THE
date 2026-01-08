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
                        <a href="{{route('Etudiant.Profile')}}"
                            class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-user w-6"></i>
                            <span class="ml-3">Mon Profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{route('Etudiant.MesCours')}}"
                            class="flex items-center p-3 rounded-lg hover:bg-gray-700">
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

        @if(session('Inscription'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-700 font-medium">{{ session('Inscription') }}</span>
                </div>
            </div>
        @endif




    </div>


</body>

</html>