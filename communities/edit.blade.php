@extends('layouts.app')

@section('content')

<h1>Edit Community</h1>

<form action="{{ route('communities.update',$community->id) }}" method="POST">

@csrf
@method('PUT')

<p>Name</p>

<input type="text"
name="name"
value="{{ $community->name }}">

<p>Address</p>

<input type="text"
name="address"
value="{{ $community->address }}">

<br><br>

<button type="submit">Update</button>

<a href="{{ route('communities.index') }}">Back</a>

</form>

@endsection