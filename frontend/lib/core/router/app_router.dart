
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../../features/authentication/models/auth_status.dart';
import '../../features/authentication/models/auth_user.dart';
import '../../features/authentication/presentation/screens/login_screen.dart';
import '../../features/authentication/services/auth_provider.dart';
import '../../shared/enums/user_role.dart';
import 'app_routes.dart';

class AppRouter {
  AppRouter._();

  static GoRouter createRouter(AuthProvider authProvider) {
    return GoRouter(
      initialLocation: '/',
      refreshListenable: authProvider,
      redirect: (context, state) {
        final status = authProvider.status;
        final location = state.matchedLocation;

        if (status == AuthStatus.initial ||
            status == AuthStatus.loading) {
          return null;
        }

        if (status == AuthStatus.unauthenticated) {
          return location == AppRoutes.login
              ? null
              : AppRoutes.login;
        }

        if (status == AuthStatus.authenticated) {
          if (location == AppRoutes.login || location == '/') {
            return _dashboardRoute(authProvider.user!);
          }
        }

        return null;
      },
      routes: [
        GoRoute(
          path: '/',
          builder: (context, state) => const _LoadingScreen(),
        ),
        GoRoute(
          path: AppRoutes.login,
          builder: (context, state) => const LoginScreen(),
        ),
        GoRoute(
          path: AppRoutes.adminDashboard,
          builder: (context, state) =>
              const _DashboardPlaceholder(title: 'Dashboard Admin'),
        ),
        GoRoute(
          path: AppRoutes.pengelolaDashboard,
          builder: (context, state) =>
              const _DashboardPlaceholder(title: 'Dashboard Pengelola'),
        ),
        GoRoute(
          path: AppRoutes.mahasiswaDashboard,
          builder: (context, state) =>
              const _DashboardPlaceholder(title: 'Dashboard Mahasiswa'),
        ),
      ],
    );
  }

  static String _dashboardRoute(AuthUser user) {
    switch (user.role) {
      case UserRole.admin:
        return AppRoutes.adminDashboard;
      case UserRole.pengelola:
        return AppRoutes.pengelolaDashboard;
      case UserRole.mahasiswa:
        return AppRoutes.mahasiswaDashboard;
    }
  }
}

class _LoadingScreen extends StatelessWidget {
  const _LoadingScreen();

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: Center(
        child: CircularProgressIndicator(),
      ),
    );
  }
}

class _DashboardPlaceholder extends StatelessWidget {
  final String title;

  const _DashboardPlaceholder({required this.title});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: Text(title),
      ),
    );
  }
}
