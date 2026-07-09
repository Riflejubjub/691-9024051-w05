<h1>Add Activity</h1>

<form action="{{ route('activities.store') }}" method="POST">

@csrf

<p>Activity Name</p>

<input type="text" name="activity_name">

<br><br>

<p>Activity Date</p>

<input type="date" name="activity_date">

<br><br>

<p>Location</p>

<input type="text" name="location">

<br><br>

<button type="submit">Save</button>

<a href="{{ route('activities.index') }}">Back</a>

</form>