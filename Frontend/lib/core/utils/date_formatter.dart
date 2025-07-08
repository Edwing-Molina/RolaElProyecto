import 'package:intl/intl.dart';

class DateFormatter {
  static final DateFormat _displayFormat = DateFormat('dd/MM/yyyy');
  static final DateFormat _apiFormat = DateFormat('yyyy-MM-dd');

  /// Formatea una fecha para mostrar al usuario (dd/MM/yyyy)
  static String formatForDisplay(DateTime date) {
    return _displayFormat.format(date);
  }

  /// Formatea una fecha para enviar al API (yyyy-MM-dd)
  static String formatForApi(DateTime date) {
    return _apiFormat.format(date);
  }

  /// Parsea una fecha desde string en formato dd/MM/yyyy
  static DateTime? parseDisplayDate(String dateString) {
    try {
      return _displayFormat.parse(dateString);
    } catch (e) {
      return null;
    }
  }

  /// Parsea una fecha desde string en formato yyyy-MM-dd
  static DateTime? parseApiDate(String dateString) {
    try {
      return _apiFormat.parse(dateString);
    } catch (e) {
      return null;
    }
  }
}
