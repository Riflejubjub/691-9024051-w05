@extends('layouts.app')

@section('content')

<h1>Edit Title</h1>

<form action="{{ route('titles.update',$title->id) }}" method="POST">

    @csrf
    @method('PUT')

    <p>Name</p>

    <input
        type="text"
        name="name"
        value="{{ $title->name }}">

    <br><br>

    <p>Description</p>

    <input
        type="text"
        name="description"
        value="{{ $title->description }}">

    <br><br>

    <button type="submit">
        Update
    </button>

    <a href="{{ route('titles.index') }}">
        Back
    </a>

</form>

@endsection