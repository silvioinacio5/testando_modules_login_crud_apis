<?php

namespace Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Client\app\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $clients = Client::all();
            return response()->json($clients);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao exibir Clientes!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            return response()->json(['message' => 'Exibir formulário de criação de Cliente']);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao exibir formulário de criação de Cliente!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try{
            $client = Client::create($request->all());
            return response()->json($client, 201);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao criar Cliente!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try{
            $client = Client::findOrFail($id);
            return response()->json($client);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao exibir Cliente!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try{
            $client = Client::findOrFail($id);
            return response()->json(['message' => 'Exibir formulário de edição de Cliente', 'client' => $client]);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao exibir formulário de edição de Cliente!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try{
            $client = Client::findOrFail($id);
            $client->update($request->all());
            return response()->json($client);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao atualizar Cliente!', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try{
            $client = Client::findOrFail($id);
            $client->delete();
            return response()->json(['message' => 'Cliente deletado com sucesso!']);
        }catch(\Exception $e){
            return response()->json(['error' => 'Falha ao deletar Cliente!', 'message' => $e->getMessage()], 500);
        }
    }
}
