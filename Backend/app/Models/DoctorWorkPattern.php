<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
}
