import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:mawthoq_app/core/api_client.dart';
import 'package:mawthoq_app/core/auth_controller.dart';
import 'package:mawthoq_app/screens/login_screen.dart';
import 'package:provider/provider.dart';

void main() {
  testWidgets('login screen renders the Arabic form', (tester) async {
    final api = ApiClient(baseUrl: 'http://127.0.0.1:8000/api');

    await tester.pumpWidget(
      ChangeNotifierProvider<AuthController>(
        create: (_) => AuthController(api),
        child: const MaterialApp(home: LoginScreen()),
      ),
    );

    expect(find.text('مرحباً بعودتك'), findsOneWidget);
    expect(find.text('تسجيل الدخول'), findsOneWidget);
    expect(find.text('إنشاء حساب'), findsOneWidget);
  });

  testWidgets('empty submit shows validation messages', (tester) async {
    final api = ApiClient(baseUrl: 'http://127.0.0.1:8000/api');

    await tester.pumpWidget(
      ChangeNotifierProvider<AuthController>(
        create: (_) => AuthController(api),
        child: const MaterialApp(home: LoginScreen()),
      ),
    );

    await tester.tap(find.text('تسجيل الدخول'));
    await tester.pump();

    expect(find.text('أدخل البريد الإلكتروني'), findsOneWidget);
    expect(find.text('أدخل كلمة المرور'), findsOneWidget);
  });
}
