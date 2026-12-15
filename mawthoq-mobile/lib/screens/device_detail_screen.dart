import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';
import 'sale_screen.dart';
import 'theft_report_screen.dart';

class DeviceDetailScreen extends StatefulWidget {
  const DeviceDetailScreen({super.key, required this.device});

  final Device device;

  @override
  State<DeviceDetailScreen> createState() => _DeviceDetailScreenState();
}

class _DeviceDetailScreenState extends State<DeviceDetailScreen> {
  late Future<Device> _device;
  late Future<List<OwnershipEntry>> _history;

  @override
  void initState() {
    super.initState();
    _device = _loadDevice();
    _history = _loadHistory();
  }

  Future<Device> _loadDevice() async {
    final payload =
        await context.read<ApiClient>().get('/devices/${widget.device.id}');

    return Device.fromJson(payload['data'] as Map<String, dynamic>);
  }

  Future<List<OwnershipEntry>> _loadHistory() async {
    final payload = await context
        .read<ApiClient>()
        .get('/devices/${widget.device.id}/history');

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(OwnershipEntry.fromJson)
        .toList();
  }

  void _reload() {
    setState(() {
      _device = _loadDevice();
      _history = _loadHistory();
    });
  }

  Future<void> _openSale(Device device) async {
    final started = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(builder: (_) => SaleScreen(device: device)),
    );

    if (started == true) _reload();
  }

  Future<void> _openTheft(Device device) async {
    final filed = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(
          builder: (_) => TheftReportScreen(device: device)),
    );

    if (filed == true) _reload();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('تفاصيل الجهاز'),
        actions: [
          IconButton(
            tooltip: 'تحديث',
            onPressed: _reload,
            icon: const Icon(Icons.refresh_rounded),
          ),
        ],
      ),
      body: FutureBuilder<Device>(
        future: _device,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            final error = snapshot.error;
            return ErrorView(
              message:
                  error is ApiException ? error.message : 'تعذر تحميل الجهاز.',
              onRetry: _reload,
            );
          }

          final device = snapshot.data ?? widget.device;
          final isStolen = device.status == 'stolen';
          final isBlocked = device.status != 'clean';
          final (Color tone, Color soft) = statusColors(device.status);

          return RefreshIndicator(
            onRefresh: () async {
              _reload();
              await _device;
            },
            child: ListView(
              padding: const EdgeInsets.fromLTRB(20, 8, 20, 32),
              children: [
                Container(
                  padding: const EdgeInsets.fromLTRB(20, 18, 20, 20),
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topRight,
                      end: Alignment.bottomLeft,
                      colors: [soft, AppColors.surface],
                    ),
                    borderRadius: BorderRadius.circular(AppRadii.xxl),
                    border: Border.all(color: tone.withOpacity(0.20)),
                    boxShadow: AppShadows.card,
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Text(
                            'MOUTHOQ / DEVICE RECORD',
                            style: AppText.latinTag
                                .copyWith(color: AppColors.muted),
                          ),
                          const Spacer(),
                          Icon(Icons.verified_rounded, size: 15, color: tone),
                        ],
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Container(
                            width: 56,
                            height: 56,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(AppRadii.md),
                              border: Border.all(color: tone.withOpacity(0.2)),
                            ),
                            child: Icon(Icons.smartphone_rounded,
                                color: tone, size: 28),
                          ),
                          const SizedBox(width: 14),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  device.title,
                                  style: const TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w800,
                                    color: AppColors.deep,
                                  ),
                                ),
                                const SizedBox(height: 6),
                                StatusChip(device.status),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      InfoRow(
                        'IMEI',
                        device.imei == null ? '—' : maskImei(device.imei!),
                        ltr: true,
                      ),
                      InfoRow('اللون', device.color ?? 'غير محدد'),
                      InfoRow('تاريخ التسجيل', formatDate(device.registeredAt)),
                    ],
                  ),
                ),
                if (isStolen) ...[
                  const SizedBox(height: 14),
                  const InfoBanner.danger(
                    text:
                        'هذا الجهاز مسجل عليه بلاغ سرقة نشط؛ لا يمكن بيعه حتى تُغلقه الجهة المختصة.',
                  ),
                ],
                if (device.status == 'pending_transfer') ...[
                  const SizedBox(height: 14),
                  const InfoBanner.warning(
                    text:
                        'توجد معاملة نقل ملكية جارية على هذا الجهاز، وسيُحدَّث السجل تلقائياً بعد انتهاء فترة التعليق.',
                  ),
                ],
                const SizedBox(height: 22),
                const SectionTitle('الإجراءات المتاحة'),
                const SizedBox(height: 12),
                ActionTile(
                  icon: Icons.sell_outlined,
                  title: 'بيع الجهاز ونقل الملكية',
                  subtitle: isBlocked
                      ? 'غير متاح أثناء التعليق أو وجود بلاغ سرقة.'
                      : 'ابدأ البيع بفترة تعليق تحميك من النزاعات.',
                  enabled: !isBlocked,
                  onTap: isBlocked ? null : () => _openSale(device),
                ),
                const SizedBox(height: 10),
                ActionTile(
                  icon: Icons.report_gmailerrorred_rounded,
                  title: 'الإبلاغ عن سرقة الجهاز',
                  subtitle: isStolen
                      ? 'يوجد بلاغ نشط بالفعل على هذا الجهاز.'
                      : 'سيُقفل الجهاز من أي بيع ويظهر كمسروق للجميع.',
                  enabled: !isStolen,
                  danger: true,
                  onTap: isStolen ? null : () => _openTheft(device),
                ),
                const SizedBox(height: 24),
                const SectionTitle(
                  'سجل الملكية',
                  subtitle: 'كل فترة ملكية تُحفظ بترتيبها الزمني ولا تُحذف.',
                ),
                const SizedBox(height: 12),
                FutureBuilder<List<OwnershipEntry>>(
                  future: _history,
                  builder: (context, historySnapshot) {
                    if (historySnapshot.connectionState ==
                        ConnectionState.waiting) {
                      return const Padding(
                        padding: EdgeInsets.symmetric(vertical: 24),
                        child: Center(child: CircularProgressIndicator()),
                      );
                    }

                    if (historySnapshot.hasError) {
                      return const InfoBanner.warning(
                          text: 'تعذر تحميل سجل الملكية حالياً.');
                    }

                    final entries =
                        historySnapshot.data ?? const <OwnershipEntry>[];

                    return Column(
                      children: [
                        for (var index = 0; index < entries.length; index++)
                          _HistoryTile(
                            entry: entries[index],
                            isLast: index == entries.length - 1,
                          ),
                      ],
                    );
                  },
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}

class ActionTile extends StatelessWidget {
  const ActionTile({
    super.key,
    required this.icon,
    required this.title,
    required this.subtitle,
    this.onTap,
    this.enabled = true,
    this.danger = false,
  });

  final IconData icon;
  final String title;
  final String subtitle;
  final VoidCallback? onTap;
  final bool enabled;
  final bool danger;

  @override
  Widget build(BuildContext context) {
    final tone = danger ? AppColors.danger : AppColors.primary;
    final soft = danger ? AppColors.dangerSoft : AppColors.mint;

    return Opacity(
      opacity: enabled ? 1 : 0.55,
      child: AppCard(
        padding: const EdgeInsets.all(14),
        onTap: enabled ? onTap : null,
        child: Row(
          children: [
            Container(
              width: 42,
              height: 42,
              decoration: BoxDecoration(
                  color: soft,
                  borderRadius: BorderRadius.circular(AppRadii.sm)),
              child: Icon(icon, color: tone, size: 21),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontWeight: FontWeight.w700,
                      fontSize: 14,
                      color: AppColors.deep,
                    ),
                  ),
                  const SizedBox(height: 3),
                  Text(
                    subtitle,
                    style: const TextStyle(
                        fontSize: 11.5, color: AppColors.muted, height: 1.5),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 6),
            Icon(Icons.chevron_left_rounded,
                color: enabled ? AppColors.muted : AppColors.line),
          ],
        ),
      ),
    );
  }
}

class _HistoryTile extends StatelessWidget {
  const _HistoryTile({required this.entry, required this.isLast});

  final OwnershipEntry entry;
  final bool isLast;

  @override
  Widget build(BuildContext context) {
    final current = entry.isCurrent;

    return Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Column(
            children: [
              Container(
                width: 12,
                height: 12,
                margin: const EdgeInsets.only(top: 18),
                decoration: BoxDecoration(
                  color: current ? AppColors.primary : AppColors.line,
                  shape: BoxShape.circle,
                  border: current
                      ? Border.all(color: AppColors.mint, width: 3)
                      : null,
                ),
              ),
              if (!isLast)
                Container(width: 2, height: 50, color: AppColors.line),
            ],
          ),
          const SizedBox(width: 12),
          Expanded(
            child: AppCard(
              padding: const EdgeInsets.all(14),
              dense: true,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          entry.ownerFullName,
                          style: const TextStyle(
                            fontWeight: FontWeight.w700,
                            fontSize: 14,
                            color: AppColors.deep,
                          ),
                        ),
                      ),
                      if (current)
                        Container(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 9, vertical: 3),
                          decoration: BoxDecoration(
                            color: AppColors.mint,
                            borderRadius: BorderRadius.circular(AppRadii.pill),
                          ),
                          child: const Text(
                            'المالك الحالي',
                            style: TextStyle(
                              fontSize: 10.5,
                              color: AppColors.success,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ),
                    ],
                  ),
                  const SizedBox(height: 5),
                  Text(
                    'من ${formatDate(entry.startedAt)}${entry.endedAt == null ? '' : ' إلى ${formatDate(entry.endedAt)}'}',
                    style: const TextStyle(
                        fontSize: 11.5, color: AppColors.muted, height: 1.6),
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
