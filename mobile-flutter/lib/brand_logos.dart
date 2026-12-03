import 'dart:math' as math;
import 'package:flutter/material.dart';

/// Circular Luxury Royal-Blue Car Brand Medallion (inspired by showroom UI)
class BrandLogoCircle extends StatelessWidget {
  final String brand;
  final String label;
  final bool selected;
  final VoidCallback onTap;

  const BrandLogoCircle({
    super.key,
    required this.brand,
    required this.label,
    required this.selected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(right: 16),
      child: GestureDetector(
        onTap: onTap,
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            AnimatedContainer(
              duration: const Duration(milliseconds: 220),
              curve: Curves.easeOutCubic,
              width: 62,
              height: 62,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: selected
                    ? const LinearGradient(
                        colors: [Color(0xFF1D4ED8), Color(0xFF2563EB), Color(0xFF0E2A66)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      )
                    : const LinearGradient(
                        colors: [Color(0xFF0E2554), Color(0xFF091838)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                border: Border.all(
                  color: selected ? const Color(0xFF60A5FA) : const Color(0xFF1E3A8A).withValues(alpha: 0.45),
                  width: selected ? 2.4 : 1.2,
                ),
                boxShadow: [
                  BoxShadow(
                    color: selected
                        ? const Color(0xFF2563EB).withValues(alpha: 0.42)
                        : const Color(0xFF0A1D42).withValues(alpha: 0.18),
                    blurRadius: selected ? 18 : 10,
                    offset: const Offset(0, 6),
                  ),
                ],
              ),
              child: Center(
                child: SizedBox(
                  width: 34,
                  height: 34,
                  child: brand == '__ALL__'
                      ? Icon(
                          Icons.grid_view_rounded,
                          color: selected ? Colors.white : const Color(0xFFBFDBFE),
                          size: 24,
                        )
                      : CustomPaint(
                          painter: _CarBrandLogoPainter(brand: brand),
                        ),
                ),
              ),
            ),
            const SizedBox(height: 8),
            SizedBox(
              width: 68,
              child: Text(
                label,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 11.5,
                  fontWeight: selected ? FontWeight.w800 : FontWeight.w600,
                  color: selected ? const Color(0xFF1D4ED8) : const Color(0xFF64748B),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _CarBrandLogoPainter extends CustomPainter {
  final String brand;
  _CarBrandLogoPainter({required this.brand});

  @override
  void paint(Canvas canvas, Size size) {
    final key = brand.toLowerCase().trim();
    final cx = size.width / 2;
    final cy = size.height / 2;
    final r = size.width * 0.46;

    final stroke = Paint()
      ..color = Colors.white
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.9
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;

    final fill = Paint()
      ..color = Colors.white
      ..style = PaintingStyle.fill;

    if (key.contains('mercedes')) {
      // Mercedes-Benz 3-pointed star inside ring
      canvas.drawCircle(Offset(cx, cy), r, stroke);
      for (int i = 0; i < 3; i++) {
        final angle = -math.pi / 2 + i * (2 * math.pi / 3);
        final tip = Offset(cx + r * 0.92 * math.cos(angle), cy + r * 0.92 * math.sin(angle));
        final left = Offset(cx + r * 0.18 * math.cos(angle - 0.55), cy + r * 0.18 * math.sin(angle - 0.55));
        final right = Offset(cx + r * 0.18 * math.cos(angle + 0.55), cy + r * 0.18 * math.sin(angle + 0.55));
        final path = Path()
          ..moveTo(cx, cy)
          ..lineTo(left.dx, left.dy)
          ..lineTo(tip.dx, tip.dy)
          ..lineTo(right.dx, right.dy)
          ..close();
        canvas.drawPath(path, fill);
      }
      return;
    }

    if (key.contains('bmw')) {
      // BMW Roundel
      canvas.drawCircle(Offset(cx, cy), r, stroke);
      final innerR = r * 0.66;
      canvas.drawCircle(Offset(cx, cy), innerR, stroke..strokeWidth = 1.3);
      final blueQuad = Paint()
        ..color = const Color(0xFF60A5FA)
        ..style = PaintingStyle.fill;
      final rect = Rect.fromCircle(center: Offset(cx, cy), radius: innerR - 0.8);
      canvas.drawArc(rect, -math.pi, math.pi / 2, true, blueQuad);
      canvas.drawArc(rect, 0, math.pi / 2, true, blueQuad);
      canvas.drawArc(rect, -math.pi / 2, math.pi / 2, true, fill);
      canvas.drawArc(rect, math.pi / 2, math.pi / 2, true, fill);
      return;
    }

    if (key.contains('audi')) {
      // Audi 4 interlocking rings
      final ringR = size.width * 0.155;
      final spacing = ringR * 1.42;
      final startX = cx - spacing * 1.5;
      final ringPaint = Paint()
        ..color = Colors.white
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1.8;
      for (int i = 0; i < 4; i++) {
        canvas.drawCircle(Offset(startX + i * spacing, cy), ringR, ringPaint);
      }
      return;
    }

    if (key.contains('renault')) {
      // Renault iconic diamond lozenge
      final outer = Path()
        ..moveTo(cx, cy - r)
        ..lineTo(cx + r * 0.72, cy)
        ..lineTo(cx, cy + r)
        ..lineTo(cx - r * 0.72, cy)
        ..close();
      final inner = Path()
        ..moveTo(cx, cy - r * 0.52)
        ..lineTo(cx + r * 0.36, cy)
        ..lineTo(cx, cy + r * 0.52)
        ..lineTo(cx - r * 0.36, cy)
        ..close();
      canvas.drawPath(outer, stroke..strokeWidth = 2.1);
      canvas.drawPath(inner, stroke..strokeWidth = 1.7);
      return;
    }

    if (key.contains('dacia')) {
      // Dacia modern DC link emblem
      final p = Paint()
        ..color = Colors.white
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.4
        ..strokeCap = StrokeCap.square
        ..strokeJoin = StrokeJoin.miter;
      final w = size.width * 0.42;
      final h = size.height * 0.24;
      final leftD = Path()
        ..moveTo(cx - w, cy - h)
        ..lineTo(cx - w * 0.22, cy - h)
        ..lineTo(cx - 1.5, cy)
        ..lineTo(cx - w * 0.22, cy + h)
        ..lineTo(cx - w, cy + h);
      final rightC = Path()
        ..moveTo(cx + w, cy - h)
        ..lineTo(cx + w * 0.22, cy - h)
        ..lineTo(cx + 1.5, cy)
        ..lineTo(cx + w * 0.22, cy + h)
        ..lineTo(cx + w, cy + h);
      canvas.drawPath(leftD, p);
      canvas.drawPath(rightC, p);
      return;
    }

    if (key.contains('tesla')) {
      // Tesla stylized T crest
      final topArc = Path()
        ..moveTo(cx - r * 0.92, cy - r * 0.52)
        ..quadraticBezierTo(cx, cy - r * 0.84, cx + r * 0.92, cy - r * 0.52);
      canvas.drawPath(topArc, stroke..strokeWidth = 2.1);
      final tPath = Path()
        ..moveTo(cx - r * 0.8, cy - r * 0.34)
        ..quadraticBezierTo(cx, cy - r * 0.54, cx + r * 0.8, cy - r * 0.34)
        ..lineTo(cx + r * 0.2, cy - r * 0.24)
        ..lineTo(cx, cy + r * 0.88)
        ..lineTo(cx - r * 0.2, cy - r * 0.24)
        ..close();
      canvas.drawPath(tPath, fill);
      return;
    }

    if (key.contains('hyundai')) {
      // Hyundai oval + stylized slanted H
      canvas.drawOval(Rect.fromCenter(center: Offset(cx, cy), width: r * 2.0, height: r * 1.24), stroke..strokeWidth = 1.8);
      final hPaint = Paint()
        ..color = Colors.white
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.2
        ..strokeCap = StrokeCap.round;
      canvas.drawLine(Offset(cx - r * 0.34, cy + r * 0.38), Offset(cx - r * 0.14, cy - r * 0.38), hPaint);
      canvas.drawLine(Offset(cx + r * 0.14, cy + r * 0.38), Offset(cx + r * 0.34, cy - r * 0.38), hPaint);
      canvas.drawLine(Offset(cx - r * 0.24, cy + r * 0.04), Offset(cx + r * 0.24, cy - r * 0.04), hPaint);
      return;
    }

    if (key.contains('volkswagen') || key == 'vw') {
      // VW circle + V & W
      canvas.drawCircle(Offset(cx, cy), r, stroke..strokeWidth = 1.8);
      final vw = Paint()
        ..color = Colors.white
        ..style = PaintingStyle.stroke
        ..strokeWidth = 2.0
        ..strokeCap = StrokeCap.round
        ..strokeJoin = StrokeJoin.round;
      final vPath = Path()
        ..moveTo(cx - r * 0.44, cy - r * 0.62)
        ..lineTo(cx, cy + r * 0.02)
        ..lineTo(cx + r * 0.44, cy - r * 0.62);
      final wPath = Path()
        ..moveTo(cx - r * 0.62, cy - r * 0.2)
        ..lineTo(cx - r * 0.26, cy + r * 0.64)
        ..lineTo(cx, cy + r * 0.16)
        ..lineTo(cx + r * 0.26, cy + r * 0.64)
        ..lineTo(cx + r * 0.62, cy - r * 0.2);
      canvas.drawPath(vPath, vw);
      canvas.drawPath(wPath, vw);
      return;
    }

    if (key.contains('peugeot')) {
      // Peugeot modern shield crest
      final shield = Path()
        ..moveTo(cx - r * 0.72, cy - r * 0.78)
        ..lineTo(cx + r * 0.72, cy - r * 0.78)
        ..lineTo(cx + r * 0.64, cy + r * 0.15)
        ..quadraticBezierTo(cx, cy + r * 0.94, cx, cy + r * 0.94)
        ..quadraticBezierTo(cx - r * 0.64, cy + r * 0.15, cx - r * 0.64, cy + r * 0.15)
        ..close();
      canvas.drawPath(shield, stroke..strokeWidth = 1.8);
      _drawCenterText(canvas, size, 'P', fontSize: 13);
      return;
    }

    if (key.contains('fiat')) {
      // Fiat rounded shield badge
      final rect = RRect.fromRectAndRadius(
        Rect.fromCenter(center: Offset(cx, cy), width: r * 1.75, height: r * 1.5),
        const Radius.circular(7),
      );
      canvas.drawRRect(rect, stroke..strokeWidth = 1.7);
      _drawCenterText(canvas, size, 'FIAT', fontSize: 8.5, letterSpacing: 0.8);
      return;
    }

    if (key.contains('toyota')) {
      // Toyota 3 ovals
      final p = stroke..strokeWidth = 1.6;
      canvas.drawOval(Rect.fromCenter(center: Offset(cx, cy), width: r * 2.0, height: r * 1.35), p);
      canvas.drawOval(Rect.fromCenter(center: Offset(cx, cy), width: r * 0.56, height: r * 1.28), p);
      canvas.drawOval(Rect.fromCenter(center: Offset(cx, cy - r * 0.24), width: r * 1.42, height: r * 0.5), p);
      return;
    }

    // Default sleek automotive monogram inside ring
    canvas.drawCircle(Offset(cx, cy), r, stroke..strokeWidth = 1.5);
    final initials = brand.trim().isEmpty
        ? 'CAR'
        : brand.trim().substring(0, math.min(2, brand.trim().length)).toUpperCase();
    _drawCenterText(canvas, size, initials, fontSize: 11, letterSpacing: 0.6);
  }

  void _drawCenterText(Canvas canvas, Size size, String text, {double fontSize = 11, double letterSpacing = 0}) {
    final tp = TextPainter(
      text: TextSpan(
        text: text,
        style: TextStyle(
          color: Colors.white,
          fontSize: fontSize,
          fontWeight: FontWeight.w900,
          letterSpacing: letterSpacing,
        ),
      ),
      textDirection: TextDirection.ltr,
    )..layout();
    tp.paint(canvas, Offset((size.width - tp.width) / 2, (size.height - tp.height) / 2));
  }

  @override
  bool shouldRepaint(covariant _CarBrandLogoPainter oldDelegate) => oldDelegate.brand != brand;
}
