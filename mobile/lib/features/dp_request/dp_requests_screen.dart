import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';

class DpRequestsScreen extends StatefulWidget {
  const DpRequestsScreen({super.key});

  @override
  State<DpRequestsScreen> createState() => _DpRequestsScreenState();
}

class _DpRequestsScreenState extends State<DpRequestsScreen> {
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
    final res = await _api.get(ApiConfig.dpRequests);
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
      appBar: AppBar(title: const Text('Uang Muka (DP)')),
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
                              child: Center(child: Text('Belum ada pengajuan Uang Muka (DP).')),
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _items.length,
                          itemBuilder: (context, index) {
                            final dp = _items[index] as Map<String, dynamic>;
                            final farmer = dp['farmer'] as Map<String, dynamic>?;
                            final contract = dp['contract'] as Map<String, dynamic>?;

                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: const CircleAvatar(
                                  backgroundColor: ShsTheme.goldAccent,
                                  foregroundColor: Colors.white,
                                  child: Icon(Icons.payments_outlined, size: 20),
                                ),
                                title: Text(
                                  (dp['dp_no'] ?? '-').toString(),
                                  style: const TextStyle(fontWeight: FontWeight.bold),
                                ),
                                subtitle: Text(
                                  '${farmer?['full_name'] ?? '-'} • ${contract?['contract_no'] ?? '-'}\n'
                                  'Nominal: Rp ${dp['requested_amount']}',
                                ),
                                isThreeLine: true,
                                trailing: Chip(
                                  label: Text(
                                    (dp['approval_status'] ?? '-').toString().toUpperCase(),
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
