import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../base_service.dart';
import '../../models/models.dart';

class AuthService extends BaseService {
  static const String _tokenKey = 'auth_token';
  static const String _userKey = 'user_data';

  Future<User> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('${BaseService.baseUrl}/mobile/login'),
        headers: headers,
        body: json.encode({'email': email, 'password': password}),
      );

      final apiResponse = handleResponse<Map<String, dynamic>>(
        response,
        (data) => data,
      );

      final user = User.fromJson(apiResponse['user']);
      final token = apiResponse['token'];

      // Guardar token y datos del usuario
      await _saveAuthData(token, user);

      return user;
    } catch (e) {
      throw Exception('Error al iniciar sesión: ${e.toString()}');
    }
  }

  /// Registra un nuevo usuario
  Future<User> register({
    required String nombre,
    required String email,
    required String password,
    required String rol,
    String? telefono,
    String? cedula,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('${BaseService.baseUrl}/mobile/register'),
        headers: headers,
        body: json.encode({
          'nombre': nombre,
          'email': email,
          'password': password,
          'rol': rol,
          'telefono': telefono,
          'cedula': cedula,
        }),
      );

      final apiResponse = handleResponse<Map<String, dynamic>>(
        response,
        (data) => data,
      );

      final user = User.fromJson(apiResponse['user']);
      final token = apiResponse['token'];

      // Guardar token y datos del usuario
      await _saveAuthData(token, user);

      return user;
    } catch (e) {
      throw Exception('Error al registrar usuario: ${e.toString()}');
    }
  }

  /// Cierra la sesión del usuario
  Future<void> logout() async {
    try {
      final token = await getToken();
      if (token != null) {
        await http.post(
          Uri.parse('${BaseService.baseUrl}/auth/logout'),
          headers: headersWithAuth(token),
        );
      }
    } catch (e) {
      // Ignorar errores de logout del servidor
    } finally {
      // Limpiar datos locales
      await _clearAuthData();
    }
  }

  /// Obtiene el token de autenticación almacenado
  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(_tokenKey);
  }

  /// Obtiene los datos del usuario almacenados
  Future<User?> getCurrentUser() async {
    final prefs = await SharedPreferences.getInstance();
    final userJson = prefs.getString(_userKey);
    if (userJson != null) {
      return User.fromJson(json.decode(userJson));
    }
    return null;
  }

  /// Verifica si el usuario está autenticado
  Future<bool> isAuthenticated() async {
    final token = await getToken();
    return token != null;
  }

  /// Guarda el token y datos del usuario
  Future<void> _saveAuthData(String token, User user) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_tokenKey, token);
    await prefs.setString(_userKey, json.encode(user.toJson()));
  }

  /// Limpia los datos de autenticación
  Future<void> _clearAuthData() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_tokenKey);
    await prefs.remove(_userKey);
  }
}
