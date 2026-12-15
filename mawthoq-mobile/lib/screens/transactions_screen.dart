import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/api_client.dart';
import '../core/formatters.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/common.dart';

class TransactionsScreen extends StatefulWidget {
  const TransactionsScreen({super.key});

  @override
  State<TransactionsScreen> createState() => TransactionsScreenState();
}

class TransactionsScreenState extends State<TransactionsScreen> {
  List<SaleTransaction> _transactions = const [];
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

  Future<List<SaleTransaction>> _fetch() async {
    final payload = await context
        .read<ApiClient>()
        .get('/transactions', query: {'role': 'all'});

    return (payload['data'] as List<dynamic>? ?? const [])
        .whereType<Map<String, dynamic>>()
        .map(SaleTransaction.fromJson)
        .toList();
  }

  /// Re-reads the list. The spinner only appears when there is nothing to show
  /// yet, so a background sync never blanks the list.
  Future<void> refresh() async {
    if (!mounted) return;

    final requestId = ++_requestId;

    if (_transactions.isEmpty) {
      setState(() => _loading = true);
    }

    try {
      final transactions = await _fetch();
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _transactions = transactions;
        _error = null;
        _loading = false;
      });
    } catch (error) {
      if (!mounted || requestId != _requestId) return;

      setState(() {
        _loading = false;
        // Keep whatever is already on screen; only report the failure when the
        // screen would otherwise stay empty.
        if (_transactions.isEmpty) _error = error;
      });
    }
  }

  Future<void> _cancel(SaleTransaction transaction) async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('إلغاء المعاملة'),
        content: const Text(
            'سيتم إلغاء البيع وإعادة الجهاز إلى سجلك كجهاز نظيف. هل تريد المتابعة؟'),
        actions: [
          TextButton(
              onPressed: () => Navigator.of(context).pop(false),
              child: const Text('رجوع')),
          FilledButton(
              onPressed: () => Navigator.of(context).pop(true),
              child: const Text('تأكيد الإلغاء')),
        ],
      ),
    );

    if (confirmed != true) return;
    if (!mounted) return;

    final api = context.read<ApiClient>();

    try {
      await api.post('/transactions/${transaction.id}/cancel', {
        'reason': 'ألغى البائع المعاملة من التطبيق.',
      });

      if (!mounted) return;
      showSuccessSnack(context, 'تم إلغاء المعاملة.');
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
        title: const Text('معاملاتي'),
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
    final transactions = _transactions;

    if (transactions.isEmpty) {
      if (_loading) {
        return const Center(child: CircularProgressIndicator());
      }

      final error = _error;
      if (error != null) {
        return ErrorView(
          message:
              error is ApiException ? error.message : 'تعذر تحميل المعاملات.',
          onRetry: refresh,
        );
      }

      return const EmptyState(
        icon: Icons.swap_horiz_rounded,
        title: 'لا توجد معاملات',
        subtitle: 'عند بيع أحد أجهزتك ستظهر هنا مع حالة فترة التعليق.',
      );
    }

    final pending =
        transactions.where((item) => item.status == 'pending').length;
    final completed =
        transactions.where((item) => item.status == 'completed').length;

    return RefreshIndicator(
      onRefresh: refresh,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 12, 20, 32),
        children: [
          const PageHeader(
            eyebrow: 'سجل المعاملات',
            title: 'كل نقل ملكية،\nبترتيبه الزمني.',
            subtitle: 'تابع البيع من بداية التعليق حتى إتمام النقل أو إلغائه.',
          ),
          const SizedBox(height: 18),
          SummaryStrip(
            items: [
              ('${transactions.length}', 'إجمالي المعاملات'),
              ('$pending', 'قيد التعليق'),
              ('$completed', 'مكتملة'),
            ],
          ),
          const SizedBox(height: 16),
          for (final transaction in transactions) ...[
            _TransactionCard(transaction: transaction, onCancel: _cancel),
            const SizedBox(height: 12),
          ],
        ],
      ),
    );
  }
}

double _holdingProgress(SaleTransaction transaction) {
  final totalHours = transaction.holdingHours;
  final end = DateTime.tryParse(transaction.holdingExpiresAt ?? '');

  if (totalHours <= 0 || end == null) return 0;

  final totalMinutes = totalHours * 60;
  final leftMinutes = end.difference(DateTime.now()).inMinutes;

  return (1 - (leftMinutes / totalMinutes)).clamp(0.0, 1.0);
}

class _TransactionCard extends StatelessWidget {
  const _TransactionCard({required this.transaction, required this.onCancel});

  final SaleTransaction transaction;
  final Future<void> Function(SaleTransaction) onCancel;

  @override
  Widget build(BuildContext context) {
    final pending = transaction.status == 'pending';

    return AppCard(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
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
              const SizedBox(width: 11),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      transaction.device?.title ??
                          'جهاز #${transaction.device?.id ?? ''}',
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontWeight: FontWeight.w700,
                        fontSize: 15,
                        color: AppColors.deep,
                      ),
                    ),
                    const SizedBox(height: 3),
                    Text(
                      formatPrice(transaction.salePrice),
                      style:
                          const TextStyle(fontSize: 12, color: AppColors.muted),
                    ),
                  ],
                ),
              ),
              StatusChip(transaction.status),
            ],
          ),
          const SizedBox(height: 12),
          const Divider(),
          const SizedBox(height: 4),
          InfoRow('المشتري', transaction.buyerFullName),
          InfoRow('فترة التعليق', '${transaction.holdingHours} ساعة'),
          if (pending)
            InfoRow(
              'الوقت المتبقي',
              remainingWindow(transaction.holdingExpiresAt),
              valueColor: AppColors.warning,
            ),
          if (pending) ...[
            const SizedBox(height: 8),
            ClipRRect(
              borderRadius: BorderRadius.circular(AppRadii.pill),
              child: LinearProgressIndicator(
                value: _holdingProgress(transaction),
                minHeight: 6,
                backgroundColor: AppColors.warningSoft,
                color: AppColors.warning,
              ),
            ),
            const SizedBox(height: 12),
            OutlinedButton.icon(
              onPressed: () => onCancel(transaction),
              icon: const Icon(Icons.close_rounded, size: 18),
              label: const Text('إلغاء المعاملة'),
            ),
          ],
        ],
      ),
    );
  }
}
