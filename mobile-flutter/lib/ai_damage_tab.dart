import 'dart:convert';
import 'dart:typed_data';
import 'dart:ui' as ui;
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'api_service.dart';

const Color _kNavy = Color(0xFF0A1D42);
const Color _kBlue = Color(0xFF163B8C);
const Color _kBlueAccent = Color(0xFF2563EB);
const Color _kSurface = Color(0xFFFFFFFF);
const Color _kField = Color(0xFFEDF2FA);
const Color _kMuted = Color(0xFF64748B);
const Color _kBorder = Color(0xFFDCE6F5);

const Map<String, String> kAiDamageAreas = {
  'front_bumper': 'Pare-chocs avant',
  'rear_bumper': 'Pare-chocs arrière',
  'left_side': 'Côté gauche',
  'right_side': 'Côté droit',
  'hood_windshield': 'Capot & Pare-brise',
  'roof_trunk': 'Toit & Coffre',
};

class AiDamageTab extends StatefulWidget {
  final ApiService api;
  final List<dynamic> vehicles;
  final List<dynamic> contracts;

  const AiDamageTab({
    super.key,
    required this.api,
    required this.vehicles,
    required this.contracts,
  });

  @override
  State<AiDamageTab> createState() => _AiDamageTabState();
}

class _AiDamageTabState extends State<AiDamageTab> {
  final ImagePicker _picker = ImagePicker();
  final ScrollController _scrollCtrl = ScrollController();

  // Form state
  String? _selectedContractNum;
  int? _selectedVehicleId;
  final TextEditingController _orderIdCtrl = TextEditingController();
  final TextEditingController _vehicleModelCtrl = TextEditingController();
  String _selectedArea = 'front_bumper';

  Uint8List? _beforeBytes;
  Uint8List? _afterBytes;
  bool _analyzing = false;

  // History & Engine state
  bool _loadingList = false;
  bool _engineActive = false;
  String _engineLabel = 'Chargement moteur IA...';
  List<dynamic> _history = [];

  // Active inspection result
  Map<String, dynamic>? _activeResult;
  String _decisionVal = 'pending';
  final TextEditingController _decisionNotesCtrl = TextEditingController();
  bool _savingDecision = false;

  @override
  void initState() {
    super.initState();
    _loadHistory();
  }

  @override
  void dispose() {
    _scrollCtrl.dispose();
    _orderIdCtrl.dispose();
    _vehicleModelCtrl.dispose();
    _decisionNotesCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadHistory() async {
    setState(() => _loadingList = true);
    try {
      final res = await widget.api.aiDamageList();
      if (!mounted) return;
      setState(() {
        _engineActive = res['engine_active'] == true;
        _engineLabel = (res['engine_label'] ?? 'Mode Local GD-IoU').toString();
        _history = (res['items'] as List<dynamic>?) ?? [];
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Historique IA : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _loadingList = false);
    }
  }

  Future<void> _pickImage(bool isBefore, ImageSource source) async {
    final file = await _picker.pickImage(source: source, imageQuality: 85, maxWidth: 1800);
    if (file == null) return;
    final bytes = await file.readAsBytes();
    if (!mounted) return;
    setState(() {
      if (isBefore) {
        _beforeBytes = bytes;
      } else {
        _afterBytes = bytes;
      }
    });
  }

  Future<void> _runAnalysis() async {
    if (_vehicleModelCtrl.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Veuillez renseigner le modèle du véhicule.')),
      );
      return;
    }
    if (_beforeBytes == null || _afterBytes == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Veuillez ajouter les deux photos (Avant et Après location).')),
      );
      return;
    }

    setState(() => _analyzing = true);
    try {
      final res = await widget.api.aiDamageAnalyze({
        'rental_order_id': _orderIdCtrl.text.trim(),
        if (_selectedVehicleId != null) 'vehicule_id': _selectedVehicleId,
        'vehicle_model': _vehicleModelCtrl.text.trim(),
        'area': _selectedArea,
        'confidence_threshold': 0.50,
        'before_image_base64': 'data:image/jpeg;base64,${base64Encode(_beforeBytes!)}',
        'after_image_base64': 'data:image/jpeg;base64,${base64Encode(_afterBytes!)}',
      });
      if (!mounted) return;
      setState(() {
        _activeResult = res;
        _decisionVal = (res['admin_decision'] ?? 'pending').toString();
        _decisionNotesCtrl.text = (res['admin_notes'] ?? '').toString();
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Analyse IA #${res['inspection_id']} terminée !'),
          backgroundColor: Colors.green.shade700,
        ),
      );
      await _loadHistory();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur analyse IA : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _analyzing = false);
    }
  }

  Future<void> _loadInspectionDetail(int id) async {
    try {
      final res = await widget.api.aiDamageDetail(id);
      if (!mounted) return;
      setState(() {
        _activeResult = res;
        _decisionVal = (res['admin_decision'] ?? 'pending').toString();
        _decisionNotesCtrl.text = (res['admin_notes'] ?? '').toString();
      });
      if (_scrollCtrl.hasClients) {
        _scrollCtrl.animateTo(
          420,
          duration: const Duration(milliseconds: 350),
          curve: Curves.easeOutCubic,
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur chargement : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    }
  }

  Future<void> _saveDecision() async {
    final inspId = _activeResult?['inspection_id'];
    if (inspId == null) return;
    setState(() => _savingDecision = true);
    try {
      final res = await widget.api.aiDamageDecision(
        int.parse('$inspId'),
        _decisionVal,
        _decisionNotesCtrl.text.trim(),
      );
      if (!mounted) return;
      setState(() {
        _activeResult = {
          ..._activeResult!,
          'admin_decision': _decisionVal,
          'admin_notes': _decisionNotesCtrl.text.trim(),
        };
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text((res['message'] ?? 'Décision enregistrée !').toString()),
          backgroundColor: Colors.green.shade700,
        ),
      );
      await _loadHistory();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur décision : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _savingDecision = false);
    }
  }

  List<Map<String, dynamic>> _extractBoxes(List<dynamic>? raw, String defaultStatus) {
    if (raw == null) return [];
    return raw.whereType<Map>().map((e) {
      final map = Map<String, dynamic>.from(e);
      map['status'] ??= defaultStatus;
      return map;
    }).toList();
  }

  @override
  Widget build(BuildContext context) {
    final active = _activeResult;
    final beforeBoxes = _extractBoxes(active?['before_detections'] as List<dynamic>?, 'existing');
    final newDamages = _extractBoxes(active?['new_damages'] as List<dynamic>?, 'new_damage');
    final uncertain = _extractBoxes(active?['uncertain'] as List<dynamic>?, 'uncertain');
    final existing = _extractBoxes(active?['existing'] as List<dynamic>?, 'existing');
    final afterBoxes = [...existing, ...uncertain, ...newDamages];
    final allDetections = [...newDamages, ...uncertain, ...existing];

    return RefreshIndicator(
      color: _kBlueAccent,
      onRefresh: _loadHistory,
      child: ListView(
        controller: _scrollCtrl,
        padding: const EdgeInsets.fromLTRB(18, 6, 18, 28),
        children: [
          // Header Hero Banner + Engine Status Pill
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [_kNavy, _kBlue, _kBlueAccent],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(24),
              boxShadow: [
                BoxShadow(
                  color: _kBlue.withValues(alpha: 0.28),
                  blurRadius: 18,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      width: 42,
                      height: 42,
                      decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.16),
                        borderRadius: BorderRadius.circular(14),
                      ),
                      child: const Icon(Icons.auto_awesome_rounded, color: Colors.white, size: 22),
                    ),
                    const SizedBox(width: 12),
                    const Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Inspection IA Dégâts',
                            style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w900),
                          ),
                          Text(
                            'Comparaison Avant / Après location',
                            style: TextStyle(color: Color(0xFFDBEAFE), fontSize: 12),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 6),
                  decoration: BoxDecoration(
                    color: _engineActive
                        ? const Color(0xFF10B981).withValues(alpha: 0.22)
                        : const Color(0xFFF59E0B).withValues(alpha: 0.22),
                    borderRadius: BorderRadius.circular(999),
                    border: Border.all(
                      color: _engineActive ? const Color(0xFF34D399) : const Color(0xFFFBBF24),
                    ),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(
                        Icons.memory_rounded,
                        size: 14,
                        color: _engineActive ? const Color(0xFF6EE7B7) : const Color(0xFFFDE68A),
                      ),
                      const SizedBox(width: 6),
                      Flexible(
                        child: Text(
                          _engineLabel,
                          style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w800),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),

          // Advisory Disclaimer Banner (exact same concept as web)
          Container(
            padding: const EdgeInsets.all(13),
            decoration: BoxDecoration(
              color: const Color(0xFFFFFBEB),
              borderRadius: BorderRadius.circular(18),
              border: Border.all(color: const Color(0xFFFDE68A)),
            ),
            child: const Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Icon(Icons.verified_user_outlined, color: Color(0xFFD97706), size: 20),
                SizedBox(width: 10),
                Expanded(
                  child: Text(
                    'Aide à la décision uniquement : photographiez la même zone avant et après la location. La validation finale appartient à l\'administrateur.',
                    style: TextStyle(fontSize: 11.5, color: Color(0xFF92400E), height: 1.38, fontWeight: FontWeight.w600),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // 1. Nouvelle Inspection Avant / Après Form Card
          Card(
            child: Padding(
              padding: const EdgeInsets.all(18),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const Row(
                    children: [
                      Icon(Icons.camera_enhance_rounded, color: _kBlueAccent, size: 20),
                      SizedBox(width: 8),
                      Text(
                        '1. Nouvelle Inspection Avant / Après',
                        style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: _kNavy),
                      ),
                    ],
                  ),
                  const SizedBox(height: 14),

                  // Associated Contract Dropdown
                  DropdownButtonFormField<String>(
                    initialValue: _selectedContractNum,
                    isExpanded: true,
                    decoration: const InputDecoration(labelText: 'Contrat associé (optionnel)'),
                    items: [
                      const DropdownMenuItem<String>(value: null, child: Text('-- Sélectionner un contrat --')),
                      ...widget.contracts.map((c) {
                        final num = (c['num_contrat'] ?? '').toString();
                        final label = '$num — ${c['marque'] ?? ''} ${c['modele'] ?? ''}'.trim();
                        return DropdownMenuItem<String>(
                          value: num,
                          child: Text(label, overflow: TextOverflow.ellipsis),
                        );
                      }),
                    ],
                    onChanged: (val) {
                      setState(() {
                        _selectedContractNum = val;
                        _orderIdCtrl.text = val ?? '';
                        if (val != null) {
                          final match = widget.contracts.cast<Map<String, dynamic>?>().firstWhere(
                                (c) => (c?['num_contrat'] ?? '').toString() == val,
                                orElse: () => null,
                              );
                          if (match != null) {
                            final vm = '${match['marque'] ?? ''} ${match['modele'] ?? ''}'.trim();
                            if (vm.isNotEmpty) _vehicleModelCtrl.text = vm;
                          }
                        }
                      });
                    },
                  ),
                  const SizedBox(height: 10),

                  // Order ID & Vehicle Model
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: _orderIdCtrl,
                          decoration: const InputDecoration(
                            labelText: 'N° Contrat',
                            hintText: 'CTR-2026-001',
                          ),
                        ),
                      ),
                      const SizedBox(width: 10),
                      Expanded(
                        child: TextField(
                          controller: _vehicleModelCtrl,
                          decoration: const InputDecoration(
                            labelText: 'Modèle véhicule *',
                            hintText: 'Dacia Duster',
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),

                  // Quick Vehicle Picker from Fleet
                  if (widget.vehicles.isNotEmpty) ...[
                    DropdownButtonFormField<int>(
                      initialValue: _selectedVehicleId,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Ou choisir un véhicule du parc'),
                      items: widget.vehicles.map((v) {
                        final vid = (v['id'] is int) ? v['id'] as int : int.tryParse('${v['id']}') ?? 0;
                        return DropdownMenuItem<int>(
                          value: vid,
                          child: Text('${v['marque'] ?? ''} ${v['modele'] ?? ''} (${v['matricule'] ?? ''})', overflow: TextOverflow.ellipsis),
                        );
                      }).toList(),
                      onChanged: (vid) {
                        if (vid == null) return;
                        final v = widget.vehicles.firstWhere((e) => '${e['id']}' == '$vid') as Map<String, dynamic>;
                        setState(() {
                          _selectedVehicleId = vid;
                          _vehicleModelCtrl.text = '${v['marque'] ?? ''} ${v['modele'] ?? ''}'.trim();
                        });
                      },
                    ),
                    const SizedBox(height: 10),
                  ],

                  // Area Dropdown
                  DropdownButtonFormField<String>(
                    initialValue: _selectedArea,
                    decoration: const InputDecoration(labelText: 'Zone photographiée (identique) *'),
                    items: kAiDamageAreas.entries
                        .map((e) => DropdownMenuItem<String>(value: e.key, child: Text(e.value)))
                        .toList(),
                    onChanged: (v) {
                      if (v != null) setState(() => _selectedArea = v);
                    },
                  ),
                  const SizedBox(height: 14),

                  // Dual Upload Zones: BEFORE & AFTER
                  Row(
                    children: [
                      Expanded(
                        child: _photoUploadCard(
                          title: '1. AVANT location',
                          accent: _kBlueAccent,
                          bytes: _beforeBytes,
                          onCamera: () => _pickImage(true, ImageSource.camera),
                          onGallery: () => _pickImage(true, ImageSource.gallery),
                        ),
                      ),
                      const SizedBox(width: 10),
                      Expanded(
                        child: _photoUploadCard(
                          title: '2. APRÈS location',
                          accent: const Color(0xFFDC2626),
                          bytes: _afterBytes,
                          onCamera: () => _pickImage(false, ImageSource.camera),
                          onGallery: () => _pickImage(false, ImageSource.gallery),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),

                  // Analyze CTA Button
                  Container(
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(colors: [_kNavy, _kBlueAccent]),
                      borderRadius: BorderRadius.circular(999),
                      boxShadow: [
                        BoxShadow(
                          color: _kBlueAccent.withValues(alpha: 0.34),
                          blurRadius: 16,
                          offset: const Offset(0, 6),
                        ),
                      ],
                    ),
                    child: ElevatedButton.icon(
                      onPressed: _analyzing ? null : _runAnalysis,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.transparent,
                        shadowColor: Colors.transparent,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
                        padding: const EdgeInsets.symmetric(vertical: 15),
                      ),
                      icon: _analyzing
                          ? const SizedBox(
                              width: 18,
                              height: 18,
                              child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                            )
                          : const Icon(Icons.auto_fix_high_rounded, size: 20),
                      label: Text(
                        _analyzing ? 'Analyse IA en cours...' : 'Analyser & Comparer (IA)',
                        style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 14.5),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),

          // 2. Visual AI Comparison & Results (shown when an analysis or history item is loaded)
          if (active != null) ...[
            const SizedBox(height: 16),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(18),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Expanded(
                          child: Text(
                            '2. Comparaison Visuelle IA',
                            style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: _kNavy),
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                          decoration: BoxDecoration(color: _kField, borderRadius: BorderRadius.circular(999)),
                          child: Text(
                            '#${active['inspection_id']} · ${active['engine'] ?? ''}',
                            style: const TextStyle(fontSize: 10.5, fontWeight: FontWeight.w800, color: _kBlue),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 10),

                    // Legend (exact same colors as web!)
                    Wrap(
                      spacing: 12,
                      runSpacing: 6,
                      children: [
                        _legendDot(const Color(0xFFDC2626), 'Nouveau dégât (${newDamages.length})'),
                        _legendDot(const Color(0xFFEAB308), 'Incertain (${uncertain.length})'),
                        _legendDot(const Color(0xFF64748B), 'Préexistant (${existing.length})'),
                      ],
                    ),
                    const SizedBox(height: 14),

                    // Before Image with Bounding Boxes
                    _AnnotatedDamageImage(
                      title: 'Avant Location (Référence)',
                      badge: '${beforeBoxes.length} zone(s)',
                      imageUrl: (active['before_image_url'] ?? '').toString(),
                      boxes: beforeBoxes,
                    ),
                    const SizedBox(height: 12),

                    // After Image with Bounding Boxes
                    _AnnotatedDamageImage(
                      title: 'Après Location (Zones Détectées)',
                      badge: '${newDamages.length} nouveau(x)',
                      imageUrl: (active['after_image_url'] ?? '').toString(),
                      boxes: afterBoxes,
                    ),
                    const SizedBox(height: 14),

                    // AI Diagnostic Summary Card
                    _buildSummaryCard(active),
                    const SizedBox(height: 14),

                    // Detections List
                    const Text(
                      'Détections détaillées (IA)',
                      style: TextStyle(fontWeight: FontWeight.w900, fontSize: 14, color: _kNavy),
                    ),
                    const SizedBox(height: 8),
                    if (allDetections.isEmpty)
                      Container(
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(color: _kField, borderRadius: BorderRadius.circular(14)),
                        child: const Text(
                          'Aucun nouveau dégât suspecté sur cette zone.',
                          style: TextStyle(color: _kMuted, fontSize: 12.5, fontWeight: FontWeight.w600),
                        ),
                      )
                    else
                      for (final det in allDetections) _buildDetectionTile(det),

                    const SizedBox(height: 16),

                    // Human-in-the-Loop Admin Decision
                    Container(
                      padding: const EdgeInsets.all(14),
                      decoration: BoxDecoration(
                        color: _kField,
                        borderRadius: BorderRadius.circular(18),
                        border: Border.all(color: _kBorder),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          const Row(
                            children: [
                              Icon(Icons.gavel_rounded, color: _kBlueAccent, size: 18),
                              SizedBox(width: 8),
                              Expanded(
                                child: Text(
                                  'Décision finale administrateur',
                                  style: TextStyle(fontWeight: FontWeight.w900, fontSize: 13.5, color: _kNavy),
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 10),
                          DropdownButtonFormField<String>(
                            initialValue: _decisionVal,
                            decoration: const InputDecoration(labelText: 'Verdict', fillColor: Colors.white),
                            items: const [
                              DropdownMenuItem(value: 'pending', child: Text('En attente de revue')),
                              DropdownMenuItem(value: 'confirmed', child: Text('Dégât confirmé')),
                              DropdownMenuItem(value: 'dismissed', child: Text('Fausse alerte / Ignoré')),
                            ],
                            onChanged: (v) {
                              if (v != null) setState(() => _decisionVal = v);
                            },
                          ),
                          const SizedBox(height: 10),
                          TextField(
                            controller: _decisionNotesCtrl,
                            maxLines: 2,
                            decoration: const InputDecoration(
                              labelText: 'Notes administrateur',
                              hintText: 'Ex: Rayure légère pare-chocs constatée avec le client...',
                              fillColor: Colors.white,
                            ),
                          ),
                          const SizedBox(height: 12),
                          FilledButton.icon(
                            onPressed: _savingDecision ? null : _saveDecision,
                            style: FilledButton.styleFrom(backgroundColor: const Color(0xFF059669)),
                            icon: _savingDecision
                                ? const SizedBox(
                                    width: 16,
                                    height: 16,
                                    child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                                  )
                                : const Icon(Icons.check_circle_outline_rounded, size: 18),
                            label: const Text('Enregistrer décision', style: TextStyle(fontWeight: FontWeight.w800)),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],

          // 3. Inspection History Card
          const SizedBox(height: 16),
          Card(
            child: Padding(
              padding: const EdgeInsets.all(18),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Historique des Inspections IA',
                        style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: _kNavy),
                      ),
                      if (_loadingList)
                        const SizedBox(
                          width: 16,
                          height: 16,
                          child: CircularProgressIndicator(strokeWidth: 2, color: _kBlueAccent),
                        ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  if (_history.isEmpty)
                    const Padding(
                      padding: EdgeInsets.symmetric(vertical: 18),
                      child: Text(
                        'Aucune inspection IA enregistrée pour le moment.',
                        textAlign: TextAlign.center,
                        style: TextStyle(color: _kMuted, fontSize: 13),
                      ),
                    )
                  else
                    for (final h in _history) _buildHistoryRow(h as Map<String, dynamic>),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _photoUploadCard({
    required String title,
    required Color accent,
    required Uint8List? bytes,
    required VoidCallback onCamera,
    required VoidCallback onGallery,
  }) {
    return Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: _kField,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: bytes != null ? accent.withValues(alpha: 0.6) : _kBorder),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text(
            title,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: TextStyle(fontSize: 11.5, fontWeight: FontWeight.w900, color: accent),
          ),
          const SizedBox(height: 8),
          Container(
            height: 98,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(12),
            ),
            child: bytes != null
                ? ClipRRect(
                    borderRadius: BorderRadius.circular(12),
                    child: Image.memory(bytes, fit: BoxFit.cover, width: double.infinity),
                  )
                : Center(
                    child: Icon(Icons.add_a_photo_outlined, size: 28, color: accent.withValues(alpha: 0.45)),
                  ),
          ),
          const SizedBox(height: 8),
          Row(
            children: [
              Expanded(
                child: InkWell(
                  onTap: onCamera,
                  borderRadius: BorderRadius.circular(10),
                  child: Container(
                    padding: const EdgeInsets.symmetric(vertical: 7),
                    decoration: BoxDecoration(color: _kNavy, borderRadius: BorderRadius.circular(10)),
                    child: const Icon(Icons.camera_alt_rounded, color: Colors.white, size: 16),
                  ),
                ),
              ),
              const SizedBox(width: 6),
              Expanded(
                child: InkWell(
                  onTap: onGallery,
                  borderRadius: BorderRadius.circular(10),
                  child: Container(
                    padding: const EdgeInsets.symmetric(vertical: 7),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(color: _kBorder),
                    ),
                    child: const Icon(Icons.photo_library_outlined, color: _kNavy, size: 16),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _legendDot(Color color, String label) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(width: 10, height: 10, decoration: BoxDecoration(color: color, borderRadius: BorderRadius.circular(3))),
        const SizedBox(width: 5),
        Text(label, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: _kNavy)),
      ],
    );
  }

  Widget _buildSummaryCard(Map<String, dynamic> active) {
    final verdict = (active['verdict'] ?? 'no_new_damage').toString();
    final isDanger = verdict == 'new_damage_detected';
    final isWarn = verdict == 'needs_review';
    final badgeBg = isDanger
        ? const Color(0xFFDC2626)
        : (isWarn ? const Color(0xFFD97706) : const Color(0xFF059669));
    final badgeText = isDanger
        ? 'Nouveau dégât détecté'
        : (isWarn ? 'Vérification requise' : 'Aucun nouveau dégât');
    final summary = (active['summary'] ?? '').toString().trim();

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: _kField,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: _kBorder),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(Icons.smart_toy_rounded, size: 18, color: _kBlueAccent),
              const SizedBox(width: 7),
              const Expanded(
                child: Text(
                  'Rapport IA — Ce qui a changé',
                  style: TextStyle(fontWeight: FontWeight.w900, fontSize: 13, color: _kNavy),
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
                decoration: BoxDecoration(color: badgeBg, borderRadius: BorderRadius.circular(999)),
                child: Text(badgeText, style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w800)),
              ),
            ],
          ),
          if (summary.isNotEmpty) ...[
            const SizedBox(height: 8),
            Text(summary, style: const TextStyle(fontSize: 12.5, color: _kNavy, height: 1.45)),
          ],
        ],
      ),
    );
  }

  Widget _buildDetectionTile(Map<String, dynamic> det) {
    final status = (det['status'] ?? 'existing').toString();
    final color = status == 'new_damage'
        ? const Color(0xFFDC2626)
        : (status == 'uncertain' ? const Color(0xFFD97706) : const Color(0xFF64748B));
    final statusLbl = status == 'new_damage'
        ? 'Nouveau'
        : (status == 'uncertain' ? 'Incertain' : 'Préexistant');
    final rawScore = det['after_score'] ?? det['score'] ?? 0;
    final pct = ((rawScore is num ? rawScore.toDouble() : double.tryParse('$rawScore') ?? 0.0) * 100).round();

    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: _kSurface,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: _kBorder),
      ),
      child: Row(
        children: [
          Container(
            width: 10,
            height: 36,
            decoration: BoxDecoration(color: color, borderRadius: BorderRadius.circular(999)),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '${det['label'] ?? 'Dégât'} ($pct%)',
                  style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 13, color: _kNavy),
                ),
                if ((det['description'] ?? '').toString().isNotEmpty)
                  Text(
                    '${det['description']}',
                    style: const TextStyle(fontSize: 11.5, color: _kMuted),
                  ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(999),
            ),
            child: Text(statusLbl, style: TextStyle(color: color, fontSize: 10.5, fontWeight: FontWeight.w800)),
          ),
        ],
      ),
    );
  }

  Widget _buildHistoryRow(Map<String, dynamic> h) {
    final id = (h['id'] is int) ? h['id'] as int : int.tryParse('${h['id']}') ?? 0;
    final dec = (h['admin_decision'] ?? 'pending').toString();
    final decColor = dec == 'confirmed'
        ? const Color(0xFFDC2626)
        : (dec == 'dismissed' ? const Color(0xFF64748B) : _kBlueAccent);
    final decLabel = dec == 'confirmed' ? 'Confirmé' : (dec == 'dismissed' ? 'Ignoré' : 'En attente');
    final areaLabel = kAiDamageAreas[(h['area'] ?? '').toString()] ?? (h['area'] ?? '').toString();

    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: _kField,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '#$id · ${h['vehicle_model'] ?? 'Véhicule'}',
                  style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 13.5, color: _kNavy),
                ),
                const SizedBox(height: 2),
                Text(
                  '${(h['rental_order_id'] ?? '').toString().isEmpty ? 'Sans contrat' : h['rental_order_id']} · $areaLabel',
                  style: const TextStyle(fontSize: 11.5, color: _kMuted),
                ),
                const SizedBox(height: 6),
                Wrap(
                  spacing: 6,
                  runSpacing: 4,
                  children: [
                    _miniBadge('${h['new_count'] ?? 0} nouv.', const Color(0xFFDC2626)),
                    _miniBadge('${h['uncertain_count'] ?? 0} inc.', const Color(0xFFD97706)),
                    _miniBadge(decLabel, decColor),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          FilledButton(
            onPressed: () => _loadInspectionDetail(id),
            style: FilledButton.styleFrom(
              backgroundColor: _kNavy,
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            ),
            child: const Text('Voir', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w800)),
          ),
        ],
      ),
    );
  }

  Widget _miniBadge(String text, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.14),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(text, style: TextStyle(color: color, fontSize: 10, fontWeight: FontWeight.w800)),
    );
  }
}

/// Renders an Inspection photo with proportional AI bounding boxes & confidence tags
class _AnnotatedDamageImage extends StatefulWidget {
  final String title;
  final String badge;
  final String imageUrl;
  final List<Map<String, dynamic>> boxes;

  const _AnnotatedDamageImage({
    required this.title,
    required this.badge,
    required this.imageUrl,
    required this.boxes,
  });

  @override
  State<_AnnotatedDamageImage> createState() => _AnnotatedDamageImageState();
}

class _AnnotatedDamageImageState extends State<_AnnotatedDamageImage> {
  Size? _naturalSize;
  ImageStream? _stream;
  ImageStreamListener? _listener;

  @override
  void initState() {
    super.initState();
    _resolveImage();
  }

  @override
  void didUpdateWidget(covariant _AnnotatedDamageImage oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.imageUrl != widget.imageUrl) {
      _naturalSize = null;
      _resolveImage();
    }
  }

  void _resolveImage() {
    if (_stream != null && _listener != null) {
      _stream!.removeListener(_listener!);
    }
    if (widget.imageUrl.isEmpty) return;
    final provider = NetworkImage(widget.imageUrl);
    final stream = provider.resolve(const ImageConfiguration());
    final listener = ImageStreamListener((ImageInfo info, bool _) {
      if (mounted) {
        setState(() {
          _naturalSize = Size(info.image.width.toDouble(), info.image.height.toDouble());
        });
      }
    });
    stream.addListener(listener);
    _stream = stream;
    _listener = listener;
  }

  @override
  void dispose() {
    if (_stream != null && _listener != null) {
      _stream!.removeListener(_listener!);
    }
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: _kField,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: _kBorder),
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 9),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(widget.title, style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 12.5, color: _kNavy)),
                Text(widget.badge, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 11.5, color: _kMuted)),
              ],
            ),
          ),
          if (widget.imageUrl.isEmpty)
            const SizedBox(height: 140, child: Center(child: Icon(Icons.image_not_supported_outlined, color: _kMuted)))
          else
            AspectRatio(
              aspectRatio: _naturalSize != null && _naturalSize!.height > 0
                  ? (_naturalSize!.width / _naturalSize!.height).clamp(0.75, 2.2)
                  : 16 / 10,
              child: Stack(
                fit: StackFit.expand,
                children: [
                  Image.network(
                    widget.imageUrl,
                    fit: BoxFit.contain,
                    errorBuilder: (_, _, _) => const Center(child: Icon(Icons.broken_image_outlined, color: _kMuted)),
                  ),
                  if (_naturalSize != null && widget.boxes.isNotEmpty)
                    CustomPaint(
                      painter: _DamageBoxPainter(
                        naturalSize: _naturalSize!,
                        boxes: widget.boxes,
                      ),
                    ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}

class _DamageBoxPainter extends CustomPainter {
  final Size naturalSize;
  final List<Map<String, dynamic>> boxes;

  _DamageBoxPainter({required this.naturalSize, required this.boxes});

  @override
  void paint(Canvas canvas, Size size) {
    if (naturalSize.width <= 0 || naturalSize.height <= 0) return;

    // Compute BoxFit.contain offset & scale
    final fitted = applyBoxFit(BoxFit.contain, naturalSize, size);
    final dstSize = fitted.destination;
    final dx = (size.width - dstSize.width) / 2;
    final dy = (size.height - dstSize.height) / 2;
    final sx = dstSize.width / naturalSize.width;
    final sy = dstSize.height / naturalSize.height;

    for (final item in boxes) {
      final rawBox = item['box'];
      if (rawBox is! List || rawBox.length < 4) continue;
      final x1 = dx + (rawBox[0] as num).toDouble() * sx;
      final y1 = dy + (rawBox[1] as num).toDouble() * sy;
      final x2 = dx + (rawBox[2] as num).toDouble() * sx;
      final y2 = dy + (rawBox[3] as num).toDouble() * sy;

      final status = (item['status'] ?? 'existing').toString();
      final color = status == 'new_damage'
          ? const Color(0xFFDC2626)
          : (status == 'uncertain' ? const Color(0xFFEAB308) : const Color(0xFF64748B));

      final paint = Paint()
        ..color = color
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.4;
      canvas.drawRect(Rect.fromLTRB(x1, y1, x2, y2), paint);

      final rawConf = item['after_score'] ?? item['score'] ?? 0;
      final pct = ((rawConf is num ? rawConf.toDouble() : double.tryParse('$rawConf') ?? 0.0) * 100).round();
      final tag = '${item['label'] ?? 'dégât'} $pct%';

      final tp = TextPainter(
        text: TextSpan(
          text: tag,
          style: TextStyle(
            color: status == 'uncertain' ? const Color(0xFF0F172A) : Colors.white,
            fontSize: 10.5,
            fontWeight: FontWeight.w800,
          ),
        ),
        textDirection: ui.TextDirection.ltr,
      )..layout();

      final bgRect = Rect.fromLTWH(
        x1,
        (y1 - tp.height - 6).clamp(0.0, size.height - tp.height - 6),
        tp.width + 10,
        tp.height + 6,
      );
      canvas.drawRRect(
        RRect.fromRectAndRadius(bgRect, const Radius.circular(5)),
        Paint()..color = color,
      );
      tp.paint(canvas, Offset(bgRect.left + 5, bgRect.top + 3));
    }
  }

  @override
  bool shouldRepaint(covariant _DamageBoxPainter oldDelegate) =>
      oldDelegate.boxes != boxes || oldDelegate.naturalSize != naturalSize;
}
