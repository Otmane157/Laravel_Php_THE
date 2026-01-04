@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer un nouvel utilisateur</h1>
        <p class="text-gray-600 mt-2">Remplissez le formulaire pour ajouter un nouvel utilisateur au système</p>
    </div>

    <form method="POST" action="{{ route('utilisateurs.store') }}" class="bg-white rounded-xl shadow-md p-6 md:p-8">
        @csrf
        <!-- Informations Personnelles -->
        <div class="mb-10">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b">Informations Personnelles</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="nom" 
                           name="nom" 
                           value="{{ old('nom') }}"
                           required
                           maxlength="30"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Entrez le nom">
                    @error('nom')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prénom -->
                <div>
                    <label for="prenom" class="block text-sm font-medium text-gray-700 mb-2">
                        Prénom <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="prenom" 
                           name="prenom" 
                           value="{{ old('prenom') }}"
                           required
                           maxlength="30"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Entrez le prénom">
                    @error('prenom')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Informations de Compte -->
        <div class="mb-10">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b">Informations de Compte</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required
                           maxlength="30"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="exemple@domain.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="pwd" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="pwd" 
                               name="pwd" 
                               required
                               maxlength="30"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition pr-10"
                               placeholder="••••••••">
                        <button type="button" 
                                onclick="togglePassword('pwd')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                            👁️
                        </button>
                    </div>
                    @error('pwd')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmation mot de passe -->
                <div>
                    <label for="pwd_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="pwd_confirmation" 
                               name="pwd_confirmation" 
                               required
                               maxlength="30"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition pr-10"
                               placeholder="••••••••">
                        <button type="button" 
                                onclick="togglePassword('pwd_confirmation')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                            👁️
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rôle et Détails -->
        <div class="mb-10">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b">Rôle et Détails</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Rôle -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                        Rôle <span class="text-red-500">*</span>
                    </label>
                    <select id="role" 
                            name="role" 
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">
                        <option value="">Sélectionner un rôle</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="prof" {{ old('role') == 'prof' ? 'selected' : '' }}>Professeur</option>
                        <option value="etudiant" {{ old('role') == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                    </select>
                    @error('role')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sexe -->
                <div>
                    <label for="sexe" class="block text-sm font-medium text-gray-700 mb-2">
                        Sexe <span class="text-red-500">*</span>
                    </label>
                    <div class="flex space-x-6 mt-2">
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="sexe" 
                                   value="Male" 
                                   {{ old('sexe') == 'Male' ? 'checked' : '' }}
                                   required
                                   class="h-5 w-5 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Homme</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" 
                                   name="sexe" 
                                   value="Femelle" 
                                   {{ old('sexe') == 'Femelle' ? 'checked' : '' }}
                                   class="h-5 w-5 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Femme</span>
                        </label>
                    </div>
                    @error('sexe')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date de naissance -->
                <div>
                    <label for="dateNaissance" class="block text-sm font-medium text-gray-700 mb-2">
                        Date de naissance <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="dateNaissance" 
                           name="dateNaissance" 
                           value="{{ old('dateNaissance') }}"
                           required
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    @error('dateNaissance')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <!-- Boutons d'action -->
        <div class="flex justify-end space-x-4 pt-6 border-t">
            <a href="/" 
               class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Annuler
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Créer l'utilisateur
            </button>
        </div>
    </form>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
    input.setAttribute('type', type);
}

// Calcul automatique de l'âge minimum (18 ans)
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('dateNaissance');
    const today = new Date();
    const minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());
    const maxDate = new Date(today.getFullYear() - 13, today.getMonth(), today.getDate());
    
    dateInput.min = minDate.toISOString().split('T')[0];
    dateInput.max = maxDate.toISOString().split('T')[0];
});
</script>
