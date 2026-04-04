<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    public function show(Project $project)
    {
        try{
            $this->authorize('view', $project);
            $projects = $project->load('workspace');
                return response()->json([
                    "status" => true,
                    "data" => $projects
                ], 200);
        }catch(\Illuminate\Auth\Access\AuthorizationException $e){
            return response()->json([
                "status" => "error",    
                "message" => $e->getMessage()
            ], 403);
        }
        
    }
    public function store(Request $request , Workspace $workspace)
    {
        try{
            $this->authorize('create', $workspace);
            $validate = $request->validate([
                "name" => 'required|string',
                "description" => 'nullable|string'
            ]);
            $project = $workspace->projects()->create($validate);

            return response()->json([
                "status" => true,
                "message" => "Project created successfully",
                "data" => $project
             ], 201);   
      

        }catch(ValidationException $e){
             return response()->json([
                "status" => "error",
                "message" => $e->errors()
             ], 422);
        }
    }
}
