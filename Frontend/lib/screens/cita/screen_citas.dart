import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../services/services.dart';
import '../../models/models.dart';
import '../../core/constants/app_colors.dart';
import '../../widgets/common/gradient_background.dart';
import '../../widgets/common/logo_section.dart';
import '../../widgets/common/custom_button.dart';

class ScreenCitas extends StatefulWidget {
  const ScreenCitas({super.key});

  @override
  State<ScreenCitas> createState() => _ScreenCitasState();
}

class _ScreenCitasState extends State<ScreenCitas> {
  bool _isLoading = false;
  List<Appointment> _citas = [];
  String? _userRole;

  @override
  void initState() {
    super.initState();
    _loadCitas();
  }

  Future<void> _loadCitas() async {
    setState(() => _isLoading = true);
    try {
      final citasService = serviceLocator.serviceCitas;
      final authService = serviceLocator.authService;
      final role = await authService.getUserRole();
      final citasResponse = await citasService.listarCitas();

      setState(() {
        _citas = citasResponse.data ?? [];
        _userRole = role;
      });
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error al cargar citas: $e'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  Future<void> _completarCita(int appointmentId) async {
    setState(() => _isLoading = true);
    try {
      final citasService = serviceLocator.serviceCitas;
      await citasService.completarCita(appointmentId);
      await _loadCitas();
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Cita completada correctamente'),
          backgroundColor: Colors.green,
        ),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error al completar cita: $e'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      resizeToAvoidBottomInset: true,
      body: GradientBackground(
        child: SafeArea(
          child: LayoutBuilder(
            builder: (context, constraints) {
              return SingleChildScrollView(
                child: ConstrainedBox(
                  constraints: BoxConstraints(minHeight: constraints.maxHeight),
                  child: IntrinsicHeight(
                    child: Column(
                      children: [
                        _buildAppBar(),
                        const SizedBox(height: 10),
                        const LogoSection(),
                        const SizedBox(height: 10),
                        Expanded(child: _buildCitasList()),
                      ],
                    ),
                  ),
                ),
              );
            },
          ),
        ),
      ),
    );
  }


  Widget _buildAppBar() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 12),
      color: AppColors.uadyBlue,
      child: Row(
        children: [
          IconButton(
            icon: const Icon(Icons.arrow_back, color: AppColors.white),
            onPressed: () => context.go('/home'),
          ),
          const Expanded(
            child: Center(
              child: Text(
                'Mis Citas',
                style: TextStyle(
                  color: AppColors.white,
                  fontSize: 20,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
          ),
          const SizedBox(width: 48),
        ],
      ),
    );
  }

  Widget _buildCitasList() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(color: AppColors.uadyBlue),
      );
    }

    if (_citas.isEmpty) {
      return const Center(
        child: Text(
          'No hay citas disponibles.',
          style: TextStyle(color: AppColors.white, fontSize: 16),
        ),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
      itemCount: _citas.length,
      itemBuilder: (context, index) {
        final cita = _citas[index];
        return _buildCitaCard(cita);
      },
    );
  }

  Widget _buildCitaCard(Appointment cita) {
    final pacienteNombre = cita.patient?.user?.name ?? 'Paciente';
    final fecha = cita.appointmentDate.toLocal().toString().split(' ')[0];
    final status = cita.status;

    return Card(
      margin: const EdgeInsets.only(bottom: 15),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      elevation: 4,
      child: Padding(
        padding: const EdgeInsets.all(15),
        child: Column(
          mainAxisSize: MainAxisSize.min, // ✅ evita overflow vertical
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Paciente: $pacienteNombre',
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                color: AppColors.uadyBlue,
                fontSize: 16,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Fecha: $fecha',
              style: const TextStyle(color: AppColors.darkGray),
            ),
            const SizedBox(height: 8),
            Text(
              'Estado: $status',
              style: TextStyle(
                color: status == 'completed' ? Colors.green : Colors.orange,
                fontWeight: FontWeight.w600,
              ),
            ),
            const SizedBox(height: 10),
            if (_userRole == 'doctor' && status != 'completed')
              CustomButton(
                text: 'Completar Cita',
                onPressed: _isLoading ? null : () => _completarCita(cita.id!),
                isLoading: _isLoading,
                // El botón ya se adapta internamente con textScale
              ),
          ],
        ),
      ),
    );
  }
}
