import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../services/services.dart';

class ScreenHomePage extends StatefulWidget {
  const ScreenHomePage({super.key});

  @override
  State<ScreenHomePage> createState() => _ScreenHomePageState();
}

class _ScreenHomePageState extends State<ScreenHomePage> {
  String? userRole;
  String? userName;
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
      final role = await authService.getUserRole();

      setState(() {
        userName = user?.name;
        userRole = role;
        isLoading = false;
      });
    } catch (e) {
      setState(() {
        isLoading = false;
      });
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
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error al cerrar sesión: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (isLoading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }
    if (userRole != 'patient' && userRole != 'doctor') {
      return Scaffold(body: Center(child: Text('Acceso denegado :(')));
    }
    return Scaffold(
      appBar: AppBar(
        title: const Text('MedicalApp'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: _logout,
            tooltip: 'Cerrar Sesión',
          ),
        ],
      ),
      body: SingleChildScrollView(
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Saludo al usuario
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        '¡Hola, ${userName ?? 'Usuario'}!',
                        style: const TextStyle(
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF2C3E50),
                        ),
                      ),
                      const SizedBox(height: 8),
                      Text(
                        'Rol: ${userRole ?? 'No definido'}',
                        style: const TextStyle(
                          fontSize: 16,
                          color: Color(0xFF7F8C8D),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 24),

              // Opciones del menú
              const Text(
                'Menú Principal',
                style: TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                  color: Color(0xFF2C3E50),
                ),
              ),
              const SizedBox(height: 16),

              Wrap(
                spacing: 16,
                runSpacing: 16,
                children: [
                  SizedBox(
                    width: (MediaQuery.of(context).size.width - 64) / 3,
                    height: (MediaQuery.of(context).size.height - 64) / 3,
                    child: _buildMenuCard(
                      icon: Icons.calendar_today,
                      title: 'Mis Citas',
                      subtitle: 'Ver y gestionar citas',
                      onTap: () => context.go('/citas'),
                    ),
                  ),
                  if (userRole == 'patient')
                    SizedBox(
                      width: (MediaQuery.of(context).size.width - 64) / 3,
                      height: (MediaQuery.of(context).size.height - 64) / 3,
                      child: _buildMenuCard(
                        icon: Icons.search,
                        title: 'Buscar Doctores',
                        subtitle: 'Encuentra especialistas y agenda tu cita',
                        onTap: () => context.go('/busqueda'),
                      ),
                    ),
                  if (userRole == 'doctor')
                    SizedBox(
                      width: (MediaQuery.of(context).size.width - 64) / 3,
                      height: (MediaQuery.of(context).size.height - 64) / 3,
                      child: _buildMenuCard(
                        icon: Icons.schedule,
                        title: 'Crear Horario',
                        subtitle: 'Crear y administrar Horario',
                        onTap: () => context.go('/work-pattern'),
                      ),
                    ),
                  SizedBox(
                    width: (MediaQuery.of(context).size.width - 64) / 3,
                    height: (MediaQuery.of(context).size.height - 64) / 3,
                    child: _buildMenuCard(
                      icon: Icons.person,
                      title: 'Mi Perfil',
                      subtitle: 'Información personal',
                      onTap: () => context.go('/perfil'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildMenuCard({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Card(
      elevation: 2,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(icon, size: 40, color: const Color(0xFF4A90E2)),
              const SizedBox(height: 12),
              Text(
                title,
                style: const TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  color: Color(0xFF2C3E50),
                ),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 4),
              Text(
                subtitle,
                style: const TextStyle(fontSize: 12, color: Color(0xFF7F8C8D)),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
