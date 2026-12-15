import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/imei.dart';
import '../widgets/common.dart';

class AddDeviceScreen extends StatefulWidget {
  const AddDeviceScreen({super.key});

  @override
  State<AddDeviceScreen> createState() => _AddDeviceScreenState();
}

class _AddDeviceScreenState extends State<AddDeviceScreen> {
  final _formKey = GlobalKey<FormState>();
  final _imei = TextEditingController();
  final _brand = TextEditingController();
  final _model = TextEditingController();
  final _color = TextEditingController();

  bool _busy = false;
  String? _serverImeiError;

  @override
  void dispose() {
    _imei.dispose();
    _brand.dispose();
    _model.dispose();
    _color.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    setState(() => _serverImeiError = null);

    if (!_formKey.currentState!.validate()) return;

    setState(() => _busy = true);

    try {
      await context.read<ApiClient>().post('/devices', {
        'imei': Imei.normalize(_imei.text),
        'brand': _brand.text.trim(),
        'model': _model.text.trim(),
        if (_color.text.trim().isNotEmpty) 'color': _color.text.trim(),
      });

      if (!mounted) return;
      showSuccessSnack(context, 'تم تسجيل الجهاز باسمك بنجاح.');
      Navigator.of(context).pop(true);
    } on ApiException catch (error) {
      if (!mounted) return;

      final imeiError = error.field('imei');
      setState(() => _serverImeiError = imeiError);
      showErrorSnack(context, imeiError ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر تسجيل الجهاز، حاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('تسجيل جهاز جديد')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
          children: [
            const PageHeader(
              eyebrow: 'إضافة إلى السجل',
              title: 'سجّل جهازك\nمرة واحدة.',
              subtitle:
                  'يُربط الجهاز باسمك وسجل ملكية دائم؛ تحقق من الرقم قبل الحفظ.',
            ),
            const SizedBox(height: 22),
            const SectionTitle(
              'بيانات الجهاز',
              subtitle:
                  'يُسجَّل الجهاز باسمك مباشرة إذا لم يكن مسجلاً مسبقاً في المنصة.',
            ),
            const SizedBox(height: 14),
            AppCard(
              child: Column(
                children: [
                  TextFormField(
                    controller: _imei,
                    keyboardType: TextInputType.number,
                    textInputAction: TextInputAction.next,
                    decoration: InputDecoration(
                      labelText: 'رقم IMEI',
                      hintText: '15 رقماً',
                      prefixIcon: const Icon(Icons.pin_outlined),
                      errorText: _serverImeiError,
                    ),
                    validator: (value) {
                      final text = Imei.normalize(value ?? '');

                      if (text.isEmpty) return 'أدخل رقم IMEI';
                      if (text.length != 15) {
                        return 'رقم IMEI يجب أن يكون 15 رقماً';
                      }
                      if (!Imei.passesLuhn(text)) {
                        return 'رقم IMEI غير صحيح (فشل التحقق)';
                      }

                      return null;
                    },
                  ),
                  const SizedBox(height: 14),
                  TextFormField(
                    controller: _brand,
                    textInputAction: TextInputAction.next,
                    decoration: const InputDecoration(
                      labelText: 'الشركة المصنعة',
                      prefixIcon: Icon(Icons.business_rounded),
                    ),
                    validator: (value) =>
                        (value == null || value.trim().isEmpty)
                            ? 'أدخل الشركة المصنعة'
                            : null,
                  ),
                  const SizedBox(height: 14),
                  TextFormField(
                    controller: _model,
                    textInputAction: TextInputAction.next,
                    decoration: const InputDecoration(
                      labelText: 'الطراز',
                      prefixIcon: Icon(Icons.memory_rounded),
                    ),
                    validator: (value) =>
                        (value == null || value.trim().isEmpty)
                            ? 'أدخل الطراز'
                            : null,
                  ),
                  const SizedBox(height: 14),
                  TextFormField(
                    controller: _color,
                    textInputAction: TextInputAction.done,
                    onFieldSubmitted: (_) => _submit(),
                    decoration: const InputDecoration(
                      labelText: 'اللون (اختياري)',
                      prefixIcon: Icon(Icons.palette_outlined),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 22),
            LoadingButton(
              label: 'تسجيل الجهاز',
              icon: Icons.verified_rounded,
              loading: _busy,
              onPressed: _submit,
            ),
            const SizedBox(height: 16),
            const InfoBanner(
              text:
                  'لتجنب رفض الرقم: افتح تطبيق الاتصال واكتب *#06# لنسخ IMEI الصحيح للجهاز.',
            ),
          ],
        ),
      ),
    );
  }
}
