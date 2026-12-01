import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';

class MonitoringsScreen extends StatefulWidget {
  const MonitoringsScreen({super.key});

  @override
  State<MonitoringsScreen> createState() => _MonitoringsScreenState();
}

class _MonitoringsScreenState extends State<MonitoringsScreen> {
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
    final res = await _api.get(ApiConfig.monitorings);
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
      appBar: AppBar(title: const Text('Monitoring Tanam')),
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
                              child: Center(child: Text('Belum ada catatan monitoring.')),
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _items.length,
                          itemBuilder: (context, index) {
                            final m = _items[index] as Map<String, dynamic>;
                            final contract = m['contract'] as Map<String, dynamic>?;
                            final farmer = contract?['farmer'] as Map<String, dynamic>?;
                            final ready = m['ready_for_harvest'] == true;

                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: ready ? ShsTheme.greenPrimary : ShsTheme.navyPrimary,
                                  foregroundColor: Colors.white,
                                  child: const Icon(Icons.location_on_outlined, size: 20),
                                ),
                                title: Text(
                                  '${m['crop_stage']} (${m['activity_date']})',
                                  style: const TextStyle(fontWeight: FontWeight.bold),
                                ),
                                subtitle: Text(
                                  '${farmer?['full_name'] ?? '-'} • ${contract?['contract_no'] ?? '-'}\n'
                                  'Kondisi: ${m['crop_condition']} • Est: ${m['estimated_yield_ton']} Ton',
                                ),
                                isThreeLine: true,
                                trailing: Chip(
                                  label: Text(
                                    ready ? 'SIAP PANEN' : 'PROSES',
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
