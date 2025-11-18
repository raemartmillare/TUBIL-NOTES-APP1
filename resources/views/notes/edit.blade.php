@extends('layout')

@section('content')

<h1>Edit Note</h1>

<form action="{{ route('notes.update', $note->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Title</label>
    <input type="text" name="title" value="{{ $note->title }}">

    <label>Content</label>
    <textarea name="content" rows="5">{{ $note->content }}</textarea>

    <label>Category</label>
    <select name="category_id">
        <option value="">No Category</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $note->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <label>Tags</label><br>
    @foreach($tags as $tag)
        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
            {{ in_array($tag->id, $note->tags->pluck('id')->toArray()) ? 'checked' : '' }}>
        {{ $tag->name }} <br>
    @endforeach

    <br>
    <button type="submit">Update</button>
</form>

<a href="{{ route('notes.index') }}">Back</a>

@endsection
