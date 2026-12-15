import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/imei.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';

class ImeiCheckScreen extends StatefulWidget {
  const ImeiCheckScreen({super.key, this.showAppBar = false});

  final bool showAppBar;

  @override
  State<ImeiCheckScreen> createState() => _ImeiCheckScreenState();
}

class _ImeiCheckScreenState extends State<ImeiCheckScreen> {
  final _formKey = GlobalKey<FormState>();
  final _imei = TextEditingController();
  final _scroll = ScrollController(keepScrollOffset: false);

  bool _busy = false;
  LookupResult? _result;
  String? _error;

  @override
  void dispose() {
    _imei.dispose();
    _scroll.dispose();
    super.dispose();
  }

  Future<void> _check() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _busy = true;
      _error = null;
      _result = null;
    });

    try {
      final payload = await context.read<ApiClient>().post('/check-imei', {
        'imei': Imei.normalize(_imei.text),
      });

      if (!mounted) return;
      setState(() => _result =
          LookupResult.fromJson(payload['data'] as Map<String, dynamic>));
    } on ApiException catch (error) {
      if (!mounted) return;
      setState(() => _error = error.field('imei') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      setState(() => _error = 'تعذر إتمام الفحص، تحقق من الاتصال.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.sand,
      appBar: widget.showAppBar ? AppBar(title: const Text('فحص IMEI')) : null,
      body: ListView(
        controller: _scroll,
        padding: EdgeInsets.zero,
        children: [
          DarkHero(
            watermark: 'فحص',
            padding:
                EdgeInsets.fromLTRB(22, widget.showAppBar ? 14 : 0, 22, 26),
            child: SafeArea(
              top: !widget.showAppBar,
              bottom: false,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      const BrandMark(onDark: true, size: 42),
                      const SizedBox(width: 11),
                      const Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'موثوق',
                            style: TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              height: 1.2,
                            ),
                          ),
                          SizedBox(height: 2),
                          Text(
                            'سجل ملكية الأجهزة',
                            style: TextStyle(
                                fontSize: 10.5, color: Colors.white60),
                          ),
                        ],
                      ),
                      const Spacer(),
                      Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 10, vertical: 6),
                        decoration: BoxDecoration(
                          color: Colors.white.withOpacity(0.07),
                          borderRadius: BorderRadius.circular(AppRadii.pill),
                          border:
                              Border.all(color: Colors.white.withOpacity(0.14)),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.public_rounded,
                                size: 13, color: AppColors.mintBright),
                            const SizedBox(width: 5),
                            Text(
                              'بدون حساب',
                              style:
                                  AppText.serial.copyWith(color: Colors.white),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 22),
                  const Eyebrow('الفحص العام', onDark: true),
                  const SizedBox(height: 10),
                  const Text(
                    'افحص الجهاز قبل أن تدفع.',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 27,
                      fontWeight: FontWeight.w700,
                      height: 1.32,
                      letterSpacing: 0,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'أدخل رقم IMEI لمعرفة ما إذا كان الجهاز مسجلاً، وهل عليه بلاغ سرقة أو نقل ملكية معلق.',
                    style: TextStyle(
                      color: Colors.white.withOpacity(0.72),
                      height: 1.8,
                      fontSize: 12.5,
                    ),
                  ),
                ],
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 32),
            child: Column(
              children: [
                AppCard(
                  padding: const EdgeInsets.fromLTRB(18, 18, 18, 18),
                  child: Form(
                    key: _formKey,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            const Text(
                              'رقم IMEI',
                              style: TextStyle(
                                fontSize: 13.5,
                                fontWeight: FontWeight.w600,
                                color: AppColors.deep,
                              ),
                            ),
                            const Spacer(),
                            Text(
                              '15 رقماً',
                              style: AppText.serial.copyWith(
                                color: AppColors.muted,
                                letterSpacing: 0.2,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 10),
                        TextFormField(
                          controller: _imei,
                          keyboardType: TextInputType.number,
                          textInputAction: TextInputAction.search,
                          style: AppText.imei.copyWith(
                            fontSize: 14,
                            color: AppColors.ink,
                            letterSpacing: 2,
                          ),
                          decoration: const InputDecoration(
                            hintText: '356938035643809',
                            prefixIcon: Icon(Icons.pin_outlined),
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
                          onFieldSubmitted: (_) => _check(),
                        ),
                        const SizedBox(height: 8),
                        const Text(
                          'للعثور على الرقم: اطلب من البائع كتابة *#06# في جهازه.',
                          style: TextStyle(
                              fontSize: 11,
                              color: AppColors.muted,
                              height: 1.6),
                        ),
                        const SizedBox(height: 14),
                        LoadingButton(
                          label: 'فحص الجهاز',
                          icon: Icons.search_rounded,
                          loading: _busy,
                          onPressed: _check,
                        ),
                      ],
                    ),
                  ),
                ),
                if (_error != null) ...[
                  const SizedBox(height: 14),
                  InfoBanner.danger(text: _error!),
                ],
                if (_result != null) ...[
                  const SizedBox(height: 16),
                  _ResultCard(result: _result!),
                ],
                const SizedBox(height: 16),
                const _LegendCard(),
                const SizedBox(height: 16),
                const Text(
                  'تنبيه: غياب بلاغ السرقة لا يُعد ضماناً قانونياً كاملاً. توثيق موثوق يعتمد على ما سُجّل في المنصة حتى لحظة الفحص.',
                  style: TextStyle(
                      fontSize: 11, color: AppColors.muted, height: 1.8),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _ResultCard extends StatelessWidget {
  const _ResultCard({required this.result});

  final LookupResult result;

  @override
  Widget build(BuildContext context) {
    final (Color color, Color soft, IconData icon) = switch (result.status) {
      'clean' => (
          AppColors.success,
          AppColors.successSoft,
          Icons.verified_rounded
        ),
      'stolen' => (
          AppColors.danger,
          AppColors.dangerSoft,
          Icons.gpp_bad_rounded
        ),
      'pending_transfer' => (
          AppColors.warning,
          AppColors.warningSoft,
          Icons.hourglass_top_rounded
        ),
      _ => (AppColors.muted, AppColors.sandDeep, Icons.help_outline_rounded),
    };

    final deviceTitle = '${result.brand ?? ''} ${result.model ?? ''}'.trim();

    return Container(
      clipBehavior: Clip.antiAlias,
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(AppRadii.xl),
        border: Border.all(color: AppColors.line),
        boxShadow: appCardShadow,
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(height: 4, color: color),
          Padding(
            padding: const EdgeInsets.fromLTRB(18, 16, 18, 18),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 10, vertical: 5),
                      decoration: BoxDecoration(
                        color: soft,
                        borderRadius: BorderRadius.circular(AppRadii.pill),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Container(
                            width: 6,
                            height: 6,
                            decoration: BoxDecoration(
                                color: color, shape: BoxShape.circle),
                          ),
                          const SizedBox(width: 6),
                          Text(
                            statusLabel(result.status),
                            style: TextStyle(
                              color: color,
                              fontSize: 11.5,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ],
                      ),
                    ),
                    const Spacer(),
                    Text(
                      'MOUTHOQ · DEVICE RECORD',
                      style: AppText.serial.copyWith(
                        color: AppColors.muted,
                        fontSize: 8.5,
                        letterSpacing: 1.1,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            deviceTitle.isEmpty
                                ? statusLabel(result.status)
                                : deviceTitle,
                            style: const TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.w700,
                              color: AppColors.deep,
                              height: 1.4,
                            ),
                          ),
                          const SizedBox(height: 5),
                          Text(
                            'IMEI · ${maskImei(result.imei)}',
                            textDirection: TextDirection.ltr,
                            style: AppText.imei
                                .copyWith(color: AppColors.muted, fontSize: 11),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(width: 12),
                    Container(
                      width: 46,
                      height: 46,
                      decoration: BoxDecoration(
                        color: AppColors.mint,
                        borderRadius: BorderRadius.circular(AppRadii.md),
                      ),
                      child: Icon(icon, color: AppColors.primary, size: 23),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Text(
                  result.message,
                  style: const TextStyle(
                      height: 1.75, fontSize: 12.5, color: AppColors.ink),
                ),
                if (result.brand != null) ...[
                  const SizedBox(height: 12),
                  Container(height: 1, color: AppColors.line),
                  const SizedBox(height: 8),
                  InfoRow('تاريخ التسجيل', formatDate(result.registeredAt)),
                  if (result.ownerName != null)
                    InfoRow('اسم المالك', result.ownerName!),
                ],
                const SizedBox(height: 12),
                Row(
                  children: [
                    StampBadge(
                      result.status == 'clean'
                          ? 'موثّق'
                          : statusLabel(result.status),
                      color: color,
                    ),
                    const Spacer(),
                    Text(
                      'نتيجة الفحص لحظة الطلب',
                      style: AppText.serial.copyWith(color: AppColors.muted),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _LegendCard extends StatelessWidget {
  const _LegendCard();

  @override
  Widget build(BuildContext context) {
    return const AppCard(
      padding: EdgeInsets.fromLTRB(18, 16, 18, 16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'كيف تقرأ النتيجة؟',
            style: TextStyle(
                fontSize: 13.5,
                fontWeight: FontWeight.w600,
                color: AppColors.deep),
          ),
          SizedBox(height: 12),
          _LegendRow(
            color: AppColors.success,
            soft: AppColors.successSoft,
            title: 'سجل نظيف',
            text: 'مسجّل باسم مالكه، ولا بلاغ سرقة ولا نقل معلق.',
          ),
          _LegendRow(
            color: AppColors.danger,
            soft: AppColors.dangerSoft,
            title: 'مسروق',
            text: 'عليه بلاغ سرقة ساري. لا تشترِ الجهاز.',
          ),
          _LegendRow(
            color: AppColors.warning,
            soft: AppColors.warningSoft,
            title: 'نقل ملكية معلق',
            text: 'بيع قيد فترة التعليق، ويمكن إلغاؤه من البائع.',
          ),
          _LegendRow(
            color: AppColors.muted,
            soft: AppColors.sandDeep,
            title: 'غير مسجل',
            text: 'لا سجل في موثوق بهذا الرقم حتى لحظة الفحص.',
            last: true,
          ),
        ],
      ),
    );
  }
}

class _LegendRow extends StatelessWidget {
  const _LegendRow({
    required this.color,
    required this.soft,
    required this.title,
    required this.text,
    this.last = false,
  });

  final Color color;
  final Color soft;
  final String title;
  final String text;
  final bool last;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(bottom: last ? 0 : 10),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            margin: const EdgeInsets.only(top: 5),
            width: 8,
            height: 8,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 9),
          Expanded(
            child: RichText(
              text: TextSpan(
                style: const TextStyle(
                    fontFamily: AppFonts.family, fontSize: 11.5, height: 1.7),
                children: [
                  TextSpan(
                    text: '$title — ',
                    style: TextStyle(
                        color: color, fontWeight: FontWeight.w600, height: 1.7),
                  ),
                  TextSpan(
                      text: text,
                      style:
                          const TextStyle(color: AppColors.muted, height: 1.7)),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
