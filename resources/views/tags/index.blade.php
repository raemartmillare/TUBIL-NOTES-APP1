@extends('layout')

@section('content')

<h1>Tags</h1>

<div class="center" style="margin-bottom: 20px;">
    <a class="btn" href="{{ route('tags.create') }}">+ Add Tag</a>
</div>

<table>
    <tr>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    @foreach($tags as $tag)
    <tr>
        <td>{{ $tag->name }}</td>
        <td>
            <a class="btn" href="{{ route('tags.edit', $tag->id) }}">Edit</a>
            <form action="{{ route('tags.destroy', $tag->id) }}" method="POST">
                @csrf @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<div class="center" style="margin-top: 15px;">
    <a href="{{ route('notes.index') }}">← Back to Notes</a>
</div>

@endsection
