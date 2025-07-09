import 'package:flutter/foundation.dart' show kIsWeb;

class AppConfig {
  static const String environment = 'development';

  // URLs para diferentes plataformas
  static const Map<String, Map<String, String>> platformUrls = {
    'development': {
      // Para desarrollo web (Flutter web)
      'web': 'http://sistema-citas-medicas.test/api',
      // Para desarrollo móvil (Android/iOS)
      'mobile': 'http://192.168.1.177/sistema-citas-medicas/Backend/public/api',
    },
    'production': {
      'web': 'https://servidor-produccion.com/api',
      'mobile': 'https://servidor-produccion.com/api',
    },
  };

  static String get baseUrl {
    final envUrls = platformUrls[environment]!;

    if (kIsWeb) {
      return envUrls['web']!;
    } else {
      return envUrls['mobile']!;
    }
  }

  static const bool debugMode = true;
  static const int connectionTimeout = 30000;
  static const int receiveTimeout = 30000;
}

// URLs de referencia según tu configuración de Laragon:
// - Desarrollo local (artisan serve): http://127.0.0.1:8000/api
// - Laragon virtual host: http://192.168.1.177/sistema-citas-medicas/Backend/public/api
// - Dominio local si configuras: http://sistema-citas-medicas.test/api
// para emi: http://sistema-citas-medicas.test/api
