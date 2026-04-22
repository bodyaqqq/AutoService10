<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        try {
            $services = Service::all();
            return response()->json([
                'success' => true,
                'data' => $services,
                'message' => 'Список услуг успешно получен'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении услуг: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'duration_minutes' => 'required|integer|min:5|max:480',
            ]);
            
            $service = Service::create($validated);
            
            return response()->json([
                'success' => true,
                'data' => $service,
                'message' => 'Услуга успешно создана'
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
                'message' => 'Ошибка при создании услуги: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id)
    {
        try {
            $service = Service::with('appointments')->find($id);
            
            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Услуга не найдена'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $service,
                'message' => 'Услуга успешно найдена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при поиске услуги: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, $id)
    {
        try {
            $service = Service::find($id);
            
            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Услуга не найдена'
                ], 404);
            }
            
            $validated = $request->validate([
                'name' => 'sometimes|string|max:100',
                'description' => 'nullable|string',
                'price' => 'sometimes|numeric|min:0',
                'duration_minutes' => 'sometimes|integer|min:5|max:480',
            ]);
            
            $service->update($validated);
            
            return response()->json([
                'success' => true,
                'data' => $service,
                'message' => 'Услуга успешно обновлена'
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
                'message' => 'Ошибка при обновлении услуги: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $service = Service::find($id);
            
            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Услуга не найдена'
                ], 404);
            }
            
            $service->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Услуга успешно удалена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении услуги: ' . $e->getMessage()
            ], 500);
        }
    }
}