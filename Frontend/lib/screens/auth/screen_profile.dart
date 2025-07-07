import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../services/services.dart';
import '../../models/models.dart';
import '../../core/constants/app_colors.dart';
import '../../widgets/common/gradient_background.dart';
import '../../widgets/common/logo_section.dart';
import '../../widgets/common/custom_button.dart';

class ScreenPerfil extends StatefulWidget {
  const ScreenPerfil({super.key});

  @override
  State<ScreenPerfil> createState() => _ScreenPerfilState();
}

class _ScreenPerfilState extends State<ScreenPerfil> {
  bool _isLoading = false;
  User? _usuario;

  @override
  void initState() {
    super.initState();
    _loadPerfil();
  }

  Future<void> _loadPerfil() async {
    setState(() {
      _isLoading = true;
    });

    try {
      final perfilService = serviceLocator.profileService;
      final response = await perfilService.getProfile();

      setState(() {
        _usuario = response.data;
      });
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error al cargar perfil: $e'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: GradientBackground(
        child: SafeArea(
          child: Column(
            children: [
              _buildTopBar(context),
              SizedBox(
                height: MediaQuery.of(context).size.height * 0.20,
                child: const LogoSection(),
              ),
              Expanded(child: _buildPerfilCard()),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTopBar(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 15, vertical: 10),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          IconButton(
            icon: const Icon(Icons.arrow_back, color: AppColors.white),
            onPressed: () => context.go('/home'),
          ),
          const Text(
            'Mi Perfil',
            style: TextStyle(
              color: AppColors.white,
              fontSize: 18,
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(width: 48), // Espacio para alinear
        ],
      ),
    );
  }

  Widget _buildPerfilCard() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(color: AppColors.uadyBlue),
      );
    }

    if (_usuario == null) {
      return const Center(
        child: Text(
          'No se pudo cargar la información.',
          style: TextStyle(color: AppColors.white, fontSize: 16),
        ),
      );
    }

    return Padding(
      padding: const EdgeInsets.all(20),
      child: Card(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        elevation: 6,
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildDetailRow('Nombre', _usuario!.name),
              _buildDetailRow('Correo', _usuario!.email),
              _buildDetailRow('Teléfono', _usuario!.phone ?? 'N/A'),
              const SizedBox(height: 20),
              CustomButton(
                text: 'Editar Perfil',
                onPressed: () => context.go('/perfil/edit'),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: const TextStyle(
              color: AppColors.darkGray,
              fontWeight: FontWeight.bold,
              fontSize: 16,
            ),
          ),
          Flexible(
            child: Text(
              value,
              textAlign: TextAlign.right,
              style: const TextStyle(
                color: AppColors.uadyBlue,
                fontSize: 16,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
