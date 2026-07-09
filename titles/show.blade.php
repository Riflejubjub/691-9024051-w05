@extends('layouts.app')

@section('content')

<h1>Title Detail</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <td>{{ $title->id }}</td>
</tr>

<tr>
    <th>Name</th>
    <td>{{ $title->name }}</td>
</tr>

<tr>
    <th>Description</th>
    <td>{{ $title->description }}</td>
</tr>

</table>

<br>

<a href="{{ route('titles.index') }}">
    Back
</a>

@endsection