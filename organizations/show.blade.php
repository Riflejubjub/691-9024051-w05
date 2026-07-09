@extends('layouts.app')

@section('content')

<h1>Organization Detail</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<td>{{ $organization->id }}</td>
</tr>

<tr>
<th>Name</th>
<td>{{ $organization->name }}</td>
</tr>

<tr>
<th>Address</th>
<td>{{ $organization->address }}</td>
</tr>

</table>

<br>

<a href="{{ route('organizations.index') }}">Back</a>

@endsection