# Organización de Widgets - Mejores Prácticas

## Estructura de Carpetas

```
lib/
├── widgets/
│   ├── common/              # Widgets reutilizables globalmente
│   │   ├── custom_button.dart
│   │   ├── custom_text_field.dart
│   │   ├── gradient_background.dart
│   │   ├── logo_section.dart
│   │   └── loading_indicator.dart
│   ├── auth/               # Widgets específicos de autenticación
│   │   └── auth_message_widget.dart
│   ├── appointments/       # Widgets específicos de citas
│   │   └── appointment_card.dart
│   ├── profile/           # Widgets específicos de perfil
│   │   └── profile_avatar.dart
│   └── widgets.dart       # Archivo barrel para exports
```

## Criterios de Organización

### 1. **Widgets Comunes (`common/`)**
- Widgets que se usan en **múltiples pantallas** o **módulos**
- Componentes base como botones, campos de texto, fondos
- Elementos de UI que mantienen consistencia en toda la app

**Ejemplos:**
- `CustomButton` - Usado en login, registro, perfil, etc.
- `CustomTextField` - Usado en todos los formularios
- `GradientBackground` - Usado en pantallas de auth
- `LoadingIndicator` - Usado en cualquier pantalla con carga

### 2. **Widgets Específicos por Funcionalidad**
- Widgets que solo se usan en un **módulo específico**
- Componentes especializados para una funcionalidad particular
- Widgets con lógica específica del dominio

**Ejemplos:**
- `auth/` - Widgets solo para autenticación
- `appointments/` - Widgets solo para citas médicas
- `profile/` - Widgets solo para perfil de usuario

### 3. **Archivo Barrel (`widgets.dart`)**
- Centraliza todos los exports de widgets
- Facilita los imports en las pantallas
- Mantiene organizado el acceso a los widgets

## Ventajas de Esta Organización

### ✅ **Reutilización Eficiente**
- Los widgets comunes se identifican fácilmente
- Evita duplicación de código
- Mantiene consistencia visual

### ✅ **Mantenibilidad**
- Cambios en un widget común se aplican globalmente
- Fácil localización de widgets específicos
- Estructura escalable

### ✅ **Imports Limpios**
```dart
// ❌ Antes (múltiples imports)
import '../../widgets/auth/login_screen/custom_button.dart';
import '../../widgets/auth/login_screen/custom_text_field.dart';
import '../../widgets/auth/login_screen/gradient_background.dart';

// ✅ Después (import único)
import '../../widgets/widgets.dart';
```

### ✅ **Escalabilidad**
- Fácil agregar nuevos módulos
- Estructura clara para nuevos desarrolladores
- Separación de responsabilidades

## Reglas de Uso

### 🔄 **Widgets Reutilizables → `common/`**
Si un widget se usa en **2 o más pantallas/módulos diferentes**, debe ir en `common/`.

### 🎯 **Widgets Específicos → Carpeta del Módulo**
Si un widget solo se usa en **un módulo específico**, debe ir en la carpeta correspondiente.

### 📦 **Siempre Usar el Archivo Barrel**
Importar widgets usando `import '../../widgets/widgets.dart'` en lugar de imports individuales.

### 🔀 **Migración de Widgets**
- Si un widget específico se vuelve reutilizable → Mover a `common/`
- Si un widget común se vuelve específico → Mover a carpeta del módulo

## Ejemplo de Uso

```dart
// En cualquier pantalla
import '../../widgets/widgets.dart';

class LoginScreen extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return GradientBackground(        // Widget común
      child: Column(
        children: [
          LogoSection(),              // Widget común
          CustomTextField(            // Widget común
            hintText: 'Email',
            icon: Icons.email,
            controller: emailController,
          ),
          CustomButton(               // Widget común
            text: 'Iniciar Sesión',
            onPressed: () => login(),
          ),
          AuthMessageWidget(          // Widget específico de auth
            message: 'Error en credenciales',
            isError: true,
          ),
        ],
      ),
    );
  }
}
```

Esta organización garantiza un código **mantenible**, **escalable** y **reutilizable** siguiendo las mejores prácticas de Flutter.
