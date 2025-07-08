import 'auth/auth_service.dart';
import 'profile/profile_service.dart';

class ServiceLocator {
  static final ServiceLocator _instance = ServiceLocator._internal();
  factory ServiceLocator() => _instance;
  ServiceLocator._internal();

  final Map<Type, dynamic> _services = {};

  get busquedaService => null;

  get specialtyService => null;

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

/// Aqui se inicializan todos los servicios de la aplicación para que puedan ser utilizados en cualquier parte de la app.
Future<void> setupServices() async {
  serviceLocator.registerSingleton<AuthService>(AuthService());
  serviceLocator.registerSingleton<ProfileService>(ProfileService());
}

extension ServiceLocatorExtensions on ServiceLocator {
  AuthService get authService => get<AuthService>();
  ProfileService get profileService => get<ProfileService>();
}
