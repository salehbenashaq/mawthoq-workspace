import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';

/// Where the Flutter app finds the Laravel API.
///
/// Override at build time:
/// `flutter run --dart-define=API_BASE_URL=http://192.168.1.10:8000/api`
/// `flutter build apk --dart-define=API_BASE_URL=https://api.example.com/api`
///
/// Release builds never fall back to plain HTTP: they require an HTTPS
/// `API_BASE_URL` and fail fast when it is missing or insecure.
class ApiConfig {
  const ApiConfig._();

  static const String _override = String.fromEnvironment('API_BASE_URL');

  static String get baseUrl {
    if (_override.isNotEmpty) {
      if (kReleaseMode && !_override.startsWith('https://')) {
        throw StateError(
          'API_BASE_URL must use HTTPS in release builds, got "$_override".',
        );
      }
      return _override;
    }

    if (kReleaseMode) {
      throw StateError(
        'API_BASE_URL is required in release builds and must use HTTPS, e.g. '
        '--dart-define=API_BASE_URL=https://api.example.com/api',
      );
    }

    if (kIsWeb) return 'http://127.0.0.1:8000/api';

    // The Android emulator reaches the host machine through 10.0.2.2.
    return defaultTargetPlatform == TargetPlatform.android
        ? 'http://192.168.8.129:8000/api'
        //  'http://10.0.2.2:8000/api'
        : 'http://127.0.0.1:8000/api';
  }
}

/// A failure that can be shown to the user directly.
class ApiException implements Exception {
  ApiException(this.message, {this.statusCode, this.fieldErrors = const {}});

  final String message;
  final int? statusCode;
  final Map<String, String> fieldErrors;

  String? field(String name) => fieldErrors[name];

  @override
  String toString() => message;
}

/// A file uploaded with a multipart request.
class MultipartAttachment {
  const MultipartAttachment({required this.bytes, required this.filename});

  final Uint8List bytes;
  final String filename;
}

class ApiClient {
  ApiClient({String? baseUrl})
      : _dio = Dio(
          BaseOptions(
            baseUrl: baseUrl ?? ApiConfig.baseUrl,
            connectTimeout: const Duration(seconds: 15),
            receiveTimeout: const Duration(seconds: 25),
            headers: const {'Accept': 'application/json'},
            responseType: ResponseType.json,
          ),
        ) {
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          final current = token;
          if (current != null && current.isNotEmpty) {
            options.headers['Authorization'] = 'Bearer $current';
          }
          handler.next(options);
        },
      ),
    );
  }

  final Dio _dio;

  String? token;

  /// Called once when the server rejects the stored token (401).
  void Function()? onUnauthorized;

  String get baseUrl => _dio.options.baseUrl;

  Future<Map<String, dynamic>> get(String path,
          {Map<String, dynamic>? query}) =>
      _run(() => _dio.get<dynamic>(path, queryParameters: query));

  Future<Map<String, dynamic>> post(String path,
          [Map<String, dynamic>? body]) =>
      _run(() => _dio.post<dynamic>(path, data: body ?? const {}));

  Future<Map<String, dynamic>> patch(String path,
          [Map<String, dynamic>? body]) =>
      _run(() => _dio.patch<dynamic>(path, data: body ?? const {}));

  /// Used where the backend requires private documents: the identity image at
  /// registration, the theft evidence and the commercial register.
  Future<Map<String, dynamic>> postMultipart(
    String path,
    Map<String, String> fields, {
    String? fileField,
    Uint8List? fileBytes,
    String? filename,
    Map<String, MultipartAttachment> extraFiles = const {},
  }) async {
    final form = FormData();

    fields.forEach((key, value) => form.fields.add(MapEntry(key, value)));

    if (fileField != null && fileBytes != null) {
      form.files.add(
        MapEntry(
          fileField,
          MultipartFile.fromBytes(fileBytes,
              filename: filename ?? 'document.pdf'),
        ),
      );
    }

    extraFiles.forEach((field, attachment) {
      form.files.add(
        MapEntry(
          field,
          MultipartFile.fromBytes(attachment.bytes,
              filename: attachment.filename),
        ),
      );
    });

    return _run(
      () => _dio.post<dynamic>(
        path,
        data: form,
        options: Options(contentType: 'multipart/form-data'),
      ),
    );
  }

  Future<Map<String, dynamic>> _run(
      Future<Response<dynamic>> Function() call) async {
    try {
      final response = await call();
      final data = response.data;

      if (data is Map<String, dynamic>) return data;
      if (data == null) return <String, dynamic>{};

      return {'data': data};
    } on DioException catch (error) {
      throw _mapError(error);
    }
  }

  ApiException _mapError(DioException error) {
    final response = error.response;
    final status = response?.statusCode;

    if (status == 401) {
      onUnauthorized?.call();
    }

    final body = response?.data;

    if (body is Map) {
      final fields = <String, String>{};
      final rawErrors = body['errors'];

      if (rawErrors is Map) {
        rawErrors.forEach((key, value) {
          if (value is List && value.isNotEmpty) {
            fields[key.toString()] = value.first.toString();
          } else if (value != null) {
            fields[key.toString()] = value.toString();
          }
        });
      }

      return ApiException(
        body['message']?.toString() ?? _defaultMessage(status),
        statusCode: status,
        fieldErrors: fields,
      );
    }

    return ApiException(_defaultMessage(status), statusCode: status);
  }

  String _defaultMessage(int? status) {
    switch (status) {
      case 401:
        return 'انتهت الجلسة، يرجى تسجيل الدخول من جديد.';
      case 403:
        return 'لا تملك صلاحية تنفيذ هذا الإجراء.';
      case 404:
        return 'لم يتم العثور على البيانات المطلوبة.';
      case 422:
        return 'تحقق من البيانات المدخلة.';
      case 429:
        return 'محاولات كثيرة خلال وقت قصير، حاول بعد قليل.';
      default:
        return 'تعذر الاتصال بالخادم، تحقق من الشبكة ثم أعد المحاولة.';
    }
  }
}
