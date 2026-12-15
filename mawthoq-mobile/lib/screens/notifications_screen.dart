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
  State<NotificationsScreen> createState() => NotificationsScreenState();
}

class NotificationsScreenState extends State<NotificationsScreen> {
  List<AppNotice> _notices = const [];
  Object? _error;
  bool _loading = true;

  /// Bumped on every refresh so a slow, older response can never overwrite a
  /// newer one (the shell syncs while a pull-to-refresh may be in flight).
  int _requestId = 0;

  @override
  void initState() {
    super.initState();
    refresh();
  }

  Future<List<AppNotice>> _fetch() async {
    final payload = await context.read<ApiClient>().get('/notifications');

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(AppNotice.fromJson)
        .toList();
  }

  /// Re-reads the list. The spinner only appears when there is nothing to show
  /// yet, so a background sync never blanks the list.
  Future<void> refresh() async {
    if (!mounted) return;

    final requestId = ++_requestId;

    if (_notices.isEmpty) {
      setState(() => _loading = true);
    }

    try {
      final notices = await _fetch();
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _notices = notices;
        _error = null;
        _loading = false;
      });
    } catch (error) {
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _loading = false;
        // Keep whatever is already on screen; only report the failure when the
        // screen would otherwise stay empty.
        if (_notices.isEmpty) _error = error;
      });
    }
  }

  Future<void> _markAll() async {
    try {
      await context.read<ApiClient>().post('/notifications/read-all');
      if (!mounted) return;
      refresh();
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
      if (!mounted) return;
      refresh();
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
            onPressed: refresh,
            icon: const Icon(Icons.refresh_rounded),
          ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    final notices = _notices;

    if (notices.isEmpty) {
      if (_loading) {
        return const Center(child: CircularProgressIndicator());
      }

      final error = _error;
      if (error != null) {
        return ErrorView(
          message: error is ApiException ? error.message : 'تعذر تحميل التنبيهات.',
          onRetry: refresh,
        );
      }

      return const EmptyState(
        icon: Icons.notifications_none_rounded,
        title: 'لا توجد تنبيهات',
        subtitle:
            'ستصلك هنا تنبيهات تسجيل الأجهزة، معاملات البيع، وبلاغات السرقة.',
      );
    }

    final unread = notices.where((notice) => notice.isUnread).length;

    return RefreshIndicator(
      onRefresh: refresh,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 12, 20, 32),
        children: [
          PageHeader(
            eyebrow: 'مركز التنبيهات',
            title: unread > 0
                ? '$unread تنبيهات\nبانتظارك.'
                : 'كل شيء\nتحت السيطرة.',
            subtitle: unread > 0
                ? 'اضغط على أي تنبيه لتعليمه كمقروء، أو علّمها كلها مرة واحدة.'
                : 'لا توجد تنبيهات غير مقروءة. ستظهر هنا كل تحديثات السجل.',
            trailing: unread > 0
                ? TextButton.icon(
                    onPressed: _markAll,
                    icon: const Icon(Icons.done_all_rounded, size: 18),
                    label: const Text('تعليم الكل'),
                  )
                : null,
          ),
          const SizedBox(height: 18),
          for (final notice in notices) ...[
            _NoticeCard(notice: notice, onTap: () => _markRead(notice)),
            const SizedBox(height: 10),
          ],
        ],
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
      'theft' => (
          Icons.gpp_bad_rounded,
          AppColors.danger,
          AppColors.dangerSoft
        ),
      'transaction' => (
          Icons.swap_horiz_rounded,
          AppColors.warning,
          AppColors.warningSoft
        ),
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
            decoration: BoxDecoration(
                color: soft, borderRadius: BorderRadius.circular(AppRadii.sm)),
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
                          fontWeight:
                              unread ? FontWeight.w800 : FontWeight.w700,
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
                  style: const TextStyle(
                      fontSize: 12.5, color: AppColors.muted, height: 1.7),
                ),
                const SizedBox(height: 6),
                Text(
                  formatDate(notice.createdAt),
                  style:
                      const TextStyle(fontSize: 11.5, color: AppColors.muted),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
