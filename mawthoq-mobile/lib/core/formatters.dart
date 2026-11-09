import 'package:intl/intl.dart';

String formatDate(String? iso) {
  if (iso == null || iso.isEmpty) return '—';

  try {
    final value = DateTime.parse(iso).toLocal();
    return DateFormat("d MMM yyyy • h:mm a", 'ar').format(value);
  } catch (_) {
    return iso;
  }
}

String formatPrice(String? price) {
  if (price == null) return 'غير محدد';

  final value = double.tryParse(price);

  if (value == null) return price;

  return '${value.toStringAsFixed(value.truncateToDouble() == value ? 0 : 2)} ر.س';
}

String statusLabel(String status) {
  switch (status) {
    case 'clean':
      return 'سجل نظيف';
    case 'stolen':
      return 'مسروق';
    case 'pending_transfer':
      return 'نقل ملكية معلق';
    case 'pending':
      return 'قيد التعليق';
    case 'completed':
      return 'مكتملة';
    case 'cancelled':
      return 'ملغاة';
    case 'disputed':
      return 'قيد النزاع';
    case 'active':
      return 'بلاغ نشط';
    case 'resolved':
      return 'مؤكد';
    case 'rejected':
      return 'مرفوض';
    case 'approved':
      return 'معتمد';
    case 'unregistered':
      return 'غير مسجل';
    default:
      return status;
  }
}

String userTypeLabel(String type) {
  switch (type) {
    case 'shop_owner':
      return 'حساب محل';
    case 'authority_admin':
      return 'جهة مختصة';
    default:
      return 'حساب فرد';
  }
}

String identityStatusLabel(String status) {
  switch (status) {
    case 'verified':
      return 'هوية موثّقة';
    case 'pending':
      return 'هوية قيد المراجعة';
    case 'rejected':
      return 'هوية مرفوضة';
    default:
      return 'لم تُرفع الهوية';
  }
}

String identityTypeLabel(String type) {
  switch (type) {
    case 'iqama':
      return 'إقامة';
    case 'passport':
      return 'جواز سفر';
    default:
      return 'هوية وطنية';
  }
}

String remainingWindow(String? expiresAt) {
  if (expiresAt == null) return '—';

  try {
    final end = DateTime.parse(expiresAt);
    final left = end.difference(DateTime.now());

    if (left.isNegative) return 'انتهت المهلة';

    final hours = left.inHours;
    final minutes = left.inMinutes.remainder(60);

    return hours > 0 ? 'متبقي $hours س و $minutes د' : 'متبقي $minutes دقيقة';
  } catch (_) {
    return '—';
  }
}

/// Groups the 15 IMEI digits as 4-4-4-3 and wraps them in a left-to-right
/// isolate so an RTL paragraph cannot reorder the groups.
String maskImei(String imei) {
  final digits = imei.replaceAll(RegExp(r'\D'), '');
  if (digits.isEmpty) return imei;

  final grouped = StringBuffer();
  for (var i = 0; i < digits.length; i++) {
    if (i > 0 && i % 4 == 0) grouped.write(' ');
    grouped.write(digits[i]);
  }

  return '\u2066$grouped\u2069';
}
