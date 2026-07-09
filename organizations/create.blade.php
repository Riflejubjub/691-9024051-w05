@extends('layouts.app')

@section('content')

<h1>Add Organization</h1>

<form action="{{ route('organizations.store') }}" method="POST">

@csrf

<p>Name</p>

<input type="text" name="name">

<p>Address</p>

<input type="text" name="address">

<br><br>

<button type="submit">Save</button>

<a href="{{ route('organizations.index') }}">Back</a>

</form>

@endsection