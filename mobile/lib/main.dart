import 'package:flutter/material.dart';
import 'core/services/api_client.dart';
import 'core/theme/shs_theme.dart';
import 'features/auth/login_screen.dart';
import 'features/dashboard/dashboard_screen.dart';

void main() {
  runApp(const TspApp());
}

class TspApp extends StatelessWidget {
  const TspApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'TSP PT Sang Hyang Seri',
      debugShowCheckedModeBanner: false,
      theme: ShsTheme.lightTheme,
      home: const _AuthGate(),
    );
  }
}

class _AuthGate extends StatefulWidget {
  const _AuthGate();

  @override
  State<_AuthGate> createState() => _AuthGateState();
}

class _AuthGateState extends State<_AuthGate> {
  final _api = ApiClient();

  @override
  Widget build(BuildContext context) {
    return FutureBuilder<String?>(
      future: _api.getToken(),
      builder: (context, snapshot) {
        if (snapshot.connectionState != ConnectionState.done) {
          return const Scaffold(
            body: Center(child: CircularProgressIndicator()),
          );
        }
        final token = snapshot.data;
        if (token != null && token.isNotEmpty) {
          return const DashboardScreen();
        }
        return const LoginScreen();
      },
    );
  }
}
