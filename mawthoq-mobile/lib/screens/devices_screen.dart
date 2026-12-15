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
  State<DevicesScreen> createState() => DevicesScreenState();
}

class DevicesScreenState extends State<DevicesScreen> {
  List<Device> _devices = const [];
  Object? _error;
  bool _loading = true;

  /// Bumped on every refresh so a slow, older response can never overwrite a
  /// newer one (the shell can trigger a sync while a pull-to-refresh is in
  /// flight).
  int _requestId = 0;

  @override
  void initState() {
    super.initState();
    refresh();
  }

  Future<List<Device>> _fetch() async {
    final payload = await context.read<ApiClient>().get('/devices');

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(Device.fromJson)
        .toList();
  }

  /// Re-reads the registry. The spinner only appears when there is nothing to
  /// show yet, so a background sync never blanks the counters or the list.
  Future<void> refresh() async {
    if (!mounted) return;

    final requestId = ++_requestId;

    if (_devices.isEmpty) {
      setState(() => _loading = true);
    }

    try {
      final devices = await _fetch();
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _devices = devices;
        _error = null;
        _loading = false;
      });
    } catch (error) {
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _loading = false;
        // Keep whatever is already on screen; only report the failure when the
        // screen would otherwise stay empty.
        if (_devices.isEmpty) _error = error;
      });
    }
  }

  Future<void> _openAdd() async {
    final added = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(builder: (_) => const AddDeviceScreen()),
    );

    if (added == true) refresh();
  }

  Future<void> _openDevice(Device device) async {
    await Navigator.of(context).push(
      MaterialPageRoute<void>(
          builder: (_) => DeviceDetailScreen(device: device)),
    );

    if (mounted) refresh();
  }

  @override
  Widget build(BuildContext context) {
    final devices = _devices;
    final clean = devices.where((device) => device.status == 'clean').length;
    final busy = devices.length - clean;
    final loading = _loading && devices.isEmpty;

    return Scaffold(
      backgroundColor: AppColors.sand,
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _openAdd,
        icon: const Icon(Icons.add_rounded),
        label: const Text('تسجيل جهاز'),
      ),
      body: RefreshIndicator(
        color: AppColors.primary,
        backgroundColor: AppColors.surface,
        onRefresh: () => refresh(),
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: EdgeInsets.zero,
          children: [
            _RegistryHero(
              total: devices.length,
              clean: clean,
              busy: busy,
              loading: loading,
              onRefresh: () => refresh(),
            ),
            if (loading)
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 56),
                child: Center(child: CircularProgressIndicator()),
              )
            else if (_error != null && devices.isEmpty) ...[
              ErrorView(
                message: _error is ApiException
                    ? (_error as ApiException).message
                    : 'تعذر تحميل الأجهزة.',
                onRetry: () => refresh(),
              ),
            ] else if (devices.isEmpty)
              EmptyState(
                icon: Icons.devices_other_rounded,
                title: 'لا توجد أجهزة مسجلة بعد',
                subtitle:
                    'سجّل جهازك الأول برقم IMEI لتصبح ملكيته موثقة في سجل موثوق.',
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
                          style: AppText.serial
                              .copyWith(color: AppColors.muted),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    for (final device in devices) ...[
                      _DeviceTile(
                          device: device, onTap: () => _openDevice(device)),
                      const SizedBox(height: 10),
                    ],
                  ],
                ),
              ),
          ],
        ),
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
                  icon:
                      const Icon(Icons.refresh_rounded, color: Colors.white70),
                ),
              ],
            ),
            const SizedBox(height: 24),
            const Eyebrow('سجل موثوق', onDark: true),
            const SizedBox(height: 12),
            Row(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                const Expanded(
                  child: Text(
                    'أجهزتك\nالمسجلة',
                    style: TextStyle(
                      fontSize: 32,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                      height: 1.16,
                      letterSpacing: 0,
                    ),
                  ),
                ),
                Container(
                  width: 58,
                  height: 58,
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white.withOpacity(0.14)),
                    gradient: RadialGradient(
                      colors: [
                        AppColors.glow.withOpacity(0.18),
                        AppColors.glow.withOpacity(0),
                      ],
                    ),
                  ),
                  child: Center(
                    child: Text(
                      loading ? '—' : '$total',
                      style: const TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w700,
                        color: AppColors.glow,
                      ),
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),
            Text(
              'كل جهاز هنا مرتبط باسمك وسجل ملكية كامل لا يُحذف.',
              style: TextStyle(
                fontSize: 12,
                color: Colors.white.withOpacity(0.66),
                height: 1.75,
              ),
            ),
            const SizedBox(height: 20),
            Container(
              padding: const EdgeInsets.fromLTRB(16, 15, 16, 14),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.055),
                borderRadius: BorderRadius.circular(AppRadii.lg),
                border: Border.all(color: Colors.white.withOpacity(0.10)),
              ),
              child: Row(
                children: [
                  _HeroStat(
                      value: loading ? '—' : '$total', label: 'إجمالي الأجهزة'),
                  const _HeroDivider(),
                  _HeroStat(value: loading ? '—' : '$clean', label: 'سجل نظيف'),
                  const _HeroDivider(),
                  _HeroStat(
                      value: loading ? '—' : '$busy', label: 'بحاجة متابعة'),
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
            style: const TextStyle(
                fontSize: 10.5, color: Colors.white60, height: 1.5),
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
    final (Color tone, Color soft) = statusColors(device.status);

    return AppCard(
      padding: const EdgeInsets.fromLTRB(16, 16, 12, 16),
      onTap: onTap,
      accent: tone,
      child: Row(
        children: [
          Container(
            width: 50,
            height: 50,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topRight,
                end: Alignment.bottomLeft,
                colors: [soft, Colors.white],
              ),
              borderRadius: BorderRadius.circular(AppRadii.md),
              border: Border.all(color: tone.withOpacity(0.16)),
            ),
            child: Icon(Icons.smartphone_rounded, color: tone, size: 23),
          ),
          const SizedBox(width: 13),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  device.title,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    fontWeight: FontWeight.w700,
                    fontSize: 14.5,
                    color: AppColors.deep,
                  ),
                ),
                const SizedBox(height: 5),
                Text(
                  device.imei == null ? 'بدون IMEI' : maskImei(device.imei!),
                  textDirection: TextDirection.ltr,
                  style: AppText.imei
                      .copyWith(color: AppColors.muted, fontSize: 10.5),
                ),
                const SizedBox(height: 7),
                StatusChip(device.status),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Container(
            width: 32,
            height: 32,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              color: AppColors.sand,
              border: Border.all(color: AppColors.line),
            ),
            child: const Icon(Icons.chevron_left_rounded,
                size: 18, color: AppColors.muted),
          ),
        ],
      ),
    );
  }
}
