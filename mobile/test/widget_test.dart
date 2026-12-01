import 'package:flutter_test/flutter_test.dart';
import 'package:tsp_mobile/main.dart';

void main() {
  testWidgets('TspApp renders smoke test', (WidgetTester tester) async {
    await tester.pumpWidget(const TspApp());
    await tester.pump();
    expect(find.byType(TspApp), findsOneWidget);
  });
}
