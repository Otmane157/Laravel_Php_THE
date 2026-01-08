@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THEEdu - Étudiants du Cours</title>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        <!-- Sidebar Enseignant -->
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
            <!-- Header avec informations du cours -->
            <div class="mb-8">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center mb-2">
                            <a href="{{ route('Enseignant.MesCours') }}" 
                               class="text-blue-600 hover:text-blue-800 mr-4">
                                <i class="fas fa-arrow-left"></i>
                            </a>
                            <h1 class="text-3xl font-bold text-gray-800">Étudiants du Cours</h1>
                        </div>
                        <!-- Informations du cours -->
                        <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 inline-block">
                            <div class="flex items-center space-x-4">
                                <div>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                        {{ $cours->categorie }}
                                    </span>
                                    <h2 class="text-xl font-bold mt-2">{{ $cours->code }}</h2>
                                    <p class="text-gray-700 font-medium">{{ $cours->titre }}</p>
                                </div>
                                <div class="border-l border-gray-300 pl-4">
                                    <p class="text-gray-600">
                                        <i class="fas fa-chalkboard-teacher mr-2 text-blue-500"></i>
                                        {{ $cours->enseignant->prenom }} {{ $cours->enseignant->nom }}
                                    </p>
                                    <p class="text-gray-600">
                                        <i class="fas fa-clock mr-2 text-yellow-500"></i>
                                        {{ $cours->duree }} heures
                                    </p>
                                    <p class="text-gray-600">
                                        <i class="fas fa-users mr-2 text-green-500"></i>
                                        {{ count($etudiants) }} étudiants
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Étudiants Inscrits</p>
                            <p class="text-2xl font-bold">{{ count($etudiants) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-male text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Hommes</p>
                            <p class="text-2xl font-bold">{{ $stats['hommes'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-pink-100 rounded-lg">
                            <i class="fas fa-female text-pink-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Femmes</p>
                            <p class="text-2xl font-bold">{{ $stats['femmes'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barre de recherche et filtres -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">


                <!-- Filtres -->
                <div class="flex space-x-2">
                    <select id="filterGenre" 
                            class="border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="filterTable()">
                        <option value="">Tous les genres</option>
                        <option value="Male">Hommes</option>
                        <option value="Femelle">Femmes</option>
                    </select>
                    
                    <select id="filterStatut" 
                            class="border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="filterTable()">
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actifs</option>
                        <option value="inactif">Inactifs</option>
                    </select>
                </div>
            </div>

        <!-- Tableau des étudiants du cours -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="etudiantsTable">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">ID</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Nom</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Prénom</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Email</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Genre</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Statut</th>
                            <th class="py-3 px-4 text-left text-gray-700 font-semibold">Date Inscription</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-500">
                        @forelse($etudiants as $etudiant)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <span class="font-medium text-gray-800">{{ $etudiant->id }}</span>
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-800">
                                {{ $etudiant->nom }}
                            </td>
                            <td class="py-3 px-4">
                                {{ $etudiant->prenom }}
                            </td>
                            <td class="py-3 px-4">
                                <a href="mailto:{{ $etudiant->email }}" 
                                class="text-blue-600 hover:underline">
                                    {{ $etudiant->email }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                @if($etudiant->sexe == 'Male')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                        <i class="fas fa-male mr-1"></i>Homme
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-pink-100 text-pink-800 text-xs rounded-full">
                                        <i class="fas fa-female mr-1"></i>Femme
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($etudiant->is_active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                        <i class="fas fa-check-circle mr-1"></i>Actif
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                        <i class="fas fa-times-circle mr-1"></i>Inactif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-sm text-gray-600">
                                @if(isset($etudiant->dateInscription))
                                    {{ \Carbon\Carbon::parse($etudiant->dateInscription)->format('d/m/Y') }}
                                @elseif(isset($etudiant->dateInscriptionCours))
                                    {{ \Carbon\Carbon::parse($etudiant->dateInscriptionCours)->format('d/m/Y') }}
                                @else
                                    {{ \Carbon\Carbon::parse($etudiant->created_at)->format('d/m/Y') }}
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-500">
                                <div class="inline-block p-4 bg-gray-50 rounded-lg">
                                    <i class="fas fa-users-slash text-3xl text-gray-300 mb-3"></i>
                                    <p class="text-lg">Aucun étudiant inscrit à ce cours</p>
                                    <p class="text-sm text-gray-400 mt-1">Les étudiants apparaîtront ici une fois inscrits</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

            <!-- Résumé -->
            <div class="mt-6 text-sm text-gray-600 flex justify-between items-center">
                <p>Affichage de <span class="font-medium">{{ count($etudiants) }}</span> étudiants dans ce cours</p>

            </div>
        </div>
    </div>

    <!-- Modal pour les détails de l'étudiant -->
    <div id="etudiantModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Détails de l'étudiant</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modalContent" class="text-gray-600">
                <!-- Contenu dynamique -->
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button onclick="envoyerMessage()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-envelope mr-2"></i>
                    Envoyer message
                </button>
                <button onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        let sortDirection = true;

        // Fonction de tri du tableau
        function sortTable(columnIndex) {
            const table = document.getElementById('etudiantsTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aCell = a.cells[columnIndex].textContent.trim();
                const bCell = b.cells[columnIndex].textContent.trim();
                
                // Pour les colonnes numériques (ID)
                if (columnIndex === 0) {
                    const aNum = parseInt(aCell) || 0;
                    const bNum = parseInt(bCell) || 0;
                    return sortDirection ? aNum - bNum : bNum - aNum;
                }
                
                // Pour la colonne date (index 5)
                if (columnIndex === 5) {
                    const aDate = parseDate(aCell);
                    const bDate = parseDate(bCell);
                    return sortDirection ? aDate - bDate : bDate - aDate;
                }
                
                // Pour les autres colonnes (texte)
                return sortDirection ? 
                    aCell.localeCompare(bCell) : 
                    bCell.localeCompare(aCell);
            });
            
            // Inverser la direction pour le prochain tri
            sortDirection = !sortDirection;
            
            // Réorganiser les lignes
            rows.forEach(row => tbody.appendChild(row));
        }

        // Fonction pour parser les dates au format français
        function parseDate(dateString) {
            const parts = dateString.split('/');
            if (parts.length === 3) {
                return new Date(parts[2], parts[1] - 1, parts[0]).getTime();
            }
            return new Date(dateString).getTime();
        }

        // Filtrer le tableau
        function filterTable() {
            const filterGenre = document.getElementById('filterGenre').value;
            const filterStatut = document.getElementById('filterStatut').value;
            
            const table = document.getElementById('etudiantsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = true;
                
                
                // Filtre par genre
                if (filterGenre) {
                    const genreCell = cells[4].textContent || cells[4].innerText;
                    const genreMatch = filterGenre === 'Male' ? genreCell.includes('Homme') : 
                                      filterGenre === 'Femelle' ? genreCell.includes('Femme') : true;
                    found = found && genreMatch;
                }
                
                // Filtre par statut
                if (filterStatut) {
                    const statutCell = cells[5].textContent || cells[5].innerText;
                    const statutMatch = filterStatut === 'actif' ? statutCell.includes('Actif') : 
                                       filterStatut === 'inactif' ? statutCell.includes('Inactif') : true;
                    found = found && statutMatch;
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        // Voir les détails d'un étudiant
        function voirDetails(id, nom, prenom, email, sexe, dateNaissance, dateInscription) {
            const formattedDateNaissance = new Date(dateNaissance).toLocaleDateString('fr-FR');
            const formattedDateInscription = new Date(dateInscription).toLocaleDateString('fr-FR');
            
            document.getElementById('modalContent').innerHTML = `
                <div class="space-y-3">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 ${sexe === 'Male' ? 'bg-blue-100' : 'bg-pink-100'} rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user ${sexe === 'Male' ? 'text-blue-600' : 'text-pink-600'} text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">${prenom} ${nom}</h4>
                            <p class="text-gray-500">ID: ${id}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <p><strong><i class="fas fa-envelope mr-2 text-blue-500"></i>Email:</strong> 
                           <a href="mailto:${email}" class="text-blue-600 hover:underline">${email}</a>
                        </p>
                        <p><strong><i class="fas fa-venus-mars mr-2 text-purple-500"></i>Genre:</strong> ${sexe === 'Male' ? 'Homme' : 'Femme'}</p>
                        <p><strong><i class="fas fa-birthday-cake mr-2 text-yellow-500"></i>Date de naissance:</strong> ${formattedDateNaissance}</p>
                        <p><strong><i class="fas fa-calendar-alt mr-2 text-green-500"></i>Date d'inscription au cours:</strong> ${formattedDateInscription}</p>
                    </div>
                </div>
            `;
            document.getElementById('etudiantModal').classList.remove('hidden');
        }

        // Désinscrire un étudiant
        function desinscrireEtudiant(etudiantId, coursId) {
            if (confirm('Êtes-vous sûr de vouloir désinscrire cet étudiant du cours ?')) {
                // Envoyer une requête AJAX pour désinscrire
                fetch(`/enseignant/cours/${coursId}/desinscrire/${etudiantId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Étudiant désinscrit avec succès');
                        location.reload();
                    } else {
                        alert('Erreur lors de la désinscription');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la désinscription');
                });
            }
        }

       

        // Envoyer un message à l'étudiant
        function envoyerMessage() {
            alert('Fonctionnalité d\'envoi de message à implémenter');
            closeModal();
        }

        function closeModal() {
            document.getElementById('etudiantModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        window.onclick = function(event) {
            const modal = document.getElementById('etudiantModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Auto-focus sur la barre de recherche
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.focus();
            }
        });
    </script>
</body>
</html>