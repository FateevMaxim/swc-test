<h1>Task Overdue</h1>
<p>Hello, {{ $task->user->name }}!</p>
<p>Your task "{{ $task->title }}" is overdue!</p>
<p>Due date was: {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'None' }}</p>
