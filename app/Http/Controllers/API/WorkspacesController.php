<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WorkspacesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $workspaces = $request->user()->workspaces()->with('owner')->get(); ;
        return response()->json([
            'status' => 'success',
            'data' => $workspaces
        ], 200);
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
        try{
            $validated = $request->validate([
                'name' => 'required|string',
            ]);
            $validated['owner_id'] = $request->user()->id;
            $workspace = Workspace::create($validated);
            $workspace->users()->attach($request->user()->id, ['role' => 'owner']);
            

            return response()->json([
                'status' => 'success',
                'data' => $workspace
            ], 201);

        }catch(ValidationException $e){
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Workspace $workspace)
    {
        $workspace->load('owner');
        return response()->json([
            'status' => 'success',
            'data' => $workspace
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Workspace $workspace)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Workspace $workspace)
    {
        
            try{
                $this->authorize('update', $workspace);
                $validated = $request->validate([
                    'name' => 'sometimes|required|string',
                ]);
    
                $workspace->update($validated);
    
                return response()->json([
                    'status' => 'success',
                    'data' => $workspace
                ], 200);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }catch(\Illuminate\Auth\Access\AuthorizationException $e){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized'
                ], 403);
            }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workspace $workspace)
    {
        $this->authorize('delete', $workspace);
        $workspace->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Workspace deleted successfully'
        ], 200);
    }
}
