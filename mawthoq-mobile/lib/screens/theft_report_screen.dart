import 'dart:typed_data';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';

class TheftReportScreen extends StatefulWidget {
  const TheftReportScreen({super.key, required this.device});

  final Device device;

  @override
  State<TheftReportScreen> createState() => _TheftReportScreenState();
}

class _TheftReportScreenState extends State<TheftReportScreen> {
  final _formKey = GlobalKey<FormState>();
  final _details = TextEditingController();
  final _policeNumber = TextEditingController();

  Uint8List? _evidenceBytes;
  String? _evidenceName;
  bool _busy = false;

  @override
  void dispose() {
    _details.dispose();
    _policeNumber.dispose();
    super.dispose();
  }

  Future<void> _pickEvidence() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: const ['pdf', 'jpg', 'jpeg', 'png', 'webp'],
      withData: true,
    );

    final file = result?.files.firstOrNull;

    if (file?.bytes == null) return;

    setState(() {
      _evidenceBytes = file!.bytes;
      _evidenceName = file.name;
    });
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('تأكيد بلاغ السرقة'),
        content: Text(
          'سيُعلن جهاز «${widget.device.title}» مسروقاً ويُمنع من البيع أو نقل الملكية '
          'حتى تراجع الجهة المختصة البلاغ. هل تريد المتابعة؟',
        ),
        actions: [
          TextButton(
              onPressed: () => Navigator.of(context).pop(false),
              child: const Text('رجوع')),
          FilledButton(
              onPressed: () => Navigator.of(context).pop(true),
              child: const Text('تأكيد البلاغ')),
        ],
      ),
    );

    if (confirmed != true) return;
    if (!mounted) return;

    setState(() => _busy = true);

    try {
      await context.read<ApiClient>().postMultipart(
            '/theft-reports',
            {
              'device_id': widget.device.id.toString(),
              'incident_details': _details.text.trim(),
              if (_policeNumber.text.trim().isNotEmpty)
                'police_report_number': _policeNumber.text.trim(),
            },
            fileField: _evidenceBytes == null ? null : 'evidence',
            fileBytes: _evidenceBytes,
            filename: _evidenceName,
          );

      if (!mounted) return;
      showSuccessSnack(
          context, 'تم تسجيل البلاغ، وسيظهر الجهاز كمسروق في الاستعلام العام.');
      Navigator.of(context).pop(true);
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.field('device_id') ?? error.message);
    } catch (_) {
      if (!mounted) return;
      showErrorSnack(context, 'تعذر تسجيل البلاغ، حاول مجدداً.');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('الإبلاغ عن سرقة')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
          children: [
            const PageHeader(
              eyebrow: 'حماية السجل',
              title: 'بلاغ سرقة\nيوقف البيع.',
              subtitle:
                  'سيُعلن الجهاز مسروقاً لكل من يفحصه حتى تنتهي مراجعة الجهة المختصة.',
            ),
            const SizedBox(height: 20),
            AppCard(
              child: Row(
                children: [
                  Container(
                    width: 42,
                    height: 42,
                    decoration: BoxDecoration(
                      color: AppColors.mint,
                      borderRadius: BorderRadius.circular(AppRadii.sm),
                    ),
                    child: const Icon(Icons.smartphone_rounded,
                        color: AppColors.primary, size: 21),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          widget.device.title,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontWeight: FontWeight.w700,
                            fontSize: 14.5,
                            color: AppColors.deep,
                          ),
                        ),
                        const SizedBox(height: 2),
                        const Text(
                          'الجهاز الذي سيُسجّل البلاغ عليه',
                          style:
                              TextStyle(fontSize: 11.5, color: AppColors.muted),
                        ),
                      ],
                    ),
                  ),
                  StatusChip(widget.device.status),
                ],
              ),
            ),
            const SizedBox(height: 14),
            const InfoBanner.danger(
              text:
                  'سيُقفل الجهاز من أي بيع أو نقل ملكية فوراً، ويظهر للجميع كجهاز مسروق حتى تُراجع الجهة المختصة البلاغ.',
            ),
            const SizedBox(height: 20),
            TextFormField(
              controller: _details,
              maxLines: 5,
              decoration: const InputDecoration(
                labelText: 'تفاصيل الواقعة',
                alignLabelWithHint: true,
                prefixIcon: Icon(Icons.description_outlined),
              ),
              validator: (value) {
                final text = value?.trim() ?? '';

                if (text.isEmpty) return 'اكتب تفاصيل الواقعة';
                if (text.length < 10) return 'التفاصيل قصيرة جداً';

                return null;
              },
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _policeNumber,
              decoration: const InputDecoration(
                labelText: 'رقم المحضر (اختياري)',
                prefixIcon: Icon(Icons.gavel_rounded),
              ),
            ),
            const SizedBox(height: 14),
            OutlinedButton.icon(
              onPressed: _busy ? null : _pickEvidence,
              icon: Icon(_evidenceBytes == null
                  ? Icons.attach_file_rounded
                  : Icons.check_circle_rounded),
              label: Text(_evidenceName ?? 'إرفاق مستند (اختياري)'),
            ),
            const SizedBox(height: 24),
            LoadingButton(
              label: 'تسجيل البلاغ',
              icon: Icons.report_rounded,
              loading: _busy,
              onPressed: _submit,
            ),
          ],
        ),
      ),
    );
  }
}
