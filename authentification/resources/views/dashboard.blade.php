<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 md:p-10 rounded-xl shadow-lg border border-gray-100">

        <header class="mb-8 flex justify-between items-center border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-900">Bienvenue sur votre tableau de bord 👋</h1>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>

            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition duration-150 p-2 rounded-md hover:bg-gray-50">
                Se déconnecter
            </a>
        </header>

        <p class="text-lg text-gray-700 mb-8">
            Vous êtes connecté en tant que <span class="font-semibold text-gray-900">{{ Auth::user()->name }}</span>.
        </p>

        <div class="mb-10 p-6 bg-indigo-50 border border-indigo-200 rounded-lg">
            <h2 class="text-xl font-bold text-indigo-800 mb-2">Vos Statistiques</h2>
            <p class="text-indigo-700">Ici se trouveront les cartes et les données principales de votre compte.</p>
        </div>

        <hr class="my-8 border-gray-200">

        <div class="p-6 bg-red-50 border-2 border-red-300 rounded-xl shadow-inner">
            <h3 class="text-2xl font-bold text-red-700 mb-3">⚠️ Zone de Danger</h3>

            <p class="text-sm text-red-600 mb-6">
                Cette action est **irréversible**. Toutes vos données, y compris les paramètres et les historiques,
                seront effacées de manière permanente.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                onsubmit="return confirm('Êtes-vous absolument certain de vouloir supprimer votre compte? Cette action est irréversible.');">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="px-5 py-2 bg-red-600 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-150 ease-in-out text-sm">
                    Supprimer mon compte définitivement
                </button>
            </form>
        </div>

    </div>
</body>

</html>
