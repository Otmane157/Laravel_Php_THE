@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gestion Cours</title>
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
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Cours</h1>
                <p class="text-gray-600">Ajouter et gérer les cours et catégories</p>
            </div>

            <!-- Boutons d'action -->
            <div class="flex space-x-4 mb-6">
                <button onclick="showAddCourseForm()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Nouveau Cours
                </button>
                <button onclick="showAddCategoryForm()"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                    <i class="fas fa-tag mr-2"></i>
                    Nouvelle Catégorie
                </button>
                <button onclick="showAllCourses()"
                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 flex items-center">
                    <i class="fas fa-list mr-2"></i>
                    Statistique
                </button>
            </div>
            {{-- Alert --}}
            @if(session('SuccesC'))
            <div id="success-message" class="fixed top-4 right-4 z-50 animate-slide-in">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 shadow-lg max-w-sm">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="font-medium text-green-800">Inscription réussie</p>
                            <p class="text-green-600 text-sm mt-1">{{ session('SuccesC') }}</p>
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


            <!-- Formulaire Créer un Cours (visible par défaut) -->
            <div id="addCourseForm" class="bg-white rounded-lg shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                        Créer un Nouveau Cours
                    </h2>
                </div>

                <form action="/cours/store" method="POST" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Code du cours *
                            </label>
                            <input type="text" name="code" placeholder="Ex: MAT101" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Titre du cours -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Titre du cours *
                            </label>
                            <input type="text" name="titre" placeholder="Ex: Mathématiques Avancées" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Catégorie *
                            </label>
                            <select name="categorie" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($categories as $categorie)
                                    <option value={{ $categorie['nom']}}>{{$categorie['nom']."-".$categorie['code']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Enseignant -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Enseignant
                            </label>
                            <select name="enseignantId"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Sélectionner --</option>
                                @foreach ($Enseignants as $Enseignant)
                                    <option value={{ $Enseignant['id'] }}>{{$Enseignant['nom']." ".$Enseignant['prenom']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Durée -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Durée *
                            </label>
                            <input type="text" name="duree" placeholder="Ex: 15h" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Prix -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Prix *
                            </label>
                            <input type="number" name="prix" min="0" max="10000" step="50" placeholder="prix de cours"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        </div>

                        <!-- Note (optionnelle) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Note initiale
                            </label>
                            <input type="number" name="note" min="0" max="5" step="0.1" placeholder="Ex: 4.5"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description" rows="4" placeholder="Description détaillée du cours..."
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="reset" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Réinitialiser
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Créer le cours
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulaire Créer une Catégorie (caché par défaut) -->
            <div id="addCategoryForm" class="bg-white rounded-lg shadow mb-8 hidden">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-tag mr-2 text-green-600"></i>
                        Créer une Nouvelle Catégorie
                    </h2>
                </div>

                <form action="/categories/store" method="POST" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom de la catégorie -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nom de la catégorie *
                            </label>
                            <input type="text" name="nom" placeholder="Ex: Intelligence Artificielle" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        </div>

                        <!-- Code de la catégorie -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Code catégorie *
                            </label>
                            <input type="text" name="code" placeholder="Ex: IA" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description" rows="3" placeholder="Description de la catégorie..."
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
                        </div>

                        <!-- Couleur -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Couleur d'identification
                            </label>
                            <select name="couleur"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="blue" class="text-blue-600">Bleu</option>
                                <option value="green" class="text-green-600" selected>Vert</option>
                                <option value="red" class="text-red-600">Rouge</option>
                                <option value="purple" class="text-purple-600">Violet</option>
                                <option value="yellow" class="text-yellow-600">Jaune</option>
                                <option value="indigo" class="text-indigo-600">Indigo</option>
                            </select>
                        </div>

                        <!-- Statut -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Statut
                            </label>
                            <select name="statut"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="button" onclick="showAddCourseForm()"
                            class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Créer la catégorie
                        </button>
                    </div>
                </form>
            </div>

            <!-- Statistiques et aperçus -->
            <div id="allCoursesList" class="bg-white rounded-lg shadow hidden">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                        Tableau de Bord - Statistiques
                    </h2>

                </div>

                <!-- Cartes de statistiques -->
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Carte Nombre d'Étudiants -->
                    <div
                        class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl shadow-sm p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-700 mb-1">Étudiants</p>
                                <p class="text-3xl font-bold text-gray-800">142</p>
                                <p class="text-sm text-blue-600 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    +12% ce mois
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-user-graduate text-blue-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-blue-200">
                            <p class="text-xs text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i>
                                Total des étudiants inscrits
                            </p>
                        </div>
                    </div>

                    <!-- Carte Nombre d'Enseignants -->
                    <div
                        class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl shadow-sm p-6 border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-700 mb-1">Enseignants</p>
                                <p class="text-3xl font-bold text-gray-800">24</p>
                                <p class="text-sm text-green-600 mt-1">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Tous actifs
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-chalkboard-teacher text-green-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-green-200">
                            <p class="text-xs text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i>
                                Enseignants disponibles
                            </p>
                        </div>
                    </div>

                    <!-- Carte Nombre de Profs (alias pour enseignants) -->
                    <div
                        class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl shadow-sm p-6 border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-700 mb-1">Professeurs</p>
                                <p class="text-3xl font-bold text-gray-800">18</p>
                                <p class="text-sm text-purple-600 mt-1">
                                    <i class="fas fa-user-check mr-1"></i>
                                    Titulaires: 14
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-user-tie text-purple-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-purple-200">
                            <p class="text-xs text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i>
                                Professeurs titulaires
                            </p>
                        </div>
                    </div>

                    <!-- Carte Nombre de Catégories -->
                    <div
                        class="bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl shadow-sm p-6 border border-yellow-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-yellow-700 mb-1">Catégories</p>
                                <p class="text-3xl font-bold text-gray-800">7</p>
                                <p class="text-sm text-yellow-600 mt-1">
                                    <i class="fas fa-tags mr-1"></i>
                                    Actives: 7
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-tag text-yellow-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-yellow-200">
                            <div class="flex flex-wrap gap-1">
                                <span
                                    class="px-2 py-1 text-xs bg-white rounded-full text-gray-700 border">Sciences</span>
                                <span
                                    class="px-2 py-1 text-xs bg-white rounded-full text-gray-700 border">Informatique</span>
                                <span
                                    class="px-2 py-1 text-xs bg-white rounded-full text-gray-700 border">Langues</span>
                                <span class="px-2 py-1 text-xs bg-white rounded-full text-gray-700 border">+4</span>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Inscriptions -->
                    <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-xl shadow-sm p-6 border border-red-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-red-700 mb-1">Inscriptions</p>
                                <p class="text-3xl font-bold text-gray-800">356</p>
                                <p class="text-sm text-red-600 mt-1">
                                    <i class="fas fa-chart-line mr-1"></i>
                                    +42 ce mois
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-file-signature text-red-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-red-200">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-600">En attente: <span class="font-bold">12</span></p>
                                <p class="text-xs text-gray-600">Confirmées: <span class="font-bold">344</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Nombre de Cours -->
                    <div
                        class="bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-xl shadow-sm p-6 border border-indigo-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-indigo-700 mb-1">Cours</p>
                                <p class="text-3xl font-bold text-gray-800">18</p>
                                <p class="text-sm text-indigo-600 mt-1">
                                    <i class="fas fa-book-open mr-1"></i>
                                    Actifs: 15
                                </p>
                            </div>
                            <div class="p-3 bg-white rounded-full shadow">
                                <i class="fas fa-book text-indigo-600 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-indigo-200">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-600">Gratuits: <span class="font-bold">4</span></p>
                                <p class="text-xs text-gray-600">Payants: <span class="font-bold">14</span></p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Résumé général -->
                <div class="px-6 py-4 border-t bg-gray-50">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-4 md:mb-0">
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-chart-pie mr-1"></i>
                                Résumé général
                            </p>
                            <div class="flex flex-wrap gap-4 mt-2">
                                <span class="text-sm text-gray-700">
                                    <span class="font-bold">142</span> Étudiants total
                                </span>
                                <span class="text-sm text-gray-700">
                                    <span class="font-bold">24</span> Enseignants
                                </span>
                                <span class="text-sm text-gray-700">
                                    <span class="font-bold">18</span> Cours actifs
                                </span>
                                <span class="text-sm text-gray-700">
                                    <span class="font-bold">356</span> Inscriptions
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showAddCourseForm() {
            document.getElementById('addCourseForm').classList.remove('hidden');
            document.getElementById('addCategoryForm').classList.add('hidden');
            document.getElementById('allCoursesList').classList.add('hidden');
        }

        function showAddCategoryForm() {
            document.getElementById('addCourseForm').classList.add('hidden');
            document.getElementById('addCategoryForm').classList.remove('hidden');
            document.getElementById('allCoursesList').classList.add('hidden');
        }

        function showAllCourses() {
            document.getElementById('addCourseForm').classList.add('hidden');
            document.getElementById('addCategoryForm').classList.add('hidden');
            document.getElementById('allCoursesList').classList.remove('hidden');
        }

        // Afficher le formulaire d'ajout de cours par défaut
        document.addEventListener('DOMContentLoaded', function () {
            showAddCourseForm();
        });
    </script>
</body>

</html>