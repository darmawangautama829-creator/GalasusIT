<?php

namespace App\Http\Controllers;

use App\Models\GalasusIT;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function index()
    {
        $projects = GalasusIT::paginate(6);
        return view('page.project', compact('projects'));
    }

    public function show($id)
    {
        $project = GalasusIT::findOrFail($id);
        return view('page.project-detail', compact('project'));
    }
}
