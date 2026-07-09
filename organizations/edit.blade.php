@extends('layouts.app')

@section('content')

<h1>Edit Organization</h1>

<form action="{{ route('organizations.update',$organization->id) }}" method="POST">

@csrf
@method('PUT')

<p>Name</p>

<input type="text"
name="name"
value="{{ $organization->name }}">

<p>Address</p>

<input type="text"
name="address"
value="{{ $organization->address }}">

<br><br>

<button type="submit">Update</button>

<a href="{{ route('organizations.index') }}">Back</a>

</form>

@endsection