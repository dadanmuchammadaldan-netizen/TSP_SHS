import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';
import '../application/applications_screen.dart';
import '../auth/login_screen.dart';
import '../contract/contracts_screen.dart';
import '../delivery/deliveries_screen.dart';
import '../dp_request/dp_requests_screen.dart';
import '../monitoring/monitorings_screen.dart';
import '../settlement/settlements_screen.dart';

class DashboardScreen extends StatefulWidget {
  final Map<String, dynamic>? initialProfile;

  const DashboardScreen({super.key, this.initialProfile});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  final _api = ApiClient();
  Map<String, dynamic>? _profileData;
  List<dynamic> _branches = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _profileData = widget.initialProfile;
    _loadInitialData();
  }

  Future<void> _loadInitialData() async {
    final meRes = await _api.get(ApiConfig.me);
    final branchRes = await _api.get(ApiConfig.branches);
    if (!mounted) return;

    setState(() {
      if (meRes.success && meRes.data is Map<String, dynamic>) {
        _profileData = meRes.data as Map<String, dynamic>;
      }
      if (branchRes.success && branchRes.data is List) {
        _branches = branchRes.data as List<dynamic>;
      }
      _loading = false;
    });
  }

  Future<void> _logout() async {
    await _api.post(ApiConfig.logout, {}, withAuth: true);
    await _api.clearSession();
    if (!mounted) return;
    Navigator.of(context).pushReplacement(
      MaterialPageRoute(builder: (_) => const LoginScreen()),
    );
  }

  @override
  Widget build(BuildContext context) {
    final user = (_profileData?['user'] as Map<String, dynamic>?) ?? {};
    final branch = user['branch'] as Map<String, dynamic>?;
    final displayName = (user['name'] ?? user['full_name'] ?? 'Pengguna TSP').toString();
    final roleLabel = (user['role_tsp'] ?? user['supplier_category'] ?? 'mitra').toString();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Dashboard TSP'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            tooltip: 'Keluar',
            onPressed: _logout,
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadInitialData,
              child: ListView(
                padding: const EdgeInsets.all(16),
                children: [
                  Container(
                    padding: const EdgeInsets.all(18),
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(
                        colors: [ShsTheme.navyPrimary, ShsTheme.greenPrimary],
                      ),
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Selamat datang, $displayName',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 6),
                        Text(
                          'Peran: ${roleLabel.toUpperCase()}',
                          style: const TextStyle(color: Color(0xFFFDE68A), fontSize: 13),
                        ),
                        if (branch != null) ...[
                          const SizedBox(height: 4),
                          Text(
                            'Cabang: ${branch['name']} (${branch['code']})',
                            style: const TextStyle(color: Colors.white70, fontSize: 13),
                          ),
                        ],
                      ],
                    ),
                  ),
                  const SizedBox(height: 18),
                  Row(
                    children: [
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const ApplicationsScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.assignment_outlined, color: ShsTheme.navyPrimary, size: 30),
                                  SizedBox(height: 8),
                                  Text('Pengajuan TSP', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const ContractsScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.description_outlined, color: ShsTheme.greenPrimary, size: 30),
                                  SizedBox(height: 8),
                                  Text('Kontrak Aktif', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const MonitoringsScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.location_on_outlined, color: ShsTheme.greenPrimary, size: 30),
                                  SizedBox(height: 8),
                                  Text('Monitoring', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const DpRequestsScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.payments_outlined, color: ShsTheme.goldAccent, size: 30),
                                  SizedBox(height: 8),
                                  Text('Uang Muka (DP)', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const DeliveriesScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.local_shipping_outlined, color: ShsTheme.navyPrimary, size: 30),
                                  SizedBox(height: 8),
                                  Text('Penerimaan & QC', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Card(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(12),
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const SettlementsScreen()),
                            ),
                            child: const Padding(
                              padding: EdgeInsets.all(16),
                              child: Column(
                                children: [
                                  Icon(Icons.receipt_long_outlined, color: ShsTheme.greenPrimary, size: 30),
                                  SizedBox(height: 8),
                                  Text('Pelunasan', style: TextStyle(fontWeight: FontWeight.bold)),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 18),
                  const Text(
                    'Daftar Cabang Aktif PT SHS',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 10),
                  if (_branches.isEmpty)
                    const Card(
                      child: Padding(
                        padding: EdgeInsets.all(16),
                        child: Text('Belum ada data cabang tersedia.'),
                      ),
                    )
                  else
                    ..._branches.map((item) {
                      final b = item as Map<String, dynamic>;
                      return Card(
                        margin: const EdgeInsets.only(bottom: 10),
                        child: ListTile(
                          leading: const CircleAvatar(
                            backgroundColor: ShsTheme.navyPrimary,
                            foregroundColor: Colors.white,
                            child: Icon(Icons.location_city, size: 20),
                          ),
                          title: Text((b['name'] ?? '-').toString()),
                          subtitle: Text('Kode: ${b['code']} • ${b['region'] ?? '-'}'),
                        ),
                      );
                    }),
                ],
              ),
            ),
    );
  }
}
