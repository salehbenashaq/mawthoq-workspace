import 'package:flutter/foundation.dart';

import '../models/models.dart';
import 'api_client.dart';
import 'token_store.dart';

enum AuthStatus { loading, signedOut, signedIn }

/// The server response after the password is accepted. It is not a session
/// yet; the emailed six-digit code completes the login.
class LoginChallenge {
  const LoginChallenge({
    required this.challengeId,
    required this.email,
    required this.message,
    required this.expiresIn,
  });

  final int challengeId;
  final String email;
  final String message;
  final int expiresIn;
}

class AuthController extends ChangeNotifier {
  AuthController(this._api) {
    _api.onUnauthorized = _expireSession;
  }

  final ApiClient _api;
  final TokenStore _store = TokenStore();

  AuthStatus _status = AuthStatus.loading;
  User? _user;
  bool _busy = false;
  bool _welcomePending = false;

  AuthStatus get status => _status;
  User? get user => _user;
  bool get isAuthenticated => _status == AuthStatus.signedIn;
  bool get isBusy => _busy;

  /// True only for the first successful verified login of this account.
  bool consumeWelcome() {
    if (!_welcomePending) return false;

    _welcomePending = false;
    return true;
  }

  Future<void> restore() async {
    final token = await _store.read();

    if (token == null || token.isEmpty) {
      _status = AuthStatus.signedOut;
      notifyListeners();
      return;
    }

    _api.token = token;

    try {
      final payload = await _api.get('/profile');
      _user = User.fromJson(payload['data'] as Map<String, dynamic>);
      _status = AuthStatus.signedIn;
    } catch (_) {
      await _clear();
    }

    notifyListeners();
  }

  /// An existing account signs in directly; no email code is required.
  Future<void> login({
    required String email,
    required String password,
  }) async {
    _busy = true;
    notifyListeners();

    try {
      final payload = await _api.post('/login', {
        'email': email.trim(),
        'password': password,
        'device_name': 'mawthoq-mobile',
      });

      await _applySession(payload);
    } finally {
      _busy = false;
      notifyListeners();
    }
  }

  Future<bool> verifyRegistration({
    required int challengeId,
    required String code,
  }) async {
    _busy = true;
    notifyListeners();

    try {
      final payload = await _api.post('/register/verify', {
        'challenge_id': challengeId,
        'code': code.trim(),
        'device_name': 'mawthoq-mobile',
      });

      await _applySession(payload);
      _welcomePending = true;

      return true;
    } finally {
      _busy = false;
      notifyListeners();
    }
  }

  Future<LoginChallenge> resendRegistration(int challengeId) async {
    final payload = await _api.post('/register/resend', {
      'challenge_id': challengeId,
    });

    return _challengeFrom(payload, _user?.email ?? '');
  }

  Future<LoginChallenge> registerIndividual({
    required String fullName,
    required String email,
    required String password,
    required String passwordConfirmation,
    required String nationalId,
    required String identityDocumentType,
    required Uint8List identityBytes,
    required String identityFilename,
    String? phoneNumber,
  }) async {
    _busy = true;
    notifyListeners();

    try {
      final payload = await _api.postMultipart(
        '/register',
        {
          'full_name': fullName.trim(),
          'email': email.trim(),
          'password': password,
          'password_confirmation': passwordConfirmation,
          'national_id_or_passport': nationalId.trim(),
          'identity_document_type': identityDocumentType,
          if (phoneNumber != null && phoneNumber.trim().isNotEmpty)
            'phone_number': phoneNumber.trim(),
          'user_type': 'individual',
        },
        fileField: 'id_document',
        fileBytes: identityBytes,
        filename: identityFilename,
      );

      return _challengeFrom(payload, email);
    } finally {
      _busy = false;
      notifyListeners();
    }
  }

  Future<LoginChallenge> registerShop({
    required String fullName,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? phoneNumber,
    required String shopName,
    required String ownerName,
    required String commercialRegisterNumber,
    required String shopPhone,
    required String shopEmail,
    required String nationalId,
    required String identityDocumentType,
    required Uint8List identityBytes,
    required String identityFilename,
    required Uint8List documentBytes,
    required String documentName,
  }) async {
    _busy = true;
    notifyListeners();

    try {
      final payload = await _api.postMultipart(
        '/register',
        {
          'full_name': fullName.trim(),
          'email': email.trim(),
          'password': password,
          'password_confirmation': passwordConfirmation,
          'national_id_or_passport': nationalId.trim(),
          'identity_document_type': identityDocumentType,
          if (phoneNumber != null && phoneNumber.trim().isNotEmpty)
            'phone_number': phoneNumber.trim(),
          'user_type': 'shop_owner',
          'shop[shop_name]': shopName.trim(),
          'shop[owner_name]': ownerName.trim(),
          'shop[commercial_register_number]': commercialRegisterNumber.trim(),
          'shop[phone]': shopPhone.trim(),
          'shop[email]': shopEmail.trim(),
        },
        fileField: 'id_document',
        fileBytes: identityBytes,
        filename: identityFilename,
        extraFiles: {
          'shop[commercial_register_document]': MultipartAttachment(
            bytes: documentBytes,
            filename: documentName,
          ),
        },
      );

      return _challengeFrom(payload, email);
    } finally {
      _busy = false;
      notifyListeners();
    }
  }

  LoginChallenge _challengeFrom(Map<String, dynamic> payload, String email) {
    final data = payload['data'] as Map<String, dynamic>;

    return LoginChallenge(
      challengeId: (data['challenge_id'] as num).toInt(),
      email: data['email']?.toString() ?? email.trim(),
      message: data['message']?.toString() ??
          'أرسلنا رمز تحقق مكوّناً من 6 أرقام إلى بريدك الإلكتروني.',
      expiresIn: (data['expires_in'] as num?)?.toInt() ?? 600,
    );
  }

  Future<String> requestPasswordReset({required String email}) async {
    final payload = await _api.post('/forgot-password', {
      'email': email.trim(),
    });

    return payload['message']?.toString() ??
        'إذا كان البريد مسجلاً، فسيصلك رمز الاستعادة خلال دقائق.';
  }

  Future<void> resetPassword({
    required String email,
    required String code,
    required String password,
    required String passwordConfirmation,
  }) async {
    await _api.post('/reset-password', {
      'email': email.trim(),
      'code': code.trim(),
      'password': password,
      'password_confirmation': passwordConfirmation,
    });
  }

  Future<void> refreshProfile() async {
    if (!isAuthenticated) return;

    final payload = await _api.get('/profile');
    _user = User.fromJson(payload['data'] as Map<String, dynamic>);
    notifyListeners();
  }

  Future<void> logout() async {
    try {
      await _api.post('/logout');
    } catch (_) {
      // The local session is cleared regardless of the network result.
    }

    await _clear();
    notifyListeners();
  }

  Future<void> _applySession(Map<String, dynamic> payload) async {
    final data = payload['data'] as Map<String, dynamic>;
    final token = data['token']?.toString() ?? '';

    await _store.write(token);
    _api.token = token;
    _user = User.fromJson(data['user'] as Map<String, dynamic>);
    _status = AuthStatus.signedIn;
  }

  Future<void> _expireSession() async {
    await _clear();
    notifyListeners();
  }

  Future<void> _clear() async {
    await _store.delete();
    _api.token = null;
    _user = null;
    _status = AuthStatus.signedOut;
    _welcomePending = false;
  }
}
