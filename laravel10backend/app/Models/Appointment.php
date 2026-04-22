<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'service_id', 
        'master_id', 
        'client_name', 
        'client_phone',
        'client_car', 
        'appointment_time', 
        'status', 
        'notes'
    ];
    
    protected $casts = [
        'appointment_time' => 'datetime',
    ];
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
    public function master()
    {
        return $this->belongsTo(Master::class);
    }
    
    public function getFormattedDateTimeAttribute()
    {
        return $this->appointment_time->format('d.m.Y H:i');
    }
    
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    public function scopeToday($query)
    {
        return $query->whereDate('appointment_time', Carbon::today());
    }
}