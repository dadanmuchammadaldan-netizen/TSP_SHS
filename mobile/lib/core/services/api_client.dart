import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';

class ApiResponse {
  final bool success;
  final String message;
  final dynamic data;

  ApiResponse({
    required this.success,
    required this.message,
    this.data,
  });

  factory ApiResponse.fromJson(Map<String, dynamic> json) {
    return ApiResponse(
      success: json['success'] == true,
      message: (json['message'] ?? '').toString(),
      data: json['data'],
    );
  }
}

class ApiClient {
  static const _tokenKey = 'tsp_auth_token';
  static const _userTypeKey = 'tsp_user_type';

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(_tokenKey);
  }

  Future<void> saveSession(String token, String userType) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_tokenKey, token);
    await prefs.setString(_userTypeKey, userType);
  }

  Future<void> clearSession() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_tokenKey);
    await prefs.remove(_userTypeKey);
  }

  Future<Map<String, String>> _headers({bool withAuth = false}) async {
    final headers = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };
    if (withAuth) {
      final token = await getToken();
      if (token != null && token.isNotEmpty) {
        headers['Authorization'] = 'Bearer $token';
      }
    }
    return headers;
  }

  Future<ApiResponse> post(
    String url,
    Map<String, dynamic> body, {
    bool withAuth = false,
  }) async {
    try {
      final response = await http
          .post(
            Uri.parse(url),
            headers: await _headers(withAuth: withAuth),
            body: jsonEncode(body),
          )
          .timeout(const Duration(seconds: 15));

      final decoded = jsonDecode(response.body) as Map<String, dynamic>;
      return ApiResponse.fromJson(decoded);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Gagal terhubung ke server API (${ApiConfig.baseUrl}): $e',
      );
    }
  }

  Future<ApiResponse> get(String url, {bool withAuth = true}) async {
    try {
      final response = await http
          .get(
            Uri.parse(url),
            headers: await _headers(withAuth: withAuth),
          )
          .timeout(const Duration(seconds: 15));

      final decoded = jsonDecode(response.body) as Map<String, dynamic>;
      return ApiResponse.fromJson(decoded);
    } catch (e) {
      return ApiResponse(
        success: false,
        message: 'Gagal mengambil data dari server: $e',
      );
    }
  }
}
