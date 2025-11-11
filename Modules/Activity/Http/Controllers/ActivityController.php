<?php

namespace Modules\Activity\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Activity\App\Models\Activity;

class ActivityController extends Controller
{
    /**
 * @OA\Get(
 *     path="/api/activities",
 *     tags={"Activities"},
 *     summary="Lista todas as atividades",
 *     @OA\Response(
 *         response=200,
 *         description="Lista de atividades retornada com sucesso"
 *     )
 * )
 */
    public function index()
    {
        try {
            $activities = Activity::with('user', 'project', 'category')->get();
            return response()->json($activities, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve activities', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return response()->json(['message' => 'Formulário de criação de actividade'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Falha no retorno!', 'message' => $e->getMessage()], 500);
        }                                                                 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        try {
            $activity = Activity::create($request->all());
            return response()->json($activity, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Falha ao criar actividade', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $activity = Activity::findOrFail($id);
            return response()->json($activity, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Actividade não encontrada!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $activity = Activity::findOrFail($id);
            return response()->json(['message' => 'Edição das actividades', 'activity' => $activity], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Actividade não encontrada!', 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try {
            $activity = Activity::findOrFail($id);
            $activity->update($request->all());
            return response()->json($activity, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update activity', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        try {
            $activity = Activity::findOrFail($id);
            $activity->delete();
            return response()->json(['message' => 'Actividade eliminada!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Falha ao eliminar!', 'message' => $e->getMessage()], 500);
        }
    }
}
