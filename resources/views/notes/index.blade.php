@extends('layout')

@section('content')

<h1>Notes List</h1>

<a class="btn" href="{{ route('notes.create') }}">+ Create New Note</a>

<table>
    <tr>
        <th style="width: 30%;">Title</th>
        <th style="width: 20%;">Category</th>
        <th style="width: 20%;">Tags</th>
        <th style="width: 30%;">Actions</th>
    </tr>

    @foreach($notes as $note)
    <tr>
        <td>{{ $note->title }}</td>

        <td>{{ $note->category->name ?? 'No Category' }}</td>

        <td>
            @foreach($note->tags as $tag)
                <span>{{ $tag->name }}</span>
            @endforeach
        </td>

        <td>
            <a class="btn" href="{{ route('notes.edit', $note->id) }}">Edit</a>

            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>


<!-- LEFT-ALIGNED LINKS (Correct placement) -->
<div style="text-align: center; margin-top: 15px;">
    <a href="{{ route('categories.index') }}">Manage Categories</a> |
    <a href="{{ route('tags.index') }}">Manage Tags</a>
</div>


@endsection
