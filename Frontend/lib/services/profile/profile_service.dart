import 'dart:convert';
import 'package:http/http.dart' as http;
import '../base_service.dart';
import '../auth/auth_service.dart';
import '../service_locator.dart';
import '../../models/models.dart';

class ProfileService extends BaseService {
  AuthService get _authService => serviceLocator.get<AuthService>();

  Future<ApiResponse<User>> updateProfile(Map<String, dynamic> profileData) async {
    try {
      final token = await _authService.getToken();
      if (token == null) throw Exception('No hay token de autenticación');

      final url = Uri.parse('${BaseService.baseUrl}/me');
      final body = json.encode(profileData);

      final response = await http.put(
        url,
        headers: headersWithAuth(token),
        body: body,
      );

      final responseData = json.decode(response.body);

      if (response.statusCode == 200 && responseData['data'] != null) {
        return ApiResponse<User>(
          success: true,
          data: User.fromJson(responseData['data']),
          message: responseData['message'] ?? 'Perfil actualizado exitosamente',
        );
      } else {
        throw Exception(responseData['message'] ?? 'Error inesperado en la respuesta del backend');
      }
    } catch (e) {
      throw Exception('Error al actualizar perfil: $e');
    }
  }


  Future<ApiResponse<User>> getProfile() async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw Exception('No hay token de autenticación');
      }
  
      final url = Uri.parse('${BaseService.baseUrl}/me');

      final response = await http.get(url, headers: headersWithAuth(token));
  
      return handleResponse(
        response,
        (data) => ApiResponse<User>(
          success: true,
          data: User.fromJson(data['data'] ?? data),
          message: data['message'] ?? 'Perfil obtenido exitosamente',
        ),
      );
    } catch (e) {
      throw Exception('Error al obtener perfil: $e');
    }
  }

  Map<String, dynamic> preparePatientProfileData({
    required DateTime birthDate,
    required String gender,
    required String bloodType,
    required String emergencyContactName,
    required String emergencyContactPhone,
    required String nssNumber,
  }) {
    final Map<String, dynamic> patientData = {
      'birth': birthDate.toIso8601String().split('T')[0],
      'gender': gender,
      'blood_type': bloodType,
      'emergency_contact_name': emergencyContactName,
      'emergency_contact_phone': emergencyContactPhone,
      'nss_number': nssNumber,
    };

    return {'patient': patientData};
  }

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
