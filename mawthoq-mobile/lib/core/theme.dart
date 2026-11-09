import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Design tokens for the Mawthoq app.
///
/// The product is a trust registry, so the palette stays calm and document
/// like: deep pine for brand surfaces, emerald for confirmed states, sand for
/// the canvas, and amber/red reserved for warnings that must be noticed.
/// These values mirror the website so both surfaces read as one product.
abstract class AppColors {
  static const deep = Color(0xFF062A22);
  static const deepSoft = Color(0xFF0A3A2E);
  static const deepLine = Color(0xFF17463A);
  static const primary = Color(0xFF0E7360);
  static const primaryDark = Color(0xFF0A5A4A);
  static const mint = Color(0xFFDFF5EB);
  static const mintBright = Color(0xFF8FE3C6);
  static const sand = Color(0xFFF7F6F1);
  static const sandDeep = Color(0xFFEFEDE4);
  static const field = Color(0xFFFAF9F5);
  static const surface = Color(0xFFFFFFFF);
  static const ink = Color(0xFF08201A);
  static const muted = Color(0xFF61706A);
  static const line = Color(0xFFE5E3D9);
  static const lineStrong = Color(0xFFD2CFC2);
  static const success = Color(0xFF0B6B4F);
  static const successSoft = Color(0xFFE3F5ED);
  static const warning = Color(0xFF96601A);
  static const warningSoft = Color(0xFFFBF0DF);
  static const danger = Color(0xFFAE2A22);
  static const dangerSoft = Color(0xFFFBEAE8);
  static const info = Color(0xFF1D4E89);
  static const infoSoft = Color(0xFFE9F1FB);
  static const gold = Color(0xFFB98A2F);
}

abstract class AppFonts {
  /// Bundled in `assets/fonts` — the app must not depend on a network font.
  static const family = 'IBMPlexSansArabic';
}

abstract class AppText {
  static const eyebrow = TextStyle(
    fontSize: 11,
    fontWeight: FontWeight.w600,
    letterSpacing: 0,
    height: 1.4,
  );

  /// Tabular, wide-tracked figures for IMEI serials.
  static const imei = TextStyle(
    fontSize: 12,
    fontWeight: FontWeight.w500,
    letterSpacing: 1.5,
    height: 1.5,
    fontFeatures: [FontFeature.tabularFigures()],
  );

  /// Arabic labels. Never apply positive tracking: it breaks letter joins.
  static const serial = TextStyle(
    fontSize: 10.5,
    fontWeight: FontWeight.w600,
    letterSpacing: 0,
    height: 1.4,
  );
}

abstract class AppRadii {
  static const sm = 10.0;
  static const md = 14.0;
  static const lg = 20.0;
  static const xl = 24.0;
  static const pill = 999.0;
}

abstract class AppSpacing {
  static const xs = 6.0;
  static const sm = 10.0;
  static const md = 14.0;
  static const lg = 20.0;
  static const xl = 28.0;
  static const page = EdgeInsets.fromLTRB(20, 8, 20, 32);
}

/// Brand aliases kept for the screens that reference them directly.
const Color mawthoqGreen = AppColors.primary;
const Color mawthoqDeep = AppColors.deep;
const Color mawthoqSand = AppColors.sand;
const Color mawthoqDanger = AppColors.danger;
const Color mawthoqWarning = AppColors.warning;

const List<BoxShadow> appCardShadow = [
  BoxShadow(
    color: Color(0x0D08201A),
    blurRadius: 20,
    offset: Offset(0, 8),
    spreadRadius: -2,
  ),
  BoxShadow(
    color: Color(0x0508201A),
    blurRadius: 6,
    offset: Offset(0, 2),
  ),
];

ThemeData buildTheme() {
  final scheme = ColorScheme.fromSeed(
    seedColor: AppColors.primary,
    brightness: Brightness.light,
  ).copyWith(
    primary: AppColors.primary,
    onPrimary: Colors.white,
    secondary: AppColors.deep,
    surface: AppColors.surface,
    onSurface: AppColors.ink,
    error: AppColors.danger,
    outline: AppColors.line,
    outlineVariant: AppColors.line,
  );

  final textTheme = const TextTheme(
    displaySmall: TextStyle(
      fontSize: 32,
      fontWeight: FontWeight.w700,
      height: 1.32,
      color: AppColors.deep,
      letterSpacing: -0.6,
    ),
    headlineSmall: TextStyle(
      fontSize: 24,
      fontWeight: FontWeight.w700,
      height: 1.4,
      color: AppColors.deep,
      letterSpacing: -0.3,
    ),
    titleLarge: TextStyle(
      fontSize: 19,
      fontWeight: FontWeight.w600,
      height: 1.45,
      color: AppColors.deep,
    ),
    titleMedium: TextStyle(
      fontSize: 16,
      fontWeight: FontWeight.w600,
      height: 1.5,
      color: AppColors.deep,
    ),
    titleSmall: TextStyle(
      fontSize: 14,
      fontWeight: FontWeight.w600,
      height: 1.5,
      color: AppColors.deep,
    ),
    bodyLarge: TextStyle(fontSize: 15.5, height: 1.75, color: AppColors.ink),
    bodyMedium: TextStyle(fontSize: 14, height: 1.7, color: AppColors.ink),
    bodySmall: TextStyle(fontSize: 12.5, height: 1.6, color: AppColors.muted),
    labelLarge: TextStyle(fontSize: 15, fontWeight: FontWeight.w600),
    labelMedium: TextStyle(
      fontSize: 12,
      fontWeight: FontWeight.w600,
      color: AppColors.muted,
    ),
  ).apply(fontFamily: AppFonts.family);

  final base = ThemeData(
    useMaterial3: true,
    colorScheme: scheme,
    scaffoldBackgroundColor: AppColors.sand,
    fontFamily: AppFonts.family,
    fontFamilyFallback: const ['Segoe UI', 'Tahoma', 'Arial'],
    textTheme: textTheme,
    visualDensity: VisualDensity.standard,
    splashFactory: InkSparkle.splashFactory,
  );

  OutlineInputBorder border(Color color, [double width = 1]) => OutlineInputBorder(
        borderRadius: BorderRadius.circular(AppRadii.md),
        borderSide: BorderSide(color: color, width: width),
      );

  return base.copyWith(
    appBarTheme: const AppBarTheme(
      backgroundColor: AppColors.deep,
      foregroundColor: Colors.white,
      surfaceTintColor: Colors.transparent,
      elevation: 0,
      scrolledUnderElevation: 0,
      centerTitle: false,
      toolbarHeight: 60,
      titleSpacing: 20,
      systemOverlayStyle: SystemUiOverlayStyle.light,
      titleTextStyle: TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 18,
        fontWeight: FontWeight.w600,
        color: Colors.white,
      ),
      iconTheme: IconThemeData(color: Colors.white),
      actionsIconTheme: IconThemeData(color: Colors.white),
    ),
    cardTheme: CardTheme(
      color: AppColors.surface,
      elevation: 0,
      margin: EdgeInsets.zero,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(AppRadii.xl),
        side: const BorderSide(color: AppColors.line),
      ),
    ),
    dividerTheme: const DividerThemeData(color: AppColors.line, space: 1, thickness: 1),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: AppColors.field,
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
      hintStyle: const TextStyle(color: Color(0xFF9AA49F), fontSize: 14),
      labelStyle: const TextStyle(color: AppColors.muted, fontSize: 14),
      floatingLabelStyle: const TextStyle(color: AppColors.primary, fontWeight: FontWeight.w600),
      prefixIconColor: AppColors.muted,
      suffixIconColor: AppColors.muted,
      border: border(AppColors.line),
      enabledBorder: border(AppColors.line),
      focusedBorder: border(AppColors.primary, 1.6),
      errorBorder: border(AppColors.danger),
      focusedErrorBorder: border(AppColors.danger, 1.6),
      helperStyle: const TextStyle(fontSize: 12, color: AppColors.muted, height: 1.5),
      errorStyle: const TextStyle(fontSize: 12, color: AppColors.danger, height: 1.5),
    ),
    filledButtonTheme: FilledButtonThemeData(
      style: FilledButton.styleFrom(
        minimumSize: const Size.fromHeight(52),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        disabledBackgroundColor: const Color(0xFFDCD9D1),
        disabledForegroundColor: const Color(0xFF8C948F),
        shape: const StadiumBorder(),
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 15.5,
          fontWeight: FontWeight.w600,
        ),
      ),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        minimumSize: const Size.fromHeight(52),
        foregroundColor: AppColors.deep,
        side: const BorderSide(color: AppColors.lineStrong),
        shape: const StadiumBorder(),
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 15,
          fontWeight: FontWeight.w600,
        ),
      ),
    ),
    textButtonTheme: TextButtonThemeData(
      style: TextButton.styleFrom(
        foregroundColor: AppColors.primary,
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 14,
          fontWeight: FontWeight.w600,
        ),
      ),
    ),
    floatingActionButtonTheme: const FloatingActionButtonThemeData(
      backgroundColor: AppColors.deep,
      foregroundColor: AppColors.mintBright,
      elevation: 3,
      extendedTextStyle: TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 14,
        fontWeight: FontWeight.w600,
        color: Colors.white,
      ),
      shape: StadiumBorder(),
    ),
    navigationBarTheme: NavigationBarThemeData(
      backgroundColor: AppColors.deep,
      elevation: 0,
      indicatorColor: const Color(0x2E8FE3C6),
      height: 72,
      surfaceTintColor: Colors.transparent,
      labelBehavior: NavigationDestinationLabelBehavior.alwaysShow,
      labelTextStyle: WidgetStateProperty.resolveWith((states) {
        final selected = states.contains(WidgetState.selected);
        return TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 11,
          fontWeight: selected ? FontWeight.w600 : FontWeight.w500,
          color: selected ? AppColors.mintBright : Colors.white60,
        );
      }),
      iconTheme: WidgetStateProperty.resolveWith((states) {
        final selected = states.contains(WidgetState.selected);
        return IconThemeData(
          size: 23,
          color: selected ? AppColors.mintBright : Colors.white60,
        );
      }),
    ),
    checkboxTheme: CheckboxThemeData(
      fillColor: WidgetStateProperty.resolveWith((states) {
        return states.contains(WidgetState.selected) ? AppColors.primary : Colors.transparent;
      }),
      checkColor: WidgetStateProperty.all(Colors.white),
      side: const BorderSide(color: AppColors.lineStrong, width: 1.5),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
    ),
    textSelectionTheme: TextSelectionThemeData(
      cursorColor: AppColors.primary,
      selectionColor: AppColors.primary.withOpacity(0.22),
      selectionHandleColor: AppColors.primary,
    ),
    chipTheme: ChipThemeData(
      backgroundColor: AppColors.mint,
      selectedColor: AppColors.primary,
      side: BorderSide.none,
      labelStyle: const TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 12.5,
        fontWeight: FontWeight.w600,
      ),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(AppRadii.pill)),
    ),
    segmentedButtonTheme: SegmentedButtonThemeData(
      style: ButtonStyle(
        backgroundColor: WidgetStateProperty.resolveWith((states) {
          return states.contains(WidgetState.selected) ? AppColors.primary : Colors.white;
        }),
        foregroundColor: WidgetStateProperty.resolveWith((states) {
          return states.contains(WidgetState.selected) ? Colors.white : AppColors.deep;
        }),
        side: WidgetStateProperty.all(const BorderSide(color: AppColors.line)),
        textStyle: WidgetStateProperty.all(
          const TextStyle(
            fontFamily: AppFonts.family,
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
        padding: WidgetStateProperty.all(
          const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
        ),
      ),
    ),
    sliderTheme: SliderThemeData(
      activeTrackColor: AppColors.primary,
      inactiveTrackColor: AppColors.mint,
      thumbColor: AppColors.primary,
      overlayColor: AppColors.primary.withOpacity(0.12),
      valueIndicatorColor: AppColors.deep,
    ),
    snackBarTheme: SnackBarThemeData(
      behavior: SnackBarBehavior.floating,
      backgroundColor: AppColors.deep,
      contentTextStyle: const TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 13.5,
        height: 1.5,
        color: Colors.white,
      ),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(AppRadii.md)),
      insetPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
    ),
    dialogTheme: DialogTheme(
      backgroundColor: AppColors.surface,
      surfaceTintColor: Colors.transparent,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(AppRadii.xl)),
      titleTextStyle: const TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 18,
        fontWeight: FontWeight.w700,
        color: AppColors.deep,
        height: 1.4,
      ),
      contentTextStyle: const TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 14,
        height: 1.7,
        color: AppColors.ink,
      ),
    ),
    bottomSheetTheme: const BottomSheetThemeData(
      backgroundColor: AppColors.surface,
      surfaceTintColor: Colors.transparent,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(AppRadii.xl)),
      ),
    ),
    progressIndicatorTheme: const ProgressIndicatorThemeData(color: AppColors.primary),
    listTileTheme: const ListTileThemeData(
      iconColor: AppColors.muted,
      textColor: AppColors.ink,
      contentPadding: EdgeInsets.symmetric(horizontal: 18, vertical: 4),
    ),
    tooltipTheme: TooltipThemeData(
      decoration: BoxDecoration(
        color: AppColors.deep,
        borderRadius: BorderRadius.circular(8),
      ),
      textStyle: const TextStyle(
        fontFamily: AppFonts.family,
        color: Colors.white,
        fontSize: 12,
      ),
    ),
  );
}
