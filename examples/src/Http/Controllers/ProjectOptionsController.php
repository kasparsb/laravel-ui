<?php

namespace Kasparsb\Ui\Examples\Http\Controllers;

use Illuminate\Http\Request;

use Kasparsb\Ui\Examples\Models\Project;

class ProjectOptionsController extends Controller
{
    public function index(Request $req) {
        $projects = Project::orderBy('name', 'asc');

        if ($req->q) {
            $projects->where('name', 'like', $req->q.'%');
        }

        return view('project-options', [
            'projects' => $projects->paginate(20),
        ]);
    }

    public function single(Request $req) {
        $project = Project::find($req->value);
        if (!$project) {
            abort(404, 'Project not found. Pass ?value={id} or open from the project-options list.');
        }
        return view('project-option', [
            'project' => $project,
        ]);
    }
}
