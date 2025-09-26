<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    // Show all notes with optional search
    public function index(Request $request)
    {
        $query = Note::query();

        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%")
                ->orWhere('body', 'like', "%{$request->search}%");
        }

        $notes = $query->orderBy('created_at', 'desc')->get();

        return view('notes.index', compact('notes'));
    }

    // Store a new note
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Note::create($request->all());

        return redirect()->back()->with('success', 'Note added!');
    }

    // Show edit form
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    // Update note
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $note->update($request->all());

        return redirect()->route('notes.index')->with('success', 'Note updated!');
    }

    // Delete note
    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->back()->with('success', 'Note deleted!');
    }
}
