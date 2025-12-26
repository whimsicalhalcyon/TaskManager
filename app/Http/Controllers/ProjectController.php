<?php

namespace App\Http\Controllers;

use App\Models\Logs;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        return view('manager.project.index',['projects'=>$projects]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $project = new Project();
        $project->title=$request->title;
        $project->description=$request->description;
        $project->status='active';
        $project->user_id=Auth::id();
        $project->save();
        Logs::logCreate('project', "Добавлен проект");
        return redirect()->route('manager.project.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $project->title=$request->title;
        $project->description=$request->descrption;
        $project->status=$request->status;
        $project->update();
        Logs::logCreate('project', 'Обновлен проект');
        return redirect()->route('manager.project.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        Logs::logDelete('project', 'Удален проект');
        return redirect()->route('manager.project.index');
    }
}
