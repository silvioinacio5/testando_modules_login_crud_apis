<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\User\app\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $users = User::all();
            return response()->json($users, 200);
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
            return response()->json(['message' => 'Formulário de criação de usuário'], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha no retorno!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try{
            $user = User::create($request->all());
            return response()->json($user, 201);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao criar usuário!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try{
            $user = User::findOrFail($id);
            return response()->json($user, 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Usuário não encontrado!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try{
            $user = User::findOrFail($id);
            return response()->json(['message' => 'Formulário de edição de usuário', 'user' => $user], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Usuário não encontrado!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try{
            $user = User::findOrFail($id);
            $user->update($request->all());
            return response()->json($user, 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao atualizar usuário!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try{
            $user = User::findOrFail($id);
            $user->delete();
            return response()->json(['message' => 'Usuário deletado com sucesso!'], 200);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao deletar usuário!', 'message' => $e->getMessage()], 500);
        }
    }
}
