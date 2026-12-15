import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/auth_controller.dart';
import '../core/theme.dart';
import '../widgets/common.dart';

class EmailVerificationScreen extends StatefulWidget {
  const EmailVerificationScreen({super.key, required this.challenge});

  final LoginChallenge challenge;

  @override
  State<EmailVerificationScreen> createState() =>
      _EmailVerificationScreenState();
}

class _EmailVerificationScreenState extends State<EmailVerificationScreen> {
  final _formKey = GlobalKey<FormState>();
  final _code = TextEditingController();
  late int _challengeId = widget.challenge.challengeId;
  bool _busy = false;

  @override
  void dispose() {
    _code.dispose();
    super.dispose();
  }

  Future<void> _verify() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _busy = true);

    try {
      await context.read<AuthController>().verifyRegistration(
            challengeId: _challengeId,
            code: _code.text,
          );

      if (!mounted) return;
      Navigator.of(context).popUntil((route) => route.isFirst);
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.field('code') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر التحقق من الرمز، حاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _resend() async {
    setState(() => _busy = true);

    try {
      final challenge = await context
          .read<AuthController>()
          .resendRegistration(_challengeId);

      if (!mounted) return;
      setState(() {
        _challengeId = challenge.challengeId;
        _code.clear();
      });
      showSuccessSnack(context, 'أرسلنا رمزاً جديداً إلى بريدك.');
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر إعادة إرسال الرمز.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('تأكيد البريد')),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(20, 18, 20, 30),
        children: [
          const PageHeader(
            eyebrow: 'خطوة أخيرة',
            title: 'أدخل رمز التحقق',
            subtitle:
                'أرسلنا رمزاً مكوناً من 6 أرقام إلى بريدك. الرمز صالح 10 دقائق ويُستخدم مرة واحدة.',
          ),
          const SizedBox(height: 18),
          AppCard(
            child: Form(
              key: _formKey,
              child: Column(
                children: [
                  InfoBanner(
                    text: widget.challenge.email,
                    icon: Icons.mark_email_read_rounded,
                    tone: AppColors.success,
                    soft: AppColors.successSoft,
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _code,
                    keyboardType: TextInputType.number,
                    textInputAction: TextInputAction.done,
                    autofillHints: const [AutofillHints.oneTimeCode],
                    maxLength: 6,
                    textAlign: TextAlign.center,
                    style: const TextStyle(
                      fontSize: 23,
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
                    onFieldSubmitted: (_) => _verify(),
                  ),
                  const SizedBox(height: 16),
                  LoadingButton(
                    label: 'تأكيد الحساب والدخول',
                    icon: Icons.verified_rounded,
                    loading: _busy,
                    onPressed: _verify,
                  ),
                  const SizedBox(height: 8),
                  TextButton(
                    onPressed: _busy ? null : _resend,
                    child: const Text('إعادة إرسال الرمز'),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
