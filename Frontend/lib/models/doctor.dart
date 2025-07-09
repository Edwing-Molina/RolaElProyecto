import 'package:json_annotation/json_annotation.dart';
import 'user.dart';
import 'specialty.dart';
import 'appointment.dart';
import 'available_schedule.dart';
import 'doctor_clinic_pivot.dart';

part 'doctor.g.dart';

@JsonSerializable(explicitToJson: true)
class Doctor {
  @JsonKey(name: 'id')
  final int? id;

  @JsonKey(name: 'user_id')
  final int userId;

  @JsonKey(name: 'deleted_at')
  final DateTime? deletedAt; // Para SoftDeletes

  // Relaciones
  @JsonKey(name: 'user')
  final User? user;

  @JsonKey(name: 'specialties')
  final List<Specialty>? specialties;

  @JsonKey(name: 'doctor_clinic')
  final List<DoctorClinicPivot>? clinics;

  @JsonKey(name: 'appointments')
  final List<Appointment>? appointments;

  @JsonKey(name: 'available_schedules')
  final List<AvailableSchedule>? availableSchedules;

  @JsonKey(name: 'description')
  final String? description;

  @JsonKey(name: 'license_number')
final String? licenseNumber;

  Doctor({
    this.id,
    required this.userId,
    this.deletedAt,
    this.user,
    this.specialties,
    this.clinics,
    this.appointments,
    this.availableSchedules,
    this.description,
    this.licenseNumber,
  });

  factory Doctor.fromJson(Map<String, dynamic> json) => _$DoctorFromJson(json);
  Map<String, dynamic> toJson() => _$DoctorToJson(this);
}
