import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';
import 'add_device_screen.dart';
import 'device_detail_screen.dart';

class DevicesScreen extends StatefulWidget {
  const DevicesScreen({super.key});

  @override
  State<DevicesScreen> createState() => _DevicesScreenState();
}

class _DevicesScreenState extends State<DevicesScreen> {
  late Future<List<Device>> _future;

  @override
  void initState() {
    super.initState();
    _future = _load();
  }

  Future<List<Device>> _load() async {
    final payload = await context.read<ApiClient>().get('/devices');

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(Device.fromJson)
        .toList();
  }

  void _reload() => setState(() => _future = _load());

  Future<void> _openAdd() async {
    final added = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(builder: (_) => const AddDeviceScreen()),
    );

    if (added == true) _reload();
  }

  Future<void> _openDevice(Device device) async {
    await Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => DeviceDetailScreen(device: device)),
    );

    if (mounted) _reload();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.sand,
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _openAdd,
        icon: const Icon(Icons.add_rounded),
        label: const Text('تسجيل جهاز'),
      ),
      body: FutureBuilder<List<Device>>(
        future: _future,
        builder: (context, snapshot) {
          final devices = snapshot.data ?? const <Device>[];
          final clean = devices.where((device) => device.status == 'clean').length;
          final busy = devices.length - clean;
          final loading = snapshot.connectionState == ConnectionState.waiting;

          return RefreshIndicator(
            color: AppColors.primary,
            backgroundColor: AppColors.surface,
            onRefresh: () async {
              _reload();
              await _future;
            },
            child: ListView(
              physics: const AlwaysScrollableScrollPhysics(),
              padding: EdgeInsets.zero,
              children: [
                _RegistryHero(
                  total: devices.length,
                  clean: clean,
                  busy: busy,
                  loading: loading,
                  onRefresh: _reload,
                ),
                if (loading)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 56),
                    child: Center(child: CircularProgressIndicator()),
                  )
                else if (snapshot.hasError) ...[
                  ErrorView(
                    message: snapshot.error is ApiException
                        ? (snapshot.error as ApiException).message
                        : 'تعذر تحميل الأجهزة.',
                    onRetry: _reload,
                  ),
                ] else if (devices.isEmpty)
                  EmptyState(
                    icon: Icons.devices_other_rounded,
                    title: 'لا توجد أجهزة مسجلة بعد',
                    subtitle: 'سجّل جهازك الأول برقم IMEI لتصبح ملكيته موثقة في سجل موثوق.',
                    action: FilledButton.icon(
                      onPressed: _openAdd,
                      icon: const Icon(Icons.add_rounded),
                      label: const Text('تسجيل جهاز'),
                    ),
                  )
                else
                  Padding(
                    padding: const EdgeInsets.fromLTRB(18, 18, 18, 110),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            const Eyebrow('الأجهزة'),
                            const Spacer(),
                            Text(
                              '${devices.length} ${devices.length == 1 ? 'جهاز' : 'أجهزة'}',
                              style: AppText.serial.copyWith(color: AppColors.muted),
                            ),
                          ],
                        ),
                        const SizedBox(height: 12),
                        for (final device in devices) ...[
                          _DeviceTile(device: device, onTap: () => _openDevice(device)),
                          const SizedBox(height: 10),
                        ],
                      ],
                    ),
                  ),
              ],
            ),
          );
        },
      ),
    );
  }
}

class _RegistryHero extends StatelessWidget {
  const _RegistryHero({
    required this.total,
    required this.clean,
    required this.busy,
    required this.loading,
    required this.onRefresh,
  });

  final int total;
  final int clean;
  final int busy;
  final bool loading;
  final VoidCallback onRefresh;

  @override
  Widget build(BuildContext context) {
    return DarkHero(
      watermark: 'سجل',
      padding: const EdgeInsets.fromLTRB(20, 0, 20, 22),
      child: SafeArea(
        bottom: false,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 10),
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
                      style: TextStyle(fontSize: 10.5, color: Colors.white60),
                    ),
                  ],
                ),
                const Spacer(),
                IconButton(
                  tooltip: 'تحديث',
                  onPressed: onRefresh,
                  icon: const Icon(Icons.refresh_rounded, color: Colors.white70),
                ),
              ],
            ),
            const SizedBox(height: 18),
            const Eyebrow('سجل موثوق', onDark: true),
            const SizedBox(height: 10),
            const Text(
              'أجهزتك المسجلة',
              style: TextStyle(
                fontSize: 28,
                fontWeight: FontWeight.w700,
                color: Colors.white,
                height: 1.3,
                letterSpacing: 0,
              ),
            ),
            const SizedBox(height: 6),
            Text(
              'كل جهاز هنا مرتبط باسمك وسجل ملكية كامل لا يُحذف.',
              style: TextStyle(
                fontSize: 12,
                color: Colors.white.withOpacity(0.72),
                height: 1.7,
              ),
            ),
            const SizedBox(height: 18),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 13),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.06),
                borderRadius: BorderRadius.circular(AppRadii.lg),
                border: Border.all(color: Colors.white.withOpacity(0.12)),
              ),
              child: Row(
                children: [
                  _HeroStat(value: loading ? '—' : '$total', label: 'إجمالي الأجهزة'),
                  const _HeroDivider(),
                  _HeroStat(value: loading ? '—' : '$clean', label: 'سجل نظيف'),
                  const _HeroDivider(),
                  _HeroStat(value: loading ? '—' : '$busy', label: 'بحاجة متابعة'),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _HeroStat extends StatelessWidget {
  const _HeroStat({required this.value, required this.label});

  final String value;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            value,
            style: const TextStyle(
              fontSize: 21,
              fontWeight: FontWeight.w700,
              color: Colors.white,
              height: 1.2,
            ),
          ),
          const SizedBox(height: 2),
          Text(
            label,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(fontSize: 10.5, color: Colors.white60, height: 1.5),
          ),
        ],
      ),
    );
  }
}

class _HeroDivider extends StatelessWidget {
  const _HeroDivider();

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 1,
      height: 30,
      margin: const EdgeInsets.symmetric(horizontal: 12),
      color: Colors.white.withOpacity(0.12),
    );
  }
}

class _DeviceTile extends StatelessWidget {
  const _DeviceTile({required this.device, required this.onTap});

  final Device device;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return AppCard(
      padding: const EdgeInsets.all(14),
      onTap: onTap,
      child: Row(
        children: [
          Container(
            width: 48,
            height: 48,
            decoration: BoxDecoration(
              color: AppColors.mint,
              borderRadius: BorderRadius.circular(AppRadii.md),
            ),
            child: const Icon(Icons.smartphone_rounded, color: AppColors.primary, size: 24),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  device.title,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    fontWeight: FontWeight.w600,
                    fontSize: 14.5,
                    color: AppColors.deep,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  device.imei == null ? 'بدون IMEI' : maskImei(device.imei!),
                  textDirection: TextDirection.ltr,
                  style: AppText.imei.copyWith(color: AppColors.muted, fontSize: 10.5),
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              StatusChip(device.status),
              const SizedBox(height: 7),
              const Icon(Icons.chevron_left_rounded, size: 18, color: AppColors.lineStrong),
            ],
          ),
        ],
      ),
    );
  }
}
