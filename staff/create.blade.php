@extends('layouts.app')

@section('content')

<h1>Add Staff</h1>

<form action="{{ route('staff.store') }}" method="POST">

    @csrf

    <p>Name</p>

    <input type="text" name="name">

    <br><br>

    <p>Address</p>

    <input type="text" name="address">

    <br><br>

    <button type="submit">
        Save
    </button>

    <a href="{{ route('staff.index') }}">
        Back
    </a>

</form>

@endsection