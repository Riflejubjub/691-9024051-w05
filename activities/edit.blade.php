<h1>Edit Activity</h1>

<form action="{{ route('activities.update',$activity->id) }}" method="POST">

@csrf
@method('PUT')

<p>Activity Name</p>

<input
type="text"
name="activity_name"
value="{{ $activity->activity_name }}">

<br><br>

<p>Activity Date</p>

<input
type="date"
name="activity_date"
value="{{ $activity->activity_date }}">

<br><br>

<p>Location</p>

<input
type="text"
name="location"
value="{{ $activity->location }}">

<br><br>

<button type="submit">Update</button>

<a href="{{ route('activities.index') }}">Back</a>

</form>