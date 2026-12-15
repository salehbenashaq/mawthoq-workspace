import 'package:flutter/material.dart';

import '../core/formatters.dart';
import '../core/theme.dart';

/// Paper-like surface used for grouped content across the app.
///
/// The card is deliberately quiet: a warm gradient, one hairline, and a very
/// soft shadow. Tappable cards gain a short press-scale instead of a heavy
/// ripple, which keeps the registry feeling precise.
class AppCard extends StatefulWidget {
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
  State<AppCard> createState() => _AppCardState();
}

class _AppCardState extends State<AppCard> {
  bool _pressed = false;

  @override
  Widget build(BuildContext context) {
    final radius = BorderRadius.circular(AppRadii.xxl);
    final borderColor = widget.accent?.withOpacity(0.32) ?? AppColors.line;

    final surface = Ink(
      decoration: BoxDecoration(
        gradient: AppGradients.card,
        borderRadius: radius,
        border: Border.all(color: borderColor),
      ),
      child: Stack(
        children: [
          PositionedDirectional(
            start: 0,
            top: 0,
            bottom: 0,
            child: Container(
              width: widget.accent == null ? 0 : 3,
              decoration: BoxDecoration(
                color: widget.accent,
                borderRadius:
                    const BorderRadius.horizontal(right: Radius.circular(3)),
              ),
            ),
          ),
          Positioned(
            top: 0,
            left: 14,
            right: 14,
            child: Container(
              height: 1,
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [
                    Colors.white.withOpacity(0),
                    Colors.white,
                    Colors.white.withOpacity(0)
                  ],
                ),
              ),
            ),
          ),
          Padding(padding: widget.padding, child: widget.child),
        ],
      ),
    );

    final shell = Container(
      decoration: BoxDecoration(
        borderRadius: radius,
        boxShadow: widget.dense ? null : AppShadows.card,
      ),
      child: widget.onTap == null
          ? ClipRRect(borderRadius: radius, child: surface)
          : Material(
              color: Colors.transparent,
              borderRadius: radius,
              clipBehavior: Clip.antiAlias,
              child: InkWell(
                onTap: widget.onTap,
                onHighlightChanged: (value) => setState(() => _pressed = value),
                splashColor: AppColors.primary.withOpacity(0.06),
                highlightColor: AppColors.primary.withOpacity(0.03),
                child: surface,
              ),
            ),
    );

    if (widget.onTap == null) return shell;

    return AnimatedScale(
      scale: _pressed ? 0.985 : 1,
      duration: const Duration(milliseconds: 130),
      curve: Curves.easeOutCubic,
      child: shell,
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
                Eyebrow(eyebrow!),
                const SizedBox(height: 10),
              ],
              Text(title, style: Theme.of(context).textTheme.headlineSmall),
              if (subtitle != null) ...[
                const SizedBox(height: 7),
                Text(
                  subtitle!,
                  style: const TextStyle(
                      color: AppColors.muted, fontSize: 12.5, height: 1.7),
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
        Container(
          width: 3,
          height: 18,
          margin: const EdgeInsets.only(top: 5, left: 10),
          decoration: BoxDecoration(
            gradient: const LinearGradient(
              begin: Alignment.topCenter,
              end: Alignment.bottomCenter,
              colors: [AppColors.mintBright, AppColors.primary],
            ),
            borderRadius: BorderRadius.circular(3),
          ),
        ),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(text, style: Theme.of(context).textTheme.titleMedium),
              if (subtitle != null) ...[
                const SizedBox(height: 4),
                Text(
                  subtitle!,
                  style: const TextStyle(
                      fontSize: 12, color: AppColors.muted, height: 1.6),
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
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 5),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(AppRadii.pill),
        border: Border.all(color: color.withOpacity(0.14)),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 5,
            height: 5,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 5),
          Text(
            statusLabel(status),
            style: TextStyle(
                color: color, fontSize: 10.5, fontWeight: FontWeight.w700),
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
            decoration: BoxDecoration(
              color: soft,
              borderRadius: BorderRadius.circular(AppRadii.sm),
              border: Border.all(color: tone.withOpacity(0.10)),
            ),
            child: Icon(icon, size: 17, color: tone),
          ),
          const SizedBox(height: 12),
          Text(
            value,
            style: const TextStyle(
                fontSize: 24,
                fontWeight: FontWeight.w700,
                color: AppColors.deep),
          ),
          const SizedBox(height: 1),
          Text(
            label,
            style: const TextStyle(
                fontSize: 11, color: AppColors.muted, height: 1.5),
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
      padding: const EdgeInsets.fromLTRB(14, 13, 14, 13),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topRight,
          end: Alignment.bottomLeft,
          colors: [soft, soft.withOpacity(0.45)],
        ),
        borderRadius: BorderRadius.circular(AppRadii.md),
        border: Border.all(color: tone.withOpacity(0.18)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, size: 18, color: tone),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              text,
              style: TextStyle(fontSize: 12, color: tone, height: 1.7),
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
              width: 72,
              height: 72,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: AppGradients.mint,
                border: Border.all(color: AppColors.primary.withOpacity(0.12)),
                boxShadow: [
                  BoxShadow(
                    color: AppColors.primary.withOpacity(0.10),
                    blurRadius: 32,
                    spreadRadius: -8,
                  ),
                ],
              ),
              child: Icon(icon, size: 30, color: AppColors.primary),
            ),
            const SizedBox(height: 20),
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
                style: const TextStyle(
                    color: AppColors.muted, height: 1.7, fontSize: 12.5),
              ),
            ],
            if (action != null) ...[const SizedBox(height: 22), action!],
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
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 116,
            child: Text(
              label,
              style: const TextStyle(
                  color: AppColors.muted, fontSize: 12, height: 1.7),
            ),
          ),
          Expanded(
            child: Text(
              value,
              textDirection: ltr ? TextDirection.ltr : null,
              style: TextStyle(
                fontWeight: FontWeight.w600,
                fontSize: 13,
                color: valueColor ?? AppColors.deep,
                height: 1.7,
              ),
            ),
          ),
          if (trailing != null) ...[const SizedBox(width: 8), trailing!],
        ],
      ),
    );
  }
}

/// Primary action with a lit gradient and a quiet loading state.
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
    final enabled = !loading && onPressed != null;

    return Semantics(
      button: true,
      enabled: enabled,
      label: label,
      child: Opacity(
        opacity: enabled || loading ? 1 : 0.55,
        child: Material(
          color: Colors.transparent,
          borderRadius: BorderRadius.circular(AppRadii.md),
          child: Ink(
            decoration: BoxDecoration(
              gradient: enabled ? AppGradients.action : null,
              color: enabled ? null : AppColors.lineStrong,
              borderRadius: BorderRadius.circular(AppRadii.md),
              boxShadow: enabled ? AppShadows.action : null,
            ),
            child: InkWell(
              onTap: enabled ? onPressed : null,
              borderRadius: BorderRadius.circular(AppRadii.md),
              child: SizedBox(
                height: 54,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    if (loading)
                      const SizedBox(
                        height: 18,
                        width: 18,
                        child: CircularProgressIndicator(
                            strokeWidth: 2, color: Colors.white),
                      )
                    else
                      Icon(icon ?? Icons.arrow_back_rounded,
                          size: 19, color: Colors.white),
                    const SizedBox(width: 9),
                    Text(
                      label,
                      style: const TextStyle(
                        fontSize: 14.5,
                        fontWeight: FontWeight.w700,
                        color: Colors.white,
                        letterSpacing: 0,
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}

/// Compact dark ledger strip used inside list screens for a quick summary.
class SummaryStrip extends StatelessWidget {
  const SummaryStrip({super.key, required this.items});

  final List<(String, String)> items;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 16),
      decoration: BoxDecoration(
        gradient: AppGradients.hero,
        borderRadius: BorderRadius.circular(AppRadii.lg),
        border: Border.all(color: AppColors.deepLine),
        boxShadow: AppShadows.floating,
      ),
      child: Row(
        children: [
          for (var index = 0; index < items.length; index++) ...[
            if (index > 0)
              Container(
                width: 1,
                height: 30,
                color: Colors.white.withOpacity(0.10),
                margin: const EdgeInsets.symmetric(horizontal: 12),
              ),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    items[index].$1,
                    style: const TextStyle(
                      fontSize: 21,
                      fontWeight: FontWeight.w700,
                      color: AppColors.glow,
                      height: 1.2,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    items[index].$2,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style:
                        const TextStyle(fontSize: 10.5, color: Colors.white54),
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

/// Square brand mark: a lit shield on deep pine, or glass on dark surfaces.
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
        gradient: onDark
            ? LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  Colors.white.withOpacity(0.16),
                  Colors.white.withOpacity(0.04)
                ],
              )
            : const LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [AppColors.deepSoft, AppColors.deep],
              ),
        borderRadius: BorderRadius.circular(size * 0.30),
        border: Border.all(
          color: onDark ? AppColors.glow.withOpacity(0.22) : AppColors.deepLine,
        ),
        boxShadow: [
          BoxShadow(
            color: (onDark ? AppColors.glow : AppColors.deep).withOpacity(0.20),
            blurRadius: 18,
            spreadRadius: -6,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Icon(
        Icons.verified_user_rounded,
        size: size * 0.48,
        color: onDark ? AppColors.glow : AppColors.mintBright,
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
    final color = onDark ? AppColors.glow : AppColors.primary;

    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(
          width: 5,
          height: 5,
          decoration: BoxDecoration(color: color, shape: BoxShape.circle),
        ),
        const SizedBox(width: 7),
        Text(
          text,
          style: AppText.eyebrow.copyWith(color: color),
        ),
        const SizedBox(width: 9),
        Container(
          width: 26,
          height: 1,
          decoration: BoxDecoration(
            gradient: LinearGradient(
              colors: [color.withOpacity(0.55), color.withOpacity(0)],
            ),
          ),
        ),
      ],
    );
  }
}

/// Dark editorial hero with a lit aurora, a faint registry grid and a
/// watermark. Shared by the registry, access and guest-check screens.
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
      borderRadius:
          const BorderRadius.vertical(bottom: Radius.circular(AppRadii.xxl)),
      child: Container(
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topRight,
            end: Alignment.bottomLeft,
            colors: [AppColors.deepSoft, AppColors.deep],
          ),
        ),
        child: Stack(
          children: [
            Positioned(
              top: -120,
              right: -70,
              child: _Glow(
                size: 300,
                color: AppColors.mintBright.withOpacity(0.17),
              ),
            ),
            Positioned(
              bottom: -140,
              left: -80,
              child: _Glow(
                size: 280,
                color: AppColors.primary.withOpacity(0.25),
              ),
            ),
            if (showGrid)
              const Positioned.fill(
                  child: CustomPaint(painter: _GridPainter())),
            Positioned(
              top: 0,
              left: 40,
              right: 40,
              child: Container(
                height: 1,
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    colors: [
                      Colors.transparent,
                      AppColors.glow.withOpacity(0.45),
                      Colors.transparent,
                    ],
                  ),
                ),
              ),
            ),
            if (watermark != null)
              Positioned(
                left: -22,
                bottom: -38,
                child: IgnorePointer(
                  child: Text(
                    watermark!,
                    style: TextStyle(
                      fontSize: 140,
                      fontWeight: FontWeight.w700,
                      height: 1,
                      color: Colors.white.withOpacity(0.032),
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

class _Glow extends StatelessWidget {
  const _Glow({required this.size, required this.color});

  final double size;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return IgnorePointer(
      child: Container(
        width: size,
        height: size,
        decoration: BoxDecoration(
          shape: BoxShape.circle,
          gradient: RadialGradient(colors: [color, color.withOpacity(0)]),
        ),
      ),
    );
  }
}

/// Faint 52px registry grid that mirrors the website hero.
class _GridPainter extends CustomPainter {
  const _GridPainter();

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = AppColors.glow.withOpacity(0.035)
      ..strokeWidth = 1;

    const step = 52.0;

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
    ..showSnackBar(
        SnackBar(content: Text(message), backgroundColor: AppColors.danger));
}

void showSuccessSnack(BuildContext context, String message) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(
        content: Text(message), backgroundColor: AppColors.primaryDark));
}
