import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import '../lib/main.dart';
import '../lib/subscription_controller.dart';
import '../lib/mock_api.dart' as api;

void main() {
  setUp(() {
    api.resetForTests();
  });
  Future<void> pumpTestApp(WidgetTester tester) async {
    await tester.pumpWidget(
      SubscriptionController(
        child: const MaterialApp(
          home: HomePage(),
        ),
      ),
    );
    await tester.pumpAndSettle();
  }

  Future<void> fillAndSubmit(
    WidgetTester tester, {
    required String name,
    required String email,
  }) async {
    final nameField = find.widgetWithText(TextFormField, 'Név');
    final emailField = find.widgetWithText(TextFormField, 'Email');
    final submitBtn = find.widgetWithText(FilledButton, 'Feliratkozom');

    expect(nameField, findsOneWidget);
    expect(emailField, findsOneWidget);
    expect(submitBtn, findsOneWidget);

    await tester.enterText(nameField, name);
    await tester.enterText(emailField, email);
    await tester.tap(submitBtn);
    await tester.pump(const Duration(milliseconds: 250));
    await tester.pumpAndSettle();
  }

  testWidgets('Hibás email formátum esetén validációs hiba', (tester) async {
    await pumpTestApp(tester);

    await fillAndSubmit(
      tester,
      name: 'Valaki Valahol',
      email: 'rossz-email-formátum',
    );

    expect(find.text('Érvénytelen email.'), findsOneWidget);
    expect(find.text('Sikeres feliratkozás!'), findsNothing);
  });

  testWidgets('Rövid név esetén validációs hiba', (tester) async {
    await pumpTestApp(tester);

    await fillAndSubmit(
      tester,
      name: 'Abc',
      email: 'nevteszt@example.com',
    );

    expect(find.text('A név 5–40 karakter.'), findsOneWidget);
  });
}
