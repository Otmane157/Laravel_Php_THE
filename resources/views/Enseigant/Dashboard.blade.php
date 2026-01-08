@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THEEdu - Espace Enseignant</title>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white min-h-screen">
            <!-- Logo et profil -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold">Prof. Martin</h2>
                        <p class="text-sm text-gray-300">Enseignant</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="#dashboard" class="flex items-center p-3 rounded-lg bg-blue-600">
                            <i class="fas fa-tachometer-alt w-6"></i>
                            <span class="ml-3">Tableau de bord</span>
                        </a>
                    </li>
                    <li>
                        <a href="#cours-enseignes" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-book w-6"></i>
                            <span class="ml-3">Mes Cours Enseignés</span>
                        </a>
                    </li>
                    <li>
                        <a href="#etudiants-par-cours" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-user-graduate w-6"></i>
                            <span class="ml-3">Étudiants par Cours</span>
                        </a>
                    </li>
                    <li>
                        <a href="#cours-disponibles" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-list w-6"></i>
                            <span class="ml-3">Cours Disponibles</span>
                        </a>
                    </li>
                    <li>
                        <a href="#modifier-informations" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit w-6"></i>
                            <span class="ml-3">Modifier Informations</span>
                        </a>
                    </li>
                    <li>
                        <a href="#mes-inscriptions" class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-clipboard-check w-6"></i>
                            <span class="ml-3">Mes Inscriptions</span>
                        </a>
                    </li>
                </ul>

                <!-- Déconnexion -->
                <div class="mt-8 pt-4 border-t border-gray-700">
                    <a href="#" class="flex items-center p-3 rounded-lg hover:bg-red-700">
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
                <h1 class="text-3xl font-bold text-gray-800">Espace Enseignant</h1>
                <p class="text-gray-600">Bienvenue dans votre tableau de bord</p>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-book text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Cours Enseignés</p>
                            <p class="text-3xl font-bold">4</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-user-graduate text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Étudiants Total</p>
                            <p class="text-3xl font-bold">85</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-star text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Note Moyenne</p>
                            <p class="text-3xl font-bold">4.7</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 1: Cours Enseignés -->
            <div id="cours-enseignes" class="bg-white rounded-xl shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-book mr-2 text-blue-600"></i>
                        Mes Cours Enseignés
                    </h2>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Code</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Titre</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Étudiants</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Statut</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 font-mono font-bold">MAT101</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">Mathématiques Avancées</p>
                                        <p class="text-sm text-gray-500">Lundi & Mercredi 10h-12h</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            25 étudiants
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            En cours
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono font-bold">MAT102</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">Algèbre Linéaire</p>
                                        <p class="text-sm text-gray-500">Mardi & Jeudi 14h-16h</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            20 étudiants
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            En cours
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono font-bold">MAT103</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">Analyse Mathématique</p>
                                        <p class="text-sm text-gray-500">Lundi & Vendredi 8h-10h</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            18 étudiants
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            En cours
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono font-bold">MAT104</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">Probabilités et Statistiques</p>
                                        <p class="text-sm text-gray-500">Mercredi 13h-17h</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            22 étudiants
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">
                                            À venir
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-blue-600 hover:text-blue-800 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 2: Étudiants par Cours -->
            <div id="etudiants-par-cours" class="bg-white rounded-xl shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-user-graduate mr-2 text-green-600"></i>
                        Étudiants par Cours
                    </h2>
                </div>
                <div class="p-6">
                    <!-- Sélecteur de cours -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Sélectionner un cours pour voir les étudiants
                        </label>
                        <select class="w-full md:w-1/3 border border-gray-300 rounded-lg p-3">
                            <option>MAT101 - Mathématiques Avancées (25 étudiants)</option>
                            <option>MAT102 - Algèbre Linéaire (20 étudiants)</option>
                            <option>MAT103 - Analyse Mathématique (18 étudiants)</option>
                            <option>MAT104 - Probabilités et Statistiques (22 étudiants)</option>
                        </select>
                    </div>

                    <!-- Liste des étudiants -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">ID</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Nom</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Email</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Date d'inscription</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Note</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 font-mono">ETU001</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-blue-600"></i>
                                            </div>
                                            <span>Jean Dupont</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">jean.dupont@email.com</td>
                                    <td class="px-6 py-4">2024-01-15</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">
                                            16.5/20
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono">ETU002</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-pink-600"></i>
                                            </div>
                                            <span>Marie Martin</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">marie.martin@email.com</td>
                                    <td class="px-6 py-4">2024-01-16</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">
                                            18/20
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono">ETU003</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-green-600"></i>
                                            </div>
                                            <span>Pierre Dubois</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">pierre.dubois@email.com</td>
                                    <td class="px-6 py-4">2024-01-17</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">
                                            12/20
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono">ETU004</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-purple-600"></i>
                                            </div>
                                            <span>Sophie Bernard</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">sophie.bernard@email.com</td>
                                    <td class="px-6 py-4">2024-01-18</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">
                                            17/20
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 3: Cours Disponibles -->
            <div id="cours-disponibles" class="bg-white rounded-xl shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-list mr-2 text-purple-600"></i>
                        Cours Disponibles
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Cours 1 -->
                        <div class="border rounded-lg p-6 hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="font-bold text-lg">INF201</h3>
                                    <p class="text-gray-600">Programmation Python</p>
                                </div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm rounded">Disponible</span>
                            </div>
                            <p class="text-gray-500 text-sm mb-4">
                                Cours d'introduction à la programmation Python pour débutants.
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    Prof. Dubois
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    15h
                                </span>
                            </div>
                            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                Voir détails
                            </button>
                        </div>

                        <!-- Cours 2 -->
                        <div class="border rounded-lg p-6 hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="font-bold text-lg">INF202</h3>
                                    <p class="text-gray-600">Développement Web</p>
                                </div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm rounded">Disponible</span>
                            </div>
                            <p class="text-gray-500 text-sm mb-4">
                                HTML, CSS, JavaScript et introduction aux frameworks modernes.
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    Prof. Schmidt
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    20h
                                </span>
                            </div>
                            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                Voir détails
                            </button>
                        </div>

                        <!-- Cours 3 -->
                        <div class="border rounded-lg p-6 hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="font-bold text-lg">INF203</h3>
                                    <p class="text-gray-600">Bases de Données</p>
                                </div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm rounded">Disponible</span>
                            </div>
                            <p class="text-gray-500 text-sm mb-4">
                                SQL, modélisation et administration de bases de données.
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    Prof. Johnson
                                </span>
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    18h
                                </span>
                            </div>
                            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                Voir détails
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Modifier Informations -->
            <div id="modifier-informations" class="bg-white rounded-xl shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-edit mr-2 text-yellow-600"></i>
                        Modifier Mes Informations
                    </h2>
                </div>
                <div class="p-6">
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nom complet
                                </label>
                                <input type="text" 
                                       value="Prof. Jean Martin"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>
                                <input type="email" 
                                       value="prof.martin@theedu.com"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Téléphone
                                </label>
                                <input type="tel" 
                                       value="+212 6 12 34 56 78"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Spécialité
                                </label>
                                <input type="text" 
                                       value="Mathématiques"
                                       class="w-full border border-gray-300 rounded-lg p-3">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Bio / Description
                            </label>
                            <textarea rows="4" class="w-full border border-gray-300 rounded-lg p-3">
Enseignant de mathématiques avec 10 ans d'expérience. Passionné par la pédagogie et l'innovation dans l'enseignement.
                            </textarea>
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

            <!-- Section 5: Mes Inscriptions -->
            <div id="mes-inscriptions" class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-clipboard-check mr-2 text-green-600"></i>
                        Mes Inscriptions
                    </h2>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">ID</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Cours</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Date d'inscription</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Statut</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 font-mono">INS001</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">INF204 - Machine Learning</p>
                                        <p class="text-sm text-gray-500">Prof. Davis</p>
                                    </td>
                                    <td class="px-6 py-4">2024-01-10</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            Acceptée
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-red-600 hover:text-red-800">
                                            Se désinscrire
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono">INS002</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">INF205 - DevOps</p>
                                        <p class="text-sm text-gray-500">Prof. Wilson</p>
                                    </td>
                                    <td class="px-6 py-4">2024-01-12</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">
                                            En attente
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-red-600 hover:text-red-800">
                                            Annuler
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono">INS003</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium">INF206 - Sécurité Informatique</p>
                                        <p class="text-sm text-gray-500">Prof. Taylor</p>
                                    </td>
                                    <td class="px-6 py-4">2024-01-15</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                            Acceptée
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button class="text-red-600 hover:text-red-800">
                                            Se désinscrire
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Navigation entre sections
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                    
                    // Mettre à jour l'élément actif
                    document.querySelectorAll('nav a').forEach(a => {
                        a.classList.remove('bg-blue-600');
                        a.classList.add('hover:bg-gray-700');
                    });
                    
                    this.classList.add('bg-blue-600');
                    this.classList.remove('hover:bg-gray-700');
                }
            });
        });
    </script>
</body>
</html>