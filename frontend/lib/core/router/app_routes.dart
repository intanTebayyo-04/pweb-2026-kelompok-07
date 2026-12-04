class AppRoutes {
  AppRoutes._();

  // Authentication
  static const String login = '/login';

  // Admin
  static const String adminDashboard = '/admin/dashboard';
  static const String studentData = '/admin/students';
  static const String serialNumbers = '/admin/serial-numbers';
  static const String users = '/admin/users';
  static const String settings = '/admin/settings';

  // Pengelola
  static const String pengelolaDashboard = '/pengelola/dashboard';
  static const String classes = '/pengelola/classes';
  static const String meetings = '/pengelola/meetings';
  static const String attendance = '/pengelola/attendance';
  static const String grades = '/pengelola/grades';

  // Mahasiswa
  static const String mahasiswaDashboard = '/mahasiswa/dashboard';
  static const String myClasses = '/mahasiswa/classes';
  static const String schedule = '/mahasiswa/schedule';
  static const String attendanceHistory =
      '/mahasiswa/attendance-history';
  static const String studentGrades = '/mahasiswa/grades';
}