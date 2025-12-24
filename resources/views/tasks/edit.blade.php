<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier la tâche - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">

<div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-gray-900">
                Modifier la tâche
            </h2>
        </div>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="mt-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Titre</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" required autofocus
                       class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="4"
                          class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                        class="w-full py-3 px-4 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                    Enregistrer
                </button>
                <a href="{{ route('tasks.index') }}"
                   class="w-full text-center py-3 px-4 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>