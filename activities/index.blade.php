<h1>Activities</h1>

<a href="{{ route('activities.create') }}">Add Activity</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Date</th>
    <th>Location</th>
    <th>Action</th>
</tr>

@foreach($activities as $activity)

<tr>

<td>{{ $activity->id }}</td>
<td>{{ $activity->activity_name }}</td>
<td>{{ $activity->activity_date }}</td>
<td>{{ $activity->location }}</td>

<td>

<a href="{{ route('activities.show',$activity->id) }}">Show</a>

<a href="{{ route('activities.edit',$activity->id) }}">Edit</a>

<form action="{{ route('activities.destroy',$activity->id) }}" method="POST">

@csrf
@method('DELETE')

<button type="submit">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>