<?php

namespace App\Http\Controllers;

use App\Models\Project; // Importăm modelul creat de tine
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Afișează toate proiectele (Specificația 1)
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    // Arată formularul de creare
    public function create()
    {
        return view('projects.create');
    }

    // Salvează proiectul în baza de date (Specificația 2)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
            'start_date' => 'required|date',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')->with('success', 'Proiect creat!');
    }

    // Șterge un proiect (Specificația 1)
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proiect șters!');
    }
}