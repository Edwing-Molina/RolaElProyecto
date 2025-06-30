<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Appointment extends Model
{
    use SoftDeletes;

    protected $fillable = [
    'patient_id', 
    'available_schedule_id', 
    'status'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function availableSchedule()
    {
        return $this->belongsTo(AvailableSchedule::class);
    }
}
