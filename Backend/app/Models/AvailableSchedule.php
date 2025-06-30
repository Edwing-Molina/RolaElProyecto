<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class AvailableSchedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
    'doctor_id', 
    'clinic_id', 
    'date', 
    'start_time', 
    'end_time', 
    'available'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function cite()
    {
        return $this->hasOne(Appointment::class);
    }
}
