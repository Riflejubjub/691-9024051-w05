@extends('layouts.app')

@section('content')

<h1>Add Community</h1>

<form action="{{ route('communities.store') }}" method="POST">

@csrf

<p>Name</p>

<input type="text" name="name">

<p>Address</p>

<input type="text" name="address">

<br><br>

<button type="submit">Save</button>

<a href="{{ route('communities.index') }}">Back</a>

</form>

@endsection