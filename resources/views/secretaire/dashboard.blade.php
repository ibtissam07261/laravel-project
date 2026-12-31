
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Secrétaire - Gestion Médicale</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-700 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Gestion Médicale</h1>

        <div class="flex items-center gap-4">
            <span>Bienvenue, {{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-white text-blue-700 px-4 py-2 rounded">
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">

        <h2 class="text-3xl font-bold text-gray-800 mb-2">
            Tableau de bord secrétaire
        </h2>

        <p class="text-gray-600 mb-8">
            Gérez les patients et les rendez-vous médicaux.
        </p>

        <div class="grid md:grid-cols-2 gap-6">

            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-bold mb-3">Gestion des patients</h3>

                <p class="text-gray-600 mb-5">
                    Ajouter, consulter, modifier et rechercher les patients.
                </p>

                <a href="{{ route('patients.index') }}"
                   class="inline-block bg-blue-600 text-white px-5 py-3 rounded-lg">
                    Accéder aux patients
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-bold mb-3">Gestion des rendez-vous</h3>

                <p class="text-gray-600 mb-5">
                    Planifier, consulter, modifier et annuler les rendez-vous.
                </p>

                <a href="{{ route('rendezvous.index') }}"
                   class="inline-block bg-green-600 text-white px-5 py-3 rounded-lg">
                    Accéder aux rendez-vous
                </a>
            </div>

        </div>
    </main>

</body>
</html>
