<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Doctor extends Model
{

    use SoftDeletes;
    protected $fillable = ['user_id'];

    public function user() { 
        return $this->belongsTo(User::class); 
    }

    public function specialtys() { 
        return $this->belongsToMany(Specialty::class, 'doctor_specialty'); 
    }

    public function clinics() { 
        return $this->belongsToMany(Clinic::class, 'doctor_clinic')->withPivot('office_number'); 
    }

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }

    public function availableSchedules() {
        return $this->hasMany(AvailableSchedule::class);
    }

    public function isAvailable(Carbon $requestedDateTime, int $specialtyId): bool
    {
        $hasAvailableSchedule = $this->availableSchedules()
                                     ->where('date', $requestedDateTime->toDateString())
                                     ->where('start_time', $requestedDateTime->format('H:i:s')) 
                                     ->where('available', true)
                                     ->exists();

        if (!$hasAvailableSchedule) {
            return false; 
        }


        $existingAppointment = Appointment::whereHas('availableSchedule', function ($query) use ($requestedDateTime, $specialtyId, $hasAvailableSchedule) {
                                  $query->where('doctor_id', $this->id) 
                                        ->where('date', $requestedDateTime->toDateString())
                                        ->where('start_time', $requestedDateTime->format('H:i:s'));
                               })
                               ->whereIn('status', ['pending', 'confirmed'])
                               ->exists();


        if ($existingAppointment) {
            return false; 
        }

        return true;
    }
    
    public function setLicenseNumberAttribute($value)
    {
        $this->attributes['license_number'] = hash('sha256', $value);
    }

    public static function filter($filters, $perPage = 10)
    {
        $query = self::with(['user', 'specialtys', 'clinics']);

        if (isset($filters['id']) && is_numeric($filters['id'])) {
            $query->where('id', '=', $filters['id']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if (isset($filters['specialty_id'])) {
            $query->whereHas('specialtys', function ($q) use ($filters) {
                $q->where('id', $filters['specialty_id']);
            });
        }

        if (isset($filters['clinic_id'])) {
            $query->whereHas('clinics', function ($q) use ($filters) {
                $q->where('id', $filters['clinic_id']);
            });
        }

        return $query->paginate($perPage);
    }
}
