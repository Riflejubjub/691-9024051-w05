@extends('layouts.app')

@section('content')

<h1>Titles</h1>

<a href="{{ route('titles.create') }}">Add Title</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Action</th>
</tr>

@foreach($titles as $title)

<tr>

    <td>{{ $title->id }}</td>
    <td>{{ $title->name }}</td>
    <td>{{ $title->description }}</td>

    <td>

        <a href="{{ route('titles.show',$title->id) }}">
            Show
        </a>

        <a href="{{ route('titles.edit',$title->id) }}">
            Edit
        </a>

        <form action="{{ route('titles.destroy',$title->id) }}" method="POST" style="display:inline">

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