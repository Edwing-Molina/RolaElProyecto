import 'package:flutter/foundation.dart' show kIsWeb;

class AppConfig {
  static const String environment = 'development';
<<<<<<< HEAD

  // URLs para diferentes plataformas
  static const Map<String, Map<String, String>> platformUrls = {
    'development': {
      'web': 'http://sistema-citas-medicas.test/api',
      'mobile': 'http://192.168.1.177/sistema-citas-medicas/Backend/public/api',
    },
    'production': {
      'web': 'https://servidor-produccion.com/api',
      'mobile': 'https://servidor-produccion.com/api',
    },
=======
  static const Map<String, String> baseUrls = {
    'development': 'http://public.test/api',
    'production': 'https://servidor-produccion.com/api',
>>>>>>> 82f90d1 (fix: actualizacion de citas para doctores y pacientes)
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
<<<<<<< HEAD
=======
//192.168.1.254/sistema-citas-medicas/Backend/public o public.test 192.168.1.233
>>>>>>> 82f90d1 (fix: actualizacion de citas para doctores y pacientes)
