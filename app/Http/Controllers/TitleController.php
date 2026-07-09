<?php

namespace App\Http\Controllers;

use App\Models\Title;
use Illuminate\Http\Request;

class TitleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $titles = Title::all();

        return view('titles.index', compact('titles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('titles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        Title::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('titles.index')
                         ->with('success', 'Title created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Title $title)
    {
        return view('titles.show', compact('title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Title $title)
    {
        return view('titles.edit', compact('title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Title $title)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        $title->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('titles.index')
                         ->with('success', 'Title updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Title $title)
    {
        $title->delete();

        return redirect()->route('titles.index')
                         ->with('success', 'Title deleted successfully.');
    }
}