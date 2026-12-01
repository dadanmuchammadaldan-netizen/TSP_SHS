import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';

class ApplicationsScreen extends StatefulWidget {
  const ApplicationsScreen({super.key});

  @override
  State<ApplicationsScreen> createState() => _ApplicationsScreenState();
}

class _ApplicationsScreenState extends State<ApplicationsScreen> {
  final _api = ApiClient();
  List<dynamic> _items = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    final res = await _api.get(ApiConfig.applications);
    if (!mounted) return;
    setState(() {
      _loading = false;
      if (res.success && res.data is List) {
        _items = res.data as List<dynamic>;
      } else {
        _error = res.message;
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Pengajuan TSP')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Text(_error!))
              : RefreshIndicator(
                  onRefresh: _loadData,
                  child: _items.isEmpty
                      ? ListView(
                          children: const [
                            Padding(
                              padding: EdgeInsets.all(24),
                              child: Center(child: Text('Belum ada pengajuan TSP.')),
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _items.length,
                          itemBuilder: (context, index) {
                            final app = _items[index] as Map<String, dynamic>;
                            final farmer = app['farmer'] as Map<String, dynamic>?;
                            final branch = app['branch'] as Map<String, dynamic>?;
                            final stage = (app['stage_status'] ?? '-').toString();

                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: const CircleAvatar(
                                  backgroundColor: ShsTheme.navyPrimary,
                                  foregroundColor: Colors.white,
                                  child: Icon(Icons.assignment_outlined, size: 20),
                                ),
                                title: Text(
                                  (app['application_no'] ?? '-').toString(),
                                  style: const TextStyle(fontWeight: FontWeight.bold),
                                ),
                                subtitle: Text(
                                  '${farmer?['full_name'] ?? '-'} • ${branch?['name'] ?? '-'}\n'
                                  'Luas: ${app['proposed_area_ha']} Ha • Varietas: ${app['variety']}',
                                ),
                                isThreeLine: true,
                                trailing: Chip(
                                  label: Text(
                                    stage.toUpperCase(),
                                    style: const TextStyle(fontSize: 10),
                                  ),
                                ),
                              ),
                            );
                          },
                        ),
                ),
    );
  }
}
