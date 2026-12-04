import 'package:dio/dio.dart';

import '../../../core/network/api_client.dart';
import '../../../core/network/token_storage.dart';
import '../models/auth_user.dart';
import 'auth_repository.dart';

class AuthRepositoryImpl implements AuthRepository {
  final Dio _dio = ApiClient.dio;

  @override
  Future<AuthUser> login({
    required String email,
    required String password,
  }) async {
    final response = await _dio.post(
      '/login',
      data: {
        'email': email,
        'password': password,
      },
    );

    final data = Map<String, dynamic>.from(response.data);

    final token = data['token'] as String;
    await TokenStorage.saveToken(token);

    return AuthUser.fromJson(
      Map<String, dynamic>.from(data['user']),
    );
  }

  @override
  Future<void> logout() async {
    try {
      await _dio.post('/logout');
    } finally {
      await TokenStorage.deleteToken();
    }
  }

  @override
  Future<AuthUser?> getCurrentUser() async {
    try {
      final response = await _dio.get('/user');

      return AuthUser.fromJson(
        Map<String, dynamic>.from(response.data),
      );
    } on DioException catch (error) {
      if (error.response?.statusCode == 401) {
        await TokenStorage.deleteToken();
        return null;
      }

      rethrow;
    }
  }
}