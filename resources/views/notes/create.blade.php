@extends('layout')

@section('content')

<h1>Create Note</h1>

<form action="{{ route('notes.store') }}" method="POST">
    @csrf

    <label>Title</label>
    <input type="text" name="title">

    <label>Content</label>
    <textarea name="content" rows="5"></textarea>

    <label>Category</label>
    <select name="category_id">
        <option value="">No Category</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <label>Tags</label><br>
    @foreach($tags as $tag)
        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }} <br>
    @endforeach

    <br>
    <button type="submit">Save Note</button>
</form>

<a href="{{ route('notes.index') }}">Back</a>

@endsection
