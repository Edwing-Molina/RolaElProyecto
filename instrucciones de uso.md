# Sistema de Citas Médicas - Instrucciones de Instalación

Este proyecto está compuesto por un **Backend en Laravel** y un **Frontend en Flutter**. Sigue estas instrucciones para configurar el entorno de desarrollo.

## 📋 Prerrequisitos

### Backend (Laravel)
- **PHP** >= 8.1
- **Composer**
- **MySQL** o **SQLite**
- **Node.js** (opcional, para compilar assets)

### Frontend (Flutter)
- **Flutter SDK** >= 3.0
- **Dart** >= 3.0
- **Android Studio** (para desarrollo Android)
- **Xcode** (para desarrollo iOS - solo macOS)
- **VS Code** con extensiones de Flutter/Dart

## 🚀 Instalación

### 1. Clonar el Repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd sistema-citas-medicas
```

### 2. Configurar el Backend (Laravel)

#### 2.1 Instalar Dependencias
```bash
cd Backend
composer install
```

#### 2.2 Configurar Variables de Entorno
```bash
# Copiar el archivo de ejemplo para el backend
cp .env.example .env

# Generar la clave de aplicación
php artisan key:generate
```

#### 2.3 Configurar Base de Datos
Edita el archivo `.env` con tus credenciales de base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_citas_medicas
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

**Para SQLite (desarrollo local):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

#### 2.4 Ejecutar Migraciones y Seeders
```bash
# Crear la base de datos SQLite (si usas SQLite)
touch database/database.sqlite

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (opcional)
php artisan db:seed
```

#### 2.5 Configurar Storage
```bash
php artisan storage:link
```

#### 2.6 Instalar Laravel Sanctum (si no está configurado)
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. Configurar el Frontend (Flutter)

#### 3.1 Navegar al directorio Frontend
```bash
cd ../Frontend
```

#### 3.2 Instalar Dependencias
```bash
flutter pub get
```

#### 3.3 Configurar la URL del Backend
Edita el archivo de configuración para apuntar a tu backend local:

```dart
// lib/services/api_service.dart (o archivo similar)
const String baseUrl = 'http://127.0.0.1:8000/api';
```

#### 3.4 Generar Archivos (si es necesario)
```bash
# Si hay archivos generados
flutter packages pub run build_runner build
```

## 🏃‍♂️ Ejecutar la Aplicación

### Iniciar el Backend
```bash
cd Backend
php artisan serve
```
El backend estará disponible en: `http://127.0.0.1:8000`

### Iniciar el Frontend

#### Opción 1: Desarrollo Web
```bash
cd Frontend
flutter run -d chrome
```

#### Opción 2: Desarrollo Android
```bash
cd Frontend
flutter run -d android
```

#### Opción 3: Desarrollo iOS (solo macOS)
```bash
cd Frontend
flutter run -d ios
```

## 🔧 Configuración Adicional

### Backend - Configurar CORS
Si tienes problemas de CORS, verifica la configuración en `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['http://localhost:3000', 'http://127.0.0.1:3000'],
```

### Frontend - Configurar Permisos Android
Si desarrollas para Android, asegúrate de que `android/app/src/main/AndroidManifest.xml` tenga los permisos necesarios:

```xml
<uses-permission android:name="android.permission.INTERNET" />
<uses-permission android:name="android.permission.ACCESS_NETWORK_STATE" />
```

## 📁 Estructura del Proyecto

```
sistema-citas-medicas/
├── Backend/                 # API Laravel
│   ├── app/
│   ├── database/
│   ├── routes/
│   └── .env.example
├── Frontend/               # App Flutter
│   ├── lib/
│   ├── android/
│   ├── ios/
│   └── pubspec.yaml
└── Documentation/          # Documentación
```

## 🐛 Solución de Problemas Comunes

### Error: "Class 'App\Models\User' not found"
```bash
cd Backend
composer dump-autoload
```

### Error: "Target class does not exist"
```bash
cd Backend
php artisan config:cache
php artisan route:cache
```

### Flutter: Error de dependencias
```bash
cd Frontend
flutter clean
flutter pub get
```

### Base de datos bloqueada (SQLite)
```bash
cd Backend
php artisan migrate:fresh --seed
```

## 📚 API Documentation

La documentación de la API está disponible en:
- Archivo: `Documentation/API_CONTRACT.md`
- Postman Collection: `Documentation/REST API Citas-medicas- CRUD, test & variable.postman_collection.json`

---

**¡Listo!** Tu sistema de citas médicas debería estar funcionando correctamente.