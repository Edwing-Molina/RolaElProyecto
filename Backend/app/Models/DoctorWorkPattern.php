<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\DayOfWeek;

class DoctorWorkPattern extends Model
{
    protected $fillable = [
    'doctor_id', 
    'clinic_id', 
    'day_of_week', 
    'start_time_pattern', 
    'end_time_pattern', 
    'slot_duration_minutes', 
    'is_active', 
    'start_date_effective', 
    'end_date_effective'];

    protected $casts = [
        'day_of_week' => DayOfWeek::class, 
        'start_time_pattern' => 'datetime',
        'end_time_pattern' => 'datetime',   
        'is_active' => 'boolean',
        'start_date_effective' => 'date',
        'end_date_effective' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
}
