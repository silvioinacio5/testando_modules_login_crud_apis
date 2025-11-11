<?php

namespace Modules\Category\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Category\app\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $categories = Category::all();
            return response()->json($categories);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao buscar categória', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            return response()->json(['message' => 'Formulário de criação de categória']);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao carregar formulário', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try{
            $category = Category::create($request->all());
            return response()->json($category, 201);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao criar categória', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try{
            $category = Category::findOrFail($id);
            return response()->json($category);
        }catch(\Exception $e){
            return response()->json(['error' => 'Categória não encontrada', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try{
            $category = Category::findOrFail($id);
            return response()->json(['message' => 'Formulário de edição de categória', 'category' => $category]);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao carregar formulário', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try{
            $category = Category::findOrFail($id);
            $category->update($request->all());
            return response()->json($category);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao atualizar categória', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try{
            $category = Category::findOrFail($id);
            $category->delete();
            return response()->json(['message' => 'Categória deletada com sucesso']);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao deletar categória', 'message' => $e->getMessage()], 500);
        }
    }
}
