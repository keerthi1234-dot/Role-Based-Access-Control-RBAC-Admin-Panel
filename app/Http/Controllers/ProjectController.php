<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::all();
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        $project = Project::create($request->only('name','description'));
        return response()->json($project,201);
    }
}
