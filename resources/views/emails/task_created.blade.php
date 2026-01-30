<h1>Task Created</h1>
<p>Hello, {{ $task->user->name }}!</p>
<p>Your task "{{ $task->title }}" has been created successfully.</p>
<p>Due date: {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'None' }}</p>
