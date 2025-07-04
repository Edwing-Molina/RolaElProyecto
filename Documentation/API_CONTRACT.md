# Contrato de API

## Autenticación
- **Base URL:** `/auth`
- **Middleware:** `auth:sanctum`

---

## Endpoints para Usuarios Autenticados

### Perfil del Usuario
- **GET** `/me`  
  **Descripción:** Obtiene la información del perfil del usuario autenticado.  
  **Middleware:** `auth:sanctum`

- **PUT** `/me`  
  **Descripción:** Actualiza la información del perfil del usuario autenticado.  
  **Middleware:** `auth:sanctum`
  **Formato JSON:**
```json
{
    "name": "Nuevo nombre del paciente",
    "phone": "1234567890",
    "patient": {
        "description": "Nueva descripción del paciente",
        "birth": "1990-01-01",
        "gender": "Femenino",
        "blood_type": "A+",
        "emergency_contact_name": "Contacto Emergencia",
        "emergency_contact_phone": "0987654321",
        "nss_number": "987654321"
    }
}

{
    "name": "Nuevo Nombre del Doctor",
    "doctor": {
        "description": "Nueva descripción del doctor",
        "license_number": "123456",
        "profile_picture_url": "https://ejemplo.com/perfil.jpg"
    }
}
```

---

## Endpoints para Pacientes

### Citas
- **GET** `/appointments`  
  **Descripción:** Lista las citas del paciente autenticado.  
  **Middleware:** `auth:sanctum`, `role:patient`  
  **Query parameters:** status, doctor_id, from_date, to_date, specialty_id

- **POST** `/appointments`  
  **Descripción:** Crea una nueva cita para el paciente autenticado.  
  **Middleware:** `auth:sanctum`, `role:patient`  
  **Formato del JSON:**
  ```json
  {
      "available_schedule_id": 15
  }
  ```

- **GET** `/appointments/{id}`  
  **Descripción:** Muestra los detalles de una cita específica.  
  **Middleware:** `auth:sanctum`, `role:patient`

- **PUT** `/appointments/{id}`  
  **Descripción:** Cancela una cita específica.  
  **Middleware:** `auth:sanctum`, `role:patient`

### Doctores
- **GET** `/doctors`  
  **Descripción:** Lista todos los doctores disponibles.  
  **Middleware:** `auth:sanctum`, `role:patient`

- **GET** `/doctors/{specialty_id}`  
  **Descripción:** Filtra doctores por especialidad.  
  **Middleware:** `auth:sanctum`, `role:patient`

### Especialidades
- **GET** `/specialtys`  
  **Descripción:** Lista todas las especialidades disponibles.  
  **Middleware:** `auth:sanctum`, `role:patient`

### Horarios Disponibles
- **GET** `/available-schedules/{doctor_id}`  
  **Descripción:** Lista los horarios disponibles de un doctor específico.  
  **Middleware:** `auth:sanctum`, `role:patient`

---

## Endpoints para Doctores

### Citas
- **GET** `/appointments`  
  **Descripción:** Lista las citas del doctor autenticado.  
  **Middleware:** `auth:sanctum`, `role:doctor`.  
  **Query parameters:** status, from_date, to_date, specialty_id

- **PUT** `/appointments/{appointment_id}/complete`  
  **Descripción:** Marca una cita como completada.  
  **Middleware:** `auth:sanctum`, `role:doctor`

### Horarios Disponibles
- **GET** `/available-schedules`  
  **Descripción:** Lista los horarios disponibles del doctor autenticado.  
  **Middleware:** `auth:sanctum`, `role:doctor`

### Generar Horarios Disponibles
- **POST** `/available-schedules/generate`  
  **Descripción:** Genera los horarios disponibles basándose en la información de los patrones de trabajo del doctor autenticado.  
  **Middleware:** `auth:sanctum`, `role:doctor`  
  **Formato JSON:**
  ```json
  {
    "start_date": "YYYY-MM_DD",
    "end_date": "YYYY-MM_DD"
  }
  ```

### Patrones de Trabajo
- **GET** `/work-patterns`  
  **Descripción:** Lista los patrones de trabajo del doctor autenticado.  
  **Middleware:** `auth:sanctum`, `role:doctor`

- **POST** `/work-patterns`  
  **Descripción:** Crea un nuevo patrón de trabajo.  
  **Middleware:** `auth:sanctum`, `role:doctor`  
  **Formato del JSON:**
  ```json
  {
      "clinic_id": 1,
      "day_of_week": "Saturday",
      "start_time_pattern": "08:00",
      "end_time_pattern": "12:00",
      "slot_duration_minutes": 30,
      "is_active": true,
      "start_date_effective": "2025-07-01",
      "end_date_effective": "2025-07-31"
  }
  ```

- **GET** `/work-patterns/{id}`  
  **Descripción:** Muestra los detalles de un patrón de trabajo específico.  
  **Middleware:** `auth:sanctum`, `role:doctor`

- **PUT** `/work-patterns/{id}`  
  **Descripción:** Desactiva un patrón de trabajo específico.  
  **Middleware:** `auth:sanctum`, `role:doctor`

---

## LINK PARA PRUEBAS

[LINK AL POSTMAN](https://emiliano-5376293.postman.co/workspace/Emiliano's-Workspace~72ee73ce-a2ab-4645-87b0-dfde0885a84e/collection/44510226-578ed4a8-8ca8-47ab-8e81-c5dae8f3679e?action=share&creator=emiliano-5376293)