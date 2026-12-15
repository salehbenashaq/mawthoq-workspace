import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/auth_controller.dart';
import '../core/theme.dart';
import '../widgets/common.dart';
import '../widgets/forgot_password_sheet.dart';
import 'imei_check_screen.dart';
import 'register_screen.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _email = TextEditingController();
  final _password = TextEditingController();
  bool _obscure = true;

  @override
  void dispose() {
    _email.dispose();
    _password.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    final auth = context.read<AuthController>();

    try {
      await auth.login(email: _email.text, password: _password.text);
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.field('email') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر تسجيل الدخول، حاول مجدداً.');
    }
  }

  @override
  Widget build(BuildContext context) {
    final busy = context.watch<AuthController>().isBusy;

    return Scaffold(
      backgroundColor: AppColors.sand,
      body: ListView(
        padding: EdgeInsets.zero,
        children: [
          DarkHero(
            watermark: 'سجل',
            padding: const EdgeInsets.fromLTRB(22, 0, 22, 26),
            child: SafeArea(
              bottom: false,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      const BrandMark(onDark: true, size: 44),
                      const SizedBox(width: 12),
                      const Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'موثوق',
                            style: TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              height: 1.2,
                            ),
                          ),
                          SizedBox(height: 3),
                          Text(
                            'سجل ملكية الأجهزة',
                            style: TextStyle(
                                fontSize: 10.5, color: Colors.white60),
                          ),
                        ],
                      ),
                      const Spacer(),
                      Text(
                        'MOUTHOQ',
                        style: AppText.serial.copyWith(
                            color: Colors.white38, letterSpacing: 2.4),
                      ),
                    ],
                  ),
                  const SizedBox(height: 26),
                  const Eyebrow('دخول الحساب', onDark: true),
                  const SizedBox(height: 11),
                  const Text(
                    'مرحباً بعودتك',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 30,
                      fontWeight: FontWeight.w700,
                      height: 1.3,
                      letterSpacing: 0,
                    ),
                  ),
                  const SizedBox(height: 9),
                  Text(
                    'سجّل الدخول لإدارة أجهزتك، متابعة معاملات البيع، والتأكد من سجل الملكية.',
                    style: TextStyle(
                      color: Colors.white.withOpacity(0.72),
                      fontSize: 12.5,
                      height: 1.8,
                    ),
                  ),
                  const SizedBox(height: 18),
                  const Row(
                    children: [
                      _HeroPoint(
                          icon: Icons.shield_outlined, label: 'فترة تعليق'),
                      SizedBox(width: 8),
                      _HeroPoint(
                          icon: Icons.qr_code_scanner_rounded,
                          label: 'فحص فوري'),
                      SizedBox(width: 8),
                      _HeroPoint(
                          icon: Icons.history_rounded, label: 'سجل كامل'),
                    ],
                  ),
                ],
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 28),
            child: Column(
              children: [
                AppCard(
                  padding: const EdgeInsets.fromLTRB(18, 20, 18, 20),
                  child: Form(
                    key: _formKey,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            const Text(
                              'بيانات الدخول',
                              style: TextStyle(
                                fontSize: 13.5,
                                fontWeight: FontWeight.w600,
                                color: AppColors.deep,
                              ),
                            ),
                            const Spacer(),
                            Text(
                              'حساب فرد أو جهة',
                              style: AppText.serial
                                  .copyWith(color: AppColors.muted),
                            ),
                          ],
                        ),
                        const SizedBox(height: 14),
                        TextFormField(
                          controller: _email,
                          keyboardType: TextInputType.emailAddress,
                          textInputAction: TextInputAction.next,
                          decoration: const InputDecoration(
                            labelText: 'البريد الإلكتروني',
                            prefixIcon: Icon(Icons.alternate_email_rounded),
                          ),
                          validator: (value) {
                            if (value == null || value.trim().isEmpty) {
                              return 'أدخل البريد الإلكتروني';
                            }
                            if (!value.contains('@')) {
                              return 'صيغة البريد غير صحيحة';
                            }
                            return null;
                          },
                        ),
                        const SizedBox(height: 14),
                        TextFormField(
                          controller: _password,
                          obscureText: _obscure,
                          textInputAction: TextInputAction.done,
                          decoration: InputDecoration(
                            labelText: 'كلمة المرور',
                            prefixIcon: const Icon(Icons.lock_outline_rounded),
                            suffixIcon: IconButton(
                              tooltip: _obscure
                                  ? 'إظهار كلمة المرور'
                                  : 'إخفاء كلمة المرور',
                              onPressed: () =>
                                  setState(() => _obscure = !_obscure),
                              icon: Icon(
                                _obscure
                                    ? Icons.visibility_off_rounded
                                    : Icons.visibility_rounded,
                                size: 20,
                              ),
                            ),
                          ),
                          validator: (value) {
                            if (value == null || value.isEmpty) {
                              return 'أدخل كلمة المرور';
                            }
                            if (value.length < 8) {
                              return 'كلمة المرور 8 أحرف على الأقل';
                            }
                            return null;
                          },
                          onFieldSubmitted: (_) => _submit(),
                        ),
                        const SizedBox(height: 2),
                        Align(
                          alignment: AlignmentDirectional.centerEnd,
                          child: TextButton(
                            onPressed: busy
                                ? null
                                : () => showForgotPasswordSheet(
                                      context,
                                      initialEmail: _email.text,
                                    ),
                            style: TextButton.styleFrom(
                              padding: EdgeInsets.zero,
                              minimumSize: const Size(0, 34),
                              tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                            ),
                            child: const Text('نسيت كلمة المرور؟'),
                          ),
                        ),
                        const SizedBox(height: 12),
                        LoadingButton(
                          label: 'تسجيل الدخول',
                          icon: Icons.login_rounded,
                          loading: busy,
                          onPressed: _submit,
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text(
                      'ليس لديك حساب؟',
                      style: TextStyle(color: AppColors.muted, fontSize: 13),
                    ),
                    TextButton(
                      onPressed: busy
                          ? null
                          : () => Navigator.of(context).push(
                                MaterialPageRoute<void>(
                                    builder: (_) => const RegisterScreen()),
                              ),
                      child: const Text('إنشاء حساب'),
                    ),
                  ],
                ),
                const SizedBox(height: 10),
                OutlinedButton.icon(
                  onPressed: busy
                      ? null
                      : () => Navigator.of(context).push(
                            MaterialPageRoute<void>(
                              builder: (_) =>
                                  const ImeiCheckScreen(showAppBar: true),
                            ),
                          ),
                  icon: const Icon(Icons.qr_code_scanner_rounded, size: 19),
                  label: const Text('افحص IMEI بدون حساب'),
                ),
                const SizedBox(height: 10),
                const InfoBanner(
                  text: 'حسابات الجهات المختصة تُدار من لوحة الويب فقط.',
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _HeroPoint extends StatelessWidget {
  const _HeroPoint({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 9),
        decoration: BoxDecoration(
          color: Colors.white.withOpacity(0.06),
          borderRadius: BorderRadius.circular(AppRadii.md),
          border: Border.all(color: Colors.white.withOpacity(0.12)),
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, color: AppColors.mintBright, size: 15),
            const SizedBox(width: 5),
            Flexible(
              child: Text(
                label,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  color: Colors.white,
                  fontSize: 10.5,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
