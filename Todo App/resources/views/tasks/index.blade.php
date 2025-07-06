<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>
    <h1>Todo List</h1>

    <form method="POST" action="/tasks">
        @csrf
        <input name="title" required>
        <button>Ajouter</button>
    </form>

    <ul>
        @foreach ($tasks as $task)
            <li>
                <form method="POST" action="/tasks/{{ $task->id }}/toggle" style="display:inline;">
                    @csrf @method('PUT')
                    <button>{{ $task->is_done ? '✅' : '⬜' }}</button>
                </form>
                {{ $task->title }}
                <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
                    @csrf @method('DELETE')
                    <button>🗑</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
