import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:provider/provider.dart';

import 'core/auth_controller.dart';
import 'core/theme.dart';
import 'screens/home_shell.dart';
import 'screens/login_screen.dart';
import 'widgets/common.dart';

class MawthoqApp extends StatelessWidget {
  const MawthoqApp({super.key});

  @override
  Widget build(BuildContext context) {
    return Consumer<AuthController>(
      builder: (context, auth, _) {
        return MaterialApp(
          title: 'موثوق',
          debugShowCheckedModeBanner: false,
          theme: buildTheme(),
          locale: const Locale('ar'),
          supportedLocales: const [Locale('ar'), Locale('en')],
          localizationsDelegates: const [
            GlobalMaterialLocalizations.delegate,
            GlobalWidgetsLocalizations.delegate,
            GlobalCupertinoLocalizations.delegate,
          ],
          home: switch (auth.status) {
            AuthStatus.loading => const _SplashScreen(),
            AuthStatus.signedIn => const HomeShell(),
            AuthStatus.signedOut => const LoginScreen(),
          },
        );
      },
    );
  }
}

class _SplashScreen extends StatelessWidget {
  const _SplashScreen();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.deep,
      body: Stack(
        children: [
          Positioned(
            top: -140,
            right: -100,
            child: Container(
              width: 360,
              height: 360,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    AppColors.glow.withOpacity(0.16),
                    AppColors.glow.withOpacity(0)
                  ],
                ),
              ),
            ),
          ),
          Center(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  'MOUTHOQ / REGISTRY',
                  style: AppText.latinTag.copyWith(color: Colors.white24),
                ),
                const SizedBox(height: 26),
                const BrandMark(onDark: true, size: 72),
                const SizedBox(height: 22),
                const Text(
                  'موثوق',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 28,
                    fontWeight: FontWeight.w700,
                    letterSpacing: 0,
                  ),
                ),
                const SizedBox(height: 7),
                const Text(
                  'سجل ملكية الأجهزة',
                  style: TextStyle(color: Colors.white54, fontSize: 13),
                ),
                const SizedBox(height: 32),
                const SizedBox(
                  width: 26,
                  height: 2,
                  child: LinearProgressIndicator(
                    backgroundColor: Colors.white12,
                    color: AppColors.glow,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
