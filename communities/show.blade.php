@extends('layouts.app')

@section('content')

<h1>Community Detail</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<td>{{ $community->id }}</td>
</tr>

<tr>
<th>Name</th>
<td>{{ $community->name }}</td>
</tr>

<tr>
<th>Address</th>
<td>{{ $community->address }}</td>
</tr>

</table>

<br>

<a href="{{ route('communities.index') }}">Back</a>

@endsection@extends('layouts.app')

@section('content')

<h1>Community Detail</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<td>{{ $community->id }}</td>
</tr>

<tr>
<th>Name</th>
<td>{{ $community->name }}</td>
</tr>

<tr>
<th>Address</th>
<td>{{ $community->address }}</td>
</tr>

</table>

<br>

<a href="{{ route('communities.index') }}">Back</a>

@endsection