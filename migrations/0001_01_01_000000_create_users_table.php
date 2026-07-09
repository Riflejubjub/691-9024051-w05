<h1>Activities</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Date</th>
<th>Location</th>
</tr>


@foreach($activities as $item)

<tr>

<td>{{$item->id}}</td>

<td>{{$item->activity_name}}</td>

<td>{{$item->activity_date}}</td>

<td>{{$item->location}}</td>

</tr>

@endforeach


</table>