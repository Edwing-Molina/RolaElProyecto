# Cómo las Vistas Utilizan los Servicios en Flutter

## 1. Patrón Service Locator

### Configuración (service_locator.dart)
```dart
// Acceso global al Service Locator
final ServiceLocator serviceLocator = ServiceLocator();

// Configuración de servicios
Future<void> setupServices() async {
  serviceLocator.registerSingleton<AuthService>(AuthService());
  serviceLocator.registerSingleton<CitaService>(CitaService());
}

// Extensiones para acceso directo
extension ServiceLocatorExtensions on ServiceLocator {
  AuthService get authService => get<AuthService>();
  CitaService get citaService => get<CitaService>();
}
```

### Inicialización (main.dart)
```dart
void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Inicializar servicios antes de ejecutar la app
  await setupServices();
  
  runApp(const MyApp());
}
```

## 2. Uso de Servicios en las Vistas

### Importación
```dart
import '../../services/services.dart';
```

### Acceso a Servicios
```dart
// Obtener el servicio de autenticación
final authService = serviceLocator.authService;

// Obtener el servicio de citas
final citaService = serviceLocator.citaService;
```

## 3. Ejemplo: Pantalla de Login

### Estado y Controladores
```dart
class _ScreenLoginState extends State<ScreenLogin> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _isLoading = false;
  bool _obscurePassword = true;

  @override
  void dispose() {
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }
}
```

### Función de Login
```dart
Future<void> _login() async {
  if (!_formKey.currentState!.validate()) return;

  setState(() {
    _isLoading = true;
  });

  try {
    // Acceder al servicio de autenticación
    final authService = serviceLocator.authService;
    
    // Llamar al método de login
    await authService.login(
      _emailController.text.trim(),
      _passwordController.text,
    );

    // Navegar a la pantalla principal si es exitoso
    if (mounted) {
      context.go('/home');
    }
  } catch (e) {
    // Manejar errores
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error al iniciar sesión: ${e.toString()}'),
          backgroundColor: Colors.red,
        ),
      );
    }
  } finally {
    if (mounted) {
      setState(() {
        _isLoading = false;
      });
    }
  }
}
```

## 4. Ejemplos de Uso en Otras Pantallas

### Pantalla de Perfil
```dart
class ScreenProfile extends StatefulWidget {
  @override
  _ScreenProfileState createState() => _ScreenProfileState();
}

class _ScreenProfileState extends State<ScreenProfile> {
  User? currentUser;
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    try {
      final authService = serviceLocator.authService;
      final user = await authService.getCurrentUser();
      
      setState(() {
        currentUser = user;
        isLoading = false;
      });
    } catch (e) {
      setState(() {
        isLoading = false;
      });
      // Manejar error
    }
  }

  Future<void> _logout() async {
    try {
      final authService = serviceLocator.authService;
      await authService.logout();
      
      if (mounted) {
        context.go('/login');
      }
    } catch (e) {
      // Manejar error
    }
  }
}
```

### Pantalla de Citas
```dart
class ScreenCitas extends StatefulWidget {
  @override
  _ScreenCitasState createState() => _ScreenCitasState();
}

class _ScreenCitasState extends State<ScreenCitas> {
  List<Appointment> appointments = [];
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadAppointments();
  }

  Future<void> _loadAppointments() async {
    try {
      final citaService = serviceLocator.citaService;
      final userAppointments = await citaService.getAppointments();
      
      setState(() {
        appointments = userAppointments;
        isLoading = false;
      });
    } catch (e) {
      setState(() {
        isLoading = false;
      });
      // Manejar error
    }
  }

  Future<void> _createAppointment(Appointment appointment) async {
    try {
      final citaService = serviceLocator.citaService;
      await citaService.createAppointment(appointment);
      
      // Recargar lista de citas
      await _loadAppointments();
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Cita creada exitosamente')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error al crear cita: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }
}
```

## 5. Buenas Prácticas

### 1. Verificación de Widget Montado
```dart
// Siempre verificar si el widget está montado antes de actualizar el estado
if (mounted) {
  setState(() {
    // Actualizar estado
  });
}
```

### 2. Manejo de Errores
```dart
try {
  // Operación con servicio
} catch (e) {
  // Manejar error apropiadamente
  if (mounted) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text('Error: ${e.toString()}')),
    );
  }
}
```

### 3. Limpieza de Recursos
```dart
@override
void dispose() {
  _controller.dispose();
  super.dispose();
}
```

### 4. Estados de Carga
```dart
class _MyWidgetState extends State<MyWidget> {
  bool isLoading = false;

  Future<void> _performOperation() async {
    setState(() {
      isLoading = true;
    });

    try {
      // Operación
    } finally {
      if (mounted) {
        setState(() {
          isLoading = false;
        });
      }
    }
  }
}
```

## 6. Ventajas de Este Patrón

### 1. Centralización
- Todos los servicios están registrados en un lugar
- Acceso consistente desde cualquier parte de la app

### 2. Testabilidad
- Fácil de mockear servicios para pruebas
- Inyección de dependencias simplificada

### 3. Mantenibilidad
- Cambios en servicios no afectan las vistas
- Separación clara de responsabilidades

### 4. Escalabilidad
- Fácil agregar nuevos servicios
- Reutilización de servicios en múltiples vistas

## 7. Estructura de Carpetas Recomendada

```
lib/
├── services/
│   ├── service_locator.dart
│   ├── services.dart
│   ├── auth/
│   │   └── auth_service.dart
│   └── cita/
│       └── cita_service.dart
├── screens/
│   ├── auth/
│   │   ├── login_screen.dart
│   │   └── register_screen.dart
│   ├── profile/
│   │   └── profile_screen.dart
│   └── citas/
│       ├── citas_screen.dart
│       └── crear_cita_screen.dart
└── models/
    ├── user.dart
    ├── appointment.dart
    └── api_response.dart
```

Este patrón asegura que las vistas permanezcan limpias y enfocadas en la presentación, mientras que toda la lógica de negocio se maneja en los servicios.
