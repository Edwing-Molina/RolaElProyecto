class AppConfig {
  static const String environment = 'development';
  static const Map<String, String> baseUrls = {
    'development':
        'http://192.168.1.177/sistema-citas-medicas/Backend/public/api',
    'production': 'https://servidor-produccion.com/api',
  };

  static String get baseUrl => baseUrls[environment]!;

  static const bool debugMode = true;

  static const int connectionTimeout = 30000;
  static const int receiveTimeout = 30000;
}
