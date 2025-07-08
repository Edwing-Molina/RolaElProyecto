/*
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../core/constants/app_colors.dart';
import '../../widgets/widgets.dart';
import '../../services/services.dart';

class CompleteProfileScreen extends StatefulWidget {
  const CompleteProfileScreen({super.key});

  @override
  State<CompleteProfileScreen> createState() => _CompleteProfileScreenState();
}

class _CompleteProfileScreenState extends State<CompleteProfileScreen> {
  final _formKey = GlobalKey<FormState>();
  final _phoneController = TextEditingController();
  final _birthController = TextEditingController();
  final _emergencyContactNameController = TextEditingController();
  final _emergencyContactPhoneController = TextEditingController();
  final _nssNumberController = TextEditingController();

  String? _selectedGender;
  String? _selectedBloodType;
  DateTime? _selectedBirthDate;
  bool _isLoading = false;

  final List<String> _genderOptions = [
    'Masculino',
    'Femenino',
    'Prefiero no decirlo',
  ];
  final List<String> _bloodTypeOptions = [
    'A+',
    'A-',
    'B+',
    'B-',
    'AB+',
    'AB-',
    'O+',
    'O-',
  ];

  @override
  void dispose() {
    _phoneController.dispose();
    _birthController.dispose();
    _emergencyContactNameController.dispose();
    _emergencyContactPhoneController.dispose();
    _nssNumberController.dispose();
    super.dispose();
  }

  Future<void> _completeProfile() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _isLoading = true;
    });

    try {
      final profileService = serviceLocator.profileService;

      // Preparar datos del perfil de paciente
      final profileData = profileService.preparePatientProfileData(
        phone: _phoneController.text.trim(),
        birthDate: _selectedBirthDate,
        gender: _selectedGender,
        bloodType: _selectedBloodType,
        emergencyContactName: _emergencyContactNameController.text.trim(),
        emergencyContactPhone: _emergencyContactPhoneController.text.trim(),
        nssNumber: _nssNumberController.text.trim(),
      );

      print('Actualizando perfil con datos: $profileData');

      // Actualizar perfil
      final response = await profileService.updateProfile(profileData);

      if (mounted && response.success) {
        // Mostrar mensaje de éxito
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(response.message),
            backgroundColor: Colors.green,
            duration: const Duration(seconds: 2),
          ),
        );
        context.go('/home');
      }
    } catch (e) {
      if (mounted) {
        _showErrorSnackBar(e.toString());
      }
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  void _showErrorSnackBar(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text('Error: $message'),
        backgroundColor: Colors.red,
        duration: const Duration(seconds: 3),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: GradientBackground(
        child: SafeArea(
          child: LayoutBuilder(
            builder: (context, constraints) {
              return SingleChildScrollView(
                physics: const BouncingScrollPhysics(),
                padding: EdgeInsets.symmetric(
                  horizontal: constraints.maxWidth > 600 ? 40 : 16,
                  vertical: 12,
                ),
                child: ConstrainedBox(
                  constraints: BoxConstraints(
                    minHeight: constraints.maxHeight - 24,
                  ),
                  child: Column(
                    children: [
                      // Logo section simplificado
                      _buildSimpleLogo(),
                      SizedBox(height: constraints.maxHeight > 700 ? 24 : 16),
                      // Form container
                      _buildFormContainer(),
                      const SizedBox(height: 20),
                    ],
                  ),
                ),
              );
            },
          ),
        ),
      ),
    );
  }

  Widget _buildSimpleLogo() {
    return LayoutBuilder(
      builder: (context, constraints) {
        final logoSize = constraints.maxWidth > 600 ? 70.0 : 50.0;
        final iconSize = constraints.maxWidth > 600 ? 35.0 : 25.0;
        final titleSize = constraints.maxWidth > 600 ? 18.0 : 14.0;

        return Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: logoSize,
                height: logoSize,
                decoration: BoxDecoration(
                  color: AppColors.white,
                  borderRadius: BorderRadius.circular(12),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.1),
                      blurRadius: 8,
                      offset: const Offset(0, 2),
                    ),
                  ],
                ),
                child: Icon(
                  Icons.medical_services,
                  size: iconSize,
                  color: AppColors.uadyBlue,
                ),
              ),
              const SizedBox(height: 8),
              Text(
                'Servicio Médico UADY',
                style: TextStyle(
                  fontSize: titleSize,
                  fontWeight: FontWeight.w600,
                  color: AppColors.white,
                ),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildFormContainer() {
    return LayoutBuilder(
      builder: (context, constraints) {
        return Container(
          width: double.infinity,
          constraints: BoxConstraints(
            maxWidth: constraints.maxWidth > 600 ? 500 : double.infinity,
          ),
          padding: EdgeInsets.all(constraints.maxWidth > 600 ? 24 : 16),
          decoration: BoxDecoration(
            color: AppColors.white,
            borderRadius: BorderRadius.circular(16),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.1),
                blurRadius: 10,
                offset: const Offset(0, 5),
              ),
            ],
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              _buildHeader(),
              SizedBox(height: constraints.maxWidth > 600 ? 24 : 16),
              _buildCompleteProfileForm(),
            ],
          ),
        );
      },
    );
  }

  Widget _buildHeader() {
    return LayoutBuilder(
      builder: (context, constraints) {
        final titleSize = constraints.maxWidth > 600 ? 24.0 : 18.0;
        final subtitleSize = constraints.maxWidth > 600 ? 14.0 : 12.0;

        return Column(
          children: [
            Text(
              'Completa tu Perfil',
              style: TextStyle(
                fontSize: titleSize,
                fontWeight: FontWeight.w600,
                color: AppColors.uadyBlue,
              ),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 8),
            Text(
              'Para brindarte un mejor servicio, necesitamos algunos datos adicionales',
              style: TextStyle(
                fontSize: subtitleSize,
                color: AppColors.darkGray.withOpacity(0.7),
              ),
              textAlign: TextAlign.center,
            ),
          ],
        );
      },
    );
  }

  Widget _buildCompleteProfileForm() {
    return LayoutBuilder(
      builder: (context, constraints) {
        final spacing = constraints.maxWidth > 600 ? 16.0 : 12.0;

        return Form(
          key: _formKey,
          child: Column(
            children: [
              _buildPhoneField(),
              SizedBox(height: spacing),
              _buildBirthDateField(),
              SizedBox(height: spacing),
              _buildGenderField(),
              SizedBox(height: spacing),
              _buildBloodTypeField(),
              SizedBox(height: spacing),
              _buildEmergencyContactNameField(),
              SizedBox(height: spacing),
              _buildEmergencyContactPhoneField(),
              SizedBox(height: spacing),
              _buildNssNumberField(),
              SizedBox(height: spacing * 1.5),
              _buildContinueButton(),
              SizedBox(height: spacing * 0.75),
              _buildSkipForNowButton(),
            ],
          ),
        );
      },
    );
  }

  Widget _buildPhoneField() {
    return CustomTextField(
      controller: _phoneController,
      hintText: 'Número de teléfono',
      icon: Icons.phone_outlined,
      keyboardType: TextInputType.phone,
      validator: (value) {
        if (value == null || value.isEmpty) {
          return 'El teléfono es obligatorio';
        }
        if (value.length < 10) {
          return 'Ingresa un número válido';
        }
        return null;
      },
    );
  }

  Widget _buildBirthDateField() {
    return GestureDetector(
      onTap: () => _selectBirthDate(),
      child: AbsorbPointer(
        child: CustomTextField(
          controller: _birthController,
          hintText: 'Fecha de nacimiento',
          icon: Icons.cake_outlined,
          validator: (value) {
            if (_selectedBirthDate == null) {
              return 'La fecha de nacimiento es obligatoria';
            }
            return null;
          },
        ),
      ),
    );
  }

  Widget _buildGenderField() {
    return LayoutBuilder(
      builder: (context, constraints) {
        return Container(
          width: double.infinity,
          constraints: BoxConstraints(
            maxWidth: constraints.maxWidth > 600 ? 400 : double.infinity,
          ),
          child: Stack(
            children: [
              DropdownButtonFormField<String>(
                value: _selectedGender,
                decoration: InputDecoration(
                  hintText: 'Género',
                  hintStyle: const TextStyle(color: AppColors.iconGray),
                  contentPadding: const EdgeInsets.fromLTRB(45, 14, 15, 14),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(color: AppColors.lightGray),
                  ),
                  enabledBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(color: AppColors.lightGray),
                  ),
                  focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(
                      color: AppColors.uadyBlue,
                      width: 2,
                    ),
                  ),
                  filled: true,
                  fillColor: AppColors.inputBg,
                ),
                items:
                    _genderOptions.map((String gender) {
                      return DropdownMenuItem<String>(
                        value: gender,
                        child: Text(
                          gender,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 14),
                        ),
                      );
                    }).toList(),
                onChanged: (String? newValue) {
                  setState(() {
                    _selectedGender = newValue;
                  });
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'El género es obligatorio';
                  }
                  return null;
                },
                isExpanded: true,
                dropdownColor: AppColors.white,
              ),
              // Icono
              const Positioned(
                left: 15,
                top: 14,
                child: Icon(
                  Icons.person_outline,
                  color: AppColors.iconGray,
                  size: 20,
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildBloodTypeField() {
    return LayoutBuilder(
      builder: (context, constraints) {
        return Container(
          width: double.infinity,
          constraints: BoxConstraints(
            maxWidth: constraints.maxWidth > 600 ? 400 : double.infinity,
          ),
          child: Stack(
            children: [
              DropdownButtonFormField<String>(
                value: _selectedBloodType,
                decoration: InputDecoration(
                  hintText: 'Tipo de sangre',
                  hintStyle: const TextStyle(color: AppColors.iconGray),
                  contentPadding: const EdgeInsets.fromLTRB(45, 14, 15, 14),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(color: AppColors.lightGray),
                  ),
                  enabledBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(color: AppColors.lightGray),
                  ),
                  focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8),
                    borderSide: const BorderSide(
                      color: AppColors.uadyBlue,
                      width: 2,
                    ),
                  ),
                  filled: true,
                  fillColor: AppColors.inputBg,
                ),
                items:
                    _bloodTypeOptions.map((String bloodType) {
                      return DropdownMenuItem<String>(
                        value: bloodType,
                        child: Text(
                          bloodType,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 14),
                        ),
                      );
                    }).toList(),
                onChanged: (String? newValue) {
                  setState(() {
                    _selectedBloodType = newValue;
                  });
                },
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'El tipo de sangre es obligatorio';
                  }
                  return null;
                },
                isExpanded: true,
                dropdownColor: AppColors.white,
              ),
              // Icono
              const Positioned(
                left: 15,
                top: 14,
                child: Icon(
                  Icons.bloodtype_outlined,
                  color: AppColors.iconGray,
                  size: 20,
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildEmergencyContactNameField() {
    return CustomTextField(
      controller: _emergencyContactNameController,
      hintText: 'Nombre del contacto de emergencia',
      icon: Icons.person_outline,
      validator: (value) {
        if (value == null || value.isEmpty) {
          return 'El nombre del contacto de emergencia es obligatorio';
        }
        return null;
      },
    );
  }

  Widget _buildEmergencyContactPhoneField() {
    return CustomTextField(
      controller: _emergencyContactPhoneController,
      hintText: 'Teléfono del contacto de emergencia',
      icon: Icons.phone_outlined,
      keyboardType: TextInputType.phone,
      validator: (value) {
        if (value == null || value.isEmpty) {
          return 'El teléfono del contacto de emergencia es obligatorio';
        }
        if (value.length < 10) {
          return 'Ingresa un número válido';
        }
        return null;
      },
    );
  }

  Widget _buildNssNumberField() {
    return CustomTextField(
      controller: _nssNumberController,
      hintText: 'Número de Seguridad Social (NSS)',
      icon: Icons.badge_outlined,
      keyboardType: TextInputType.number,
      validator: (value) {
        if (value == null || value.isEmpty) {
          return 'El número de NSS es obligatorio';
        }
        return null;
      },
    );
  }

  Future<void> _selectBirthDate() async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate:
          _selectedBirthDate ??
          DateTime.now().subtract(const Duration(days: 6570)),
      firstDate: DateTime(1900),
      lastDate: DateTime.now(),
    );
    if (picked != null && picked != _selectedBirthDate) {
      setState(() {
        _selectedBirthDate = picked;
        _birthController.text = "${picked.day}/${picked.month}/${picked.year}";
      });
    }
  }

  Widget _buildContinueButton() {
    return CustomButton(
      text: 'Continuar',
      onPressed: _isLoading ? null : _completeProfile,
      isLoading: _isLoading,
    );
  }

  Widget _buildSkipForNowButton() {
    return TextButton(
      onPressed:
          _isLoading
              ? null
              : () {
                context.go('/home');
              },
      child: const Text(
        'Completar después',
        style: TextStyle(
          color: AppColors.darkGray,
          fontWeight: FontWeight.w500,
          fontSize: 14,
        ),
      ),
    );
  }
}
*/
