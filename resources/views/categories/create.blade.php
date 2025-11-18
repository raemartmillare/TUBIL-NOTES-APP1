@extends('layout')

@section('content')

<h1>Create Category</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name">

    <button type="submit">Save Category</button>
</form>

<div style="text-align:center; margin-top:20px;">
    <a href="{{ route('categories.index') }}">← Back</a>
</div>

@endsection
