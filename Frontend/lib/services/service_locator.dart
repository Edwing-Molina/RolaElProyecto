import 'auth/auth_service.dart';
import 'cita/cita_service.dart';

class ServiceLocator {
  static final ServiceLocator _instance = ServiceLocator._internal();
  factory ServiceLocator() => _instance;
  ServiceLocator._internal();

  final Map<Type, dynamic> _services = {};

  void registerSingleton<T>(T service) {
    _services[T] = service;
  }

  T get<T>() {
    final service = _services[T];
    if (service == null) {
      throw Exception(
        'Service of type $T not found. Did you forget to register it?',
      );
    }
    return service as T;
  }

  bool isRegistered<T>() {
    return _services.containsKey(T);
  }

  void reset() {
    _services.clear();
  }
}

final ServiceLocator serviceLocator = ServiceLocator();

/// Aqui se inicializan todos los servicios de la aplicación
Future<void> setupServices() async {
  serviceLocator.registerSingleton<AuthService>(AuthService());
  serviceLocator.registerSingleton<CitaService>(CitaService());

  // Pueden registrar más servicios aquí
}

/// Acceso a los servicios registrados
extension ServiceLocatorExtensions on ServiceLocator {
  AuthService get authService => get<AuthService>();
  CitaService get citaService => get<CitaService>();
}
