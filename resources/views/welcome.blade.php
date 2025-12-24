<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">

<div class="min-h-full flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Ma propre Todo App
            </h2>
            <p class="mt-4 text-lg text-gray-700">
                @auth
                    Bienvenue {{ auth()->user()->name }} !
                @else
                    Connecte-toi ou inscris-toi pour commencer
                @endauth
            </p>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            @auth
                <a href="{{ route('tasks.index') }}"
                   class="w-full sm:w-auto text-center px-10 py-4 bg-indigo-600 text-white text-lg font-medium rounded-lg hover:bg-indigo-700 transition">
                    Aller à mes tâches
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="w-full sm:w-auto text-center px-10 py-4 bg-indigo-600 text-white text-lg font-medium rounded-lg hover:bg-indigo-700">
                    Se connecter
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto text-center px-10 py-4 bg-gray-600 text-white text-lg font-medium rounded-lg hover:bg-gray-700">
                        S’inscrire
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

</body>
</html>