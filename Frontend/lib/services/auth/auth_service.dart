import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../base_service.dart';
import '../../models/models.dart';

class AuthService extends BaseService {
  static const String _tokenKey = 'auth_token';
  static const String _userKey = 'user_data';
  static const String _roleKey = 'user_role';

  Future<User> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('${BaseService.baseUrl}/mobile/login'),
        headers: headers,
        body: json.encode({
          'email': email,
          'password': password,
          'device_name': 'mobile_app',
        }),
      );

      final apiResponse = handleResponse<Map<String, dynamic>>(
        response,
        (data) => data,
      );

      // Verificar si la respuesta contiene los datos del usuario
      User? user;
      if (apiResponse.containsKey('user')) {
        user = User.fromJson(apiResponse['user']);
      } else {
        // Si no hay datos del usuario, crear un usuario temporal
        user = User(id: 0, name: 'Usuario', email: email);
      }

      final token = apiResponse['token'];
      final role = apiResponse['role'];

      await _saveAuthData(token, user, role);

      return user;
    } catch (e) {
      print('Error detallado en login: $e');
      throw Exception('Error al iniciar sesión: ${e.toString()}');
    }
  }

  Future<User> register({
    required String nombre,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? telefono,
    String? cedula,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('${BaseService.baseUrl}/register'),
        headers: headers,
        body: json.encode({
          'name': nombre,
          'phone': telefono,
          'email': email,
          'password': password,
          "password_confirmation": passwordConfirmation,
        }),
      );

      final apiResponse = handleResponse<Map<String, dynamic>>(
        response,
        (data) => data,
      );

      final user = User.fromJson(apiResponse['user']);
      final token = apiResponse['token'];
      final role = apiResponse['role'];

      await _saveAuthData(token, user, role);

      return user;
    } catch (e) {
      throw Exception('Error al registrar usuario: ${e.toString()}');
    }
  }

  Future<void> logout() async {
    try {
      final token = await getToken();
      if (token != null) {
        await http.post(
          Uri.parse('${BaseService.baseUrl}/logout'),
          headers: headersWithAuth(token),
        );
      }
    } catch (e) {
      throw Exception('Error al cerrar sesión: ${e.toString()}');
    } finally {
      await _clearAuthData();
    }
  }

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(_tokenKey);
  }

  Future<User?> getCurrentUser() async {
    final prefs = await SharedPreferences.getInstance();
    final userJson = prefs.getString(_userKey);
    if (userJson != null) {
      return User.fromJson(json.decode(userJson));
    }
    return null;
  }

  Future<String?> getUserRole() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(_roleKey);
  }

  Future<bool> isAuthenticated() async {
    final token = await getToken();
    return token != null;
  }

  Future<void> _saveAuthData(String token, User user, String role) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_tokenKey, token);
    await prefs.setString(_userKey, json.encode(user.toJson()));
    await prefs.setString(_roleKey, role);
  }

  Future<void> _clearAuthData() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_tokenKey);
    await prefs.remove(_userKey);
    await prefs.remove(_roleKey);
  }
}
