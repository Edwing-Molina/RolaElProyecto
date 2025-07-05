// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'patient.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

Patient _$PatientFromJson(Map<String, dynamic> json) => Patient(
  id: (json['id'] as num?)?.toInt(),
  userId: (json['user_id'] as num).toInt(),
  birth: Patient._dateFromJson(json['birth'] as String),
  deletedAt: Patient._nullableDateFromJson(json['deleted_at'] as String?),
  user:
      json['user'] == null
          ? null
          : User.fromJson(json['user'] as Map<String, dynamic>),
);

Map<String, dynamic> _$PatientToJson(Patient instance) => <String, dynamic>{
  'id': instance.id,
  'user_id': instance.userId,
  'birth': Patient._dateToJson(instance.birth),
  'deleted_at': Patient._nullableDateToJson(instance.deletedAt),
  'user': instance.user?.toJson(),
};
