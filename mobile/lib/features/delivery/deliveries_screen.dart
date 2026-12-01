import 'package:flutter/material.dart';
import '../../core/config/api_config.dart';
import '../../core/services/api_client.dart';
import '../../core/theme/shs_theme.dart';

class DeliveriesScreen extends StatefulWidget {
  const DeliveriesScreen({super.key});

  @override
  State<DeliveriesScreen> createState() => _DeliveriesScreenState();
}

class _DeliveriesScreenState extends State<DeliveriesScreen> {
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
    final res = await _api.get(ApiConfig.deliveries);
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
      appBar: AppBar(title: const Text('Penerimaan CBKS & QC')),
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
                              child: Center(child: Text('Belum ada penerimaan CBKS.')),
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _items.length,
                          itemBuilder: (context, index) {
                            final d = _items[index] as Map<String, dynamic>;
                            final farmer = d['farmer'] as Map<String, dynamic>?;
                            final qc = d['qc_inspection'] as Map<String, dynamic>?;
                            final qcStatus = (qc?['qc_result'] ?? 'menunggu_qc').toString();

                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: const CircleAvatar(
                                  backgroundColor: ShsTheme.navyPrimary,
                                  foregroundColor: Colors.white,
                                  child: Icon(Icons.local_shipping_outlined, size: 20),
                                ),
                                title: Text(
                                  (d['bastb_no'] ?? '-').toString(),
                                  style: const TextStyle(fontWeight: FontWeight.bold),
                                ),
                                subtitle: Text(
                                  '${farmer?['full_name'] ?? '-'} • ${d['delivery_date']}\n'
                                  'Berat Bersih: ${d['net_weight_kg']} kg',
                                ),
                                isThreeLine: true,
                                trailing: Chip(
                                  label: Text(
                                    qcStatus.toUpperCase(),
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
