import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/auth_controller.dart';
import '../core/theme.dart';
import 'common.dart';

/// Requests a six-digit reset code, then accepts the code with a new password.
/// The code is delivered only by email and is never stored by the app.
Future<void> showForgotPasswordSheet(
  BuildContext context, {
  String initialEmail = '',
}) {
  return showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: AppColors.sand,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(AppRadii.xxl)),
    ),
    builder: (_) => ForgotPasswordSheet(initialEmail: initialEmail),
  );
}

class ForgotPasswordSheet extends StatefulWidget {
  const ForgotPasswordSheet({super.key, this.initialEmail = ''});

  final String initialEmail;

  @override
  State<ForgotPasswordSheet> createState() => _ForgotPasswordSheetState();
}

class _ForgotPasswordSheetState extends State<ForgotPasswordSheet> {
  final _emailFormKey = GlobalKey<FormState>();
  final _resetFormKey = GlobalKey<FormState>();
  late final TextEditingController _email =
      TextEditingController(text: widget.initialEmail);
  final _code = TextEditingController();
  final _password = TextEditingController();
  final _confirmation = TextEditingController();
  bool _busy = false;
  bool _sent = false;
  bool _done = false;
  bool _obscure = true;
  String? _error;
  String _message = '';

  @override
  void dispose() {
    _email.dispose();
    _code.dispose();
    _password.dispose();
    _confirmation.dispose();
    super.dispose();
  }

  Future<void> _request() async {
    if (!_emailFormKey.currentState!.validate()) return;

    FocusScope.of(context).unfocus();
    setState(() {
      _busy = true;
      _error = null;
    });

    try {
      final message = await context
          .read<AuthController>()
          .requestPasswordReset(email: _email.text);

      if (!mounted) return;
      setState(() {
        _sent = true;
        _message = message;
      });
    } on ApiException catch (error) {
      if (!mounted) return;
      setState(() => _error = error.field('email') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      setState(
          () => _error = 'تعذر إرسال الرمز، تحقق من الشبكة وحاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _reset() async {
    if (!_resetFormKey.currentState!.validate()) return;

    FocusScope.of(context).unfocus();
    setState(() {
      _busy = true;
      _error = null;
    });

    try {
      await context.read<AuthController>().resetPassword(
            email: _email.text,
            code: _code.text,
            password: _password.text,
            passwordConfirmation: _confirmation.text,
          );

      if (!mounted) return;
      setState(() {
        _done = true;
        _message = 'تم تغيير كلمة المرور. سجّل الدخول بكلمة المرور الجديدة.';
      });
    } on ApiException catch (error) {
      if (!mounted) return;
      setState(
        () => _error = error.field('code') ??
            error.field('email') ??
            error.field('password') ??
            error.message,
      );
    } catch (_) {
      if (!mounted) return;
      setState(
          () => _error = 'تعذر تغيير كلمة المرور، تحقق من الشبكة وحاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(bottom: MediaQuery.viewInsetsOf(context).bottom),
      child: SafeArea(
        top: false,
        child: SingleChildScrollView(
          padding: const EdgeInsets.fromLTRB(20, 10, 20, 24),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisSize: MainAxisSize.min,
            children: [
              Center(
                child: Container(
                  width: 38,
                  height: 4,
                  decoration: BoxDecoration(
                    color: AppColors.lineStrong,
                    borderRadius: BorderRadius.circular(AppRadii.pill),
                  ),
                ),
              ),
              const SizedBox(height: 18),
              Row(
                children: [
                  Container(
                    width: 42,
                    height: 42,
                    decoration: BoxDecoration(
                      color: AppColors.mint,
                      borderRadius: BorderRadius.circular(AppRadii.sm),
                      border: Border.all(
                        color: AppColors.primary.withOpacity(0.12),
                      ),
                    ),
                    child: Icon(
                      _sent
                          ? Icons.lock_reset_rounded
                          : Icons.mark_email_read_outlined,
                      color: AppColors.primary,
                      size: 21,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      _done
                          ? 'تم التغيير'
                          : _sent
                              ? 'أدخل الرمز وكلمة المرور'
                              : 'استعادة كلمة المرور',
                      style: const TextStyle(
                        color: AppColors.deep,
                        fontSize: 17,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                  IconButton(
                    tooltip: 'إغلاق',
                    onPressed: _busy ? null : () => Navigator.of(context).pop(),
                    icon: const Icon(Icons.close_rounded),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Text(
                _done
                    ? 'تم حفظ كلمة المرور الجديدة. جميع جلسات التطبيق السابقة أُبطلت.'
                    : _sent
                        ? 'أدخل الرمز المكوّن من 6 أرقام المرسل إلى ${_email.text}، ثم اختر كلمة مرور جديدة.'
                        : 'أدخل البريد الإلكتروني المرتبط بحسابك وسنرسل لك رمز تحقق مكوّناً من 6 أرقام.',
                style: const TextStyle(
                  color: AppColors.muted,
                  fontSize: 12.5,
                  height: 1.8,
                ),
              ),
              const SizedBox(height: 18),
              if (_done) ...[
                InfoBanner(
                  text: _message,
                  icon: Icons.check_circle_rounded,
                  tone: AppColors.success,
                  soft: AppColors.successSoft,
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: OutlinedButton(
                    onPressed: () => Navigator.of(context).pop(),
                    child: const Text('إغلاق'),
                  ),
                ),
              ] else if (!_sent)
                Form(
                  key: _emailFormKey,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      TextFormField(
                        controller: _email,
                        keyboardType: TextInputType.emailAddress,
                        textInputAction: TextInputAction.done,
                        autofillHints: const [AutofillHints.email],
                        decoration: const InputDecoration(
                          labelText: 'البريد الإلكتروني',
                          prefixIcon: Icon(Icons.alternate_email_rounded),
                        ),
                        validator: (value) {
                          final email = value?.trim() ?? '';

                          if (email.isEmpty) {
                            return 'أدخل البريد الإلكتروني';
                          }
                          if (!email.contains('@') || !email.contains('.')) {
                            return 'صيغة البريد غير صحيحة';
                          }
                          return null;
                        },
                        onFieldSubmitted: (_) => _request(),
                      ),
                      if (_error != null) ...[
                        const SizedBox(height: 10),
                        Text(
                          _error!,
                          style: const TextStyle(
                            color: AppColors.danger,
                            fontSize: 12,
                            height: 1.6,
                          ),
                        ),
                      ],
                      const SizedBox(height: 16),
                      LoadingButton(
                        label: 'إرسال رمز الاستعادة',
                        icon: Icons.send_rounded,
                        loading: _busy,
                        onPressed: _busy ? null : _request,
                      ),
                      const SizedBox(height: 12),
                      const Text(
                        'لأسباب أمنية لا نؤكد ما إذا كان البريد مسجلاً؛ ستظهر نفس الرسالة في كل الحالات.',
                        style: TextStyle(
                          color: AppColors.muted,
                          fontSize: 11.5,
                          height: 1.7,
                        ),
                      ),
                    ],
                  ),
                )
              else
                Form(
                  key: _resetFormKey,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      TextFormField(
                        controller: _code,
                        keyboardType: TextInputType.number,
                        textInputAction: TextInputAction.next,
                        autofillHints: const [AutofillHints.oneTimeCode],
                        maxLength: 6,
                        textAlign: TextAlign.center,
                        style: const TextStyle(
                          fontSize: 22,
                          fontWeight: FontWeight.w700,
                          letterSpacing: 8,
                          color: AppColors.deep,
                        ),
                        decoration: const InputDecoration(
                          labelText: 'رمز التحقق',
                          hintText: '000000',
                          counterText: '',
                          prefixIcon: Icon(Icons.password_rounded),
                        ),
                        validator: (value) {
                          final code = value?.trim() ?? '';
                          if (code.length != 6 || int.tryParse(code) == null) {
                            return 'رمز التحقق 6 أرقام';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _password,
                        obscureText: _obscure,
                        textInputAction: TextInputAction.next,
                        decoration: InputDecoration(
                          labelText: 'كلمة المرور الجديدة',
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
                          if (value == null || value.length < 8) {
                            return 'كلمة المرور 8 أحرف على الأقل';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 12),
                      TextFormField(
                        controller: _confirmation,
                        obscureText: _obscure,
                        textInputAction: TextInputAction.done,
                        decoration: const InputDecoration(
                          labelText: 'تأكيد كلمة المرور',
                          prefixIcon: Icon(Icons.lock_reset_rounded),
                        ),
                        validator: (value) {
                          if (value != _password.text) {
                            return 'كلمتا المرور غير متطابقتين';
                          }
                          return null;
                        },
                        onFieldSubmitted: (_) => _reset(),
                      ),
                      if (_error != null) ...[
                        const SizedBox(height: 10),
                        Text(
                          _error!,
                          style: const TextStyle(
                            color: AppColors.danger,
                            fontSize: 12,
                            height: 1.6,
                          ),
                        ),
                      ],
                      const SizedBox(height: 16),
                      LoadingButton(
                        label: 'تعيين كلمة المرور',
                        icon: Icons.check_rounded,
                        loading: _busy,
                        onPressed: _busy ? null : _reset,
                      ),
                      const SizedBox(height: 8),
                      Center(
                        child: TextButton(
                          onPressed: _busy
                              ? null
                              : () => setState(() {
                                    _sent = false;
                                    _error = null;
                                    _code.clear();
                                  }),
                          child: const Text('تغيير البريد أو إعادة إرسال الرمز'),
                        ),
                      ),
                    ],
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }
}
