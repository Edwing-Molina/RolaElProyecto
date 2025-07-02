<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'appointment_date',
        'status',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

        public function availableSchedule()
    {
        return $this->belongsTo(AvailableSchedule::class, 'available_schedule_id');
    }
}
