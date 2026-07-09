@extends('layouts.app')

@section('content')

<h1>Staff Detail</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <td>{{ $staff->id }}</td>
</tr>

<tr>
    <th>Name</th>
    <td>{{ $staff->name }}</td>
</tr>

<tr>
    <th>Address</th>
    <td>{{ $staff->address }}</td>
</tr>

</table>

<br>

<a href="{{ route('staff.index') }}">
    Back
</a>

@endsection