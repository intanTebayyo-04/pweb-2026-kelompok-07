class ApiConfig {
  ApiConfig._();

  static const String baseUrl = 'http://127.0.0.1:8000/api';

  static const Duration connectionTimeout =
      Duration(seconds: 15);

  static const Duration receiveTimeout =
      Duration(seconds: 15);
}
