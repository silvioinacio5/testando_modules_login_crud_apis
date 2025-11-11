<?php

namespace Modules\Department\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Department\app\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $departments = Department::all();
            return response()->json($departments);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao buscar departamentos!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            return response()->json(['message' => 'Formulário de criação de departamento']);
        }catch(\Exception $e){
            return response()->view('errors.custom', ['message' => 'Erro ao carregar o formulário de criação!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $department = Department::create($validatedData);

            return response()->json(['message' => 'Departamento criado com sucesso!', 'department' => $department], 201);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao criar departamento!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $department = Department::findOrFail($id);
            return response()->json($department);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao buscar departamento!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $department = Department::findOrFail($id);
            return response()->json(['message' => 'Formulário de edição de departamento', 'department' => $department]);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao carregar o formulário de edição!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $department = Department::findOrFail($id);
            $department->update($validatedData);

            return response()->json(['message' => 'Departamento atualizado com sucesso!', 'department' => $department]);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao atualizar departamento!: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try {
            $department = Department::findOrFail($id);
            $department->delete();

            return response()->json(['message' => 'Departamento deletado com sucesso!']);
        } catch (\Exception $e) {
            return response()->view('errors.custom', ['message' => 'Erro ao deletar departamento!: ' . $e->getMessage()], 500);
        }
    }
}
