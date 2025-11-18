@extends('layout')

@section('content')

<h1>Create Tag</h1>

<form action="{{ route('tags.store') }}" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name">

    <button type="submit">Save Tag</button>
</form>

<div style="text-align:center; margin-top:20px;">
    <a href="{{ route('tags.index') }}">← Back</a>
</div>

@endsection
