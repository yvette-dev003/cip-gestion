<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Tableau de Bord CIP</h1>
        <span class="text-sm text-gray-500">{{ now()->format('d F Y') }}</span>
    </div>

    <!-- STATS CARDS PRO -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm opacity-80">Formations</p>
                    <p class="text-4xl font-bold">{{ $stats['formations'] }}</p>
                    <p class="text-xs mt-1">{{ $stats['formations_actives'] }} actives</p>
                </div>
                <div class="text-4xl opacity-30">📚</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm opacity-80">Professeurs</p>
                    <p class="text-4xl font-bold">{{ $stats['professeurs'] }}</p>
                </div>
                <div class="text-4xl opacity-30">👨‍🏫</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm opacity-80">Etudiants</p>
                    <p class="text-4xl font-bold">{{ $stats['etudiants'] }}</p>
                    <p class="text-xs mt-1">{{ $stats['taux_remplissage'] }}% de remplissage</p>
                </div>
                <div class="text-4xl opacity-30">🎓</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm opacity-80">Places Dispo</p>
                    <p class="text-4xl font-bold">{{ $stats['places'] }}</p>
                </div>
                <div class="text-4xl opacity-30">💺</div>
            </div>
        </div>
    </div>

    <!-- 2 COLONNES: GRAPHIQUE + PLANNINGS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- GRAPHIQUE EFFECTIF PAR FORMATION -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">
            <h2 class="text-lg font-bold mb-4">Répartition des Etudiants par Formation</h2>
            <div class="space-y-3">
                @foreach($chartData as $f)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>{{ $f->nom }}</span>
                        <span class="font-bold">{{ $f->etudiants_count }} étudiants</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full" 
                             style="width: {{ $stats['etudiants'] > 0 ? ($f->etudiants_count / $stats['etudiants']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- PLANNINGS DE LA SEMAINE -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-lg font-bold mb-4">Plannings de la Semaine</h2>
            <div class="space-y-3">
                @forelse($plannings as $p)
                <div class="border-l-4 border-blue-500 pl-3">
                    <p class="font-semibold text-sm">{{ $p->formation->nom }}</p>
                    <p class="text-xs text-gray-500">{{ $p->jour }} - {{ $p->heure_debut }} à {{ $p->heure_fin }}</p>
                    <p class="text-xs text-gray-600">Prof: {{ $p->professeur->nom }} | Salle: {{ $p->salle }}</p>
                </div>
                @empty
                <p class="text-gray-500 text-sm">Aucun planning cette semaine</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- RACCOURCIS ACTIONS -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Actions Rapides</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('formations.create') }}" class="flex items-center gap-2 bg-blue-50 text-blue-700 p-3 rounded-lg hover:bg-blue-100">+ Nouvelle Formation</a>
            <a href="{{ route('professeurs.create') }}" class="flex items-center gap-2 bg-green-50 text-green-700 p-3 rounded-lg hover:bg-green-100">+ Nouveau Prof</a>
            <a href="{{ route('etudiants.create') }}" class="flex items-center gap-2 bg-purple-50 text-purple-700 p-3 rounded-lg hover:bg-purple-100">+ Nouvel Etudiant</a>
            <a href="{{ route('plannings.create') }}" class="flex items-center gap-2 bg-orange-50 text-orange-700 p-3 rounded-lg hover:bg-orange-100">+ Nouveau Planning</a>
        </div>
    </div>
</div>