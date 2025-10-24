<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Votre Code de Vérification 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 p-6 font-sans">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-xl border border-gray-200">

        <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">Votre Code de Vérification</h1>

        <p class="text-gray-600 mb-4">Bonjour **{{ $user->name ?? 'Utilisateur' }}** 👋,</p>

        <p class="text-gray-700 mb-6">Votre code de vérification à deux étapes est :</p>

        <div class="text-center bg-indigo-50 border border-indigo-300 rounded-lg p-4 mb-6">
            <p class="text-4xl font-extrabold text-indigo-700 tracking-wider">
                {{ $code }}
            </p>
        </div>

        <p class="text-sm text-gray-700 mb-2">Ce code est **valide pour les 10 prochaines minutes**.</p>

        <p class="text-xs text-gray-500 mt-6 pt-4 border-t">Si vous n'avez pas tenté de vous connecter, veuillez ignorer
            cet e-mail. Votre compte reste sécurisé.</p>
    </div>
</body>

</html>
