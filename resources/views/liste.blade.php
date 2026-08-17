<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recueil des gammes RM de l'Église Africaine de Réveil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-gray-900 min-h-screen py-10 px-4 text-white">

    <div class="max-w-5xl mx-auto bg-white/15 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-2xl space-y-10">
        
        <!-- Grand Titre -->
        <header class="text-center border-b border-white/20 pb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-600 text-white text-2xl font-bold shadow-lg mb-4">🎵</div>
            <h1 class="text-2xl md:text-3xl font-extrabold uppercase tracking-wide text-white">
                RECUEIL DES GAMMES RM DE L'ÉGLISE AFRICAINE DE RÉVEIL
            </h1>
            <a href="/formulaire" class="text-indigo-300 hover:text-white transition text-sm font-medium mt-4 inline-block">&larr; Retour au formulaire</a>
        </header>

        <!-- SECTION PARTIE 1 -->
        <section class="border border-white/20 rounded-xl p-6 bg-white/5 backdrop-blur-sm shadow-xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Partie 1
                </h2>
                <a href="{{ route('echantillons.export1') }}" class="bg-green-600 hover:bg-green-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-lg transition flex items-center gap-2">
                    📥 Télécharger le fichier (Partie 1)
                </a>
            </div>

            <div class="overflow-x-auto bg-black/20 rounded-xl border border-white/10">
                <table class="min-w-full divide-y divide-white/10 text-sm">
                    <thead class="bg-white/10">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Nom / Référence</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Numéro RM</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Gamme</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Date d'enregistrement</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($echantillonsP1 as $item)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-4 py-3 font-medium text-white">{{ $item->nom_reference }}</td>
                            <td class="px-4 py-3 text-indigo-200 font-bold">{{ $item->rm_numero }}</td>
                            <td class="px-4 py-3 text-indigo-200 font-semibold">{{ $item->gamme }}</td>
                            <td class="px-4 py-3 text-indigo-300 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-indigo-300 italic">Aucun enregistrement pour la Partie 1.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SECTION PARTIE 2 -->
        <section class="border border-white/20 rounded-xl p-6 bg-white/5 backdrop-blur-sm shadow-xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Partie 2
                </h2>
                <a href="{{ route('echantillons.export2') }}" class="bg-green-600 hover:bg-green-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-lg transition flex items-center gap-2">
                    📥 Télécharger le fichier (Partie 2)
                </a>
            </div>

            <div class="overflow-x-auto bg-black/20 rounded-xl border border-white/10">
                <table class="min-w-full divide-y divide-white/10 text-sm">
                    <thead class="bg-white/10">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Nom / Référence</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Numéro RM</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Gamme</th>
                            <th class="px-4 py-3 text-left font-medium text-indigo-200 uppercase">Date d'enregistrement</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($echantillonsP2 as $item)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-4 py-3 font-medium text-white">{{ $item->nom_reference }}</td>
                            <td class="px-4 py-3 text-indigo-200 font-bold">{{ $item->rm_numero }}</td>
                            <td class="px-4 py-3 text-indigo-200 font-semibold">{{ $item->gamme }}</td>
                            <td class="px-4 py-3 text-indigo-300 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-indigo-300 italic">Aucun enregistrement pour la Partie 2.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>

</body>
</html>