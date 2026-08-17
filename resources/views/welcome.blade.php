<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Église Africaine de Réveil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* S'assure que la vidéo occupe tout l'espace sans bordures */
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            border-radius: 1rem;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-gray-900 min-h-screen flex items-center justify-center p-4">

    <!-- Conteneur principal -->
    <div class="max-w-6xl w-full bg-white/15 backdrop-blur-md border border-white/20 p-8 rounded-2xl shadow-2xl grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        
        <!-- Colonne 1 : Texte de bienvenue -->
        <div class="text-center lg:text-left space-y-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-600 text-white text-2xl font-bold shadow-lg">🎵</div>
            <h1 class="text-3xl font-extrabold text-white tracking-wide uppercase">Église Africaine de Réveil</h1>
            <p class="text-indigo-200 leading-relaxed">
                Bienvenue sur votre espace de gestion et de recueil des gammes RM. 
                Veuillez passer au renseignement pour enregistrer ou consulter les données en toute simplicité.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="{{ route('echantillons.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-8 py-3 rounded-xl transition shadow-lg">Passer au renseignement →</a>
                <a href="{{ route('echantillons.liste') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3 rounded-xl border border-white/20 transition">Voir le recueil</a>
            </div>
        </div>

        <!-- Colonne 2 : Vidéo avec volume et barre de progression -->
        <div class="video-container shadow-xl border border-white/10">
            <iframe 
                src="https://www.youtube.com/embed/Z-Aphy--gRs?autoplay=1&mute=0&controls=1&modestbranding=1&rel=0&loop=1&playlist=Z-Aphy--gRs" 
                title="Convention Annuelle 2025 - EAR" 
                allow="autoplay; encrypted-media" 
                allowfullscreen>
            </iframe>
        </div>

    </div>

</body>
</html>