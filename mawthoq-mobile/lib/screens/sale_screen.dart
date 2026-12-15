import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';

class SaleScreen extends StatefulWidget {
  const SaleScreen({super.key, required this.device});

  final Device device;

  @override
  State<SaleScreen> createState() => _SaleScreenState();
}

class _SaleScreenState extends State<SaleScreen> {
  final _formKey = GlobalKey<FormState>();
  final _buyerName = TextEditingController();
  final _buyerNationalId = TextEditingController();
  final _buyerPhone = TextEditingController();
  final _price = TextEditingController();

  double _hours = 72;
  bool _busy = false;

  @override
  void dispose() {
    _buyerName.dispose();
    _buyerNationalId.dispose();
    _buyerPhone.dispose();
    _price.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    final price = _price.text.trim();
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('تأكيد بدء البيع'),
        content: Text(
          'سيبدأ نقل ملكية «${widget.device.title}» إلى ${_buyerName.text.trim()} '
          'بفترة تعليق ${_hours.round()} ساعة'
          '${price.isEmpty ? '' : '، بسعر ${formatPrice(price)}'}.'
          '\n\nيمكنك إلغاء المعاملة خلال فترة التعليق، وبعدها يُكتمل النقل تلقائياً.',
        ),
        actions: [
          TextButton(
              onPressed: () => Navigator.of(context).pop(false),
              child: const Text('مراجعة')),
          FilledButton(
              onPressed: () => Navigator.of(context).pop(true),
              child: const Text('تأكيد البيع')),
        ],
      ),
    );

    if (confirmed != true) return;
    if (!mounted) return;

    setState(() => _busy = true);

    try {
      await context.read<ApiClient>().post('/transactions', {
        'device_id': widget.device.id,
        'buyer_full_name': _buyerName.text.trim(),
        'buyer_national_id_or_passport': _buyerNationalId.text.trim(),
        if (_buyerPhone.text.trim().isNotEmpty)
          'buyer_phone': _buyerPhone.text.trim(),
        if (_price.text.trim().isNotEmpty)
          'sale_price': double.tryParse(_price.text.trim()),
        'holding_hours': _hours.round(),
      });

      if (!mounted) return;
      showSuccessSnack(context,
          'بدأت فترة التعليق، وسيُكتمل النقل تلقائياً بعد ${_hours.round()} ساعة.');
      Navigator.of(context).pop(true);
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.field('device_id') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر بدء البيع، حاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('بيع الجهاز')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
          children: [
            const PageHeader(
              eyebrow: 'نقل ملكية محمي',
              title: 'بِع بثقة،\nوبفترة تعليق.',
              subtitle:
                  'لن ينتقل الجهاز فوراً؛ تبقى المعاملة قابلة للإلغاء قبل الإتمام.',
            ),
            const SizedBox(height: 20),
            AppCard(
              child: Row(
                children: [
                  const Icon(Icons.smartphone_rounded, color: mawthoqGreen),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      widget.device.title,
                      style: const TextStyle(
                          fontWeight: FontWeight.w700, color: mawthoqDeep),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 14),
            const InfoBanner(
              text:
                  'لن يُنقل الجهاز فوراً: تبدأ فترة تعليق قابلة للإلغاء، ثم يُكتمل النقل تلقائياً ويُفتح سجل ملكية جديد باسم المشتري.',
            ),
            const SizedBox(height: 18),
            const SectionTitle('بيانات المشتري'),
            const SizedBox(height: 12),
            TextFormField(
              controller: _buyerName,
              decoration: const InputDecoration(
                labelText: 'الاسم الكامل للمشتري',
                prefixIcon: Icon(Icons.person_outline_rounded),
              ),
              validator: (value) => (value == null || value.trim().isEmpty)
                  ? 'أدخل اسم المشتري'
                  : null,
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _buyerNationalId,
              keyboardType: TextInputType.number,
              decoration: const InputDecoration(
                labelText: 'رقم الهوية أو جواز السفر',
                prefixIcon: Icon(Icons.badge_outlined),
              ),
              validator: (value) {
                final text = value?.trim() ?? '';

                if (text.isEmpty) return 'أدخل رقم هوية المشتري';
                if (text.length < 8) return 'رقم الهوية قصير جداً';

                return null;
              },
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _buyerPhone,
              keyboardType: TextInputType.phone,
              decoration: const InputDecoration(
                labelText: 'جوال المشتري (اختياري)',
                prefixIcon: Icon(Icons.phone_rounded),
              ),
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _price,
              keyboardType:
                  const TextInputType.numberWithOptions(decimal: true),
              decoration: const InputDecoration(
                labelText: 'سعر البيع (اختياري)',
                prefixIcon: Icon(Icons.payments_outlined),
              ),
            ),
            const SizedBox(height: 22),
            AppCard(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'فترة التعليق',
                        style: TextStyle(
                            fontWeight: FontWeight.w700, color: mawthoqDeep),
                      ),
                      Text(
                        '${_hours.round()} ساعة',
                        style: const TextStyle(
                          fontWeight: FontWeight.w800,
                          color: mawthoqGreen,
                          fontSize: 16,
                        ),
                      ),
                    ],
                  ),
                  Slider(
                    value: _hours,
                    min: 24,
                    max: 72,
                    divisions: 48,
                    activeColor: mawthoqGreen,
                    onChanged: _busy
                        ? null
                        : (value) => setState(() => _hours = value),
                  ),
                  const Text(
                    'خلال هذه الفترة يمكن إلغاء البيع، وبعد انتهائها يُنقل الجهاز تلقائياً إلى المشتري ويُحفظ في سجل الملكية.',
                    style: TextStyle(
                        fontSize: 12.5, color: AppColors.muted, height: 1.7),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            LoadingButton(
              label: 'تأكيد البيع وبدء التعليق',
              icon: Icons.handshake_outlined,
              loading: _busy,
              onPressed: _submit,
            ),
          ],
        ),
      ),
    );
  }
}
