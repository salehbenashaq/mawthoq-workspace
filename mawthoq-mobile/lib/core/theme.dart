import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

/// Design tokens for Mawthoq.
///
/// The product is a trust registry: deep pine stands for the record itself,
/// lit mint is verification, warm paper is the human layer. The palette is
/// shared with the website so both surfaces read as one product, never as a
/// template with a green skin.
abstract class AppColors {
  static const deep = Color(0xFF041E19);
  static const deepSoft = Color(0xFF072B23);
  static const deepLine = Color(0xFF123C32);
  static const primary = Color(0xFF0F7A63);
  static const primaryDark = Color(0xFF0A5C4B);
  static const jade = Color(0xFF12876E);
  static const mint = Color(0xFFE3F6ED);
  static const mintBright = Color(0xFF7FE7C4);
  static const glow = Color(0xFFA8F5D8);
  static const sand = Color(0xFFF4F2EB);
  static const sandDeep = Color(0xFFEAE7DC);
  static const field = Color(0xFFFFFDF9);
  static const surface = Color(0xFFFFFDF9);
  static const paper = Color(0xFFFCFAF3);
  static const ink = Color(0xFF071C17);
  static const muted = Color(0xFF5C6B65);
  static const line = Color(0xFFE4E0D4);
  static const lineStrong = Color(0xFFCFC9B9);
  static const success = Color(0xFF0B6B4F);
  static const successSoft = Color(0xFFE3F5ED);
  static const warning = Color(0xFF96601A);
  static const warningSoft = Color(0xFFFBF0DF);
  static const danger = Color(0xFFAE2A22);
  static const dangerSoft = Color(0xFFFBEAE8);
  static const info = Color(0xFF1D4E89);
  static const infoSoft = Color(0xFFE9F1FB);
  static const gold = Color(0xFFC7A15B);
  static const navBorder = Color(0x1FA8F5D8);
}

abstract class AppGradients {
  static const hero = LinearGradient(
    begin: Alignment.topRight,
    end: Alignment.bottomLeft,
    colors: [AppColors.deepSoft, AppColors.deep],
  );

  static const card = LinearGradient(
    begin: Alignment.topCenter,
    end: Alignment.bottomCenter,
    colors: [AppColors.surface, AppColors.paper],
  );

  static const mint = LinearGradient(
    begin: Alignment.topRight,
    end: Alignment.bottomLeft,
    colors: [Color(0xFFD8F7E9), Color(0xFFF4FCF8)],
  );

  static const action = LinearGradient(
    begin: Alignment.topRight,
    end: Alignment.bottomLeft,
    colors: [AppColors.jade, AppColors.primaryDark],
  );

  static const glow = LinearGradient(
    begin: Alignment.topRight,
    end: Alignment.bottomLeft,
    colors: [AppColors.glow, Color(0xFFDDFCEF)],
  );
}

abstract class AppShadows {
  static const card = [
    BoxShadow(
        color: Color(0x0A071C17),
        blurRadius: 30,
        offset: Offset(0, 16),
        spreadRadius: -18),
    BoxShadow(color: Color(0x08071C17), blurRadius: 4, offset: Offset(0, 1)),
  ];

  static const floating = [
    BoxShadow(
        color: Color(0x24041E19),
        blurRadius: 40,
        offset: Offset(0, 20),
        spreadRadius: -18),
  ];

  static const action = [
    BoxShadow(
        color: Color(0x3312876E),
        blurRadius: 24,
        offset: Offset(0, 12),
        spreadRadius: -12),
  ];
}

abstract class AppFonts {
  /// Bundled in `assets/fonts` — the app must not depend on a network font.
  static const family = 'IBMPlexSansArabic';
  static const mono = 'monospace';
}

abstract class AppText {
  static const eyebrow = TextStyle(
    fontSize: 10.5,
    fontWeight: FontWeight.w700,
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

  static const latinTag = TextStyle(
    fontFamily: AppFonts.mono,
    fontSize: 9,
    fontWeight: FontWeight.w500,
    letterSpacing: 1.8,
    height: 1.4,
  );
}

abstract class AppRadii {
  static const sm = 11.0;
  static const md = 15.0;
  static const lg = 20.0;
  static const xl = 24.0;
  static const xxl = 28.0;
  static const pill = 999.0;
}

abstract class AppSpacing {
  static const xs = 6.0;
  static const sm = 10.0;
  static const md = 14.0;
  static const lg = 20.0;
  static const xl = 28.0;
  static const page = EdgeInsets.fromLTRB(20, 10, 20, 34);
}

/// Brand aliases kept for the screens that reference them directly.
const Color mawthoqGreen = AppColors.primary;
const Color mawthoqDeep = AppColors.deep;
const Color mawthoqSand = AppColors.sand;
const Color mawthoqDanger = AppColors.danger;
const Color mawthoqWarning = AppColors.warning;

const List<BoxShadow> appCardShadow = AppShadows.card;

/// A restrained fade-through used for every pushed screen. It replaces the
/// default platform transition so page changes feel like part of the same
/// product on web, Android and iOS, without touching navigation logic.
class MawthoqPageTransitionsBuilder extends PageTransitionsBuilder {
  const MawthoqPageTransitionsBuilder();

  @override
  Widget buildTransitions<T>(
    PageRoute<T> route,
    BuildContext context,
    Animation<double> animation,
    Animation<double> secondaryAnimation,
    Widget child,
  ) {
    final curved = CurvedAnimation(
      parent: animation,
      curve: Curves.easeOutCubic,
      reverseCurve: Curves.easeInCubic,
    );

    return FadeTransition(
      opacity: curved,
      child: SlideTransition(
        position: Tween<Offset>(
          begin: const Offset(0, 0.025),
          end: Offset.zero,
        ).animate(curved),
        child: child,
      ),
    );
  }
}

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
      fontSize: 34,
      fontWeight: FontWeight.w700,
      height: 1.22,
      color: AppColors.deep,
      letterSpacing: 0,
    ),
    headlineSmall: TextStyle(
      fontSize: 26,
      fontWeight: FontWeight.w700,
      height: 1.3,
      color: AppColors.deep,
      letterSpacing: 0,
    ),
    titleLarge: TextStyle(
      fontSize: 19,
      fontWeight: FontWeight.w700,
      height: 1.45,
      color: AppColors.deep,
      letterSpacing: 0,
    ),
    titleMedium: TextStyle(
      fontSize: 16,
      fontWeight: FontWeight.w600,
      height: 1.5,
      color: AppColors.deep,
      letterSpacing: 0,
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
    labelSmall: TextStyle(
      fontSize: 10.5,
      fontWeight: FontWeight.w600,
      color: AppColors.muted,
      letterSpacing: 0,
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
    pageTransitionsTheme: const PageTransitionsTheme(
      builders: {
        TargetPlatform.android: MawthoqPageTransitionsBuilder(),
        TargetPlatform.iOS: MawthoqPageTransitionsBuilder(),
        TargetPlatform.windows: MawthoqPageTransitionsBuilder(),
        TargetPlatform.macOS: MawthoqPageTransitionsBuilder(),
        TargetPlatform.linux: MawthoqPageTransitionsBuilder(),
      },
    ),
  );

  OutlineInputBorder border(Color color, [double width = 1]) =>
      OutlineInputBorder(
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
      toolbarHeight: 62,
      titleSpacing: 20,
      systemOverlayStyle: SystemUiOverlayStyle.light,
      shape: Border(bottom: BorderSide(color: Color(0x1AA8F5D8))),
      titleTextStyle: TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 17.5,
        fontWeight: FontWeight.w600,
        color: Colors.white,
        letterSpacing: 0,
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
    dividerTheme:
        const DividerThemeData(color: AppColors.line, space: 1, thickness: 1),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: AppColors.field,
      contentPadding: const EdgeInsets.symmetric(horizontal: 17, vertical: 17),
      hintStyle: const TextStyle(color: AppColors.muted, fontSize: 13.5),
      labelStyle: const TextStyle(color: AppColors.muted, fontSize: 13.5),
      floatingLabelStyle: const TextStyle(
        color: AppColors.primary,
        fontWeight: FontWeight.w600,
        fontSize: 13,
      ),
      prefixIconColor: AppColors.muted,
      suffixIconColor: AppColors.muted,
      border: border(AppColors.line),
      enabledBorder: border(AppColors.line),
      focusedBorder: border(AppColors.primary, 1.6),
      errorBorder: border(AppColors.danger),
      focusedErrorBorder: border(AppColors.danger, 1.6),
      helperStyle:
          const TextStyle(fontSize: 11.5, color: AppColors.muted, height: 1.6),
      errorStyle:
          const TextStyle(fontSize: 11.5, color: AppColors.danger, height: 1.6),
    ),
    filledButtonTheme: FilledButtonThemeData(
      style: FilledButton.styleFrom(
        minimumSize: const Size.fromHeight(54),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        disabledBackgroundColor: const Color(0xFFDCD8CE),
        disabledForegroundColor: const Color(0xFF8C948F),
        elevation: 0,
        shadowColor: Colors.transparent,
        shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(AppRadii.md)),
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 15,
          fontWeight: FontWeight.w700,
          letterSpacing: 0,
        ),
      ),
    ),
    outlinedButtonTheme: OutlinedButtonThemeData(
      style: OutlinedButton.styleFrom(
        minimumSize: const Size.fromHeight(54),
        foregroundColor: AppColors.deep,
        backgroundColor: AppColors.surface,
        side: const BorderSide(color: AppColors.lineStrong),
        shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(AppRadii.md)),
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 14.5,
          fontWeight: FontWeight.w600,
          letterSpacing: 0,
        ),
      ),
    ),
    textButtonTheme: TextButtonThemeData(
      style: TextButton.styleFrom(
        foregroundColor: AppColors.primary,
        textStyle: const TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 14,
          fontWeight: FontWeight.w700,
          letterSpacing: 0,
        ),
      ),
    ),
    floatingActionButtonTheme: const FloatingActionButtonThemeData(
      backgroundColor: AppColors.deep,
      foregroundColor: AppColors.glow,
      elevation: 0,
      highlightElevation: 0,
      extendedTextStyle: TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 13.5,
        fontWeight: FontWeight.w700,
        color: Colors.white,
        letterSpacing: 0,
      ),
      shape: StadiumBorder(),
    ),
    navigationBarTheme: NavigationBarThemeData(
      backgroundColor: Colors.transparent,
      elevation: 0,
      indicatorColor: const Color(0x2EA8F5D8),
      height: 70,
      surfaceTintColor: Colors.transparent,
      labelBehavior: NavigationDestinationLabelBehavior.alwaysShow,
      labelTextStyle: WidgetStateProperty.resolveWith((states) {
        final selected = states.contains(WidgetState.selected);
        return TextStyle(
          fontFamily: AppFonts.family,
          fontSize: 10.5,
          fontWeight: selected ? FontWeight.w700 : FontWeight.w500,
          color: selected ? AppColors.glow : Colors.white54,
          letterSpacing: 0,
        );
      }),
      iconTheme: WidgetStateProperty.resolveWith((states) {
        final selected = states.contains(WidgetState.selected);
        return IconThemeData(
          size: 22,
          color: selected ? AppColors.glow : Colors.white54,
        );
      }),
    ),
    checkboxTheme: CheckboxThemeData(
      fillColor: WidgetStateProperty.resolveWith((states) {
        return states.contains(WidgetState.selected)
            ? AppColors.primary
            : Colors.transparent;
      }),
      checkColor: WidgetStateProperty.all(Colors.white),
      side: const BorderSide(color: AppColors.lineStrong, width: 1.5),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
    ),
    textSelectionTheme: TextSelectionThemeData(
      cursorColor: AppColors.primary,
      selectionColor: AppColors.primary.withOpacity(0.20),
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
      shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(AppRadii.pill)),
    ),
    segmentedButtonTheme: SegmentedButtonThemeData(
      style: ButtonStyle(
        backgroundColor: WidgetStateProperty.resolveWith((states) {
          return states.contains(WidgetState.selected)
              ? AppColors.deep
              : AppColors.surface;
        }),
        foregroundColor: WidgetStateProperty.resolveWith((states) {
          return states.contains(WidgetState.selected)
              ? AppColors.glow
              : AppColors.deep;
        }),
        side: WidgetStateProperty.all(const BorderSide(color: AppColors.line)),
        textStyle: WidgetStateProperty.all(
          const TextStyle(
            fontFamily: AppFonts.family,
            fontSize: 13.5,
            fontWeight: FontWeight.w600,
            letterSpacing: 0,
          ),
        ),
        padding: WidgetStateProperty.all(
          const EdgeInsets.symmetric(horizontal: 14, vertical: 15),
        ),
      ),
    ),
    sliderTheme: SliderThemeData(
      activeTrackColor: AppColors.primary,
      inactiveTrackColor: AppColors.mint,
      thumbColor: AppColors.primary,
      overlayColor: AppColors.primary.withOpacity(0.12),
      valueIndicatorColor: AppColors.deep,
      trackHeight: 5,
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
      shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(AppRadii.md)),
      insetPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
    ),
    dialogTheme: DialogTheme(
      backgroundColor: AppColors.surface,
      surfaceTintColor: Colors.transparent,
      shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(AppRadii.xl)),
      titleTextStyle: const TextStyle(
        fontFamily: AppFonts.family,
        fontSize: 18,
        fontWeight: FontWeight.w700,
        color: AppColors.deep,
        height: 1.4,
        letterSpacing: 0,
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
        borderRadius: BorderRadius.vertical(top: Radius.circular(AppRadii.xxl)),
      ),
    ),
    progressIndicatorTheme:
        const ProgressIndicatorThemeData(color: AppColors.primary),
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
