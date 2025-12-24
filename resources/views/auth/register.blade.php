<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-gray-100">
<div class="min-h-full flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold text-center mb-8">Inscription</h2>

        <form method="POST" action="/register">
            @csrf
            <div class="space-y-6">
                <div>
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <strong class="font-bold">Erreur!</strong>
                            <span class="block sm:inline">{{ $errors->first() }}</span>
                        </div>
                    @endif
                </div>
                <input type="text" name="name" placeholder="Nom" required
                       class="w-full px-4 py-3 border rounded-lg">
                <input type="email" name="email" placeholder="Email" required
                       class="w-full px-4 py-3 border rounded-lg">
                <input type="password" name="password" placeholder="Mot de passe" required
                       class="w-full px-4 py-3 border rounded-lg">
                <input type="password" name="password_confirmation" placeholder="Confirmer" required
                       class="w-full px-4 py-3 border rounded-lg">

                <button type="submit"
                        class="w-full py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                    S'inscrire
                </button>
            </div>
        </form>

        <p class="text-center mt-6 text-gray-600">
            Déjà un compte ? <a href="/login" class="text-indigo-600 hover:underline">Se connecter</a>
        </p>
    </div>
</div>
</body>
</html>