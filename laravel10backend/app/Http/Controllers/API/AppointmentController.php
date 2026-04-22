<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Master;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        try {
            $appointments = Appointment::with(['service', 'master'])
                ->orderBy('appointment_time', 'desc')
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $appointments,
                'message' => 'Список записей успешно получен'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении записей: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'service_id' => 'required|exists:services,id',
                'master_id' => 'required|exists:masters,id',
                'client_name' => 'required|string|max:100',
                'client_phone' => 'required|string|max:20',
                'client_car' => 'required|string|max:100',
                'appointment_time' => 'required|date|after:now',
                'notes' => 'nullable|string',
            ]);
            
            // Проверка на свободное время мастера
            $master = Master::find($validated['master_id']);
            $service = Service::find($validated['service_id']);
            $appointmentTime = Carbon::parse($validated['appointment_time']);
            
            if (!$master->isAvailable($appointmentTime, $service->duration_minutes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер занят в это время. Пожалуйста, выберите другое время.'
                ], 422);
            }
            
            $validated['status'] = 'pending';
            $appointment = Appointment::create($validated);
            
            return response()->json([
                'success' => true,
                'data' => $appointment->load(['service', 'master']),
                'message' => 'Запись успешно создана'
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
                'message' => 'Ошибка при создании записи: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id)
    {
        try {
            $appointment = Appointment::with(['service', 'master'])->find($id);
            
            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Запись не найдена'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $appointment,
                'message' => 'Запись успешно найдена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при поиске записи: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, $id)
    {
        try {
            $appointment = Appointment::find($id);
            
            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Запись не найдена'
                ], 404);
            }
            
            $validated = $request->validate([
                'service_id' => 'sometimes|exists:services,id',
                'master_id' => 'sometimes|exists:masters,id',
                'client_name' => 'sometimes|string|max:100',
                'client_phone' => 'sometimes|string|max:20',
                'client_car' => 'sometimes|string|max:100',
                'appointment_time' => 'sometimes|date|after:now',
                'status' => 'sometimes|in:pending,confirmed,completed,cancelled',
                'notes' => 'nullable|string',
            ]);
            
            $appointment->update($validated);
            
            return response()->json([
                'success' => true,
                'data' => $appointment->load(['service', 'master']),
                'message' => 'Запись успешно обновлена'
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
                'message' => 'Ошибка при обновлении записи: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $appointment = Appointment::find($id);
            
            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Запись не найдена'
                ], 404);
            }
            
            $appointment->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Запись успешно удалена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении записи: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Получить свободное время мастера
    public function getAvailableSlots($masterId, $date)
    {
        try {
            $master = Master::find($masterId);
            if (!$master) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер не найден'
                ], 404);
            }
            
            $date = Carbon::parse($date);
            $bookedAppointments = $master->appointments()
                ->whereDate('appointment_time', $date)
                ->where('status', '!=', 'cancelled')
                ->with('service')
                ->get();
            
            $workingHours = $master->getWorkingHoursForDate($date);
            if (!$workingHours) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Мастер не работает в этот день'
                ], 200);
            }
            
            $startHour = (int)explode(':', $workingHours['start'])[0];
            $endHour = (int)explode(':', $workingHours['end'])[0];
            
            $availableSlots = [];
            $currentTime = $date->copy()->setTime($startHour, 0);
            $endTime = $date->copy()->setTime($endHour, 0);
            
            while ($currentTime < $endTime) {
                $isBooked = false;
                foreach ($bookedAppointments as $appointment) {
                    $appointmentStart = $appointment->appointment_time;
                    $appointmentEnd = $appointmentStart->copy()->addMinutes($appointment->service->duration_minutes);
                    
                    if ($currentTime >= $appointmentStart && $currentTime < $appointmentEnd) {
                        $isBooked = true;
                        $currentTime = $appointmentEnd;
                        break;
                    }
                }
                
                if (!$isBooked) {
                    $availableSlots[] = $currentTime->format('H:i');
                    $currentTime->addHour();
                }
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'date' => $date->format('Y-m-d'),
                    'available_slots' => $availableSlots
                ],
                'message' => 'Свободное время успешно получено'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении свободного времени: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // История ремонтов по автомобилю
    public function getCarHistory($carNumber)
    {
        try {
            $history = Appointment::with(['service', 'master'])
                ->where('client_car', 'like', "%{$carNumber}%")
                ->whereIn('status', ['completed'])
                ->orderBy('appointment_time', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $history,
                'message' => 'История ремонтов успешно получена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении истории: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Записи на сегодня
    public function getTodayAppointments()
    {
        try {
            $today = Carbon::today();
            $appointments = Appointment::with(['service', 'master'])
                ->whereDate('appointment_time', $today)
                ->orderBy('appointment_time')
                ->get();
            
            $stats = [
                'total' => $appointments->count(),
                'pending' => $appointments->where('status', 'pending')->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
            ];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'appointments' => $appointments,
                    'statistics' => $stats
                ],
                'message' => 'Записи на сегодня успешно получены'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении записей на сегодня: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Статистика по мастеру
    public function getMasterStats($masterId)
    {
        try {
            $master = Master::find($masterId);
            if (!$master) {
                return response()->json([
                    'success' => false,
                    'message' => 'Мастер не найден'
                ], 404);
            }
            
            $stats = [
                'total_appointments' => $master->appointments()->count(),
                'completed_appointments' => $master->appointments()->where('status', 'completed')->count(),
                'cancelled_appointments' => $master->appointments()->where('status', 'cancelled')->count(),
                'total_revenue' => $master->appointments()
                    ->where('status', 'completed')
                    ->with('service')
                    ->get()
                    ->sum(function($appointment) {
                        return $appointment->service->price;
                    }),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Статистика мастера успешно получена'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении статистики: ' . $e->getMessage()
            ], 500);
        }
    }
}