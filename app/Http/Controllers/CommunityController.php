<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::all();
        return view('activity.index', compact('activities'));
    }

    public function create()
    {
        return view('activity.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_name' => 'required'
        ]);

        Activity::create($request->post());

        return redirect()->route('activity.index')
            ->with('success','Activity Added');
    }

    public function show(Activity $activity)
    {
        return view('activity.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        return view('activity.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'activity_name'=>'required'
        ]);

        $activity->fill($request->post())->save();

        return redirect()->route('activity.index')
            ->with('success','Updated');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()->route('activity.index')
            ->with('success','Deleted');
    }
}