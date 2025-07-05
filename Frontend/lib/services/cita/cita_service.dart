import 'dart:convert';
import 'package:http/http.dart' as http;
import '../base_service.dart';
import '../auth/auth_service.dart';
import '../../models/models.dart';

/// Servicio para manejar las citas médicas
class CitaService extends BaseService {
  final AuthService _authService = AuthService();

  /// Obtiene todas las citas del usuario autenticado
  Future<List<Cita>> getCitas() async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/citas'),
        headers: headersWithAuth(token),
      );

      return handleListResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener citas: ${e.toString()}');
    }
  }

  /// Obtiene una cita por su ID
  Future<Cita> getCitaById(int id) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/citas/$id'),
        headers: headersWithAuth(token),
      );

      return handleResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener cita: ${e.toString()}');
    }
  }

  /// Crea una nueva cita
  Future<Cita> createCita(CreateCitaRequest request) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.post(
        Uri.parse('${BaseService.baseUrl}/citas'),
        headers: headersWithAuth(token),
        body: json.encode(request.toJson()),
      );

      return handleResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al crear cita: ${e.toString()}');
    }
  }

  /// Actualiza una cita existente
  Future<Cita> updateCita(int id, UpdateCitaRequest request) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.put(
        Uri.parse('${BaseService.baseUrl}/citas/$id'),
        headers: headersWithAuth(token),
        body: json.encode(request.toJson()),
      );

      return handleResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al actualizar cita: ${e.toString()}');
    }
  }

  /// Cancela una cita
  Future<void> cancelCita(int id) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.put(
        Uri.parse('${BaseService.baseUrl}/citas/$id/cancel'),
        headers: headersWithAuth(token),
      );

      if (response.statusCode != 200) {
        throw Exception('Error al cancelar cita');
      }
    } catch (e) {
      throw Exception('Error al cancelar cita: ${e.toString()}');
    }
  }

  /// Elimina una cita
  Future<void> deleteCita(int id) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.delete(
        Uri.parse('${BaseService.baseUrl}/citas/$id'),
        headers: headersWithAuth(token),
      );

      if (response.statusCode != 200) {
        throw Exception('Error al eliminar cita');
      }
    } catch (e) {
      throw Exception('Error al eliminar cita: ${e.toString()}');
    }
  }

  /// Obtiene citas por paciente
  Future<List<Cita>> getCitasByPaciente(int pacienteId) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/citas/paciente/$pacienteId'),
        headers: headersWithAuth(token),
      );

      return handleListResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener citas del paciente: ${e.toString()}');
    }
  }

  /// Obtiene citas por médico
  Future<List<Cita>> getCitasByMedico(int medicoId) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/citas/medico/$medicoId'),
        headers: headersWithAuth(token),
      );

      return handleListResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener citas del médico: ${e.toString()}');
    }
  }

  /// Obtiene citas por fecha
  Future<List<Cita>> getCitasByFecha(DateTime fecha) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final fechaString = fecha.toIso8601String().split('T')[0];
      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/citas/fecha/$fechaString'),
        headers: headersWithAuth(token),
      );

      return handleListResponse<Cita>(response, (data) => Cita.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener citas por fecha: ${e.toString()}');
    }
  }

  /// Obtiene médicos disponibles
  Future<List<User>> getMedicosDisponibles() async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final response = await http.get(
        Uri.parse('${BaseService.baseUrl}/users/medicos'),
        headers: headersWithAuth(token),
      );

      return handleListResponse<User>(response, (data) => User.fromJson(data));
    } catch (e) {
      throw Exception('Error al obtener médicos: ${e.toString()}');
    }
  }

  /// Obtiene horarios disponibles de un médico en una fecha específica
  Future<List<String>> getHorariosDisponibles(
    int medicoId,
    DateTime fecha,
  ) async {
    try {
      final token = await _authService.getToken();
      if (token == null) {
        throw UnauthorizedException('Token no encontrado');
      }

      final fechaString = fecha.toIso8601String().split('T')[0];
      final response = await http.get(
        Uri.parse(
          '${BaseService.baseUrl}/citas/horarios-disponibles/$medicoId/$fechaString',
        ),
        headers: headersWithAuth(token),
      );

      return handleListResponse<String>(
        response,
        (data) => data['hora'] as String,
      );
    } catch (e) {
      throw Exception('Error al obtener horarios disponibles: ${e.toString()}');
    }
  }
}
