import 'package:flutter/foundation.dart' show kIsWeb;

class AppConfig {
  static const String environment = 'development';

  // URLs para diferentes plataformas
  static const Map<String, Map<String, String>> platformUrls = {
    'development': {
<<<<<<< HEAD
      'web':  'http://192.168.1.65:8000/api',
=======
      'web': 'http://public.test/api',
>>>>>>> eaad6a3cc1f5a4457df096429e600567d531520a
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

//192.168.1.254/sistema-citas-medicas/Backend/public o public.test 192.168.1.233
