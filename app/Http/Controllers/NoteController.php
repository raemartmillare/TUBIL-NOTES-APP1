<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::with('category', 'tags')->get();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('notes.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $note = Note::create($request->only('title', 'content', 'category_id'));
        $note->tags()->sync($request->tags);

        return redirect()->route('notes.index');
    }

    public function edit(Note $note)
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('notes.edit', compact('note', 'categories', 'tags'));
    }

    public function update(Request $request, Note $note)
    {
        $note->update($request->only('title', 'content', 'category_id'));
        $note->tags()->sync($request->tags);

        return redirect()->route('notes.index');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index');
    }
}
