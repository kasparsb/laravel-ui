<?php

namespace Kasparsb\Ui\Examples\Http\Controllers;

use Illuminate\Http\Request;

use Kasparsb\Ui\Examples\Models\Project;

class ProjectsController extends Controller
{
    public function create(Request $req) {
        $project = Project::create($req->all());

        return $project;
    }
}
