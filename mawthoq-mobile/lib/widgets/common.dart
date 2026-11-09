import 'package:flutter/material.dart';

import '../core/formatters.dart';
import '../core/theme.dart';

/// Rounded surface used for grouped content across the app.
class AppCard extends StatelessWidget {
  const AppCard({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(18),
    this.onTap,
    this.accent,
    this.dense = false,
  });

  final Widget child;
  final EdgeInsets padding;
  final VoidCallback? onTap;

  /// Optional leading accent used for highlighted cards (warnings, results).
  final Color? accent;

  final bool dense;

  @override
  Widget build(BuildContext context) {
    final decorated = Container(
      padding: padding,
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(AppRadii.xl),
        border: Border.all(color: accent?.withOpacity(0.28) ?? AppColors.line),
        boxShadow: dense ? null : appCardShadow,
      ),
      child: child,
    );

    if (onTap == null) return decorated;

    return Material(
      color: Colors.transparent,
      borderRadius: BorderRadius.circular(AppRadii.xl),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(AppRadii.xl),
        child: decorated,
      ),
    );
  }
}

/// Big screen title with an optional subtitle and trailing action.
class PageHeader extends StatelessWidget {
  const PageHeader({
    super.key,
    required this.title,
    this.subtitle,
    this.eyebrow,
    this.trailing,
  });

  final String title;
  final String? subtitle;
  final String? eyebrow;
  final Widget? trailing;

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (eyebrow != null) ...[
                Text(
                  eyebrow!,
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: AppColors.primary,
                    letterSpacing: 0.4,
                  ),
                ),
                const SizedBox(height: 6),
              ],
              Text(title, style: Theme.of(context).textTheme.headlineSmall),
              if (subtitle != null) ...[
                const SizedBox(height: 6),
                Text(
                  subtitle!,
                  style: const TextStyle(color: AppColors.muted, fontSize: 13, height: 1.6),
                ),
              ],
            ],
          ),
        ),
        if (trailing != null) ...[const SizedBox(width: 12), trailing!],
      ],
    );
  }
}

class SectionTitle extends StatelessWidget {
  const SectionTitle(this.text, {super.key, this.action, this.subtitle});

  final String text;
  final Widget? action;
  final String? subtitle;

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(text, style: Theme.of(context).textTheme.titleMedium),
              if (subtitle != null) ...[
                const SizedBox(height: 4),
                Text(
                  subtitle!,
                  style: const TextStyle(fontSize: 12.5, color: AppColors.muted, height: 1.5),
                ),
              ],
            ],
          ),
        ),
        if (action != null) action!,
      ],
    );
  }
}

class StatusChip extends StatelessWidget {
  const StatusChip(this.status, {super.key});

  final String status;

  @override
  Widget build(BuildContext context) {
    final (Color color, Color background) = statusColors(status);

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(color: background, borderRadius: BorderRadius.circular(AppRadii.pill)),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 6,
            height: 6,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 6),
          Text(
            statusLabel(status),
            style: TextStyle(color: color, fontSize: 11.5, fontWeight: FontWeight.w700),
          ),
        ],
      ),
    );
  }
}

(Color, Color) statusColors(String status) {
  switch (status) {
    case 'clean':
    case 'completed':
    case 'approved':
    case 'resolved':
      return (AppColors.success, AppColors.successSoft);
    case 'stolen':
    case 'rejected':
      return (AppColors.danger, AppColors.dangerSoft);
    case 'pending':
    case 'pending_transfer':
    case 'disputed':
    case 'active':
      return (AppColors.warning, AppColors.warningSoft);
    case 'unregistered':
    case 'cancelled':
      return (AppColors.muted, AppColors.sandDeep);
    default:
      return (AppColors.info, AppColors.infoSoft);
  }
}

class StatTile extends StatelessWidget {
  const StatTile({
    super.key,
    required this.value,
    required this.label,
    required this.icon,
    this.tone = AppColors.primary,
    this.soft = AppColors.mint,
  });

  final String value;
  final String label;
  final IconData icon;
  final Color tone;
  final Color soft;

  @override
  Widget build(BuildContext context) {
    return AppCard(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
      dense: true,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 34,
            height: 34,
            decoration: BoxDecoration(color: soft, borderRadius: BorderRadius.circular(AppRadii.sm)),
            child: Icon(icon, size: 18, color: tone),
          ),
          const SizedBox(height: 10),
          Text(
            value,
            style: const TextStyle(fontSize: 21, fontWeight: FontWeight.w800, color: AppColors.deep),
          ),
          const SizedBox(height: 2),
          Text(
            label,
            style: const TextStyle(fontSize: 11.5, color: AppColors.muted, height: 1.4),
          ),
        ],
      ),
    );
  }
}

/// Inline note used for policies, warnings and success states.
class InfoBanner extends StatelessWidget {
  const InfoBanner({
    super.key,
    required this.text,
    this.icon = Icons.info_outline_rounded,
    this.tone = AppColors.info,
    this.soft = AppColors.infoSoft,
  });

  const InfoBanner.warning({super.key, required this.text})
      : icon = Icons.warning_amber_rounded,
        tone = AppColors.warning,
        soft = AppColors.warningSoft;

  const InfoBanner.danger({super.key, required this.text})
      : icon = Icons.error_outline_rounded,
        tone = AppColors.danger,
        soft = AppColors.dangerSoft;

  final String text;
  final IconData icon;
  final Color tone;
  final Color soft;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: soft,
        borderRadius: BorderRadius.circular(AppRadii.md),
        border: Border.all(color: tone.withOpacity(0.2)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, size: 19, color: tone),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              text,
              style: TextStyle(fontSize: 12.5, color: tone, height: 1.65),
            ),
          ),
        ],
      ),
    );
  }
}

class EmptyState extends StatelessWidget {
  const EmptyState({
    super.key,
    required this.icon,
    required this.title,
    this.subtitle,
    this.action,
  });

  final IconData icon;
  final String title;
  final String? subtitle;
  final Widget? action;

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 44),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: 64,
              height: 64,
              decoration: const BoxDecoration(color: AppColors.mint, shape: BoxShape.circle),
              child: Icon(icon, size: 30, color: AppColors.primary),
            ),
            const SizedBox(height: 18),
            Text(
              title,
              textAlign: TextAlign.center,
              style: Theme.of(context).textTheme.titleMedium,
            ),
            if (subtitle != null) ...[
              const SizedBox(height: 8),
              Text(
                subtitle!,
                textAlign: TextAlign.center,
                style: const TextStyle(color: AppColors.muted, height: 1.65, fontSize: 13),
              ),
            ],
            if (action != null) ...[const SizedBox(height: 20), action!],
          ],
        ),
      ),
    );
  }
}

class ErrorView extends StatelessWidget {
  const ErrorView({super.key, required this.message, this.onRetry});

  final String message;
  final VoidCallback? onRetry;

  @override
  Widget build(BuildContext context) {
    return EmptyState(
      icon: Icons.cloud_off_rounded,
      title: 'تعذر تحميل البيانات',
      subtitle: message,
      action: onRetry == null
          ? null
          : OutlinedButton.icon(
              onPressed: onRetry,
              icon: const Icon(Icons.refresh_rounded, size: 18),
              label: const Text('إعادة المحاولة'),
            ),
    );
  }
}

class InfoRow extends StatelessWidget {
  const InfoRow(
    this.label,
    this.value, {
    super.key,
    this.valueColor,
    this.trailing,
    this.ltr = false,
  });

  final String label;
  final String value;
  final Color? valueColor;
  final Widget? trailing;

  /// Serials and other Latin/numeric values must not be reordered by RTL.
  final bool ltr;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 7),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 118,
            child: Text(
              label,
              style: const TextStyle(color: AppColors.muted, fontSize: 12.5, height: 1.6),
            ),
          ),
          Expanded(
            child: Text(
              value,
              textDirection: ltr ? TextDirection.ltr : null,
              style: TextStyle(
                fontWeight: FontWeight.w600,
                fontSize: 13.5,
                color: valueColor ?? AppColors.deep,
                height: 1.6,
              ),
            ),
          ),
          if (trailing != null) ...[const SizedBox(width: 8), trailing!],
        ],
      ),
    );
  }
}

class LoadingButton extends StatelessWidget {
  const LoadingButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.loading = false,
    this.icon,
  });

  final String label;
  final VoidCallback? onPressed;
  final bool loading;
  final IconData? icon;

  @override
  Widget build(BuildContext context) {
    return FilledButton.icon(
      onPressed: loading ? null : onPressed,
      icon: loading
          ? const SizedBox(
              height: 18,
              width: 18,
              child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
            )
          : Icon(icon ?? Icons.arrow_forward_rounded, size: 20),
      label: Text(label),
    );
  }
}

/// Compact header used inside list screens for a quick summary.
class SummaryStrip extends StatelessWidget {
  const SummaryStrip({super.key, required this.items});

  final List<(String, String)> items;

  @override
  Widget build(BuildContext context) {
    return AppCard(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      dense: true,
      child: Row(
        children: [
          for (var index = 0; index < items.length; index++) ...[
            if (index > 0)
              Container(width: 1, height: 34, color: AppColors.line, margin: const EdgeInsets.symmetric(horizontal: 12)),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    items[index].$1,
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.deep),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    items[index].$2,
                    style: const TextStyle(fontSize: 11.5, color: AppColors.muted),
                  ),
                ],
              ),
            ),
          ],
        ],
      ),
    );
  }
}

/// Square brand mark: a mint shield on deep pine, or inverted on dark hero
/// surfaces so the logo stays legible either way.
class BrandMark extends StatelessWidget {
  const BrandMark({super.key, this.size = 42, this.onDark = false});

  final double size;
  final bool onDark;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        color: onDark ? Colors.white.withOpacity(0.10) : AppColors.deep,
        borderRadius: BorderRadius.circular(size * 0.30),
        border: onDark ? Border.all(color: Colors.white.withOpacity(0.16)) : null,
      ),
      child: Icon(
        Icons.verified_user_rounded,
        size: size * 0.50,
        color: onDark ? AppColors.mintBright : AppColors.mint,
      ),
    );
  }
}

/// Small tracked label with a rule, used above headlines.
class Eyebrow extends StatelessWidget {
  const Eyebrow(this.text, {super.key, this.onDark = false});

  final String text;
  final bool onDark;

  @override
  Widget build(BuildContext context) {
    final color = onDark ? AppColors.mintBright : AppColors.primary;

    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Text(
          text,
          style: AppText.eyebrow.copyWith(color: color),
        ),
        const SizedBox(width: 9),
        Container(
          width: 20,
          height: 1.4,
          decoration: BoxDecoration(color: color.withOpacity(0.6), borderRadius: BorderRadius.circular(2)),
        ),
      ],
    );
  }
}

/// Dark editorial hero with an optional faint registry grid and watermark.
class DarkHero extends StatelessWidget {
  const DarkHero({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.fromLTRB(22, 10, 22, 26),
    this.showGrid = true,
    this.watermark,
  });

  final Widget child;
  final EdgeInsets padding;
  final bool showGrid;
  final String? watermark;

  @override
  Widget build(BuildContext context) {
    return ClipRRect(
      borderRadius: const BorderRadius.vertical(bottom: Radius.circular(28)),
      child: Container(
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topRight,
            end: Alignment.bottomLeft,
            colors: [AppColors.deep, AppColors.deepSoft],
          ),
        ),
        child: Stack(
          children: [
            if (showGrid) const Positioned.fill(child: CustomPaint(painter: _GridPainter())),
            if (watermark != null)
              Positioned(
                left: -18,
                bottom: -34,
                child: IgnorePointer(
                  child: Text(
                    watermark!,
                    style: TextStyle(
                      fontSize: 132,
                      fontWeight: FontWeight.w700,
                      height: 1,
                      color: Colors.white.withOpacity(0.035),
                    ),
                  ),
                ),
              ),
            Padding(padding: padding, child: child),
          ],
        ),
      ),
    );
  }
}

/// Faint 44px registry grid that mirrors the website hero.
class _GridPainter extends CustomPainter {
  const _GridPainter();

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = Colors.white.withOpacity(0.035)
      ..strokeWidth = 1;

    const step = 44.0;

    for (var x = 0.0; x <= size.width; x += step) {
      canvas.drawLine(Offset(x, 0), Offset(x, size.height), paint);
    }
    for (var y = 0.0; y <= size.height; y += step) {
      canvas.drawLine(Offset(0, y), Offset(size.width, y), paint);
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

/// Rubber-stamp style badge on record cards.
class StampBadge extends StatelessWidget {
  const StampBadge(this.label, {super.key, required this.color});

  final String label;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Transform.rotate(
      angle: -0.10,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
        decoration: BoxDecoration(
          border: Border.all(color: color.withOpacity(0.55), width: 1.4),
          borderRadius: BorderRadius.circular(7),
        ),
        child: Text(
          label,
          style: AppText.serial.copyWith(
            color: color.withOpacity(0.85),
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
    );
  }
}

void showErrorSnack(BuildContext context, String message) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(content: Text(message), backgroundColor: AppColors.danger));
}

void showSuccessSnack(BuildContext context, String message) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(content: Text(message), backgroundColor: AppColors.primaryDark));
}
