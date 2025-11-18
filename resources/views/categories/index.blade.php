@extends('layout')

@section('content')

<h1>Categories</h1>

<div class="center" style="margin-bottom: 20px;">
    <a class="btn" href="{{ route('categories.create') }}">+ Add Category</a>
</div>

<table>
    <tr>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $category->name }}</td>
        <td>
            <a class="btn" href="{{ route('categories.edit', $category->id) }}">Edit</a>
            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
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
