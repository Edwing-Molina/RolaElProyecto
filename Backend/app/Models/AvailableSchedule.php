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

        Log::info('Work patterns retrieved', ['count' => $workPatterns->count(), 'doctor_id' => $doctorId]);

        foreach ($workPatterns as $pattern) {
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                if ($currentDate->dayOfWeek === $pattern->day_of_week->value) {
                    Log::info('Generating schedules for date', ['date' => $currentDate->toDateString(), 'pattern_id' => $pattern->id]);

                    $slotStart = Carbon::parse($pattern->start_time_pattern); // Inicio del horario laboral
                    $endTime = Carbon::parse($pattern->end_time_pattern); // Fin del horario laboral

                    while ($slotStart->lt($endTime)) {
                        $slotEnd = $slotStart->copy()->addMinutes($pattern->slot_duration_minutes); // Duración definida por el patrón

                        if (!self::scheduleExists($doctorId, $pattern->clinic_id, $currentDate->toDateString(), $slotStart->format('H:i:s'))) {
                            self::create([
                                'doctor_id' => $doctorId,
                                'clinic_id' => $pattern->clinic_id,
                                'date' => $currentDate->toDateString(),
                                'start_time' => $slotStart->format('H:i:s'),
                                'end_time' => $slotEnd->format('H:i:s'),
                                'available' => true,
                            ]);

                            Log::info('Schedule created', [
                                'doctor_id' => $doctorId,
                                'clinic_id' => $pattern->clinic_id,
                                'date' => $currentDate->toDateString(),
                                'start_time' => $slotStart->format('H:i:s'),
                                'end_time' => $slotEnd->format('H:i:s'),
                            ]);
                        } else {
                            Log::info('Schedule already exists', [
                                'doctor_id' => $doctorId,
                                'clinic_id' => $pattern->clinic_id,
                                'date' => $currentDate->toDateString(),
                                'start_time' => $slotStart->format('H:i:s'),
                            ]);
                        }

                        $slotStart->addMinutes($pattern->slot_duration_minutes);
                    }
                }

                $currentDate->addDay();
            }
        }
    }

    private static function generateDailySchedules($pattern, Carbon $date)
    {
        $slotStart = Carbon::parse($pattern->start_time_pattern);
        $endTime = Carbon::parse($pattern->end_time_pattern);

        while ($slotStart->lt($endTime)) {
            $slotEnd = $slotStart->copy()->addMinutes($pattern->slot_duration_minutes);

            if (!self::scheduleExists($pattern->doctor_id, $pattern->clinic_id, $date->toDateString(), $slotStart->format('H:i:s'))) {
                self::create([
                    'doctor_id' => $pattern->doctor_id,
                    'clinic_id' => $pattern->clinic_id,
                    'date' => $date->toDateString(),
                    'start_time' => $slotStart->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                    'available' => true,
                ]);
            }

            $slotStart->addMinutes($pattern->slot_duration_minutes);
        }
    }

    public static function scheduleExists($doctorId, $clinicId, $date, $startTime)
    {
        return self::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('date', $date)
            ->where('start_time', $startTime)
            ->exists();
    }
}
