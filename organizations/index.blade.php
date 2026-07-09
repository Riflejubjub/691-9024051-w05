@extends('layouts.app')

@section('content')

<h1>Organizations</h1>

<a href="{{ route('organizations.create') }}">Add Organization</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Address</th>
    <th>Action</th>
</tr>

@foreach($organizations as $organization)

<tr>

<td>{{ $organization->id }}</td>
<td>{{ $organization->name }}</td>
<td>{{ $organization->address }}</td>

<td>

<a href="{{ route('organizations.show',$organization->id) }}">Show</a>

<a href="{{ route('organizations.edit',$organization->id) }}">Edit</a>

<form action="{{ route('organizations.destroy',$organization->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button type="submit">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection