<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notes App</title>
    <style>
        mark { background-color: yellow; }
        li { margin-bottom: 20px; }
        .edit-form { display: none; margin-top: 10px; }
    </style>
</head>
<body>
<h1>Notes App</h1>

<!-- Live search input -->
<input type="text" id="liveSearch" placeholder="Search by title or body...">

<!-- Add new note form -->
<form method="POST" action="{{ route('notes.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Note title" required>
    <textarea name="body" placeholder="Note body" required></textarea>
    <button type="submit">Add Note</button>
</form>

<!-- List of notes -->
<ul id="notesList">
    @foreach($notes as $note)
        <li data-search="{{ strtolower($note->title.' '.$note->body) }}">
            <div class="note-display">
                <h3>{{ $note->title }}</h3>
                <p>{{ $note->body }}</p>
                <button class="edit-btn">Edit</button>
                <form method="POST" action="{{ route('notes.destroy', $note) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button>Delete</button>
                </form>
            </div>

            <!-- Inline edit form -->
            <div class="edit-form">
                <form method="POST" action="{{ route('notes.update', $note) }}">
                    @csrf
                    @method('PUT')
                    <input type="text" name="title" value="{{ $note->title }}" required>
                    <textarea name="body" required>{{ $note->body }}</textarea>
                    <button type="submit">Update</button>
                    <button type="button" class="cancel-btn">Cancel</button>
                </form>
            </div>
        </li>
    @endforeach
</ul>

<script>
    // Live search
    const searchInput = document.getElementById('liveSearch');
    const notes = document.querySelectorAll('#notesList li');

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        notes.forEach(note => {
            const text = note.getAttribute('data-search');
            note.style.display = text.includes(query) ? '' : 'none';
        });
    });

    // Inline edit toggle
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const li = btn.closest('li');
            li.querySelector('.note-display').style.display = 'none';
            li.querySelector('.edit-form').style.display = 'block';
        });
    });

    // Cancel edit
    const cancelButtons = document.querySelectorAll('.cancel-btn');
    cancelButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const li = btn.closest('li');
            li.querySelector('.edit-form').style.display = 'none';
            li.querySelector('.note-display').style.display = 'block';
        });
    });
</script>
</body>
</html>
