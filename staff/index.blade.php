@extends('layouts.app')

@section('content')

<h1>Staff</h1>

<a href="{{ route('staff.create') }}">Add Staff</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Address</th>
    <th>Action</th>
</tr>

@foreach($staffs as $staff)

<tr>

    <td>{{ $staff->id }}</td>
    <td>{{ $staff->name }}</td>
    <td>{{ $staff->address }}</td>

    <td>

        <a href="{{ route('staff.show',$staff->id) }}">
            Show
        </a>

        <a href="{{ route('staff.edit',$staff->id) }}">
            Edit
        </a>

        <form action="{{ route('staff.destroy',$staff->id) }}" method="POST" style="display:inline">

            @csrf
            @method('DELETE')

            <button type="submit">
                Delete
            </button>

        </form>

    </td>

</tr>

@endforeach

</table>

@endsection