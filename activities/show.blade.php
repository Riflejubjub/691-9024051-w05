<h1>Activity Detail</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <td>{{ $activity->id }}</td>
</tr>

<tr>
    <th>Name</th>
    <td>{{ $activity->activity_name }}</td>
</tr>

<tr>
    <th>Date</th>
    <td>{{ $activity->activity_date }}</td>
</tr>

<tr>
    <th>Location</th>
    <td>{{ $activity->location }}</td>
</tr>

</table>

<br>

<a href="{{ route('activities.index') }}">Back</a>