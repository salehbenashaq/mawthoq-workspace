import 'package:flutter_secure_storage/flutter_secure_storage.dart';

/// Keeps the Sanctum token out of plain preferences. Secure storage is
/// unavailable on some web/desktop setups, so an in-memory fallback keeps the
/// app usable for a single session instead of crashing.
class TokenStore {
  static const String _key = 'mawthoq_token';

  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  String? _memory;

  Future<String?> read() async {
    try {
      return await _storage.read(key: _key) ?? _memory;
    } catch (_) {
      return _memory;
    }
  }

  Future<void> write(String token) async {
    _memory = token;

    try {
      await _storage.write(key: _key, value: token);
    } catch (_) {
      // In-memory only for this session.
    }
  }

  Future<void> delete() async {
    _memory = null;

    try {
      await _storage.delete(key: _key);
    } catch (_) {
      // Nothing else to clean up.
    }
  }
}
