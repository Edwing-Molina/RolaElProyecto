import 'package:flutter/material.dart';
import 'package:json_annotation/json_annotation.dart';
import 'doctor.dart';
import 'clinic.dart';
import 'enum_days.dart';

part 'doctor_work_pattern.g.dart';

@JsonSerializable(explicitToJson: true)
class DoctorWorkPattern {
  @JsonKey(name: 'id')
  final int? id;

  @JsonKey(name: 'doctor_id')
  final int doctorId;

  @JsonKey(name: 'clinic_id')
  final int clinicId;

  @JsonKey(name: 'day_of_week', fromJson: _dayFromJson, toJson: _dayToJson)
  final DayOfWeek dayOfWeek;

  @JsonKey(
    name: 'start_time_pattern',
    fromJson: _timeFromJson,
    toJson: _timeToJson,
  )
  final TimeOfDay startTimePattern;

  @JsonKey(
    name: 'end_time_pattern',
    fromJson: _timeFromJson,
    toJson: _timeToJson,
  )
  final TimeOfDay endTimePattern;

  @JsonKey(name: 'slot_duration_minutes')
  final int slotDurationMinutes;

  @JsonKey(name: 'is_active')
  final bool isActive;

  @JsonKey(
    name: 'start_date_effective',
    fromJson: _dateFromJson,
    toJson: _dateToJson,
  )
  final DateTime startDateEffective;

  @JsonKey(
    name: 'end_date_effective',
    fromJson: _nullableDateFromJson,
    toJson: _nullableDateToJson,
  )
  final DateTime? endDateEffective;

  // Relaciones
  @JsonKey(name: 'doctor')
  final Doctor? doctor;

  @JsonKey(name: 'clinic')
  final Clinic? clinic;

  DoctorWorkPattern({
    this.id,
    required this.doctorId,
    required this.clinicId,
    required this.dayOfWeek,
    required this.startTimePattern,
    required this.endTimePattern,
    required this.slotDurationMinutes,
    required this.isActive,
    required this.startDateEffective,
    this.endDateEffective,
    this.doctor,
    this.clinic,
  });

  static DayOfWeek _dayFromJson(int value) => DayOfWeek.fromValue(value);
  static int _dayToJson(DayOfWeek day) => day.value;

  static TimeOfDay _timeFromJson(String time) {
    final parts = time.split(':');
    return TimeOfDay(hour: int.parse(parts[0]), minute: int.parse(parts[1]));
  }

  static String _timeToJson(TimeOfDay time) {
    return '${time.hour.toString().padLeft(2, '0')}:${time.minute.toString().padLeft(2, '0')}';
  }

  static DateTime _dateFromJson(String date) => DateTime.parse(date);
  static String _dateToJson(DateTime date) =>
      date.toIso8601String().split('T')[0];

  static DateTime? _nullableDateFromJson(String? date) =>
      date != null ? DateTime.parse(date) : null;
  static String? _nullableDateToJson(DateTime? date) =>
      date?.toIso8601String().split('T')[0];

  factory DoctorWorkPattern.fromJson(Map<String, dynamic> json) =>
      _$DoctorWorkPatternFromJson(json);

  Map<String, dynamic> toJson() => _$DoctorWorkPatternToJson(this);
}
