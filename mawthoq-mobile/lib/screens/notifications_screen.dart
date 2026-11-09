import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';

class NotificationsScreen extends StatefulWidget {
  const NotificationsScreen({super.key});

  @override
  State<NotificationsScreen> createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  late Future<List<AppNotice>> _future;

  @override
  void initState() {
    super.initState();
    _future = _load();
  }

  Future<List<AppNotice>> _load() async {
    final payload = await context.read<ApiClient>().get('/notifications');

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(AppNotice.fromJson)
        .toList();
  }

  void _reload() => setState(() => _future = _load());

  Future<void> _markAll() async {
    try {
      await context.read<ApiClient>().post('/notifications/read-all');
      if (!mounted) return;
      _reload();
      showSuccessSnack(context, 'تم تعليم كل التنبيهات كمقروءة.');
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.message);
    }
  }

  Future<void> _markRead(AppNotice notice) async {
    if (!notice.isUnread) return;

    try {
      await context.read<ApiClient>().patch('/notifications/${notice.id}/read');
      _reload();
    } on ApiException catch (error) {
      if (!mounted) return;
      showErrorSnack(context, error.message);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('التنبيهات'),
        actions: [
          IconButton(
            tooltip: 'تحديث',
            onPressed: _reload,
            icon: const Icon(Icons.refresh_rounded),
          ),
        ],
      ),
      body: FutureBuilder<List<AppNotice>>(
        future: _future,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            final error = snapshot.error;
            return ErrorView(
              message: error is ApiException ? error.message : 'تعذر تحميل التنبيهات.',
              onRetry: _reload,
            );
          }

          final notices = snapshot.data ?? const <AppNotice>[];

          if (notices.isEmpty) {
            return const EmptyState(
              icon: Icons.notifications_none_rounded,
              title: 'لا توجد تنبيهات',
              subtitle: 'ستصلك هنا تنبيهات تسجيل الأجهزة، معاملات البيع، وبلاغات السرقة.',
            );
          }

          final unread = notices.where((notice) => notice.isUnread).length;

          return RefreshIndicator(
            onRefresh: () async {
              _reload();
              await _future;
            },
            child: ListView(
              padding: const EdgeInsets.fromLTRB(20, 12, 20, 32),
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        unread > 0
                            ? 'لديك $unread تنبيه غير مقروء. اضغط على التنبيه لتعليمه كمقروء.'
                            : 'كل التنبيهات مقروءة.',
                        style: const TextStyle(
                          fontSize: 12.5,
                          color: AppColors.muted,
                          height: 1.7,
                        ),
                      ),
                    ),
                    if (unread > 0)
                      TextButton.icon(
                        onPressed: _markAll,
                        icon: const Icon(Icons.done_all_rounded, size: 18),
                        label: const Text('تعليم الكل'),
                      ),
                  ],
                ),
                const SizedBox(height: 12),
                for (final notice in notices) ...[
                  _NoticeCard(notice: notice, onTap: () => _markRead(notice)),
                  const SizedBox(height: 10),
                ],
              ],
            ),
          );
        },
      ),
    );
  }
}

class _NoticeCard extends StatelessWidget {
  const _NoticeCard({required this.notice, required this.onTap});

  final AppNotice notice;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final unread = notice.isUnread;
    final (IconData icon, Color tone, Color soft) = switch (notice.type) {
      'theft' => (Icons.gpp_bad_rounded, AppColors.danger, AppColors.dangerSoft),
      'transaction' => (Icons.swap_horiz_rounded, AppColors.warning, AppColors.warningSoft),
      _ => (Icons.smartphone_rounded, AppColors.primary, AppColors.mint),
    };

    return AppCard(
      padding: const EdgeInsets.all(14),
      onTap: unread ? onTap : null,
      accent: unread ? AppColors.primary : null,
      dense: true,
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 40,
            height: 40,
            decoration: BoxDecoration(color: soft, borderRadius: BorderRadius.circular(AppRadii.sm)),
            child: Icon(icon, size: 20, color: tone),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        notice.title,
                        style: TextStyle(
                          fontWeight: unread ? FontWeight.w800 : FontWeight.w700,
                          fontSize: 14,
                          color: AppColors.deep,
                        ),
                      ),
                    ),
                    if (unread) ...[
                      Container(
                        width: 7,
                        height: 7,
                        decoration: const BoxDecoration(
                          color: AppColors.primary,
                          shape: BoxShape.circle,
                        ),
                      ),
                      const SizedBox(width: 6),
                    ],
                  ],
                ),
                const SizedBox(height: 5),
                Text(
                  notice.body,
                  style: const TextStyle(fontSize: 12.5, color: AppColors.muted, height: 1.7),
                ),
                const SizedBox(height: 6),
                Text(
                  formatDate(notice.createdAt),
                  style: const TextStyle(fontSize: 11.5, color: AppColors.muted),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
