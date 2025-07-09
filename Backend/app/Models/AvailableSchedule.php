<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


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

    public static function generateSchedules(Carbon $startDate, Carbon $endDate, $doctorId)
    {
        $workPatterns = DoctorWorkPattern::where('is_active', true)
            ->where('doctor_id', $doctorId)
            ->get();

        $daysMap = [
            'Monday' => 'Lunes',
            'Tuesday' => 'Martes',
            'Wednesday' => 'Miércoles',
            'Thursday' => 'Jueves',
            'Friday' => 'Viernes',
            'Saturday' => 'Sábado',
            'Sunday' => 'Domingo',
        ];

        foreach ($workPatterns as $pattern) {
            $currentDate = $startDate->copy();

            while ($currentDate <= $endDate) {
                $currentDaySpanish = $daysMap[$currentDate->format('l')] ?? null;

                if ($currentDaySpanish === $pattern->day_of_week) {
                    $slotStart = Carbon::instance($pattern->start_time_pattern);
                    $endTime = Carbon::instance($pattern->end_time_pattern);

                    while ($slotStart->lt($endTime)) {
                        $slotEnd = $slotStart->copy()->addMinutes($pattern->slot_duration_minutes);

                        AvailableSchedule::firstOrCreate([
                            'doctor_id' => $pattern->doctor_id,
                            'clinic_id' => $pattern->clinic_id,
                            'date' => $currentDate->toDateString(),
                            'start_time' => $slotStart->format('H:i:s'),
                        ], [
                            'end_time' => $slotEnd->format('H:i:s'),
                            'available' => true,
                        ]);

                        $slotStart->addMinutes($pattern->slot_duration_minutes);
                    }
                }

                $currentDate->addDay();
            }
        }
    }

    public static function filter($filters)
    {
        $query = self::query()->where('available', true);

        if (isset($filters['doctor_id'])) {
            $query->where('doctor_id', $filters['doctor_id']);
        }

        if (isset($filters['specialty_id'])) {
            $query->whereHas('doctor.specialtys', function ($q) use ($filters) {
                $q->where('id', $filters['specialty_id']);
            });
        }

        if (isset($filters['clinic_id'])) {
            $query->whereHas('doctor.clinics', function ($q) use ($filters) {
                $q->where('id', $filters['clinic_id']);
            });
        }

        if (isset($filters['schedule_id'])) {
            $query->where('id', $filters['schedule_id']);
        }

        if (isset($filters['from_date'])) {
            $query->where('date', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->where('date', '<=', $filters['to_date']);
        }

        return $query->orderBy('date')->orderBy('start_time')->get();
    }
}
