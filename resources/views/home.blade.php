<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Tâches</title>
    <link href="{{ asset('build/assets/app-CpEEPCb_.css') }}" rel="stylesheet">
    <script src="{{ asset('build/assets/app-Cj6ktIgB.js') }}" defer></script>
</head>
<body class="h-full">

    <!-- Header indigo -->
    <nav class="bg-indigo-600 text-white p-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Mes Tâches</h1> 
            <div class="flex items-center gap-6">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:underline">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-8">

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-semibold">
                    Total : {{ $tasks->count() }} tâche{{ $tasks->count() > 1 ? 's' : '' }}
                </h2>
                <a href="{{ route('tasks.create') }}"
                   class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition">
                    + Nouvelle tâche
                </a>
            </div>

            @if($tasks->count() === 0)
                <div class="text-center py-20 text-gray-500">
                    <p class="text-3xl mb-4">Aucune tâche pour le moment</p>
                    <p class="text-xl">Clique sur le bouton pour commencer !</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($tasks as $task)
                        <div class="bg-gray-50 p-6 rounded-lg flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-bold {{ $task->status === 'terminée' ? 'line-through text-gray-400' : '' }}">
                                    {{ $task->title }}
                                </h3>
                                @if($task->due_date)
                                    <p class="text-sm text-gray-600 mt-2">
                                        Échéance : {{ $task->due_date->format('d/m/Y') }}
                                    </p>
                                @endif
                                <span class="inline-block mt-3 px-4 py-1 rounded-full text-white text-sm
                                    {{ $task->status === 'à faire' ? 'bg-gray-500' : ($task->status === 'en cours' ? 'bg-orange-500' : 'bg-green-500') }}">
                                    {{ $task->status }}
                                </span>
                            </div>
                            <div class="flex gap-4">
                                <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:underline">Modifier</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</body>
</html>