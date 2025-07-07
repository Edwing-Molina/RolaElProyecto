import 'dart:convert';
import 'package:http/http.dart' as http;
import '../base_service.dart';
import '../auth/auth_service.dart';
import '../service_locator.dart';
import '../../models/models.dart';

class ProfileService extends BaseService {
  AuthService get _authService => serviceLocator.get<AuthService>();

  Future<ApiResponse<User>> updateProfile(
    Map<String, dynamic> profileData,
  ) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw Exception('No hay token de autenticación');
      }

      final url = Uri.parse('${BaseService.baseUrl}/me');

      print('Actualizando perfil en: $url');
      print('Datos a enviar: ${json.encode(profileData)}');

      final response = await http.put(
        url,
        headers: headersWithAuth(token),
        body: json.encode(profileData),
      );

      return handleResponse(
        response,
        (data) => ApiResponse<User>(
          success: true,
          data: User.fromJson(data['user'] ?? data),
          message: data['message'] ?? 'Perfil actualizado exitosamente',
        ),
      );
    } catch (e) {
      throw Exception('Error al actualizar perfil: $e');
    }
  }

  /// Obtiene el perfil del usuario autenticado
  /// Endpoint: GET /api/me
  Future<ApiResponse<User>> getProfile() async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw Exception('No hay token de autenticación');
      }

      final url = Uri.parse('${BaseService.baseUrl}/me');

      print('Obteniendo perfil en: $url');

      final response = await http.get(url, headers: headersWithAuth(token));

      return handleResponse(
        response,
        (data) => ApiResponse<User>(
          success: true,
          data: User.fromJson(data['user'] ?? data),
          message: data['message'] ?? 'Perfil obtenido exitosamente',
        ),
      );
    } catch (e) {
      throw Exception('Error al obtener perfil: $e');
    }
  }

  /// Prepara los datos para actualizar un perfil de paciente
  Map<String, dynamic> preparePatientProfileData({
    String? name,
    String? email,
    String? phone,
    DateTime? birthDate,
    String? gender,
    String? bloodType,
    String? emergencyContactName,
    String? emergencyContactPhone,
    String? nssNumber,
  }) {
    final Map<String, dynamic> data = {};

    // Datos del usuario (tabla users)
    if (name != null) data['name'] = name;
    if (email != null) data['email'] = email;
    if (phone != null) data['phone'] = phone;

    // Datos específicos del paciente (tabla patients) en la estructura correcta
    final Map<String, dynamic> patientData = {};
    if (birthDate != null)
      patientData['birth'] = birthDate.toIso8601String().split('T')[0];
    if (gender != null) patientData['gender'] = gender;
    if (bloodType != null) patientData['blood_type'] = bloodType;
    if (emergencyContactName != null)
      patientData['emergency_contact_name'] = emergencyContactName;
    if (emergencyContactPhone != null)
      patientData['emergency_contact_phone'] = emergencyContactPhone;
    if (nssNumber != null) patientData['nss_number'] = nssNumber;

    // Solo agregar el objeto patient si tiene datos
    if (patientData.isNotEmpty) {
      data['patient'] = patientData;
    }

    return data;
  }

  /// Prepara los datos para actualizar un perfil de doctor
  Map<String, dynamic> prepareDoctorProfileData({
    String? name,
    String? email,
    String? phone,
    String? licenseNumber,
    String? biography,
    List<int>? specialtyIds,
    List<int>? clinicIds,
  }) {
    final Map<String, dynamic> data = {};

    // Datos del usuario (tabla users)
    if (name != null) data['name'] = name;
    if (email != null) data['email'] = email;
    if (phone != null) data['phone'] = phone;

    // Datos específicos del doctor
    if (licenseNumber != null) data['license_number'] = licenseNumber;
    if (biography != null) data['biography'] = biography;
    if (specialtyIds != null) data['specialty_ids'] = specialtyIds;
    if (clinicIds != null) data['clinic_ids'] = clinicIds;

    return data;
  }
}
