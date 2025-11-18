@extends('layout')

@section('content')

<h1>Edit Category</h1>

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $category->name }}">

    <button type="submit">Update</button>
</form>

<div style="text-align:center; margin-top:20px;">
    <a href="{{ route('categories.index') }}">← Back</a>
</div>

@endsection
