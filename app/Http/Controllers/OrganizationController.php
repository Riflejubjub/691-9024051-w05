<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = DB::table('organizations')->get();

        return view('organizations.index', compact('organizations'));
    }
}