import '../../../shared/enums/user_role.dart';

class AuthUser {
  final int id;
  final String name;
  final String email;
  final UserRole role;

  const AuthUser({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
  });

  factory AuthUser.fromJson(Map<String, dynamic> json) {
    final roleValue = json['role'] as String;

    final userRole = UserRole.values.firstWhere(
      (role) => role.name == roleValue,
      orElse: () {
        throw FormatException(
          'Role pengguna tidak dikenal: $roleValue',
        );
      },
    );

    return AuthUser(
      id: (json['id'] as num).toInt(),
      name: json['name'] as String,
      email: json['email'] as String,
      role: userRole,
    );
  }
}