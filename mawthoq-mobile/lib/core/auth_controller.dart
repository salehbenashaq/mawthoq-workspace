import 'package:flutter/foundation.dart';

import '../models/models.dart';
import 'api_client.dart';
import 'token_store.dart';

enum AuthStatus { loading, signedOut, signedIn }

class AuthController extends ChangeNotifier {
  AuthController(this._api) {
    _api.onUnauthorized = _expireSession;
  }

  final ApiClient _api;
  final TokenStore _store = TokenStore();

  AuthStatus _status = AuthStatus.loading;
  User? _user;
  bool _busy = false;

  AuthStatus get status => _status;
  User? get user => _user;
  bool get isAuthenticated => _status == AuthStatus.signedIn;
  bool get isBusy => _busy;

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

  Future<void> login({required String email, required String password}) async {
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

  Future<void> registerIndividual({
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
          if (phoneNumber != null && phoneNumber.trim().isNotEmpty) 'phone_number': phoneNumber.trim(),
          'user_type': 'individual',
        },
        fileField: 'id_document',
        fileBytes: identityBytes,
        filename: identityFilename,
      );

      await _applySession(payload);
    } finally {
      _busy = false;
      notifyListeners();
    }
  }

  Future<void> registerShop({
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
          if (phoneNumber != null && phoneNumber.trim().isNotEmpty) 'phone_number': phoneNumber.trim(),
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

      await _applySession(payload);
    } finally {
      _busy = false;
      notifyListeners();
    }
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
  }
}
