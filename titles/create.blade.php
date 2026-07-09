@extends('layouts.app')

@section('content')

<h1>Add Title</h1>

<form action="{{ route('titles.store') }}" method="POST">

    @csrf

    <p>Name</p>

    <input type="text" name="name">

    <br><br>

    <p>Description</p>

    <input type="text" name="description">

    <br><br>

    <button type="submit">
        Save
    </button>

    <a href="{{ route('titles.index') }}">
        Back
    </a>

</form>

@endsection