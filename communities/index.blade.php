@extends('layouts.app')

@section('content')

<h1>Communities</h1>

<a href="{{ route('communities.create') }}">Add Community</a>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Address</th>
<th>Action</th>
</tr>

@foreach($communities as $community)

<tr>

<td>{{ $community->id }}</td>
<td>{{ $community->name }}</td>
<td>{{ $community->address }}</td>

<td>

<a href="{{ route('communities.show',$community->id) }}">Show</a>

<a href="{{ route('communities.edit',$community->id) }}">Edit</a>

<form action="{{ route('communities.destroy',$community->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button type="submit">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection