<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>タスク一覧</title>
  <style>
    body { font-family: sans-serif; background: #111; color: #eee; padding: 2rem; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
    th, td { border-bottom: 1px solid #333; padding: 0.5rem 1rem; }
    form { margin-bottom: 2rem; }
    input[type="text"] { padding: 0.4rem; width: 300px; }
    button { padding: 0.4rem 1rem; }
  </style>
</head>
<body>
  <h1>タスク一覧</h1>

  @if (session('status'))
    <p style="color: #8f8;">{{ session('status') }}</p>
  @endif

  <form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <input type="text" name="title" placeholder="新しいタスクを入力">
    <button type="submit">追加</button>
  </form>

  <table>
  <thead>
    <tr><th>ID</th><th>タイトル</th><th>操作</th></tr>
  </thead>
  <tbody>
    @forelse ($tasks as $task)
      <tr>
        <td>{{ $task->id }}</td>
        <td>
          <form action="{{ route('tasks.update', $task) }}" method="POST" style="display:inline;">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ $task->title }}">
            <button type="submit">更新</button>
          </form>
        </td>
        <td>
          <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('削除しますか？')">削除</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3">まだタスクがありません。</td></tr>
    @endforelse
  </tbody>
</table>

</body>
</html>
