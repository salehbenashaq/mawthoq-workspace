import 'dart:async';

import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../core/auth_controller.dart';
import '../core/theme.dart';
import 'devices_screen.dart';
import 'imei_check_screen.dart';
import 'notifications_screen.dart';
import 'profile_screen.dart';
import 'transactions_screen.dart';

class HomeShell extends StatefulWidget {
  const HomeShell({super.key});

  @override
  State<HomeShell> createState() => _HomeShellState();
}

class _HomeShellState extends State<HomeShell> with WidgetsBindingObserver {
  static const Duration _syncInterval = Duration(seconds: 15);

  int _index = 0;
  final GlobalKey<DevicesScreenState> _devicesKey =
      GlobalKey<DevicesScreenState>();
  final GlobalKey<TransactionsScreenState> _transactionsKey =
      GlobalKey<TransactionsScreenState>();
  final GlobalKey<NotificationsScreenState> _notificationsKey =
      GlobalKey<NotificationsScreenState>();

  /// Single owner of the data sync: a periodic tick, the tab becoming visible,
  /// and the app returning to the foreground all funnel through [_syncVisible].
  /// A device may be registered, sold, or a notice sent from another phone or
  /// the web, so the open tab must not stay on its first load.
  Timer? _syncTimer;
  bool _inForeground = true;

  @override
  void initState() {
    super.initState();

    WidgetsBinding.instance.addObserver(this);
    _syncTimer = Timer.periodic(_syncInterval, (_) => _syncVisible());

    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;

      final auth = context.read<AuthController>();
      if (!auth.consumeWelcome()) return;

      showDialog<void>(
        context: context,
        builder: (dialogContext) => AlertDialog(
          icon: const Icon(Icons.celebration_rounded,
              color: AppColors.primary, size: 34),
          title: const Text('مرحباً بك في موثوق'),
          content: Text(
            'أهلاً ${auth.user?.fullName ?? ''}!\nتم التحقق من بريدك بنجاح، وهذه أول مرة تسجّل فيها الدخول. سجل أجهزتك وابدأ من هنا.',
            textAlign: TextAlign.center,
            style: const TextStyle(height: 1.8, fontSize: 13),
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.of(dialogContext).pop(),
              child: const Text('ابدأ الآن'),
            ),
          ],
        ),
      );
    });
  }

  @override
  void dispose() {
    _syncTimer?.cancel();
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    _inForeground = state == AppLifecycleState.resumed;

    // Returning to the app is when the open tab is most likely stale.
    if (_inForeground) _syncVisible();
  }

  /// Refreshes only the visible tab, and only while the app is in front, so a
  /// backgrounded app never polls the API.
  void _syncVisible() {
    if (!mounted || !_inForeground) return;

    switch (_index) {
      case 0:
        _devicesKey.currentState?.refresh();
      case 2:
        _transactionsKey.currentState?.refresh();
      case 3:
        _notificationsKey.currentState?.refresh();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: IndexedStack(
        index: _index,
        children: [
          DevicesScreen(key: _devicesKey),
          const ImeiCheckScreen(),
          TransactionsScreen(key: _transactionsKey),
          NotificationsScreen(key: _notificationsKey),
          const ProfileScreen(),
        ],
      ),
      bottomNavigationBar: Container(
        decoration: BoxDecoration(
          gradient: const LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [AppColors.deepSoft, AppColors.deep],
          ),
          border: const Border(top: BorderSide(color: AppColors.navBorder)),
          boxShadow: [
            BoxShadow(
              color: AppColors.deep.withOpacity(0.28),
              blurRadius: 30,
              offset: const Offset(0, -12),
            ),
          ],
        ),
        child: SafeArea(
          top: false,
          child: NavigationBar(
            selectedIndex: _index,
            onDestinationSelected: (value) {
              setState(() => _index = value);

              // Tabs stay alive inside the stack, so the opened tab is
              // refreshed instead of showing its first load.
              _syncVisible();
            },
            destinations: const [
              NavigationDestination(
                icon: Icon(Icons.devices_other_outlined),
                selectedIcon: Icon(Icons.devices_other_rounded),
                label: 'أجهزتي',
              ),
              NavigationDestination(
                icon: Icon(Icons.qr_code_scanner_outlined),
                selectedIcon: Icon(Icons.qr_code_scanner_rounded),
                label: 'فحص IMEI',
              ),
              NavigationDestination(
                icon: Icon(Icons.swap_horiz_outlined),
                selectedIcon: Icon(Icons.swap_horiz_rounded),
                label: 'المعاملات',
              ),
              NavigationDestination(
                icon: Icon(Icons.notifications_none_rounded),
                selectedIcon: Icon(Icons.notifications_rounded),
                label: 'التنبيهات',
              ),
              NavigationDestination(
                icon: Icon(Icons.person_outline_rounded),
                selectedIcon: Icon(Icons.person_rounded),
                label: 'حسابي',
              ),
            ],
          ),
        ),
      ),
    );
  }
}
