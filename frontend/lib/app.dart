
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';

import 'core/router/app_router.dart';
import 'core/theme/app_theme.dart';
import 'features/authentication/data/auth_repository_impl.dart';
import 'features/authentication/services/auth_provider.dart';

class PresensiQApp extends StatefulWidget {
  const PresensiQApp({super.key});

  @override
  State<PresensiQApp> createState() => _PresensiQAppState();
}

class _PresensiQAppState extends State<PresensiQApp> {
  late final AuthProvider _authProvider;
  late final GoRouter _router;

  @override
  void initState() {
    super.initState();

    _authProvider = AuthProvider(AuthRepositoryImpl());
    _router = AppRouter.createRouter(_authProvider);

    _authProvider.checkAuthStatus();
  }

  @override
  void dispose() {
    _router.dispose();
    _authProvider.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return ChangeNotifierProvider<AuthProvider>.value(
      value: _authProvider,
      child: MaterialApp.router(
        title: 'PresensiQ',
        debugShowCheckedModeBanner: false,
        theme: AppTheme.lightTheme,
        routerConfig: _router,
      ),
    );
  }
}
