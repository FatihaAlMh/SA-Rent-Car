import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:image_picker/image_picker.dart';
import 'package:url_launcher/url_launcher.dart';
import 'api_service.dart';
import 'brand_logos.dart';
import 'ai_damage_tab.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const SaRentCarApp());
}

// Luxury Showroom Royal Blue Palette
const Color kInk = Color(0xFF0A1D42);        // Deep Royal Navy
const Color kInkSoft = Color(0xFF0E2960);    // Studio Dark Royal Blue
const Color kBg = Color(0xFFF3F6FC);         // Soft Ice-Blue Canvas
const Color kSurface = Color(0xFFFFFFFF);    // Pure Crisp White
const Color kField = Color(0xFFEDF2FA);      // Soft Blue-Gray Surface
const Color kGold = Color(0xFF163B8C);       // Signature Royal Blue
const Color kGoldDeep = Color(0xFF2563EB);   // Electric Royal Blue Accent
const Color kStar = Color(0xFFF59E0B);       // Warm Gold Star Rating
const Color kMuted = Color(0xFF64748B);      // Cool Slate Muted
const Color kBorder = Color(0xFFDCE6F5);     // Subtle Cool Border

class SaRentCarApp extends StatelessWidget {
  const SaRentCarApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'SA Rent Car',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: kInk,
          primary: kInk,
          secondary: kGoldDeep,
          surface: kSurface,
        ),
        scaffoldBackgroundColor: kBg,
        appBarTheme: const AppBarTheme(
          backgroundColor: kBg,
          foregroundColor: kInk,
          elevation: 0,
          surfaceTintColor: Colors.transparent,
        ),
        cardTheme: CardThemeData(
          color: kSurface,
          elevation: 0,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(22),
            side: const BorderSide(color: kBorder, width: 1),
          ),
        ),
        inputDecorationTheme: InputDecorationTheme(
          filled: true,
          fillColor: kField,
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(16),
            borderSide: BorderSide.none,
          ),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(16),
            borderSide: BorderSide.none,
          ),
          focusedBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(16),
            borderSide: const BorderSide(color: kInk, width: 1.4),
          ),
          contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
        ),
        filledButtonTheme: FilledButtonThemeData(
          style: FilledButton.styleFrom(
            backgroundColor: kInk,
            foregroundColor: Colors.white,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 14),
          ),
        ),
        outlinedButtonTheme: OutlinedButtonThemeData(
          style: OutlinedButton.styleFrom(
            foregroundColor: kInk,
            side: const BorderSide(color: kBorder, width: 1.4),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
            padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 13),
          ),
        ),
      ),
      home: const RootGate(),
    );
  }
}

class RootGate extends StatefulWidget {
  const RootGate({super.key});

  @override
  State<RootGate> createState() => _RootGateState();
}

class _RootGateState extends State<RootGate> {
  final ApiService _api = ApiService();
  bool _booting = true;

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    await _api.init();
    if (mounted) setState(() => _booting = false);
  }

  @override
  Widget build(BuildContext context) {
    if (_booting) {
      return const Scaffold(body: Center(child: CircularProgressIndicator(color: kInk)));
    }
    if (_api.token == null || _api.session == null) {
      return LoginScreen(api: _api, onLoggedIn: () => setState(() {}));
    }
    return HomeShell(api: _api, onLoggedOut: () => setState(() {}));
  }
}

// ========================= LOGIN SCREEN (Luxury Royal Blue Showroom Auth) =========================
class LoginScreen extends StatefulWidget {
  final ApiService api;
  final VoidCallback onLoggedIn;
  const LoginScreen({super.key, required this.api, required this.onLoggedIn});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  late final TextEditingController _urlCtrl;
  final TextEditingController _emailCtrl = TextEditingController(text: 'admin@geoparc.com');
  final TextEditingController _passCtrl = TextEditingController(text: 'Admin@2026');
  bool _busy = false;
  bool _obscurePass = true;
  bool _showServerSettings = false;
  bool? _serverOnline;
  String _pingMsg = '';

  @override
  void initState() {
    super.initState();
    _urlCtrl = TextEditingController(text: widget.api.serverUrl);
    _ping(silent: true);
  }

  @override
  void dispose() {
    _urlCtrl.dispose();
    _emailCtrl.dispose();
    _passCtrl.dispose();
    super.dispose();
  }

  Future<void> _ping({bool silent = false}) async {
    if (!silent) {
      setState(() => _pingMsg = 'Vérification du serveur...');
    }
    try {
      await widget.api.setServerUrl(_urlCtrl.text);
      final res = await widget.api.ping();
      if (!mounted) return;
      setState(() {
        _serverOnline = true;
        _pingMsg = 'Connecté · ${res['company']} (${res['currency']})';
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _serverOnline = false;
        _pingMsg = silent ? '' : 'Échec : $e';
      });
    }
  }

  Future<void> _login() async {
    setState(() => _busy = true);
    try {
      await widget.api.setServerUrl(_urlCtrl.text);
      await widget.api.login(_emailCtrl.text.trim(), _passCtrl.text);
      widget.onLoggedIn();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  void _fillDemo(String email) {
    setState(() {
      _emailCtrl.text = email;
      _passCtrl.text = 'Admin@2026';
    });
  }

  @override
  Widget build(BuildContext context) {
    final screenW = MediaQuery.of(context).size.width;
    final isWide = screenW > 820;

    final heroUrl = '${widget.api.serverUrl}/api/mobile.php?action=asset_image&file=hero-car-topdown.png';

    final brandMark = Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(
          width: 40,
          height: 40,
          decoration: BoxDecoration(
            gradient: const LinearGradient(
              colors: [Color(0xFF3B82F6), Color(0xFF1D4ED8)],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
            borderRadius: BorderRadius.circular(13),
            boxShadow: [
              BoxShadow(
                color: const Color(0xFF2563EB).withValues(alpha: 0.45),
                blurRadius: 14,
                offset: const Offset(0, 4),
              ),
            ],
          ),
          child: const Center(
            child: Icon(Icons.directions_car_filled_rounded, color: Colors.white, size: 22),
          ),
        ),
        const SizedBox(width: 12),
        const Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'SA RENT CAR',
              style: TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.w900,
                fontSize: 16,
                letterSpacing: 1.8,
              ),
            ),
            Text(
              'EXECUTIVE FLEET SHOWROOM',
              style: TextStyle(
                color: Color(0xFF93C5FD),
                fontWeight: FontWeight.w600,
                fontSize: 9.5,
                letterSpacing: 1.4,
              ),
            ),
          ],
        ),
      ],
    );

    final serverPill = InkWell(
      onTap: () => setState(() => _showServerSettings = !_showServerSettings),
      borderRadius: BorderRadius.circular(999),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
        decoration: BoxDecoration(
          color: Colors.white.withValues(alpha: 0.10),
          borderRadius: BorderRadius.circular(999),
          border: Border.all(color: Colors.white.withValues(alpha: 0.18)),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              width: 8,
              height: 8,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: _serverOnline == true
                    ? const Color(0xFF34D399)
                    : (_serverOnline == false ? const Color(0xFFF87171) : const Color(0xFF93C5FD)),
              ),
            ),
            const SizedBox(width: 7),
            Text(
              _serverOnline == true ? 'Serveur en ligne' : 'Serveur',
              style: const TextStyle(color: Colors.white, fontSize: 11.5, fontWeight: FontWeight.w700),
            ),
            const SizedBox(width: 4),
            Icon(
              _showServerSettings ? Icons.keyboard_arrow_up : Icons.tune_rounded,
              color: const Color(0xFFBFDBFE),
              size: 15,
            ),
          ],
        ),
      ),
    );

    final carVisual = Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        if (isWide) ...[
          const Text(
            'Drive Luxury.\nManage Effortlessly.',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: Colors.white,
              fontSize: 34,
              fontWeight: FontWeight.w900,
              height: 1.12,
              letterSpacing: -0.6,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            'Flotte en temps réel · Scan CIN & Permis · Contrats E-Sign',
            textAlign: TextAlign.center,
            style: TextStyle(color: Color(0xFFBFDBFE), fontSize: 13.5, fontWeight: FontWeight.w500),
          ),
          const SizedBox(height: 28),
        ],
        Stack(
          alignment: Alignment.center,
          children: [
            Container(
              width: isWide ? 320 : 210,
              height: isWide ? 110 : 72,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                boxShadow: [
                  BoxShadow(
                    color: const Color(0xFF3B82F6).withValues(alpha: 0.35),
                    blurRadius: 65,
                    spreadRadius: 16,
                  ),
                ],
              ),
            ),
            Image.network(
              heroUrl,
              height: isWide ? 240 : 128,
              fit: BoxFit.contain,
              errorBuilder: (_, __, ___) => const Icon(
                Icons.directions_car_filled_rounded,
                size: 88,
                color: Color(0xFF93C5FD),
              ),
            ),
          ],
        ),
      ],
    );

    final authCard = Container(
      padding: const EdgeInsets.fromLTRB(26, 28, 26, 24),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(30),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF040E24).withValues(alpha: 0.38),
            blurRadius: 42,
            offset: const Offset(0, 20),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        mainAxisSize: MainAxisSize.min,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(
                  color: const Color(0xFFEFF6FF),
                  borderRadius: BorderRadius.circular(999),
                ),
                child: const Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(Icons.verified_user_rounded, size: 13, color: kGoldDeep),
                    SizedBox(width: 5),
                    Text(
                      'ACCÈS AGENCE',
                      style: TextStyle(fontSize: 10, fontWeight: FontWeight.w800, color: kGoldDeep, letterSpacing: 1.0),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          const Text(
            'Bon retour 👋',
            style: TextStyle(fontSize: 26, fontWeight: FontWeight.w900, color: kInk, letterSpacing: -0.5),
          ),
          const SizedBox(height: 4),
          const Text(
            'Connectez-vous à votre espace showroom SA Rent Car',
            style: TextStyle(fontSize: 13, color: kMuted, height: 1.35),
          ),
          const SizedBox(height: 22),

          // Collapsible Server URL Config
          AnimatedCrossFade(
            duration: const Duration(milliseconds: 220),
            crossFadeState: _showServerSettings ? CrossFadeState.showFirst : CrossFadeState.showSecond,
            firstChild: Container(
              margin: const EdgeInsets.only(bottom: 16),
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: kField,
                borderRadius: BorderRadius.circular(18),
                border: Border.all(color: kBorder),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Adresse du serveur API',
                    style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: kInk),
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: _urlCtrl,
                          style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: kInk),
                          decoration: InputDecoration(
                            hintText: 'http://localhost:8086',
                            filled: true,
                            fillColor: Colors.white,
                            isDense: true,
                            contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 11),
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                              borderSide: const BorderSide(color: kBorder),
                            ),
                            enabledBorder: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                              borderSide: const BorderSide(color: kBorder),
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      InkWell(
                        onTap: () => _ping(),
                        borderRadius: BorderRadius.circular(12),
                        child: Container(
                          width: 42,
                          height: 42,
                          decoration: BoxDecoration(
                            gradient: const LinearGradient(colors: [kGold, kGoldDeep]),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Icon(Icons.wifi_tethering_rounded, color: Colors.white, size: 19),
                        ),
                      ),
                    ],
                  ),
                  if (_pingMsg.isNotEmpty) ...[
                    const SizedBox(height: 6),
                    Text(
                      _pingMsg,
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.w700,
                        color: _serverOnline == true ? const Color(0xFF059669) : Colors.red.shade700,
                      ),
                    ),
                  ],
                ],
              ),
            ),
            secondChild: const SizedBox.shrink(),
          ),

          // Email Field
          const Text('Adresse e-mail', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: kInk)),
          const SizedBox(height: 7),
          TextField(
            controller: _emailCtrl,
            keyboardType: TextInputType.emailAddress,
            textInputAction: TextInputAction.next,
            style: const TextStyle(fontSize: 14.5, fontWeight: FontWeight.w600, color: kInk),
            decoration: InputDecoration(
              hintText: 'vous@agence.com',
              hintStyle: const TextStyle(color: Color(0xFF94A3B8)),
              prefixIcon: const Icon(Icons.mail_outline_rounded, size: 20, color: kGold),
              filled: true,
              fillColor: kField,
              border: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide.none),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(16),
                borderSide: const BorderSide(color: kGoldDeep, width: 1.6),
              ),
            ),
          ),
          const SizedBox(height: 15),

          // Password Field
          const Text('Mot de passe', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: kInk)),
          const SizedBox(height: 7),
          TextField(
            controller: _passCtrl,
            obscureText: _obscurePass,
            onSubmitted: (_) => _busy ? null : _login(),
            style: const TextStyle(fontSize: 14.5, fontWeight: FontWeight.w600, color: kInk),
            decoration: InputDecoration(
              hintText: '••••••••',
              hintStyle: const TextStyle(color: Color(0xFF94A3B8)),
              prefixIcon: const Icon(Icons.lock_outline_rounded, size: 20, color: kGold),
              suffixIcon: IconButton(
                onPressed: () => setState(() => _obscurePass = !_obscurePass),
                icon: Icon(
                  _obscurePass ? Icons.visibility_outlined : Icons.visibility_off_outlined,
                  size: 20,
                  color: kMuted,
                ),
              ),
              filled: true,
              fillColor: kField,
              border: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide.none),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(16),
                borderSide: const BorderSide(color: kGoldDeep, width: 1.6),
              ),
            ),
          ),
          const SizedBox(height: 22),

          // Royal Blue Pill CTA Button
          Container(
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFF0E2960), Color(0xFF1D4ED8)],
                begin: Alignment.centerLeft,
                end: Alignment.centerRight,
              ),
              borderRadius: BorderRadius.circular(999),
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFF1D4ED8).withValues(alpha: 0.38),
                  blurRadius: 18,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            child: ElevatedButton(
              onPressed: _busy ? null : _login,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.transparent,
                shadowColor: Colors.transparent,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
                padding: const EdgeInsets.symmetric(vertical: 16),
              ),
              child: _busy
                  ? const SizedBox(
                      height: 20,
                      width: 20,
                      child: CircularProgressIndicator(strokeWidth: 2.2, color: Colors.white),
                    )
                  : const Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Text('Se connecter', style: TextStyle(fontSize: 15.5, fontWeight: FontWeight.w800, letterSpacing: 0.2)),
                        SizedBox(width: 8),
                        Icon(Icons.arrow_forward_rounded, size: 19),
                      ],
                    ),
            ),
          ),
          const SizedBox(height: 16),

          // Subtle Quick Demo Role Pills
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              _roleChip('Admin', 'admin@geoparc.com'),
              const SizedBox(width: 6),
              _roleChip('Comptoir', 'comptoir@geoparc.com'),
              const SizedBox(width: 6),
              _roleChip('Commercial', 'commercial1@geoparc.com'),
            ],
          ),
        ],
      ),
    );

    return Scaffold(
      body: Container(
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            colors: [Color(0xFF05112B), Color(0xFF0B2254), Color(0xFF163D91)],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
        ),
        child: Stack(
          children: [
            // Ambient Blue Studio Glow Orbs
            Positioned(
              top: -90,
              right: -70,
              child: Container(
                width: 280,
                height: 280,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: const Color(0xFF3B82F6).withValues(alpha: 0.16),
                ),
              ),
            ),
            Positioned(
              bottom: -110,
              left: -80,
              child: Container(
                width: 300,
                height: 300,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: const Color(0xFF60A5FA).withValues(alpha: 0.10),
                ),
              ),
            ),
            SafeArea(
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 14),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [brandMark, serverPill],
                    ),
                  ),
                  Expanded(
                    child: Center(
                      child: SingleChildScrollView(
                        padding: const EdgeInsets.fromLTRB(20, 6, 20, 22),
                        child: isWide
                            ? ConstrainedBox(
                                constraints: const BoxConstraints(maxWidth: 1020),
                                child: Row(
                                  children: [
                                    Expanded(child: Center(child: carVisual)),
                                    const SizedBox(width: 44),
                                    SizedBox(width: 420, child: authCard),
                                  ],
                                ),
                              )
                            : ConstrainedBox(
                                constraints: const BoxConstraints(maxWidth: 430),
                                child: Column(
                                  children: [
                                    carVisual,
                                    const SizedBox(height: 16),
                                    authCard,
                                  ],
                                ),
                              ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _roleChip(String label, String email) {
    final active = _emailCtrl.text.trim().toLowerCase() == email;
    return InkWell(
      onTap: () => _fillDemo(email),
      borderRadius: BorderRadius.circular(999),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 5),
        decoration: BoxDecoration(
          color: active ? const Color(0xFFEFF6FF) : kField,
          borderRadius: BorderRadius.circular(999),
          border: Border.all(color: active ? const Color(0xFF93C5FD) : Colors.transparent),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 11,
            fontWeight: FontWeight.w700,
            color: active ? kGoldDeep : kMuted,
          ),
        ),
      ),
    );
  }
}

// ========================= MAIN SHELL (Luxury Card + Floating Dark Nav) =========================
class HomeShell extends StatefulWidget {
  final ApiService api;
  final VoidCallback onLoggedOut;
  const HomeShell({super.key, required this.api, required this.onLoggedOut});

  @override
  State<HomeShell> createState() => _HomeShellState();
}

class _HomeShellState extends State<HomeShell> {
  int _tab = 0;
  bool _loading = false;

  Map<String, dynamic> _kpis = {};
  List<dynamic> _recentRes = [];
  List<dynamic> _clients = [];
  List<dynamic> _vehicles = [];
  List<dynamic> _reservations = [];
  List<dynamic> _contracts = [];
  List<dynamic> _webLeads = [];

  String _clientQuery = '';
  String _clientFilter = 'all';
  String _homeSearch = '';
  String _selectedBrand = '__ALL__';
  final Set<int> _favoriteVehicleIds = {};

  // Scanner state (Permis)
  int? _scanClientId;
  String _scanClientLabel = '';
  final TextEditingController _scanPermisCtrl = TextEditingController();
  final TextEditingController _scanCinCtrl = TextEditingController();
  Uint8List? _rectoBytes;
  Uint8List? _versoBytes;
  bool _scanBusy = false;

  // Moroccan CNIE -> Auto-Contract state
  Uint8List? _cinVersoBytes;
  Uint8List? _cinRectoBytes;
  bool _cinParsing = false;
  bool _cinCreating = false;
  String _cinStatusMsg = '';
  final TextEditingController _cnieNumCtrl = TextEditingController();
  final TextEditingController _cnieNomCtrl = TextEditingController();
  final TextEditingController _cniePrenomCtrl = TextEditingController();
  final TextEditingController _cnieDobCtrl = TextEditingController();
  final TextEditingController _cnieExpCtrl = TextEditingController();
  final TextEditingController _cnieAdrCtrl = TextEditingController();
  final TextEditingController _cnieTelCtrl = TextEditingController();
  final TextEditingController _cniePermisCtrl = TextEditingController();
  final TextEditingController _cnieMrzCtrl = TextEditingController();
  final TextEditingController _cniePrixCtrl = TextEditingController();
  final TextEditingController _cnieCautionCtrl = TextEditingController(text: '2000');
  final TextEditingController _cnieDateLivCtrl = TextEditingController();
  final TextEditingController _cnieDateRecCtrl = TextEditingController();
  String _cnieSexe = 'Femme';
  int? _cnieVehicleId;
  Map<String, dynamic>? _autoContractResult;

  final ImagePicker _picker = ImagePicker();

  @override
  void initState() {
    super.initState();
    final now = DateTime.now();
    final ret = now.add(const Duration(days: 3));
    _cnieDateLivCtrl.text = '${now.year}-${now.month.toString().padLeft(2, '0')}-${now.day.toString().padLeft(2, '0')}';
    _cnieDateRecCtrl.text = '${ret.year}-${ret.month.toString().padLeft(2, '0')}-${ret.day.toString().padLeft(2, '0')}';
    _loadAll();
  }

  @override
  void dispose() {
    _scanPermisCtrl.dispose();
    _scanCinCtrl.dispose();
    _cnieNumCtrl.dispose();
    _cnieNomCtrl.dispose();
    _cniePrenomCtrl.dispose();
    _cnieDobCtrl.dispose();
    _cnieExpCtrl.dispose();
    _cnieAdrCtrl.dispose();
    _cnieTelCtrl.dispose();
    _cniePermisCtrl.dispose();
    _cnieMrzCtrl.dispose();
    _cniePrixCtrl.dispose();
    _cnieCautionCtrl.dispose();
    _cnieDateLivCtrl.dispose();
    _cnieDateRecCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadAll() async {
    setState(() => _loading = true);
    try {
      final results = await Future.wait([
        widget.api.dashboard(),
        widget.api.clients(q: _clientQuery, filter: _clientFilter),
        widget.api.vehicles(),
        widget.api.reservations(),
        widget.api.contracts(),
        widget.api.webLeads(),
      ]);
      final dash = results[0] as Map<String, dynamic>;
      if (mounted) {
        setState(() {
          _kpis = (dash['kpis'] as Map<String, dynamic>?) ?? {};
          _recentRes = (dash['recent_reservations'] as List<dynamic>?) ?? [];
          _clients = results[1] as List<dynamic>;
          _vehicles = results[2] as List<dynamic>;
          _reservations = results[3] as List<dynamic>;
          _contracts = results[4] as List<dynamic>;
          _webLeads = results[5] as List<dynamic>;
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Sync: $e')));
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<Uint8List?> _pickPhoto(ImageSource source) async {
    final file = await _picker.pickImage(source: source, imageQuality: 80, maxWidth: 1600);
    if (file == null) return null;
    return await file.readAsBytes();
  }

  Future<void> _uploadScan() async {
    if (_scanClientId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Sélectionnez un client.')));
      return;
    }
    if (_rectoBytes == null && _versoBytes == null && _scanPermisCtrl.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Prenez une photo Recto/Verso ou saisissez le N° Permis.')),
      );
      return;
    }
    setState(() => _scanBusy = true);
    try {
      final payload = <String, dynamic>{'client_id': _scanClientId};
      if (_rectoBytes != null) {
        payload['recto_base64'] = 'data:image/jpeg;base64,${base64Encode(_rectoBytes!)}';
      }
      if (_versoBytes != null) {
        payload['verso_base64'] = 'data:image/jpeg;base64,${base64Encode(_versoBytes!)}';
      }
      if (_scanPermisCtrl.text.trim().isNotEmpty) payload['permis'] = _scanPermisCtrl.text.trim();
      if (_scanCinCtrl.text.trim().isNotEmpty) payload['cin'] = _scanCinCtrl.text.trim();

      final res = await widget.api.uploadPermis(payload);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text((res['message'] as String?) ?? 'Permis synchronisé avec le web !'),
            backgroundColor: Colors.green.shade700,
          ),
        );
        setState(() {
          _rectoBytes = null;
          _versoBytes = null;
        });
      }
      await _loadAll();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _scanBusy = false);
    }
  }

  Future<void> _scanCnieAndParse({ImageSource? source, bool parseMrzOnly = false}) async {
    String? versoB64;
    if (!parseMrzOnly && source != null) {
      final bytes = await _pickPhoto(source);
      if (bytes == null) return;
      setState(() {
        _cinVersoBytes = bytes;
        _cinParsing = true;
        _cinStatusMsg = 'Lecture automatique de la Carte Nationale Marocaine (MRZ + Adresse)...';
      });
      versoB64 = 'data:image/jpeg;base64,${base64Encode(bytes)}';
    } else {
      setState(() {
        _cinParsing = true;
        _cinStatusMsg = 'Décodage MRZ de la Carte Nationale...';
      });
    }

    try {
      final res = await widget.api.cinParse(
        versoBase64: versoB64,
        ocrText: _cnieMrzCtrl.text.trim().isNotEmpty ? _cnieMrzCtrl.text.trim() : null,
      );
      final p = (res['parsed'] as Map<String, dynamic>?) ?? {};
      final ex = res['existing_client'] as Map<String, dynamic>?;
      if (!mounted) return;
      setState(() {
        if ((p['cin'] ?? '').toString().isNotEmpty) _cnieNumCtrl.text = p['cin'].toString();
        if ((p['nom'] ?? '').toString().isNotEmpty) _cnieNomCtrl.text = p['nom'].toString();
        if ((p['prenom'] ?? '').toString().isNotEmpty) _cniePrenomCtrl.text = p['prenom'].toString();
        if ((p['date_naissance'] ?? '').toString().isNotEmpty) _cnieDobCtrl.text = p['date_naissance'].toString();
        if ((p['date_validite'] ?? '').toString().isNotEmpty) _cnieExpCtrl.text = p['date_validite'].toString();
        if ((p['adresse'] ?? '').toString().isNotEmpty) _cnieAdrCtrl.text = p['adresse'].toString();
        if ((p['sexe'] ?? '').toString().isNotEmpty) _cnieSexe = p['sexe'].toString();
        if (ex != null) {
          if (_cnieTelCtrl.text.isEmpty && (ex['tel'] ?? '').toString().isNotEmpty) _cnieTelCtrl.text = ex['tel'].toString();
          if (_cniePermisCtrl.text.isEmpty && (ex['permis'] ?? '').toString().isNotEmpty) _cniePermisCtrl.text = ex['permis'].toString();
        }
        final okMrz = p['mrz_detected'] == true || (p['cin'] ?? '').toString().isNotEmpty;
        _cinStatusMsg = okMrz
            ? 'CNIE décodée (${p['cin'] ?? ''}) ! Vérifiez les infos, choisissez le véhicule et créez le contrat.'
            : 'Photo capturée. Complétez ou collez les 3 lignes MRZ ci-dessous si besoin.';
      });
    } catch (e) {
      if (mounted) setState(() => _cinStatusMsg = 'Erreur scan CNIE : $e');
    } finally {
      if (mounted) setState(() => _cinParsing = false);
    }
  }

  Future<void> _createAutoContract() async {
    if (_cnieNomCtrl.text.trim().isEmpty || _cniePrenomCtrl.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Scannez la CIN ou renseignez Nom et Prénom.')));
      return;
    }
    if (_cnieVehicleId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Choisissez un véhicule pour le contrat.')));
      return;
    }
    setState(() {
      _cinCreating = true;
      _autoContractResult = null;
    });
    try {
      final payload = <String, dynamic>{
        'cin': _cnieNumCtrl.text.trim(),
        'nom': _cnieNomCtrl.text.trim(),
        'prenom': _cniePrenomCtrl.text.trim(),
        'date_naissance': _cnieDobCtrl.text.trim(),
        'date_validite': _cnieExpCtrl.text.trim(),
        'sexe': _cnieSexe,
        'nationalite': 'Marocaine',
        'pays': 'Maroc',
        'adresse': _cnieAdrCtrl.text.trim(),
        'tel': _cnieTelCtrl.text.trim(),
        'permis': _cniePermisCtrl.text.trim(),
        'id_vehicule': _cnieVehicleId,
        'date_livraison': _cnieDateLivCtrl.text.trim(),
        'date_reception': _cnieDateRecCtrl.text.trim(),
        'prix_jour': double.tryParse(_cniePrixCtrl.text.trim()) ?? 0,
        'caution': double.tryParse(_cnieCautionCtrl.text.trim()) ?? 0,
        if (_cinVersoBytes != null) 'cin_verso_base64': 'data:image/jpeg;base64,${base64Encode(_cinVersoBytes!)}',
        if (_cinRectoBytes != null) 'cin_recto_base64': 'data:image/jpeg;base64,${base64Encode(_cinRectoBytes!)}',
      };
      final res = await widget.api.cinAutoContract(payload);
      if (!mounted) return;
      setState(() => _autoContractResult = res);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text((res['message'] as String?) ?? 'Contrat créé automatiquement !'),
          backgroundColor: Colors.green.shade700,
        ),
      );
      await _loadAll();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Erreur : $e'), backgroundColor: Colors.red.shade700),
        );
      }
    } finally {
      if (mounted) setState(() => _cinCreating = false);
    }
  }

  Future<void> _openUrl(String? url) async {
    if (url == null || url.isEmpty) return;
    await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
  }

  double _vehicleRating(Map<String, dynamic> v) {
    final id = (v['id'] is int) ? v['id'] as int : int.tryParse('${v['id']}') ?? 1;
    final ratings = [4.9, 4.8, 4.7, 5.0, 4.6, 4.9, 4.8];
    return ratings[id.abs() % ratings.length];
  }

  Widget _buildCarPhoto(Map<String, dynamic> v, {double? height, BoxFit fit = BoxFit.contain, bool darkBg = false}) {
    final url = (v['image_url'] ?? '').toString().trim();
    if (url.isEmpty) {
      return Icon(
        Icons.directions_car_filled_rounded,
        size: height != null ? height * 0.55 : 54,
        color: darkBg ? const Color(0xFF93C5FD).withValues(alpha: 0.45) : kGold.withValues(alpha: 0.35),
      );
    }
    return ClipRRect(
      borderRadius: BorderRadius.circular(14),
      child: Image.network(
        url,
        height: height,
        width: double.infinity,
        fit: fit,
        loadingBuilder: (context, child, progress) {
          if (progress == null) return child;
          return Center(
            child: SizedBox(
              width: 22,
              height: 22,
              child: CircularProgressIndicator(
                strokeWidth: 2,
                color: darkBg ? const Color(0xFF93C5FD) : kGoldDeep,
              ),
            ),
          );
        },
        errorBuilder: (_, __, ___) => Center(
          child: Icon(
            Icons.directions_car_filled_rounded,
            size: height != null ? height * 0.55 : 54,
            color: darkBg ? const Color(0xFF93C5FD).withValues(alpha: 0.45) : kGold.withValues(alpha: 0.35),
          ),
        ),
      ),
    );
  }

  // Luxury Royal-Blue Car Detail Modal (matching the right phone mockup!)
  void _showCarDetailSheet(Map<String, dynamic> v) {
    final vid = (v['id'] is int) ? v['id'] as int : int.tryParse('${v['id']}') ?? 0;
    final rating = _vehicleRating(v);
    final marque = (v['marque'] ?? '').toString().trim();
    final modele = (v['modele'] ?? '').toString().trim();

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setModalState) {
          final isFav = _favoriteVehicleIds.contains(vid);
          return Container(
            height: MediaQuery.of(ctx).size.height * 0.88,
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                colors: [Color(0xFF061533), Color(0xFF0D275C), Color(0xFF153B8A)],
                begin: Alignment.topCenter,
                end: Alignment.center,
              ),
              borderRadius: BorderRadius.vertical(top: Radius.circular(34)),
            ),
            child: Column(
              children: [
                // Top Overlay Bar (Back, "Car Details", Favorite Heart)
                Padding(
                  padding: const EdgeInsets.fromLTRB(20, 18, 20, 6),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      _roundIconBtn(Icons.arrow_back_rounded, dark: true, onTap: () => Navigator.pop(ctx)),
                      const Text(
                        'Car Details',
                        style: TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 16.5, letterSpacing: 0.2),
                      ),
                      _roundIconBtn(
                        isFav ? Icons.favorite_rounded : Icons.favorite_border_rounded,
                        dark: true,
                        iconColor: isFav ? const Color(0xFF60A5FA) : Colors.white,
                        onTap: () {
                          setState(() {
                            if (isFav) {
                              _favoriteVehicleIds.remove(vid);
                            } else {
                              _favoriteVehicleIds.add(vid);
                            }
                          });
                          setModalState(() {});
                        },
                      ),
                    ],
                  ),
                ),

                // Blue Showroom Hero Stage with Car Photo
                Expanded(
                  flex: 44,
                  child: Stack(
                    alignment: Alignment.center,
                    children: [
                      Positioned(
                        bottom: 18,
                        child: Container(
                          width: 240,
                          height: 46,
                          decoration: BoxDecoration(
                            shape: BoxShape.circle,
                            boxShadow: [
                              BoxShadow(
                                color: const Color(0xFF3B82F6).withValues(alpha: 0.42),
                                blurRadius: 52,
                                spreadRadius: 12,
                              ),
                            ],
                          ),
                        ),
                      ),
                      Padding(
                        padding: const EdgeInsets.fromLTRB(22, 6, 22, 18),
                        child: _buildCarPhoto(v, fit: BoxFit.contain, darkBg: true),
                      ),
                      if (marque.isNotEmpty)
                        Positioned(
                          bottom: 10,
                          left: 22,
                          child: Container(
                            padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 4),
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.14),
                              borderRadius: BorderRadius.circular(999),
                              border: Border.all(color: Colors.white.withValues(alpha: 0.22)),
                            ),
                            child: Text(
                              marque.toUpperCase(),
                              style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w800, letterSpacing: 1.1),
                            ),
                          ),
                        ),
                    ],
                  ),
                ),

                // Crisp White Rounded Details Sheet
                Expanded(
                  flex: 56,
                  child: Container(
                    width: double.infinity,
                    padding: const EdgeInsets.fromLTRB(24, 26, 24, 22),
                    decoration: const BoxDecoration(
                      color: kSurface,
                      borderRadius: BorderRadius.vertical(top: Radius.circular(34)),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            Expanded(
                              child: Text(
                                '$marque $modele'.trim(),
                                style: const TextStyle(fontSize: 23, fontWeight: FontWeight.w900, color: kInk, letterSpacing: -0.4),
                              ),
                            ),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                              decoration: BoxDecoration(
                                color: const Color(0xFFFFFBEB),
                                borderRadius: BorderRadius.circular(999),
                                border: Border.all(color: const Color(0xFFFDE68A)),
                              ),
                              child: Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  const Icon(Icons.star_rounded, color: kStar, size: 17),
                                  const SizedBox(width: 4),
                                  Text('($rating)', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 13, color: kInk)),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 8),
                        Text(
                          'Immatriculation ${v['matricule'] ?? '—'} · Catégorie ${v['categorie_nom'] ?? 'Premium'} · Statut ${v['etat_car'] ?? 'Disponible'}. Prêt pour livraison rapide avec contrat digital.',
                          style: const TextStyle(color: kMuted, fontSize: 13, height: 1.45),
                        ),
                        const SizedBox(height: 20),
                        const Text('Features', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900, color: kInk)),
                        const SizedBox(height: 12),
                        Row(
                          children: [
                            _specTile(Icons.local_gas_station_rounded, 'Carburant', '${v['carburant'] ?? 'Diesel'}'),
                            const SizedBox(width: 10),
                            _specTile(Icons.speed_rounded, 'Kilométrage', '${v['km_compteur'] ?? '0'} km'),
                            const SizedBox(width: 10),
                            _specTile(Icons.palette_outlined, 'Couleur', '${(v['couleur'] ?? '').toString().isEmpty ? 'Standard' : v['couleur']}'),
                          ],
                        ),
                        const Spacer(),
                        Row(
                          children: [
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Text('Price', style: TextStyle(fontSize: 12, color: kMuted, fontWeight: FontWeight.w600)),
                                Row(
                                  crossAxisAlignment: CrossAxisAlignment.baseline,
                                  textBaseline: TextBaseline.alphabetic,
                                  children: [
                                    Text(
                                      '${v['prix_jour'] ?? 0}',
                                      style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w900, color: kInk),
                                    ),
                                    const SizedBox(width: 4),
                                    const Text('MAD / j', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: kGoldDeep)),
                                  ],
                                ),
                              ],
                            ),
                            const SizedBox(width: 20),
                            Expanded(
                              child: Container(
                                decoration: BoxDecoration(
                                  gradient: const LinearGradient(
                                    colors: [Color(0xFF0E2960), Color(0xFF1D4ED8)],
                                    begin: Alignment.centerLeft,
                                    end: Alignment.centerRight,
                                  ),
                                  borderRadius: BorderRadius.circular(999),
                                  boxShadow: [
                                    BoxShadow(
                                      color: const Color(0xFF1D4ED8).withValues(alpha: 0.35),
                                      blurRadius: 16,
                                      offset: const Offset(0, 7),
                                    ),
                                  ],
                                ),
                                child: ElevatedButton(
                                  onPressed: () {
                                    Navigator.pop(ctx);
                                    setState(() {
                                      _cnieVehicleId = vid;
                                      _cniePrixCtrl.text = '${v['prix_jour'] ?? 0}';
                                      _tab = 3;
                                    });
                                  },
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: Colors.transparent,
                                    shadowColor: Colors.transparent,
                                    foregroundColor: Colors.white,
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
                                    padding: const EdgeInsets.symmetric(vertical: 16),
                                  ),
                                  child: const Text('Contrat via CIN', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 15)),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _specTile(IconData icon, String label, String val) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.all(13),
        decoration: BoxDecoration(
          color: kField,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(color: kBorder.withValues(alpha: 0.7)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: 34,
              height: 34,
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(11),
              ),
              child: Icon(icon, color: kGoldDeep, size: 19),
            ),
            const SizedBox(height: 10),
            Text(label, style: const TextStyle(fontSize: 11, color: kMuted, fontWeight: FontWeight.w600)),
            const SizedBox(height: 3),
            Text(
              val,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 13.5, fontWeight: FontWeight.w900, color: kInk),
            ),
          ],
        ),
      ),
    );
  }

  Widget _roundIconBtn(IconData icon, {bool dark = false, Color? iconColor, VoidCallback? onTap, int badgeCount = 0}) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(999),
      child: Stack(
        clipBehavior: Clip.none,
        children: [
          Container(
            width: 44,
            height: 44,
            decoration: BoxDecoration(
              color: dark ? Colors.white.withValues(alpha: 0.14) : kSurface,
              shape: BoxShape.circle,
              border: dark ? Border.all(color: Colors.white.withValues(alpha: 0.16)) : Border.all(color: kBorder),
              boxShadow: dark
                  ? null
                  : [
                      BoxShadow(
                        color: kInk.withValues(alpha: 0.06),
                        blurRadius: 10,
                        offset: const Offset(0, 4),
                      ),
                    ],
            ),
            child: Icon(icon, color: iconColor ?? (dark ? Colors.white : kInk), size: 20),
          ),
          if (badgeCount > 0)
            Positioned(
              top: -2,
              right: -2,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 2),
                decoration: BoxDecoration(
                  color: kGoldDeep,
                  borderRadius: BorderRadius.circular(999),
                  border: Border.all(color: Colors.white, width: 1.5),
                ),
                child: Text(
                  '$badgeCount',
                  style: const TextStyle(color: Colors.white, fontSize: 9.5, fontWeight: FontWeight.w900),
                ),
              ),
            ),
        ],
      ),
    );
  }

  void _showNotificationsSheet() {
    showModalBottomSheet(
      context: context,
      backgroundColor: kSurface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(28))),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.fromLTRB(22, 18, 22, 26),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Center(
              child: Container(
                width: 42,
                height: 4,
                decoration: BoxDecoration(color: kBorder, borderRadius: BorderRadius.circular(999)),
              ),
            ),
            const SizedBox(height: 16),
            const Text('Notifications & Compte', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: kInk)),
            const SizedBox(height: 10),
            Text(
              _webLeads.isEmpty
                  ? 'Aucun nouveau lead web en attente.'
                  : '${_webLeads.length} nouveau(x) client(s) web en attente sur votre accueil.',
              style: const TextStyle(color: kMuted, fontSize: 13),
            ),
            const SizedBox(height: 18),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () {
                      Navigator.pop(ctx);
                      _loadAll();
                    },
                    icon: const Icon(Icons.refresh_rounded, size: 18),
                    label: const Text('Actualiser'),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: FilledButton.icon(
                    onPressed: () async {
                      Navigator.pop(ctx);
                      await widget.api.logout();
                      widget.onLoggedOut();
                    },
                    style: FilledButton.styleFrom(backgroundColor: const Color(0xFF0E2960)),
                    icon: const Icon(Icons.logout_rounded, size: 18),
                    label: const Text('Déconnexion'),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final agent = (widget.api.session?['agent'] as Map<String, dynamic>?) ?? {};
    final agency = (widget.api.session?['agency'] as Map<String, dynamic>?) ?? {};
    final fullName = '${agent['prenom'] ?? ''} ${agent['nom'] ?? ''}'.trim();
    final displayName = fullName.isNotEmpty ? fullName : (agency['name'] ?? 'SA Rent Car').toString();
    final initial = displayName.isNotEmpty ? displayName[0].toUpperCase() : 'S';

    return Scaffold(
      backgroundColor: kBg,
      body: SafeArea(
        child: Column(
          children: [
            // Clean Luxury Showroom Header (Avatar + Welcome 👋 + Name + Notification Bell)
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 14, 20, 10),
              child: Row(
                children: [
                  Container(
                    width: 46,
                    height: 46,
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(
                        colors: [Color(0xFF0E2960), Color(0xFF2563EB)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      shape: BoxShape.circle,
                      boxShadow: [
                        BoxShadow(
                          color: const Color(0xFF1D4ED8).withValues(alpha: 0.28),
                          blurRadius: 12,
                          offset: const Offset(0, 4),
                        ),
                      ],
                    ),
                    child: Center(
                      child: Text(
                        initial,
                        style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 18),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Welcome 👋',
                          style: TextStyle(fontSize: 12, color: kMuted, fontWeight: FontWeight.w600),
                        ),
                        Text(
                          displayName,
                          style: const TextStyle(fontSize: 16.5, fontWeight: FontWeight.w900, color: kInk, letterSpacing: -0.2),
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                    ),
                  ),
                  _roundIconBtn(
                    Icons.notifications_none_rounded,
                    badgeCount: _webLeads.length,
                    onTap: _showNotificationsSheet,
                  ),
                ],
              ),
            ),

            // Body
            Expanded(
              child: _loading && _clients.isEmpty && _vehicles.isEmpty
                  ? const Center(child: CircularProgressIndicator(color: kGoldDeep))
                  : IndexedStack(
                      index: _tab,
                      children: [
                        _buildDashboardTab(),
                        _buildClientsTab(),
                        _buildScannerTab(),
                        _buildCinContractTab(),
                        _buildFleetTab(),
                        AiDamageTab(
                          api: widget.api,
                          vehicles: _vehicles,
                          contracts: _contracts,
                        ),
                      ],
                    ),
            ),
          ],
        ),
      ),

      // Floating Deep Royal Blue Pill Bottom Navigation Bar (matching the mockup in Blue!)
      bottomNavigationBar: Padding(
        padding: const EdgeInsets.fromLTRB(18, 0, 18, 16),
        child: Container(
          height: 68,
          padding: const EdgeInsets.symmetric(horizontal: 10),
          decoration: BoxDecoration(
            gradient: const LinearGradient(
              colors: [Color(0xFF0A1D42), Color(0xFF123273)],
              begin: Alignment.centerLeft,
              end: Alignment.centerRight,
            ),
            borderRadius: BorderRadius.circular(34),
            boxShadow: [
              BoxShadow(
                color: const Color(0xFF0A1D42).withValues(alpha: 0.34),
                blurRadius: 26,
                offset: const Offset(0, 12),
              ),
            ],
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _navItem(0, Icons.home_rounded, 'Accueil'),
              _navItem(1, Icons.people_alt_rounded, 'Clients'),
              _navItem(2, Icons.camera_alt_rounded, 'Permis'),
              _navItem(3, Icons.badge_rounded, 'CIN'),
              _navItem(4, Icons.directions_car_rounded, 'Flotte'),
              _navItem(5, Icons.auto_awesome_rounded, 'IA'),
            ],
          ),
        ),
      ),
    );
  }

  Widget _navItem(int idx, IconData icon, String label) {
    final active = _tab == idx;
    return InkWell(
      onTap: () => setState(() => _tab = idx),
      borderRadius: BorderRadius.circular(24),
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        curve: Curves.easeOutCubic,
        padding: EdgeInsets.symmetric(horizontal: active ? 11 : 8, vertical: 9),
        decoration: BoxDecoration(
          color: active ? Colors.white : Colors.transparent,
          borderRadius: BorderRadius.circular(24),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 20, color: active ? kGold : const Color(0xFF93C5FD).withValues(alpha: 0.78)),
            if (active) ...[
              const SizedBox(width: 5),
              Text(label, style: const TextStyle(color: kInk, fontWeight: FontWeight.w800, fontSize: 11.5)),
            ],
          ],
        ),
      ),
    );
  }

  List<String> _extractBrands() {
    final seen = <String>{};
    final result = <String>[];
    for (final raw in _vehicles) {
      final v = raw as Map<String, dynamic>;
      final m = (v['marque'] ?? '').toString().trim();
      if (m.isEmpty || m.toLowerCase() == 'autre') continue;
      final key = m.toLowerCase();
      if (seen.add(key)) {
        result.add(m);
      }
    }
    // Add iconic showroom brands if fleet is small so the brand bar always looks rich
    for (final fallback in const ['Mercedes-Benz', 'BMW', 'Audi', 'Renault', 'Dacia', 'Peugeot']) {
      if (result.length >= 7) break;
      if (seen.add(fallback.toLowerCase())) {
        result.add(fallback);
      }
    }
    return result;
  }

  Widget _buildShowroomCarCard(Map<String, dynamic> v) {
    final vid = (v['id'] is int) ? v['id'] as int : int.tryParse('${v['id']}') ?? 0;
    final isFav = _favoriteVehicleIds.contains(vid);
    final rating = _vehicleRating(v);

    return InkWell(
      onTap: () => _showCarDetailSheet(v),
      borderRadius: BorderRadius.circular(24),
      child: Container(
        padding: const EdgeInsets.fromLTRB(12, 12, 12, 12),
        decoration: BoxDecoration(
          color: kSurface,
          borderRadius: BorderRadius.circular(24),
          border: Border.all(color: kBorder.withValues(alpha: 0.85)),
          boxShadow: [
            BoxShadow(
              color: kInk.withValues(alpha: 0.045),
              blurRadius: 14,
              offset: const Offset(0, 6),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Top Row: Heart Button (like mockup) + Fuel Badge
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                GestureDetector(
                  onTap: () {
                    setState(() {
                      if (isFav) {
                        _favoriteVehicleIds.remove(vid);
                      } else {
                        _favoriteVehicleIds.add(vid);
                      }
                    });
                  },
                  child: Container(
                    width: 32,
                    height: 32,
                    decoration: BoxDecoration(
                      color: isFav ? const Color(0xFFEFF6FF) : kField,
                      shape: BoxShape.circle,
                    ),
                    child: Icon(
                      isFav ? Icons.favorite_rounded : Icons.favorite_border_rounded,
                      size: 16,
                      color: isFav ? kGoldDeep : kInk,
                    ),
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3.5),
                  decoration: BoxDecoration(
                    color: const Color(0xFFEFF6FF),
                    borderRadius: BorderRadius.circular(999),
                  ),
                  child: Text(
                    '${v['carburant'] ?? 'Auto'}',
                    style: const TextStyle(fontSize: 9.5, fontWeight: FontWeight.w800, color: kGold),
                  ),
                ),
              ],
            ),

            // Car Photo Stage
            Expanded(
              child: Padding(
                padding: const EdgeInsets.symmetric(vertical: 6),
                child: Center(
                  child: _buildCarPhoto(v, fit: BoxFit.contain),
                ),
              ),
            ),

            // Car Name
            Text(
              '${v['marque'] ?? ''} ${v['modele'] ?? ''}'.trim(),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 14, color: kInk, letterSpacing: -0.2),
            ),
            const SizedBox(height: 4),

            // Price + Gold Star Rating (matching mockup!)
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Flexible(
                  child: Text(
                    '${v['prix_jour'] ?? 0} MAD/j',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 12.5, color: kGoldDeep),
                  ),
                ),
                Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.star_rounded, size: 15, color: kStar),
                    const SizedBox(width: 2),
                    Text('$rating', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 11.5, color: kInk)),
                  ],
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  // ========================= TAB 0: SHOWROOM / HOME =========================
  Widget _buildDashboardTab() {
    final brands = _extractBrands();
    final filteredVehicles = _vehicles.where((raw) {
      final v = raw as Map<String, dynamic>;
      final brandOk = _selectedBrand == '__ALL__' ||
          (v['marque'] ?? '').toString().toLowerCase().trim() == _selectedBrand.toLowerCase().trim();
      final queryOk = _homeSearch.isEmpty ||
          '${v['marque']} ${v['modele']} ${v['matricule']}'.toLowerCase().contains(_homeSearch.toLowerCase());
      return brandOk && queryOk;
    }).toList();

    return RefreshIndicator(
      color: kGoldDeep,
      onRefresh: _loadAll,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 6, 20, 24),
        children: [
          // Pill Search Bar + Circular Royal Blue Filter Button (Mockup Left Phone!)
          Row(
            children: [
              Expanded(
                child: Container(
                  decoration: BoxDecoration(
                    color: kSurface,
                    borderRadius: BorderRadius.circular(999),
                    boxShadow: [
                      BoxShadow(
                        color: kInk.withValues(alpha: 0.05),
                        blurRadius: 14,
                        offset: const Offset(0, 4),
                      ),
                    ],
                  ),
                  child: TextField(
                    onChanged: (v) => setState(() => _homeSearch = v),
                    style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: kInk),
                    decoration: InputDecoration(
                      hintText: 'Search your car...',
                      hintStyle: const TextStyle(color: Color(0xFF94A3B8), fontWeight: FontWeight.w500),
                      prefixIcon: const Icon(Icons.search_rounded, color: kMuted, size: 22),
                      filled: true,
                      fillColor: kSurface,
                      contentPadding: const EdgeInsets.symmetric(horizontal: 18, vertical: 14),
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(999),
                        borderSide: BorderSide(color: kBorder.withValues(alpha: 0.7)),
                      ),
                      enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(999),
                        borderSide: BorderSide(color: kBorder.withValues(alpha: 0.7)),
                      ),
                      focusedBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(999),
                        borderSide: const BorderSide(color: kGoldDeep, width: 1.5),
                      ),
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 10),
              InkWell(
                onTap: () => setState(() => _tab = 4),
                borderRadius: BorderRadius.circular(999),
                child: Container(
                  width: 52,
                  height: 52,
                  decoration: BoxDecoration(
                    gradient: const LinearGradient(
                      colors: [Color(0xFF0E2960), Color(0xFF2563EB)],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    shape: BoxShape.circle,
                    boxShadow: [
                      BoxShadow(
                        color: const Color(0xFF1D4ED8).withValues(alpha: 0.34),
                        blurRadius: 14,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: const Icon(Icons.tune_rounded, color: Colors.white, size: 22),
                ),
              ),
            ],
          ),
          const SizedBox(height: 20),

          // Circular Car Brand Logos Row in Royal Blue (Cadillac/Tesla/BMW/Mazda style!)
          SizedBox(
            height: 92,
            child: ListView(
              scrollDirection: Axis.horizontal,
              clipBehavior: Clip.none,
              children: [
                BrandLogoCircle(
                  brand: '__ALL__',
                  label: 'All Cars',
                  selected: _selectedBrand == '__ALL__',
                  onTap: () => setState(() => _selectedBrand = '__ALL__'),
                ),
                for (final b in brands)
                  BrandLogoCircle(
                    brand: b,
                    label: b.replaceAll('-Benz', ''),
                    selected: _selectedBrand.toLowerCase() == b.toLowerCase(),
                    onTap: () => setState(() => _selectedBrand = b),
                  ),
              ],
            ),
          ),
          const SizedBox(height: 10),

          // Popular Cars Section Header
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                _selectedBrand == '__ALL__' ? 'Popular Cars' : _selectedBrand,
                style: const TextStyle(fontSize: 19, fontWeight: FontWeight.w900, color: kInk, letterSpacing: -0.3),
              ),
              TextButton(
                onPressed: () {
                  if (_selectedBrand != '__ALL__') {
                    setState(() => _selectedBrand = '__ALL__');
                  } else {
                    setState(() => _tab = 4);
                  }
                },
                child: Text(
                  _selectedBrand != '__ALL__' ? 'Reset Filter' : 'View All',
                  style: const TextStyle(color: kGoldDeep, fontWeight: FontWeight.w800, fontSize: 13),
                ),
              ),
            ],
          ),
          const SizedBox(height: 6),

          // 2-Column Showroom Grid with Real Car Photos
          if (filteredVehicles.isEmpty)
            Container(
              padding: const EdgeInsets.all(28),
              decoration: BoxDecoration(
                color: kSurface,
                borderRadius: BorderRadius.circular(24),
                border: Border.all(color: kBorder),
              ),
              child: Column(
                children: [
                  const Icon(Icons.directions_car_outlined, size: 42, color: kMuted),
                  const SizedBox(height: 8),
                  Text(
                    'Aucun véhicule trouvé pour "$_selectedBrand"',
                    style: const TextStyle(fontWeight: FontWeight.w700, color: kInk),
                  ),
                  const SizedBox(height: 6),
                  TextButton(
                    onPressed: () => setState(() {
                      _selectedBrand = '__ALL__';
                      _homeSearch = '';
                    }),
                    child: const Text('Afficher toute la flotte', style: TextStyle(color: kGoldDeep, fontWeight: FontWeight.w800)),
                  ),
                ],
              ),
            )
          else
            GridView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: filteredVehicles.length > 6 ? 6 : filteredVehicles.length,
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                crossAxisSpacing: 14,
                mainAxisSpacing: 14,
                childAspectRatio: 0.80,
              ),
              itemBuilder: (_, i) => _buildShowroomCarCard(filteredVehicles[i] as Map<String, dynamic>),
            ),
          const SizedBox(height: 20),

          // Luxury Royal Blue Quick-Action Banner: Scan CIN -> Auto-Contract
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFF0A1D42), Color(0xFF163B8C), Color(0xFF2563EB)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(26),
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFF163B8C).withValues(alpha: 0.28),
                  blurRadius: 22,
                  offset: const Offset(0, 10),
                ),
              ],
            ),
            child: Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Scan CIN Marocaine',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: Colors.white),
                      ),
                      const SizedBox(height: 4),
                      const Text(
                        'Créez un contrat digital automatiquement en 1 scan MRZ',
                        style: TextStyle(fontSize: 12, color: Color(0xFFDBEAFE)),
                      ),
                      const SizedBox(height: 14),
                      FilledButton(
                        onPressed: () => setState(() => _tab = 3),
                        style: FilledButton.styleFrom(
                          backgroundColor: Colors.white,
                          foregroundColor: kGold,
                          padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 10),
                        ),
                        child: const Text('Scanner maintenant →', style: TextStyle(fontSize: 12.5, fontWeight: FontWeight.w800)),
                      ),
                    ],
                  ),
                ),
                const SizedBox(width: 10),
                Container(
                  width: 68,
                  height: 68,
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.14),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Icon(Icons.badge_rounded, size: 36, color: Colors.white),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),

          // Quick-Launch Card: Inspection IA Dégâts (Avant / Après)
          InkWell(
            onTap: () => setState(() => _tab = 5),
            borderRadius: BorderRadius.circular(22),
            child: Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: kSurface,
                borderRadius: BorderRadius.circular(22),
                border: Border.all(color: kBorder),
                boxShadow: [
                  BoxShadow(
                    color: kInk.withValues(alpha: 0.04),
                    blurRadius: 12,
                    offset: const Offset(0, 5),
                  ),
                ],
              ),
              child: Row(
                children: [
                  Container(
                    width: 48,
                    height: 48,
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(colors: [Color(0xFF0E2960), Color(0xFF2563EB)]),
                      borderRadius: BorderRadius.circular(15),
                    ),
                    child: const Icon(Icons.auto_awesome_rounded, color: Colors.white, size: 24),
                  ),
                  const SizedBox(width: 14),
                  const Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Inspection IA Dégâts',
                          style: TextStyle(fontSize: 15, fontWeight: FontWeight.w900, color: kInk),
                        ),
                        SizedBox(height: 2),
                        Text(
                          'Comparez Avant / Après location par IA Vision',
                          style: TextStyle(fontSize: 12, color: kMuted),
                        ),
                      ],
                    ),
                  ),
                  const Icon(Icons.arrow_forward_ios_rounded, size: 16, color: kGoldDeep),
                ],
              ),
            ),
          ),

          if (_webLeads.isNotEmpty) ...[
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: const Color(0xFFEFF6FF),
                borderRadius: BorderRadius.circular(22),
                border: Border.all(color: const Color(0xFF93C5FD)),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.notifications_active_rounded, color: kGoldDeep, size: 20),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Text(
                          'Nouveaux Clients Web (${_webLeads.length}) — Premier arrivé',
                          style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 13, color: kGold),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  for (final ld in _webLeads.take(3))
                    Container(
                      margin: const EdgeInsets.only(bottom: 6),
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                      decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(14)),
                      child: Row(
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text('${ld['prenom'] ?? ''} ${ld['nom'] ?? ''}', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 13)),
                                Text('${ld['tel'] ?? '—'} · ${ld['email'] ?? '—'}', style: const TextStyle(fontSize: 11, color: kMuted)),
                              ],
                            ),
                          ),
                          FilledButton(
                            onPressed: () async {
                              try {
                                final res = await widget.api.claimWebLead(int.parse('${ld['id']}'));
                                if (!mounted) return;
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text((res['message'] as String?) ?? 'Client pris en charge !'), backgroundColor: Colors.green.shade700),
                                );
                                await _loadAll();
                              } catch (e) {
                                if (!mounted) return;
                                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e'), backgroundColor: Colors.orange.shade800));
                                await _loadAll();
                              }
                            },
                            style: FilledButton.styleFrom(backgroundColor: kGoldDeep, padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8)),
                            child: const Text('Prendre', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w800)),
                          ),
                        ],
                      ),
                    ),
                ],
              ),
            ),
          ],

          if (_recentRes.isNotEmpty) ...[
            const SizedBox(height: 20),
            const Text('Dernières Réservations', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w900, color: kInk)),
            const SizedBox(height: 10),
            for (final r in _recentRes.take(4))
              Card(
                margin: const EdgeInsets.only(bottom: 10),
                child: ListTile(
                  leading: Container(
                    width: 44,
                    height: 44,
                    decoration: BoxDecoration(color: const Color(0xFFEFF6FF), borderRadius: BorderRadius.circular(14)),
                    child: const Icon(Icons.calendar_month_rounded, color: kGoldDeep, size: 21),
                  ),
                  title: Text('${r['client_nom'] ?? ''} ${r['client_prenom'] ?? ''}', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 14, color: kInk)),
                  subtitle: Text('${r['marque'] ?? ''} ${r['modele'] ?? ''} · ${r['date_livraison'] ?? ''} → ${r['date_reception'] ?? ''}', style: const TextStyle(fontSize: 12, color: kMuted)),
                  trailing: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                    decoration: BoxDecoration(color: kGold, borderRadius: BorderRadius.circular(999)),
                    child: Text('#${r['id']}', style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w700)),
                  ),
                ),
              ),
          ],
        ],
      ),
    );
  }

  // ========================= TAB 1: CLIENTS & PERMIS =========================
  Widget _buildClientsTab() {
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(18, 8, 18, 8),
          child: Row(
            children: [
              Expanded(
                child: TextField(
                  decoration: InputDecoration(
                    hintText: 'Rechercher nom, CIN, permis...',
                    prefixIcon: const Icon(Icons.search, color: kMuted),
                    filled: true,
                    fillColor: kSurface,
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(999), borderSide: const BorderSide(color: kBorder)),
                    enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(999), borderSide: const BorderSide(color: kBorder)),
                  ),
                  onSubmitted: (v) {
                    _clientQuery = v;
                    _loadAll();
                  },
                ),
              ),
              const SizedBox(width: 8),
              FilledButton.icon(
                onPressed: () => _openUrl(widget.api.exportAllPermisUrl('zip')),
                icon: const Icon(Icons.archive, size: 17),
                label: const Text('ZIP'),
              ),
            ],
          ),
        ),
        SingleChildScrollView(
          scrollDirection: Axis.horizontal,
          padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 4),
          child: Row(
            children: [
              for (final f in const [('all', 'Tous'), ('scanned', 'Permis Scannés'), ('unscanned', 'À scanner')])
                Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: Text(f.$2, style: TextStyle(color: _clientFilter == f.$1 ? Colors.white : kInk, fontWeight: FontWeight.w700, fontSize: 12)),
                    selected: _clientFilter == f.$1,
                    selectedColor: kInk,
                    backgroundColor: kSurface,
                    shape: const StadiumBorder(side: BorderSide(color: kBorder)),
                    onSelected: (_) {
                      setState(() => _clientFilter = f.$1);
                      _loadAll();
                    },
                  ),
                ),
            ],
          ),
        ),
        Expanded(
          child: RefreshIndicator(
            color: kInk,
            onRefresh: _loadAll,
            child: ListView.builder(
              padding: const EdgeInsets.fromLTRB(18, 8, 18, 18),
              itemCount: _clients.length,
              itemBuilder: (_, i) {
                final c = _clients[i] as Map<String, dynamic>;
                final scanned = c['has_permis_scan'] == true;
                return Card(
                  margin: const EdgeInsets.only(bottom: 10),
                  child: ListTile(
                    contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                    leading: CircleAvatar(
                      backgroundColor: scanned ? kInk : kField,
                      child: Icon(Icons.person, color: scanned ? const Color(0xFF93C5FD) : kMuted, size: 20),
                    ),
                    title: Text('${c['nom'] ?? ''} ${c['prenom'] ?? ''}', style: const TextStyle(fontWeight: FontWeight.w800)),
                    subtitle: Text('Permis: ${c['permis'] ?? '—'} · CIN: ${c['cin'] ?? '—'}\n${c['tel'] ?? ''}', style: const TextStyle(fontSize: 12, color: kMuted)),
                    isThreeLine: true,
                    trailing: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                      decoration: BoxDecoration(
                        color: scanned ? kGold : kField,
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: Text(scanned ? 'Scanné' : 'À scanner', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: scanned ? Colors.white : kInk)),
                    ),
                    onTap: () => _showClientSheet(c),
                  ),
                );
              },
            ),
          ),
        ),
      ],
    );
  }

  void _showClientSheet(Map<String, dynamic> c) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: kSurface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(28))),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.all(20),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            mainAxisSize: MainAxisSize.min,
            children: [
              Text('${c['nom']} ${c['prenom']}', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w900, color: kInk)),
              const SizedBox(height: 4),
              Text('Permis : ${c['permis'] ?? '—'} · CIN : ${c['cin'] ?? '—'} · Tél : ${c['tel'] ?? '—'}', style: const TextStyle(color: kMuted, fontSize: 13)),
              const SizedBox(height: 14),
              if (c['recto_url'] != null) ...[
                const Text('RECTO', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 12)),
                const SizedBox(height: 6),
                ClipRRect(borderRadius: BorderRadius.circular(14), child: Image.network(c['recto_url'] as String, height: 170, fit: BoxFit.contain)),
              ],
              if (c['verso_url'] != null) ...[
                const SizedBox(height: 12),
                const Text('VERSO', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 12)),
                const SizedBox(height: 6),
                ClipRRect(borderRadius: BorderRadius.circular(14), child: Image.network(c['verso_url'] as String, height: 170, fit: BoxFit.contain)),
              ],
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: FilledButton.icon(
                      onPressed: () {
                        Navigator.pop(ctx);
                        setState(() {
                          _scanClientId = c['id'] as int;
                          _scanClientLabel = '${c['nom']} ${c['prenom']}';
                          _scanPermisCtrl.text = (c['permis'] as String?) ?? '';
                          _scanCinCtrl.text = (c['cin'] as String?) ?? '';
                          _tab = 2;
                        });
                      },
                      icon: const Icon(Icons.camera_alt, size: 18),
                      label: const Text('Scanner Permis'),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: () => _openUrl(c['export_zip_url'] as String?),
                      icon: const Icon(Icons.download, size: 18),
                      label: const Text('Export ZIP'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  // ========================= TAB 2: SCANNER PERMIS =========================
  Widget _buildScannerTab() {
    return ListView(
      padding: const EdgeInsets.fromLTRB(18, 8, 18, 18),
      children: [
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('1. Client & Références', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: kInk)),
                const SizedBox(height: 12),
                DropdownButtonFormField<int>(
                  initialValue: _scanClientId,
                  decoration: const InputDecoration(labelText: 'Choisir le client'),
                  items: _clients
                      .map((c) => DropdownMenuItem<int>(
                            value: c['id'] as int,
                            child: Text('${c['nom']} ${c['prenom']} (${c['permis'] ?? 'Sans N°'})', overflow: TextOverflow.ellipsis),
                          ))
                      .toList(),
                  onChanged: (val) {
                    if (val == null) return;
                    final match = _clients.firstWhere((e) => e['id'] == val) as Map<String, dynamic>;
                    setState(() {
                      _scanClientId = val;
                      _scanClientLabel = '${match['nom']} ${match['prenom']}';
                      _scanPermisCtrl.text = (match['permis'] as String?) ?? '';
                      _scanCinCtrl.text = (match['cin'] as String?) ?? '';
                    });
                  },
                ),
                const SizedBox(height: 10),
                TextField(controller: _scanPermisCtrl, decoration: const InputDecoration(labelText: 'N° Permis (optionnel)')),
                const SizedBox(height: 10),
                TextField(controller: _scanCinCtrl, decoration: const InputDecoration(labelText: 'CIN (optionnel)')),
              ],
            ),
          ),
        ),
        const SizedBox(height: 12),
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Text('2. Scanner Permis${_scanClientLabel.isNotEmpty ? ' — $_scanClientLabel' : ''}', style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: kInk)),
                const SizedBox(height: 12),
                const Text('RECTO', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 12, color: kMuted)),
                const SizedBox(height: 6),
                if (_rectoBytes != null)
                  ClipRRect(borderRadius: BorderRadius.circular(14), child: Image.memory(_rectoBytes!, height: 170, fit: BoxFit.contain))
                else
                  Container(
                    height: 96,
                    alignment: Alignment.center,
                    decoration: BoxDecoration(color: kField, borderRadius: BorderRadius.circular(16)),
                    child: const Text('Aucune photo recto', style: TextStyle(color: kMuted)),
                  ),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: FilledButton.icon(
                        onPressed: () async {
                          final b = await _pickPhoto(ImageSource.camera);
                          if (b != null) setState(() => _rectoBytes = b);
                        },
                        icon: const Icon(Icons.camera_alt, size: 18),
                        label: const Text('Caméra'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: () async {
                          final b = await _pickPhoto(ImageSource.gallery);
                          if (b != null) setState(() => _rectoBytes = b);
                        },
                        icon: const Icon(Icons.photo_library, size: 18),
                        label: const Text('Galerie'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                const Text('VERSO', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 12, color: kMuted)),
                const SizedBox(height: 6),
                if (_versoBytes != null)
                  ClipRRect(borderRadius: BorderRadius.circular(14), child: Image.memory(_versoBytes!, height: 170, fit: BoxFit.contain))
                else
                  Container(
                    height: 96,
                    alignment: Alignment.center,
                    decoration: BoxDecoration(color: kField, borderRadius: BorderRadius.circular(16)),
                    child: const Text('Aucune photo verso', style: TextStyle(color: kMuted)),
                  ),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: FilledButton.icon(
                        onPressed: () async {
                          final b = await _pickPhoto(ImageSource.camera);
                          if (b != null) setState(() => _versoBytes = b);
                        },
                        icon: const Icon(Icons.camera_alt, size: 18),
                        label: const Text('Caméra'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: () async {
                          final b = await _pickPhoto(ImageSource.gallery);
                          if (b != null) setState(() => _versoBytes = b);
                        },
                        icon: const Icon(Icons.photo_library, size: 18),
                        label: const Text('Galerie'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 18),
                FilledButton.icon(
                  onPressed: _scanBusy ? null : _uploadScan,
                  icon: _scanBusy
                      ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : const Icon(Icons.cloud_upload),
                  label: const Text('Enregistrer & Synchroniser', style: TextStyle(fontWeight: FontWeight.w800)),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  // ========================= TAB 3: MOROCCAN CNIE -> AUTO CONTRACT =========================
  Widget _buildCinContractTab() {
    final agent = (widget.api.session?['agent'] as Map<String, dynamic>?) ?? {};
    final role = (agent['role'] ?? '').toString();
    final canContrat = agent['can_contrat'] == true ||
        role == "Manager d'entreprise" ||
        role == "Manager d'agence" ||
        role == "Agent de comptoir" ||
        role == "Commercial";

    if (!canContrat) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(24),
          child: Card(
            child: Padding(
              padding: EdgeInsets.all(22),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(Icons.lock_outline, size: 44, color: kGoldDeep),
                  SizedBox(height: 10),
                  Text('Accès réservé', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w900)),
                  SizedBox(height: 6),
                  Text(
                    'Seuls Admin, Manager d\'agence, Agent de comptoir et Commercial peuvent scanner une CIN Marocaine pour créer un contrat.',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: kMuted),
                  ),
                ],
              ),
            ),
          ),
        ),
      );
    }

    return ListView(
      padding: const EdgeInsets.fromLTRB(18, 8, 18, 18),
      children: [
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('1. Scanner Carte Nationale (Verso MRZ)', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: kInk)),
                const SizedBox(height: 4),
                const Text('Capturez le verso de la CNIE Marocaine (IDMAR... + Adresse) pour auto-remplir le contrat.', style: TextStyle(fontSize: 12, color: kMuted)),
                const SizedBox(height: 12),
                if (_cinVersoBytes != null)
                  ClipRRect(borderRadius: BorderRadius.circular(14), child: Image.memory(_cinVersoBytes!, height: 170, fit: BoxFit.contain)),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: FilledButton.icon(
                        onPressed: _cinParsing ? null : () => _scanCnieAndParse(source: ImageSource.camera),
                        icon: const Icon(Icons.camera_alt, size: 18),
                        label: const Text('Caméra CIN'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: _cinParsing ? null : () => _scanCnieAndParse(source: ImageSource.gallery),
                        icon: const Icon(Icons.photo_library, size: 18),
                        label: const Text('Importer'),
                      ),
                    ),
                  ],
                ),
                if (_cinParsing) ...[const SizedBox(height: 10), const LinearProgressIndicator(color: kInk)],
                if (_cinStatusMsg.isNotEmpty) ...[
                  const SizedBox(height: 10),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(color: kGold.withValues(alpha: 0.35), borderRadius: BorderRadius.circular(14)),
                    child: Text(_cinStatusMsg, style: const TextStyle(fontSize: 12, color: kInk, fontWeight: FontWeight.w700)),
                  ),
                ],
                const SizedBox(height: 10),
                TextField(controller: _cnieMrzCtrl, maxLines: 3, decoration: const InputDecoration(labelText: 'Texte / MRZ CNIE (optionnel)')),
                Align(
                  alignment: Alignment.centerRight,
                  child: TextButton.icon(
                    onPressed: _cinParsing ? null : () => _scanCnieAndParse(parseMrzOnly: true),
                    icon: const Icon(Icons.auto_fix_high, size: 18, color: kInk),
                    label: const Text('Décoder MRZ', style: TextStyle(color: kInk, fontWeight: FontWeight.w800)),
                  ),
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 12),
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('2. Infos Client (Auto-remplies)', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: kInk)),
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cnieNumCtrl, decoration: const InputDecoration(labelText: 'N° CIN *'))),
                    const SizedBox(width: 8),
                    Expanded(
                      child: DropdownButtonFormField<String>(
                        initialValue: _cnieSexe,
                        decoration: const InputDecoration(labelText: 'Sexe'),
                        items: const [
                          DropdownMenuItem(value: 'Homme', child: Text('Homme')),
                          DropdownMenuItem(value: 'Femme', child: Text('Femme')),
                        ],
                        onChanged: (v) => setState(() => _cnieSexe = v ?? 'Homme'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cnieNomCtrl, decoration: const InputDecoration(labelText: 'Nom *'))),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: _cniePrenomCtrl, decoration: const InputDecoration(labelText: 'Prénom *'))),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cnieDobCtrl, decoration: const InputDecoration(labelText: 'Naissance'))),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: _cnieExpCtrl, decoration: const InputDecoration(labelText: 'Validité CIN'))),
                  ],
                ),
                const SizedBox(height: 8),
                TextField(controller: _cnieAdrCtrl, decoration: const InputDecoration(labelText: 'Adresse')),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cnieTelCtrl, keyboardType: TextInputType.phone, decoration: const InputDecoration(labelText: 'Téléphone'))),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: _cniePermisCtrl, decoration: const InputDecoration(labelText: 'N° Permis'))),
                  ],
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 12),
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('3. Véhicule & Contrat', style: TextStyle(fontWeight: FontWeight.w900, fontSize: 15, color: kInk)),
                const SizedBox(height: 10),
                DropdownButtonFormField<int>(
                  initialValue: _cnieVehicleId,
                  decoration: const InputDecoration(labelText: 'Véhicule *'),
                  items: _vehicles
                      .map((v) => DropdownMenuItem<int>(
                            value: v['id'] as int,
                            child: Text('${v['marque']} ${v['modele']} (${v['matricule']}) — ${v['prix_jour']} MAD/j', overflow: TextOverflow.ellipsis),
                          ))
                      .toList(),
                  onChanged: (val) {
                    if (val == null) return;
                    final v = _vehicles.firstWhere((e) => e['id'] == val) as Map<String, dynamic>;
                    setState(() {
                      _cnieVehicleId = val;
                      _cniePrixCtrl.text = '${v['prix_jour'] ?? 0}';
                    });
                  },
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cnieDateLivCtrl, decoration: const InputDecoration(labelText: 'Début (YYYY-MM-DD)'))),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: _cnieDateRecCtrl, decoration: const InputDecoration(labelText: 'Retour (YYYY-MM-DD)'))),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(child: TextField(controller: _cniePrixCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Prix/Jour (MAD)'))),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: _cnieCautionCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Caution (MAD)'))),
                  ],
                ),
                const SizedBox(height: 16),
                FilledButton.icon(
                  onPressed: _cinCreating ? null : _createAutoContract,
                  icon: _cinCreating
                      ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : const Icon(Icons.description),
                  label: const Text('Créer le Contrat Automatiquement', style: TextStyle(fontWeight: FontWeight.w800)),
                ),
                if (_autoContractResult != null) ...[
                  const SizedBox(height: 14),
                  Container(
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(color: kGold.withValues(alpha: 0.35), borderRadius: BorderRadius.circular(18)),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      children: [
                        Text('Contrat ${_autoContractResult!['num_contrat']} créé !', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w900, color: kInk)),
                        const SizedBox(height: 4),
                        Text('${_autoContractResult!['vehicle']} · ${_autoContractResult!['days']}j · ${_autoContractResult!['total_estimate']} MAD', style: const TextStyle(fontSize: 12, color: kInk)),
                        const SizedBox(height: 12),
                        Row(
                          children: [
                            Expanded(
                              child: FilledButton.icon(
                                onPressed: () => _openUrl(_autoContractResult!['pdf_url'] as String?),
                                icon: const Icon(Icons.picture_as_pdf, size: 18),
                                label: const Text('PDF'),
                              ),
                            ),
                            const SizedBox(width: 8),
                            if (_autoContractResult!['sign_url'] != null)
                              Expanded(
                                child: OutlinedButton.icon(
                                  onPressed: () async {
                                    final url = _autoContractResult!['sign_url'] as String;
                                    await Clipboard.setData(ClipboardData(text: url));
                                    if (!mounted) return;
                                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Lien E-Sign copié : $url')));
                                  },
                                  icon: const Icon(Icons.draw, size: 18),
                                  label: const Text('E-Sign'),
                                ),
                              ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ],
              ],
            ),
          ),
        ),
      ],
    );
  }

  // ========================= TAB 4: FLOTTE, RESERVATIONS & CONTRATS =========================
  Widget _buildFleetTab() {
    return DefaultTabController(
      length: 3,
      child: Column(
        children: [
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 6),
            child: Container(
              decoration: BoxDecoration(color: kField, borderRadius: BorderRadius.circular(999)),
              child: TabBar(
                indicator: BoxDecoration(color: kInk, borderRadius: BorderRadius.circular(999)),
                indicatorSize: TabBarIndicatorSize.tab,
                dividerColor: Colors.transparent,
                labelColor: Colors.white,
                unselectedLabelColor: kMuted,
                labelStyle: const TextStyle(fontWeight: FontWeight.w800, fontSize: 12),
                tabs: [
                  Tab(text: 'Parc (${_vehicles.length})'),
                  Tab(text: 'Résa (${_reservations.length})'),
                  Tab(text: 'Contrats (${_contracts.length})'),
                ],
              ),
            ),
          ),
          Expanded(
            child: TabBarView(
              children: [
                GridView.builder(
                  padding: const EdgeInsets.all(18),
                  itemCount: _vehicles.length,
                  gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 2,
                    crossAxisSpacing: 14,
                    mainAxisSpacing: 14,
                    childAspectRatio: 0.80,
                  ),
                  itemBuilder: (_, i) => _buildShowroomCarCard(_vehicles[i] as Map<String, dynamic>),
                ),
                ListView.builder(
                  padding: const EdgeInsets.all(18),
                  itemCount: _reservations.length,
                  itemBuilder: (_, i) {
                    final r = _reservations[i] as Map<String, dynamic>;
                    return Card(
                      margin: const EdgeInsets.only(bottom: 10),
                      child: ListTile(
                        title: Text('${r['client_nom'] ?? ''} ${r['client_prenom'] ?? ''}', style: const TextStyle(fontWeight: FontWeight.w800)),
                        subtitle: Text('${r['marque'] ?? ''} ${r['modele'] ?? ''}\nDu ${r['date_livraison']} au ${r['date_reception']}', style: const TextStyle(color: kMuted, fontSize: 12)),
                        isThreeLine: true,
                      ),
                    );
                  },
                ),
                ListView.builder(
                  padding: const EdgeInsets.all(18),
                  itemCount: _contracts.length,
                  itemBuilder: (_, i) {
                    final ct = _contracts[i] as Map<String, dynamic>;
                    return Card(
                      margin: const EdgeInsets.only(bottom: 10),
                      child: ListTile(
                        title: Text('Contrat ${ct['num_contrat']}', style: const TextStyle(fontWeight: FontWeight.w800)),
                        subtitle: Text('${ct['client_nom']} ${ct['client_prenom']} · ${ct['marque']} ${ct['modele']}', style: const TextStyle(color: kMuted, fontSize: 12)),
                        trailing: FilledButton(
                          onPressed: () async {
                            try {
                              final res = await widget.api.contractSignLink(int.parse('${ct['id']}'));
                              final url = res['sign_url'] as String?;
                              final waUrl = res['wa_url'] as String?;
                              final otpCode = res['otp_code']?.toString();
                              final maskedPhone = (res['masked_phone'] ?? '').toString();
                              if (!mounted || url == null) return;
                              showModalBottomSheet(
                                context: context,
                                backgroundColor: kSurface,
                                shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(28))),
                                builder: (ctx) => Padding(
                                  padding: const EdgeInsets.fromLTRB(22, 18, 22, 26),
                                  child: Column(
                                    mainAxisSize: MainAxisSize.min,
                                    crossAxisAlignment: CrossAxisAlignment.stretch,
                                    children: [
                                      Center(
                                        child: Container(
                                          width: 42,
                                          height: 4,
                                          decoration: BoxDecoration(color: kBorder, borderRadius: BorderRadius.circular(999)),
                                        ),
                                      ),
                                      const SizedBox(height: 16),
                                      Text('E-Sign · ${ct['num_contrat']}', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w900, color: kInk)),
                                      const SizedBox(height: 4),
                                      Text(
                                        'Lien protégé par code OTP WhatsApp ($maskedPhone)',
                                        style: const TextStyle(fontSize: 12.5, color: kMuted),
                                      ),
                                      if (otpCode != null && otpCode.isNotEmpty) ...[
                                        const SizedBox(height: 14),
                                        Container(
                                          padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
                                          decoration: BoxDecoration(
                                            color: const Color(0xFFECFDF5),
                                            borderRadius: BorderRadius.circular(16),
                                            border: Border.all(color: const Color(0xFFA7F3D0)),
                                          ),
                                          child: Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text('Code OTP WhatsApp :', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 12.5, color: Color(0xFF065F46))),
                                              Text(otpCode, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 20, letterSpacing: 4, color: Color(0xFF047857))),
                                            ],
                                          ),
                                        ),
                                      ],
                                      const SizedBox(height: 16),
                                      if (waUrl != null && waUrl.isNotEmpty)
                                        FilledButton.icon(
                                          onPressed: () {
                                            Navigator.pop(ctx);
                                            _openUrl(waUrl);
                                          },
                                          style: FilledButton.styleFrom(backgroundColor: const Color(0xFF128C7E)),
                                          icon: const Icon(Icons.chat_rounded, size: 18),
                                          label: const Text('Envoyer sur WhatsApp', style: TextStyle(fontWeight: FontWeight.w800)),
                                        ),
                                      const SizedBox(height: 8),
                                      OutlinedButton.icon(
                                        onPressed: () async {
                                          await Clipboard.setData(ClipboardData(text: url));
                                          if (!ctx.mounted) return;
                                          Navigator.pop(ctx);
                                          ScaffoldMessenger.of(context).showSnackBar(
                                            const SnackBar(content: Text('Lien E-Signature copié !')),
                                          );
                                        },
                                        icon: const Icon(Icons.copy_rounded, size: 17),
                                        label: const Text('Copier le lien'),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            } catch (e) {
                              if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e')));
                            }
                          },
                          style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8)),
                          child: const Text('E-Sign', style: TextStyle(fontSize: 12)),
                        ),
                      ),
                    );
                  },
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
