import 'package:flutter_test/flutter_test.dart';
import 'package:sa_rent_car_mobile/main.dart';

void main() {
  testWidgets('SA Rent Car app boots', (WidgetTester tester) async {
    await tester.pumpWidget(const SaRentCarApp());
    expect(find.byType(SaRentCarApp), findsOneWidget);
  });
}
