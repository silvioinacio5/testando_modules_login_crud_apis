<?php

namespace Modules\Project\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Project\app\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $projects = Project::all();
            return response()->json($projects, 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha no retorno!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            return response()->json(['message' => 'Formulário de criação de projeto'], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha no retorno!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try{
            $project = Project::create($request->all());
            return response()->json($project, 201);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao criar projeto!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try{
            $project = Project::findOrFail($id);
            return response()->json($project, 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Projeto não encontrado!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try{
            $project = Project::findOrFail($id);
            return response()->json(['message' => 'Formulário de edição de projeto', 'project' => $project], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Projeto não encontrado!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try{
            $project = Project::findOrFail($id);
            $project->update($request->all());
            return response()->json($project, 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao atualizar projeto!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try{
            $project = Project::findOrFail($id);
            $project->delete();
            return response()->json(['message' => 'Projeto deletado com sucesso!'], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao deletar projeto!', 'message' => $e->getMessage()], 500);
        }
    }
}
