<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Doctor extends Model
{

    use SoftDeletes;
    protected $fillable = ['user_id'];

    public function user() { 
        return $this->belongsTo(User::class); 
    }

    public function specialties() { 
        return $this->belongsToMany(Specialty::class, 'doctor_specialty'); 
    }

    public function clinics() { 
        return $this->belongsToMany(Clinic::class, 'doctor_clinic')->withPivot('office_number'); 
    }

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }

}
