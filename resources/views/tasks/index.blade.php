<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes tâches - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">

<div class="min-h-full py-12 px-4 sm:px-6 lg:px-8">
    <form action="">
        @csrf
        <div class="text-right mb-6">
            <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium"
                    formaction="/logout" formmethod="POST">
                @csrf
                Déconnexion
            </button>
        </div>
    </form>
    <div class="max-w-4xl mx-auto">

        <h1 class="text-center text-4xl font-bold text-gray-900 mb-4">Mes tâches</h1>
        <p class="text-center text-lg text-gray-600 mb-8">Bonjour {{ auth()->user()->name }}</p>

        <div class="text-right mb-6">
            <a href="{{ route('tasks.create') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                + Ajouter une tâche
            </a>
        </div>

     <!-- Barre suppression multiple -->
           <div id="bulk-actions" class="hidden mb-6 p-4 bg-red-50 border border-red-300 rounded-lg">
              <div class="flex justify-between items-center">
                  <span class="font-medium text-red-800">
                     <span id="selected-count">0</span> tâche(s) sélectionnée(s)
                  </span>
                  <form id="bulk-form" method="POST" action="{{ route('tasks.bulkDestroy') }}">
                      @csrf
                       <button type="submit" 
                         onclick="return confirm('Supprimer toutes les tâches sélectionnées ? Cette action est irréversible.')"
                         class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-medium">
                         Supprimer la sélection
                      </button>
                  </form>
               </div>
          </div>
          
               <div class="bg-white shadow rounded-lg overflow-hidden">
            @forelse($tasks as $task)
                <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center space-x-4">
                        <!-- Case à cocher (terminé + sélection suppression) -->
                        <input type="checkbox"
                               value="{{ $task->id }}"
                               class="task-checkbox h-5 w-5 rounded focus:ring-indigo-500 cursor-pointer"
                               {{ $task->completed ? 'checked' : '' }}
                               onchange="handleCheckbox(this, {{ $task->id }})">

                        <div>
                            <p id="title-{{ $task->id }}"
                               class="{{ $task->completed ? 'line-through text-gray-500' : 'text-gray-900' }} font-medium text-lg">
                                {{ $task->title }}
                            </p>
                            @if($task->description)
                                <p class="text-sm text-gray-600">{{ $task->description }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Actions individuelles bien alignées à droite -->
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                            Modifier
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Supprimer cette tâche ?')"
                                    class="text-red-600 hover:text-red-800 font-medium">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center py-16 text-gray-500 text-lg">Aucune tâche pour le moment</p>
            @endforelse
        </div>

        @if(session('success'))
            <div class="mt-6 text-center text-green-600 font-bold text-lg">{{ session('success') }}</p>
        @endif
    </div>
</div>

<script>
function handleCheckbox(checkbox, taskId) {
    const checked = checkbox.checked;
    const title = document.getElementById('title-' + taskId);

    // 1. Mise à jour visuelle immédiate (terminé / pas terminé)
    if (checked) {
        title.classList.add('line-through', 'text-gray-500');
        title.classList.remove('text-gray-900');
    } else {
        title.classList.remove('line-through', 'text-gray-500');
        title.classList.add('text-gray-900');
    }

    // 2. Envoi AJAX pour mettre à jour "completed"
    fetch(`/tasks/${taskId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ completed: checked })
    });

    // 3. Gestion de la sélection pour suppression multiple
    updateBulkSelection();
}

function updateBulkSelection() {
    const checkedBoxes = document.querySelectorAll('.task-checkbox:checked');
    const count = checkedBoxes.length;
    const bulkDiv = document.getElementById('bulk-actions');
    const countSpan = document.getElementById('selected-count');
    const form = document.getElementById('bulk-form');

    // Vider les inputs cachés
    form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());

    checkedBoxes.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = cb.value;
        form.appendChild(input);
    });

    if (count > 0) {
        bulkDiv.classList.remove('hidden');
        countSpan.textContent = count;
    } else {
        bulkDiv.classList.add('hidden');
    }
}
</script>

</body>
</html>
