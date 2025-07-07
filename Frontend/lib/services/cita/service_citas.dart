import 'dart:convert';
import 'package:http/http.dart' as http;
import '../base_service.dart';
import '../auth/auth_service.dart';
import '../service_locator.dart';
import '../../models/models.dart';

class ServiceCitas extends BaseService {
  AuthService get _authService => serviceLocator.get<AuthService>();

  /// Lista las citas según rol (doctor o paciente)
  Future<ApiResponse<List<Appointment>>> listarCitas() async {
    try {
      final token = await _authService.getToken();
      final rol = await _authService.getUserRole();

      if (token == null || rol == null) {
        throw Exception('Sesión no válida');
      }

      String endpoint;
      if (rol == 'doctor') {
        endpoint = '/appointments/doctor';
      } else if (rol == 'patient') {
        endpoint = '/appointments/patient';
      } else {
        throw Exception('Rol no autorizado');
      }

      final url = Uri.parse('${BaseService.baseUrl}$endpoint');

      print('Solicitando citas en: $url para rol: $rol');

      final response = await http.get(url, headers: headersWithAuth(token));

      return handleResponse(
        response,
        (data) {
          final List citasJson = data['citas'] ?? [];
          final citas = citasJson.map((e) => Appointment.fromJson(e)).toList();
          return ApiResponse<List<Appointment>>(
            success: true,
            data: citas,
            message: data['message'] ?? 'Citas obtenidas correctamente',
          );
        },
      );
    } catch (e) {
      throw Exception('Error al listar citas: $e');
    }
  }

  /// Marca una cita como completada
  Future<ApiResponse<void>> completarCita(int appointmentId) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw Exception('Token no disponible');
      }

      final url = Uri.parse('${BaseService.baseUrl}/appointments/complete');

      print('Completando cita $appointmentId en: $url');

      final response = await http.patch(
        url,
        headers: headersWithAuth(token),
        body: json.encode({'appointment_id': appointmentId}),
      );

      return handleResponse(
        response,
        (data) => ApiResponse<void>(
          success: true,
          data: null,
          message: data['message'] ?? 'Cita completada exitosamente',
        ),
      );
    } catch (e) {
      throw Exception('Error al completar cita: $e');
    }
  }
}