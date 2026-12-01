/// Konfigurasi URL API Backend TSP PT Sang Hyang Seri.
/// Prefix wajib: /api/tsp_v1
class ApiConfig {
  // Gunakan 10.0.2.2 untuk Android Emulator, atau IP LAN laptop untuk device fisik.
  static const String baseUrl = String.fromEnvironment(
    'TSP_API_BASE_URL',
    defaultValue: 'http://10.0.2.2:8089/api/tsp_v1',
  );

  static String get loginInternal => '$baseUrl/auth/login-internal';
  static String get loginPetani => '$baseUrl/auth/login-petani';
  static String get me => '$baseUrl/auth/me';
  static String get logout => '$baseUrl/auth/logout';
  static String get branches => '$baseUrl/branches';
  static String get farmers => '$baseUrl/farmers';
}
