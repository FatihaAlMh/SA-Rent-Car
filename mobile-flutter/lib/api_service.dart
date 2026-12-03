import 'dart:convert';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  static String get defaultServerUrl {
    if (kIsWeb) {
      final host = Uri.base.host.isNotEmpty ? Uri.base.host : 'localhost';
      return 'http://$host:8086';
    }
    return 'http://192.168.1.4:8086';
  }
  static const String _keyUrl = 'sarentcar_server_url';
  static const String _keyToken = 'sarentcar_token';
  static const String _keySession = 'sarentcar_session';

  String serverUrl = defaultServerUrl;
  String? token;
  Map<String, dynamic>? session;

  Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    var saved = (prefs.getString(_keyUrl) ?? defaultServerUrl).replaceAll(RegExp(r'/+$'), '');
    if (saved.endsWith(':8085')) {
      saved = saved.replaceFirst(':8085', ':8086');
      await prefs.setString(_keyUrl, saved);
    }
    // When running in PC Chrome on localhost, always prefer localhost:8086 over LAN IP to avoid firewall/PNA blocks
    if (kIsWeb && Uri.base.host == 'localhost' && saved.contains('192.168.')) {
      saved = 'http://localhost:8086';
      await prefs.setString(_keyUrl, saved);
    }
    serverUrl = saved;
    token = prefs.getString(_keyToken);
    final raw = prefs.getString(_keySession);
    if (raw != null && raw.isNotEmpty) {
      try {
        session = jsonDecode(raw) as Map<String, dynamic>;
      } catch (_) {}
    }
  }

  Future<void> setServerUrl(String url) async {
    final clean = (url.trim().isEmpty ? defaultServerUrl : url.trim()).replaceAll(RegExp(r'/+$'), '');
    serverUrl = clean;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_keyUrl, clean);
  }

  Future<void> _saveSession(String newToken, Map<String, dynamic> newSession) async {
    token = newToken;
    session = newSession;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_keyToken, newToken);
    await prefs.setString(_keySession, jsonEncode(newSession));
  }

  Future<void> clearSession() async {
    token = null;
    session = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_keyToken);
    await prefs.remove(_keySession);
  }

  Future<Map<String, dynamic>> _request(
    String path, {
    String method = 'GET',
    Map<String, dynamic>? body,
    bool auth = true,
  }) async {
    final uri = Uri.parse('$serverUrl$path');
    final headers = <String, String>{'Accept': 'application/json'};
    if (auth && token != null && token!.isNotEmpty) {
      headers['Authorization'] = 'Bearer $token';
    }
    if (body != null) {
      headers['Content-Type'] = 'application/json';
    }

    late http.Response resp;
    if (method == 'POST') {
      resp = await http.post(uri, headers: headers, body: body != null ? jsonEncode(body) : null);
    } else {
      resp = await http.get(uri, headers: headers);
    }

    Map<String, dynamic> data;
    try {
      data = jsonDecode(resp.body) as Map<String, dynamic>;
    } catch (_) {
      throw Exception('Réponse serveur invalide (${resp.statusCode}). Vérifiez $serverUrl');
    }
    if (resp.statusCode >= 400 || data['ok'] == false) {
      throw Exception(data['error'] ?? 'Erreur serveur (${resp.statusCode})');
    }
    return data;
  }

  Future<Map<String, dynamic>> ping() => _request('/api/mobile.php?action=ping', auth: false);

  Future<Map<String, dynamic>> login(String email, String password) async {
    final res = await _request(
      '/api/mobile.php?action=login',
      method: 'POST',
      auth: false,
      body: {'email': email, 'password': password, 'device_name': 'Flutter Mobile'},
    );
    await _saveSession(res['token'] as String, {
      'agent': res['agent'],
      'agency': res['agency'],
    });
    return res;
  }

  Future<void> logout() async {
    try {
      await _request('/api/mobile.php?action=logout', method: 'POST', body: {});
    } catch (_) {}
    await clearSession();
  }

  Future<Map<String, dynamic>> dashboard() => _request('/api/mobile.php?action=dashboard');

  Future<List<dynamic>> clients({String q = '', String filter = 'all'}) async {
    final res = await _request(
      '/api/mobile.php?action=clients&q=${Uri.encodeQueryComponent(q)}&filter=${Uri.encodeQueryComponent(filter)}',
    );
    return (res['clients'] as List<dynamic>?) ?? [];
  }

  Future<Map<String, dynamic>> clientCreate(Map<String, dynamic> payload) =>
      _request('/api/mobile.php?action=client_create', method: 'POST', body: payload);

  Future<Map<String, dynamic>> uploadPermis(Map<String, dynamic> payload) =>
      _request('/api/permis.php?action=upload', method: 'POST', body: payload);

  Future<List<dynamic>> vehicles() async {
    final res = await _request('/api/mobile.php?action=vehicles');
    return (res['vehicles'] as List<dynamic>?) ?? [];
  }

  Future<List<dynamic>> reservations() async {
    final res = await _request('/api/mobile.php?action=reservations');
    return (res['reservations'] as List<dynamic>?) ?? [];
  }

  Future<List<dynamic>> contracts() async {
    final res = await _request('/api/mobile.php?action=contracts');
    return (res['contracts'] as List<dynamic>?) ?? [];
  }

  Future<Map<String, dynamic>> contractSignLink(int contractId) =>
      _request('/api/mobile.php?action=contract_sign_link', method: 'POST', body: {'contract_id': contractId});

  Future<Map<String, dynamic>> cinParse({String? versoBase64, String? ocrText}) =>
      _request('/api/mobile.php?action=cin_parse', method: 'POST', body: {
        if (versoBase64 != null && versoBase64.isNotEmpty) 'cin_verso_base64': versoBase64,
        if (ocrText != null && ocrText.isNotEmpty) 'ocr_text': ocrText,
      });

  Future<Map<String, dynamic>> cinAutoContract(Map<String, dynamic> payload) =>
      _request('/api/mobile.php?action=cin_auto_contract', method: 'POST', body: payload);

  Future<List<dynamic>> webLeads() async {
    try {
      final res = await _request('/api/web_leads.php?action=poll');
      return (res['leads'] as List<dynamic>?) ?? [];
    } catch (_) {
      return [];
    }
  }

  Future<Map<String, dynamic>> claimWebLead(int clientId) =>
      _request('/api/web_leads.php?action=claim', method: 'POST', body: {'client_id': clientId});

  String exportAllPermisUrl([String format = 'zip']) =>
      '$serverUrl/api/permis.php?action=export_all&format=$format&token=${Uri.encodeQueryComponent(token ?? '')}';

  // AI Vehicle Damage Inspection (Avant / Après)
  Future<Map<String, dynamic>> aiDamageList() =>
      _request('/api/mobile.php?action=ai_damage_list');

  Future<Map<String, dynamic>> aiDamageDetail(int id) =>
      _request('/api/mobile.php?action=ai_damage_detail&id=$id');

  Future<Map<String, dynamic>> aiDamageAnalyze(Map<String, dynamic> payload) =>
      _request('/api/mobile.php?action=ai_damage_analyze', method: 'POST', body: payload);

  Future<Map<String, dynamic>> aiDamageDecision(int inspectionId, String decision, String notes) =>
      _request(
        '/api/mobile.php?action=ai_damage_decision',
        method: 'POST',
        body: {
          'inspection_id': inspectionId,
          'admin_decision': decision,
          'admin_notes': notes,
        },
      );
}
