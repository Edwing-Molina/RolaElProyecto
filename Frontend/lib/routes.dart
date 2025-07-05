import 'package:go_router/go_router.dart';
//import 'screens/home_screen.dart';
//import 'screens/login_screen.dart';
//import 'screens/profile_screen.dart';
//import 'services/session_service.dart';

final router = GoRouter(
  initialLocation: '/login',
  redirect: (context, state) async {
    final loggedIn = await SessionService.isLoggedIn();
    final isLoginPage = state.uri.toString() == '/login';

    if (!loggedIn && isLoginPage) {
      return '/login';
    }
    if (loggedIn && isLoginPage) {
      return '/home';
    }
    return null;
  },
  routes: [
    GoRoute(path: '/login', builder: (context, state) => const ScreenLogin()),
    GoRoute(path: '/home', builder: (context, state) => const ScreenHomePage()),
    GoRoute(
      path: '/register',
      builder: (context, state) => const ScreenRegistro(),
    ),
    GoRoute(path: '/perfil', builder: (context, state) => const ScreenPerfil()),
    GoRoute(
      path: '/busqueda',
      builder: (context, state) => const ScreenBusquedaDeMedicos(),
    ),
    GoRoute(path: '/citas', builder: (context, state) => const ScreenCitas()),
    GoRoute(path: '/perfil/edit', builder:(context, state) => const ScreenProfileEdit,)
  ],
);
