<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Note</title>
</head>
<body>
<h1>Edit Note</h1>

<form method="POST" action="{{ route('notes.update', $note) }}">
    @csrf
    @method('PUT')

    <label for="title">Title:</label><br>
    <input type="text" id="title" name="title" value="{{ old('title', $note->title) }}" required>
    <br><br>

    <label for="body">Body:</label><br>
    <textarea id="body" name="body" rows="5" required>{{ old('body', $note->body) }}</textarea>
    <br><br>

    <button type="submit">Update Note</button>
    <a href="{{ route('notes.index') }}">Cancel</a>
</form>
</body>
</html>
