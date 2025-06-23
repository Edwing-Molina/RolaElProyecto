**Proyecto de Ingeniería de Software: Sistema de Citas Médicas**

**1\. Resumen del Proyecto**

El objetivo de este proyecto es diseñar, desarrollar e implementar un sistema completo para la gestión de citas médicas. Los estudiantes trabajarán en equipos para construir una aplicación móvil con **Flutter** que se comunicará con un **backend desarrollado en PHP**. El proyecto simula un ciclo de desarrollo rápido en un entorno profesional, con una duración de **dos semanas**.

La colaboración es clave: todo el código fuente deberá ser gestionado a través del repositorio GitLab proporcionado y se espera que todos los miembros del equipo realicen contribuciones significativas al código.

**2\. Objetivos de Aprendizaje**

Al completar este proyecto, los estudiantes habrán adquirido experiencia práctica en:

- **Desarrollo Full-Stack:** Comprender la interacción entre un cliente (móvil) y un servidor (backend).
- **Creación y Consumo de APIs REST:** Diseñar y construir una API RESTful en PHP y consumirla desde una aplicación Flutter.
- **Desarrollo Móvil Multiplataforma:** Crear una interfaz de usuario funcional y atractiva con el framework Flutter.
- **Gestión de Bases de Datos:** Diseñar un esquema de base de datos relacional (MySQL) y manipular datos utilizando PHP.
- **Control de Versiones y Colaboración:** Utilizar Git para gestionar el código fuente en un entorno de equipo, manejando ramas y fusiones.
- **Gestión de Proyectos Ágiles:** Planificar y ejecutar un proyecto de software en un sprint corto de dos semanas.

**3\. Tecnología (Stack)**

- **Backend:** PHP 8.2 (Usando Laravel).
- **Base de Datos:** MySQL.
- **Frontend:** Flutter 3.x.
- **Servidor Web (para desarrollo local):** XAMPP, WAMP, MAMP o el servidor web integrado de PHP.
- **Control de Versiones:** Git y GitHub/GitLab.
- **Herramienta de Pruebas de API:** Postman o Insomnia.

**4\. Requisitos Funcionales del Sistema**

El sistema debe tener dos roles principales: **Paciente** y **Médico**.

**Módulo de Autenticación y Usuarios**

- Registro de nuevos usuarios (pacientes).
- Inicio de sesión (Login) para pacientes y médicos.
- Cierre de sesión (Logout).
- El sistema debe diferenciar las capacidades de un paciente y un médico una vez autenticados.

**Módulo de Pacientes**

- Ver su perfil y editar su información básica.
- Buscar médicos por especialidad.
- Ver la lista de médicos disponibles y sus horarios.
- Agendar una nueva cita con un médico en un horario disponible.
- Ver una lista de sus citas futuras.
- Ver un historial de sus citas pasadas.
- Cancelar una cita futura (con al menos 24 horas de antelación).

**Módulo de Médicos**

- Ver su perfil y gestionar su información (especialidad, consultorio, etc.).
- Definir y gestionar sus horarios de trabajo disponibles para citas.
- Ver una lista de sus citas programadas para el día/semana.
- Marcar una cita como "Completada".

**5\. Plan de Trabajo Sugerido (Sprint de 2 Semanas)**

**Semana 1: Backend y Base de Datos (Foco en la API)**

- **Días 1-2: Planificación y Diseño de la Base de Datos**
  - **Tarea:** Definir las tablas necesarias (usuarios, medicos, pacientes, citas, especialidades, horarios). Diseñar el esquema relacional.
- **Días 3-5: Desarrollo de la API RESTful**
  - **Tarea:** Crear los _endpoints_ (rutas) en PHP para las operaciones CRUD (Crear, Leer, Actualizar, Borrar) de los módulos principales.
    - POST /api/register
    - POST /api/login
    - GET /api/medicos?especialidad={id}
    - GET /api/citas?paciente_id={id}
    - POST /api/citas
    - DELETE /api/citas/{id}
- **Días 6-7: Pruebas y Documentación de la API**
  - **Tarea:** Probar cada _endpoint_ con Postman/Insomnia para asegurar su correcto funcionamiento. Documentar cómo usar cada ruta usando swagger.
  - **Entregable Semana 1:** Repositorio de GitHub con todo el código del backend. Una colección de Postman o un archivo de definición de la API que permita probarla.

**Semana 2: Frontend (Foco en Flutter) y Conexión**

- **Días 8-10: Diseño y Creación de Vistas en Flutter**
  - **Tarea:** Desarrollar las pantallas principales de la aplicación móvil (Login, Registro, Pantalla Principal, Búsqueda de Médicos, Perfil, Mis Citas).
- **Días 11-13: Integración Frontend-Backend**
  - **Tarea:** Intregrar los endpoints del Backend en las vistas del Frontend. Gestionar el estado de la aplicación (cargando, error, datos recibidos).
- **Día 14: Pruebas Finales y Empaquetado**
  - **Tarea:** Realizar pruebas de extremo a extremo (desde el registro de un usuario hasta la creación de una cita). Corregir errores finales. Preparar una demo del proyecto.
  - **Entregable Final:** Repositorio de GitLab actualizado con el código completo (backend y frontend) y un video corto (2-3 minutos) demostrando el funcionamiento de la aplicación.

**6\. Criterios de Evaluación**

- **Funcionalidad (30%):** El sistema cumple con los requisitos funcionales definidos. Solo se considerarán para evaluación las vistas del Frontend que tengan integración completa con el Backend.
- **Calidad del Código (30%):** El código está bien estructurado, es legible, está comentado y sigue buenas prácticas tanto en PHP como en Flutter.
- **Diseño de la API y la Base de Datos (15%):** La API es coherente y sigue los principios REST. El esquema de la base de datos es eficiente y normalizado.
- **Colaboración en Equipo (15%):** El historial de git muestra contribuciones claras y consistentes de todos los miembros del equipo.
- **Experiencia de Usuario (UX/UI) (10%):** La aplicación móvil es intuitiva, fácil de usar y visualmente agradable.