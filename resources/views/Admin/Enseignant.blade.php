@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Enseignant</title>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white">
            <div class="p-4">
                <h1 class="text-xl font-bold">
                    <i class="fas fa-user-shield mr-2"></i>
                    Admin
                </h1>
                <p class="text-sm text-gray-300 mt-1">Dashboard</p>
            </div>

            <nav class="p-4">
                <a href="{{route('admin.dashboard')}}" class="block py-2 px-3 hover:bg-gray-700 rounded-lg mb-2">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.Etudiant') }}" class="block py-2 px-3 hover:bg-gray-700 rounded-lg mb-2">
                    <i class="fas fa-user-graduate mr-2"></i>
                    Étudiants
                </a>
                <a href="{{ route('admin.Enseignant') }}" class="block py-2 px-3 hover:bg-gray-700 rounded-lg mb-2">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                    Enseignants
                </a>
                <a href="{{ route('admin.Cours') }}" class="block py-2 px-3 hover:bg-gray-700 rounded-lg mb-2">
                    <i class="fas fa-book mr-2"></i>
                    Cours
                </a>
                <a href="{{ route('admin.Categories') }}" class="block py-2 px-3 hover:bg-gray-700 rounded-lg mb-2">
                    <i class="fas fa-tags mr-2"></i>
                    Catégories
                </a>

                <div class="mt-8 pt-4 border-t border-gray-700">
                    <a href="{{ route('utilisateurs.signIn')}}"
                        class="block py-2 px-3 hover:bg-red-600 rounded-lg text-red-300 hover:text-white">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Déconnexion
                    </a>
                </div>
            </nav>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Enseignants</h1>
                <p class="text-gray-600">Consulter et gérer la List des Enseignants</p>
            </div>

                  <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full bg-white">
                <!-- En-tête du tableau -->
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">ID</th>
                        <th class="py-3 px-4 text-left font-semibold">Nom</th>
                        <th class="py-3 px-4 text-left font-semibold">Prenom</th>
                        <th class="py-3 px-4 text-left font-semibold">Email</th>
                        <th class="py-3 px-4 text-left font-semibold">Role</th>
                        <th class="py-3 px-4 text-left font-semibold">Sexe</th>
                        <th class="py-3 px-4 text-left font-semibold">Date Naissance</th>
                        <th class="py-3 px-4 text-left font-semibold">Statut</th>
                        <th class="py-3 px-4 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                
                <!-- Corps du tableau -->
                <tbody class="divide-y divide-gray-200">
                    @foreach ($Lists as $etud)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $etud['id'] }}</td>
                        <td class="py-3 px-4">{{ $etud['nom'] }}</td>
                        <td class="py-3 px-4">{{ $etud['prenom'] }}</td>
                        <td class="py-3 px-4 text-blue-600">{{ $etud['email'] }}</td>
                        <td class="py-3 px-4">{{ $etud['role'] }}</td>
                        <td class="py-3 px-4">{{ $etud['sexe'] }}</td>
                        <td class="py-3 px-4">{{ $etud['dateNaissance'] }}</td>
                        <td class="py-3 px-4">
                            @php 

                                if($etud['is_active']){
                                    echo 'En ligne';
                                }else{
                                    echo 'hors ligne';
                                } 
                            @endphp
                        </td>
                        <td class="py-3 px-4">
                            <button class="text-blue-600 hover:text-blue-800 mr-2">Éditer</button>
                            <button class="text-red-600 hover:text-red-800">Supprimer</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>
    </div>


</body>

</html>