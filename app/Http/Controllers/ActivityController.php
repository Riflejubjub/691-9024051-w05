<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::all();
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_name' => 'required',
            'activity_date' => 'required',
            'location' => 'required',
        ]);

        Activity::create([
            'activity_name' => $request->activity_name,
            'activity_date' => $request->activity_date,
            'location' => $request->location,
        ]);

        return redirect()->route('activities.index');
    }

    public function show(Activity $activity)
    {
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'activity_name' => 'required',
            'activity_date' => 'required',
            'location' => 'required',
        ]);

        $activity->update([
            'activity_name' => $request->activity_name,
            'activity_date' => $request->activity_date,
            'location' => $request->location,
        ]);

        return redirect()->route('activities.index');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()->route('activities.index');
    }
}