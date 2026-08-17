<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire RM - Église Africaine de Réveil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-gray-900 min-h-screen py-10 px-4 text-white">
    <div class="max-w-2xl mx-auto bg-white/15 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-2xl space-y-8">
        
        <!-- En-tête avec titre et lien vers la liste -->
        <div class="flex flex-col md:flex-row justify-between items-center border-b border-white/20 pb-4 gap-4">
            <h1 class="text-2xl font-extrabold text-white uppercase tracking-wide">Renseignement des gammes RM de EAR</h1>
            <a href="{{ route('echantillons.liste') }}" class="bg-white/10 hover:bg-white/25 text-indigo-200 hover:text-white border border-white/20 px-4 py-2 rounded-xl text-sm font-semibold transition shadow-lg">
                &rarr; Voir le recueil des données
            </a>
        </div>

        <!-- PARTIE 1 -->
        <div class="border border-white/20 p-6 rounded-xl bg-white/5 backdrop-blur-sm shadow-xl">
            <h2 class="font-bold text-lg text-white mb-4 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Partie 1
            </h2>

            @if(session('success_p1'))
                <div class="bg-green-500/20 border border-green-500/40 text-green-200 p-3 mb-4 rounded-xl text-sm">{{ session('success_p1') }}</div>
            @endif

            @if($errors->has('p1_error'))
                <div class="bg-red-500/20 border border-red-500/40 text-red-200 p-3 mb-4 rounded-xl text-sm">
                    {{ $errors->first('p1_error') }}
                </div>
            @endif

            <form action="{{ route('echantillons.store1') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">Nom / Référence</label>
                    <input type="text" name="p1_nom" value="{{ old('p1_nom') }}" class="border border-white/20 bg-black/20 p-3 w-full rounded-xl text-white placeholder-indigo-300 focus:outline-none focus:border-indigo-400" required placeholder="Nom/Référence">
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">RM Numéro (1 à 800)</label>
                    <select name="p1_numero" class="border border-white/20 bg-indigo-950 p-3 w-full rounded-xl text-white focus:outline-none focus:border-indigo-400" required>
                        <option value="" class="bg-indigo-950 text-indigo-300">Sélectionnez un numéro</option>
                        @for ($i = 1; $i <= 800; $i++)
                            <option value="{{ $i }}" class="bg-indigo-950 text-white" {{ old('p1_numero') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">Gamme RM</label>
                    <select name="p1_gamme" class="border border-white/20 bg-indigo-950 p-3 w-full rounded-xl text-white focus:outline-none focus:border-indigo-400" required>
                        @foreach(['1b','2b','3b','4b','5b','6b','7b','8b','9b','10b','1#','2#','3#','4#','5#','6#','7#','8#','9#','10#'] as $g)
                            <option value="{{ $g }}" class="bg-indigo-950 text-white" {{ old('p1_gamme') == $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-semibold transition shadow-lg w-full md:w-auto">
                    Enregistrer la Partie 1
                </button>
            </form>
        </div>

        <!-- PARTIE 2 -->
        <div class="border border-white/20 p-6 rounded-xl bg-white/5 backdrop-blur-sm shadow-xl">
            <h2 class="font-bold text-lg text-white mb-4 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Partie 2
            </h2>

            @if(session('success_p2'))
                <div class="bg-green-500/20 border border-green-500/40 text-green-200 p-3 mb-4 rounded-xl text-sm">{{ session('success_p2') }}</div>
            @endif

            @if($errors->has('p2_error'))
                <div class="bg-red-500/20 border border-red-500/40 text-red-200 p-3 mb-4 rounded-xl text-sm">
                    {{ $errors->first('p2_error') }}
                </div>
            @endif

            <form action="{{ route('echantillons.store2') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">Nom / Référence</label>
                    <input type="text" name="p2_nom" value="{{ old('p2_nom') }}" class="border border-white/20 bg-black/20 p-3 w-full rounded-xl text-white placeholder-indigo-300 focus:outline-none focus:border-indigo-400" required placeholder="Nom/Référence">
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">RM Numéro (1 à 800)</label>
                    <select name="p2_numero" class="border border-white/20 bg-indigo-950 p-3 w-full rounded-xl text-white focus:outline-none focus:border-indigo-400" required>
                        <option value="" class="bg-indigo-950 text-indigo-300">Sélectionnez un numéro</option>
                        @for ($i = 1; $i <= 800; $i++)
                            <option value="{{ $i }}" class="bg-indigo-950 text-white" {{ old('p2_numero') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-200 mb-1">Gamme RM</label>
                    <select name="p2_gamme" class="border border-white/20 bg-indigo-950 p-3 w-full rounded-xl text-white focus:outline-none focus:border-indigo-400" required>
                        @foreach(['1b','2b','3b','4b','5b','6b','7b','8b','9b','10b','1#','2#','3#','4#','5#','6#','7#','8#','9#','10#'] as $g)
                            <option value="{{ $g }}" class="bg-indigo-950 text-white" {{ old('p2_gamme') == $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-semibold transition shadow-lg w-full md:w-auto">
                    Enregistrer la Partie 2
                </button>
            </form>
        </div>

        <!-- Lien de bas de page -->
        <div class="text-center pt-2">
            <a href="{{ route('echantillons.liste') }}" class="text-indigo-300 hover:text-white font-medium transition text-sm">
                Consulter la page de recueil des données &rarr;
            </a>
        </div>

    </div>
</body>
</html>