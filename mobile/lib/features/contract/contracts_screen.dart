import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';

class ContractsScreen extends StatefulWidget {
  const ContractsScreen({super.key});

  @override
  State<ContractsScreen> createState() => _ContractsScreenState();
}

class _ContractsScreenState extends State<ContractsScreen> {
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
    final res = await _api.get(ApiConfig.contracts);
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
      appBar: AppBar(title: const Text('Kontrak TSP Aktif')),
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
                              child: Center(child: Text('Belum ada kontrak TSP aktif.')),
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _items.length,
                          itemBuilder: (context, index) {
                            final c = _items[index] as Map<String, dynamic>;
                            final farmer = c['farmer'] as Map<String, dynamic>?;
                            final branch = c['branch'] as Map<String, dynamic>?;

                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: const CircleAvatar(
                                  backgroundColor: ShsTheme.greenPrimary,
                                  foregroundColor: Colors.white,
                                  child: Icon(Icons.description_outlined, size: 20),
                                ),
                                title: Text(
                                  (c['contract_no'] ?? '-').toString(),
                                  style: const TextStyle(fontWeight: FontWeight.bold),
                                ),
                                subtitle: Text(
                                  '${farmer?['full_name'] ?? '-'} • ${branch?['name'] ?? '-'}\n'
                                  'Luas: ${c['contracted_area_ha']} Ha • Maks DP: Rp ${c['max_dp_amount']}',
                                ),
                                isThreeLine: true,
                                trailing: Chip(
                                  label: Text(
                                    (c['status'] ?? 'active').toString().toUpperCase(),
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
