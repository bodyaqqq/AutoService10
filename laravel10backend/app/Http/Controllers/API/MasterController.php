<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Master;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index()
    {
        try {
            $masters = Master::withCount('appointments')->get();
            return response()->json([
                'success' => true,
                'data' => $masters,
                'message' => 'Список мастеров успешно получен'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении мастеров: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'specialization' => 'required|string|max:100',
                'phone' => 'required|string|max:20',
                'schedule' => 'nullable|array',
            ]);
            
            $master = Master::create($validated);
            
            return response()->json([
                'success' => true,
                'data' => $master,
                'message' => 'Мастер успешно создан'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании мастера: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id)
    {
        try {
            $master = Master::with(['appointments' => function($query) {
                $query->latest()->limit(10);
            }, 'appointments.service'])->find($id);
            
            if (!$master) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер не найден'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $master,
                'message' => 'Мастер успешно найден'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при поиске мастера: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, $id)
    {
        try {
            $master = Master::find($id);
            
            if (!$master) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер не найден'
                ], 404);
            }
            
            $validated = $request->validate([
                'name' => 'sometimes|string|max:100',
                'specialization' => 'sometimes|string|max:100',
                'phone' => 'sometimes|string|max:20',
                'schedule' => 'nullable|array',
            ]);
            
            $master->update($validated);
            
            return response()->json([
                'success' => true,
                'data' => $master,
                'message' => 'Мастер успешно обновлен'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении мастера: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $master = Master::find($id);
            
            if (!$master) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер не найден'
                ], 404);
            }
            
            $master->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Мастер успешно удален'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении мастера: ' . $e->getMessage()
            ], 500);
        }
    }
}