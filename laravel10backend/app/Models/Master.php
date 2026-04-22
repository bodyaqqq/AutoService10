<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Master extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 
        'specialization', 
        'phone', 
        'schedule'
    ];
    
    protected $casts = [
        'schedule' => 'array',
    ];
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    
    public function isAvailable($datetime, $duration)
    {
        $endTime = Carbon::parse($datetime)->copy()->addMinutes($duration);
        
        $conflicting = $this->appointments()
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($datetime, $endTime) {
                $query->whereBetween('appointment_time', [$datetime, $endTime])
                      ->orWhereRaw('DATE_ADD(appointment_time, INTERVAL (SELECT duration_minutes FROM services WHERE id = appointments.service_id) MINUTE) BETWEEN ? AND ?', [$datetime, $endTime]);
            })
            ->exists();
            
        return !$conflicting;
    }
    
    public function getWorkingHoursForDate($date)
    {
        return [
            'start' => '09:00',
            'end' => '18:00'
        ];
    }
}