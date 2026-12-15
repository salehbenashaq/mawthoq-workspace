import 'dart:typed_data';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/auth_controller.dart';
import '../core/theme.dart';
import '../widgets/common.dart';
import 'email_verification_screen.dart';

class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final _formKey = GlobalKey<FormState>();
  final _fullName = TextEditingController();
  final _email = TextEditingController();
  final _phone = TextEditingController();
  final _nationalId = TextEditingController();
  final _password = TextEditingController();
  final _passwordConfirm = TextEditingController();

  final _shopName = TextEditingController();
  final _ownerName = TextEditingController();
  final _commercialRegister = TextEditingController();
  final _shopPhone = TextEditingController();
  final _shopEmail = TextEditingController();

  bool _isShop = false;
  bool _busy = false;
  bool _accepted = false;
  bool _showPasswords = false;
  String _identityType = 'national_id';

  Uint8List? _identityBytes;
  String? _identityName;
  Uint8List? _documentBytes;
  String? _documentName;

  @override
  void dispose() {
    for (final controller in [
      _fullName,
      _email,
      _phone,
      _nationalId,
      _password,
      _passwordConfirm,
      _shopName,
      _ownerName,
      _commercialRegister,
      _shopPhone,
      _shopEmail,
    ]) {
      controller.dispose();
    }
    super.dispose();
  }

  Future<void> _pickDocument() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: const ['pdf', 'jpg', 'jpeg', 'png', 'webp'],
      withData: true,
    );

    final file = result?.files.firstOrNull;

    if (file == null) return;

    if (file.bytes == null) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر قراءة الملف، جرّب ملفاً آخر.');
      return;
    }

    setState(() {
      _documentBytes = file.bytes;
      _documentName = file.name;
    });
  }

  Future<void> _pickIdentity() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: const ['pdf', 'jpg', 'jpeg', 'png', 'webp'],
      withData: true,
    );

    final file = result?.files.firstOrNull;

    if (file == null) return;

    if (file.bytes == null) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر قراءة صورة الوثيقة، جرّب ملفاً آخر.');
      return;
    }

    setState(() {
      _identityBytes = file.bytes;
      _identityName = file.name;
    });
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    if (_identityBytes == null) {
      showErrorSnack(
          context, 'أرفق صورة الهوية أو الإقامة أو الجواز لإكمال التسجيل.');
      return;
    }

    if (!_accepted) {
      showErrorSnack(context, 'أقرّ بصحة البيانات ومطابقة الرقم للصورة أولاً.');
      return;
    }

    if (_isShop && _documentBytes == null) {
      showErrorSnack(context, 'أرفق صورة السجل التجاري لإكمال تسجيل المحل.');
      return;
    }

    final auth = context.read<AuthController>();
    setState(() => _busy = true);

    try {
      final LoginChallenge challenge;

      if (_isShop) {
        challenge = await auth.registerShop(
          fullName: _fullName.text,
          email: _email.text,
          password: _password.text,
          passwordConfirmation: _passwordConfirm.text,
          phoneNumber: _phone.text,
          nationalId: _nationalId.text,
          identityDocumentType: _identityType,
          identityBytes: _identityBytes!,
          identityFilename: _identityName ?? 'identity.jpg',
          shopName: _shopName.text,
          ownerName: _ownerName.text,
          commercialRegisterNumber: _commercialRegister.text,
          shopPhone: _shopPhone.text,
          shopEmail: _shopEmail.text,
          documentBytes: _documentBytes!,
          documentName: _documentName ?? 'commercial-register.pdf',
        );
      } else {
        challenge = await auth.registerIndividual(
          fullName: _fullName.text,
          email: _email.text,
          password: _password.text,
          passwordConfirmation: _passwordConfirm.text,
          phoneNumber: _phone.text,
          nationalId: _nationalId.text,
          identityDocumentType: _identityType,
          identityBytes: _identityBytes!,
          identityFilename: _identityName ?? 'identity.jpg',
        );
      }

      if (!mounted) return;
      Navigator.of(context).pushReplacement(
        MaterialPageRoute<void>(
          builder: (_) => EmailVerificationScreen(challenge: challenge),
        ),
      );
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(
          context, error.fieldErrors.values.firstOrNull ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر إنشاء الحساب، حاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('إنشاء حساب')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
          children: [
            const PageHeader(
              eyebrow: 'حساب جديد',
              title: 'انضم إلى موثوق',
              subtitle:
                  'بياناتك الأساسية، ثم صورة الهوية ورقمها للتحقق قبل اعتماد التوثيق.',
            ),
            const SizedBox(height: 18),
            SegmentedButton<bool>(
              segments: const [
                ButtonSegment(
                    value: false,
                    label: Text('حساب فرد'),
                    icon: Icon(Icons.person_outline)),
                ButtonSegment(
                    value: true,
                    label: Text('حساب محل'),
                    icon: Icon(Icons.storefront_outlined)),
              ],
              selected: {_isShop},
              onSelectionChanged: (selection) =>
                  setState(() => _isShop = selection.first),
            ),
            const SizedBox(height: 22),
            const SectionTitle('بيانات الحساب'),
            const SizedBox(height: 12),
            _field(_fullName, 'الاسم الكامل', Icons.person_outline,
                required: true),
            const SizedBox(height: 14),
            _field(_email, 'البريد الإلكتروني', Icons.alternate_email_rounded,
                required: true, keyboard: TextInputType.emailAddress),
            const SizedBox(height: 14),
            _field(_phone, 'رقم الجوال', Icons.phone_rounded,
                required: true, keyboard: TextInputType.phone),
            const SizedBox(height: 14),
            _field(_password, 'كلمة المرور', Icons.lock_outline_rounded,
                required: true, obscure: true, reveal: true),
            const SizedBox(height: 14),
            _field(
                _passwordConfirm, 'تأكيد كلمة المرور', Icons.lock_reset_rounded,
                required: true, obscure: true, confirm: true, reveal: true),
            const SizedBox(height: 24),
            const SectionTitle('توثيق الهوية',
                subtitle: 'إلزامي لكل حساب جديد.'),
            const SizedBox(height: 12),
            DropdownButtonFormField<String>(
              value: _identityType,
              decoration: const InputDecoration(
                labelText: 'نوع الوثيقة',
                prefixIcon: Icon(Icons.badge_outlined),
              ),
              items: const [
                DropdownMenuItem(
                    value: 'national_id', child: Text('هوية وطنية')),
                DropdownMenuItem(value: 'iqama', child: Text('إقامة')),
                DropdownMenuItem(value: 'passport', child: Text('جواز سفر')),
              ],
              onChanged: (value) =>
                  setState(() => _identityType = value ?? 'national_id'),
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _nationalId,
              keyboardType: _identityType == 'passport'
                  ? TextInputType.text
                  : TextInputType.number,
              decoration: const InputDecoration(
                labelText: 'رقم الوثيقة',
                prefixIcon: Icon(Icons.numbers_rounded),
                helperText: 'اكتب الرقم كما هو مطبوع على الوثيقة.',
              ),
              validator: (value) {
                final text = value?.trim() ?? '';

                if (text.isEmpty) {
                  return 'رقم الهوية أو الإقامة أو الجواز مطلوب';
                }

                if (_identityType == 'passport') {
                  return RegExp(r'^[A-Za-z0-9]{6,20}$').hasMatch(text)
                      ? null
                      : 'رقم الجواز غير صالح';
                }

                return RegExp(r'^\d{10}$').hasMatch(text)
                    ? null
                    : 'يجب أن يكون 10 أرقام';
              },
            ),
            const SizedBox(height: 14),
            OutlinedButton.icon(
              onPressed: _busy ? null : _pickIdentity,
              icon: Icon(_identityBytes == null
                  ? Icons.upload_file_rounded
                  : Icons.check_circle_rounded),
              label: Text(
                  _identityName ?? 'إرفاق صورة الهوية أو الإقامة أو الجواز'),
            ),
            const SizedBox(height: 10),
            const InfoBanner(
              text:
                  'تُحفظ الوثيقة في مساحة خاصة، ويطابق موظف الجهة المختصة الرقم المدخل مع الصورة قبل اعتماد الحساب.',
            ),
            if (_isShop) ...[
              const SizedBox(height: 24),
              const SectionTitle('بيانات المحل'),
              const SizedBox(height: 14),
              _field(_shopName, 'اسم المحل', Icons.storefront_outlined,
                  required: true),
              const SizedBox(height: 14),
              _field(_ownerName, 'اسم صاحب المحل', Icons.badge_outlined,
                  required: true),
              const SizedBox(height: 14),
              _field(_commercialRegister, 'رقم السجل التجاري',
                  Icons.numbers_rounded,
                  required: true),
              const SizedBox(height: 14),
              _field(_shopPhone, 'هاتف المحل', Icons.call_outlined,
                  required: true, keyboard: TextInputType.phone),
              const SizedBox(height: 14),
              _field(_shopEmail, 'بريد المحل', Icons.mail_outline_rounded,
                  required: true, keyboard: TextInputType.emailAddress),
              const SizedBox(height: 14),
              OutlinedButton.icon(
                onPressed: _busy ? null : _pickDocument,
                icon: Icon(
                  _documentBytes == null
                      ? Icons.upload_file_rounded
                      : Icons.check_circle_rounded,
                ),
                label:
                    Text(_documentName ?? 'إرفاق السجل التجاري (PDF أو صورة)'),
              ),
              const SizedBox(height: 8),
              const Text(
                'يبقى ملف المحل «قيد المراجعة» حتى تعتمده الجهة المختصة، ويمكنك استخدام الحساب فوراً.',
                style: TextStyle(
                    fontSize: 12.5, color: AppColors.muted, height: 1.6),
              ),
            ],
            const SizedBox(height: 20),
            CheckboxListTile(
              value: _accepted,
              onChanged: (value) => setState(() => _accepted = value ?? false),
              controlAffinity: ListTileControlAffinity.leading,
              contentPadding: EdgeInsets.zero,
              title: const Text(
                'أُقر بأن البيانات صحيحة، وأن رقم الوثيقة يطابق الصورة المرفقة.',
                style: TextStyle(
                    fontSize: 12.5, color: AppColors.muted, height: 1.6),
              ),
            ),
            const SizedBox(height: 14),
            LoadingButton(
              label: 'إنشاء الحساب وإرسال الوثيقة',
              icon: Icons.person_add_alt_1_rounded,
              loading: _busy,
              onPressed: _submit,
            ),
          ],
        ),
      ),
    );
  }

  Widget _field(
    TextEditingController controller,
    String label,
    IconData icon, {
    bool required = false,
    bool obscure = false,
    bool confirm = false,
    bool reveal = false,
    TextInputType? keyboard,
  }) {
    return TextFormField(
      controller: controller,
      obscureText: obscure && !(reveal && _showPasswords),
      keyboardType: keyboard,
      decoration: InputDecoration(
        labelText: label,
        prefixIcon: Icon(icon),
        suffixIcon: reveal
            ? IconButton(
                tooltip:
                    _showPasswords ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور',
                onPressed: () =>
                    setState(() => _showPasswords = !_showPasswords),
                icon: Icon(
                  _showPasswords
                      ? Icons.visibility_rounded
                      : Icons.visibility_off_rounded,
                  size: 20,
                ),
              )
            : null,
      ),
      validator: (value) {
        final text = value?.trim() ?? '';

        if (required && text.isEmpty) return 'هذا الحقل مطلوب';

        if (confirm && text != _password.text) {
          return 'كلمتا المرور غير متطابقتين';
        }

        if (obscure && text.isNotEmpty && text.length < 8) {
          return 'كلمة المرور 8 أحرف على الأقل';
        }

        if (keyboard == TextInputType.emailAddress &&
            text.isNotEmpty &&
            !text.contains('@')) {
          return 'صيغة البريد غير صحيحة';
        }

        return null;
      },
    );
  }
}
