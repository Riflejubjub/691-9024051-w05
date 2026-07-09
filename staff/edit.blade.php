@extends('layouts.app')

@section('content')

<h1>Edit Staff</h1>

<form action="{{ route('staff.update',$staff->id) }}" method="POST">

    @csrf
    @method('PUT')

    <p>Name</p>

    <input
        type="text"
        name="name"
        value="{{ $staff->name }}">

    <br><br>

    <p>Address</p>

    <input
        type="text"
        name="address"
        value="{{ $staff->address }}">

    <br><br>

    <button type="submit">
        Update
    </button>

    <a href="{{ route('staff.index') }}">
        Back
    </a>

</form>

@endsection