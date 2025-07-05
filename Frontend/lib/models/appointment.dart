import 'package:json_annotation/json_annotation.dart';
import 'patient.dart';
import 'doctor.dart';
import 'available_schedule.dart';

part 'appointment.g.dart';

@JsonSerializable(explicitToJson: true) // Para relaciones anidadas
class Appointment {
  @JsonKey(name: 'id')
  final int? id;

  @JsonKey(name: 'doctor_id')
  final int doctorId;

  @JsonKey(name: 'patient_id')
  final int patientId;

  @JsonKey(name: 'appointment_date')
  final DateTime appointmentDate;

  @JsonKey(name: 'status')
  final String status;

  // Relaciones
  @JsonKey(name: 'patient')
  final Patient? patient;

  @JsonKey(name: 'doctor')
  final Doctor? doctor;

  @JsonKey(name: 'available_schedule')
  final AvailableSchedule? availableSchedule;

  Appointment({
    this.id,
    required this.doctorId,
    required this.patientId,
    required this.appointmentDate,
    required this.status,
    this.patient,
    this.doctor,
    this.availableSchedule,
  });

  factory Appointment.fromJson(Map<String, dynamic> json) =>
      _$AppointmentFromJson(json);
  Map<String, dynamic> toJson() => _$AppointmentToJson(this);
}
