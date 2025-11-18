@extends('layout')

@section('content')

<h1>Edit Tag</h1>

<form action="{{ route('tags.update', $tag->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $tag->name }}">

    <button type="submit">Update</button>
</form>

<div style="text-align:center; margin-top:20px;">
    <a href="{{ route('tags.index') }}">← Back</a>
</div>

@endsection
