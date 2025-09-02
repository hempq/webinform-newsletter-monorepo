import 'package:flutter/material.dart';
import 'subscription_controller.dart';

void main() => runApp(const MyApp());

class MyApp extends StatelessWidget {
  const MyApp({super.key});
  @override
  Widget build(BuildContext context) {
    return SubscriptionController(
      child: MaterialApp(
        title: 'Hírlevél',
        home: const HomePage(),
        theme: ThemeData(useMaterial3: true),
      ),
    );
  }
}

class HomePage extends StatefulWidget { const HomePage({super.key}); @override State<HomePage> createState()=>_HomePageState(); }

class _HomePageState extends State<HomePage> {
  final _formKey = GlobalKey<FormState>();
  final _nameCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();
  String _feedback = '';

  @override
  Widget build(BuildContext context) {
    final prov = SubscriptionController.of(context);

    Future<void> submit() async {
      if (!_formKey.currentState!.validate()) return;
      final ok = await prov.subscribe(_nameCtrl.text, _emailCtrl.text);
      setState(() {
        _feedback = ok ? 'Sikeres feliratkozás!' : 'Hiba történt.';
      });
      if (ok) {
        _nameCtrl.clear();
        _emailCtrl.clear();
      }
    }

    return Scaffold(
      appBar: AppBar(title: const Text('Hírlevél (Flutter)')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: ListView(children: [
          Form(
            key: _formKey,
            child: Column(children: [
              TextFormField(
                controller: _nameCtrl,
                decoration: const InputDecoration(labelText: 'Név'),
                validator: prov.validateName,
              ),
              TextFormField(
                controller: _emailCtrl,
                decoration: const InputDecoration(labelText: 'Email'),
                keyboardType: TextInputType.emailAddress,
                validator: prov.validateEmail,
              ),
              const SizedBox(height: 12),
              FilledButton(onPressed: submit, child: const Text('Feliratkozom')),
              const SizedBox(height: 6),
              Text(_feedback),
            ]),
          ),
          const Divider(height: 32),
          Text('Feliratkozók száma: ${prov.count}', style: const TextStyle(fontSize: 18)),
          const SizedBox(height: 8),
          Text('Legutóbbi: ${prov.last != null ? '${prov.last!.name} <${prov.last!.email}>' : '–'}'),
        ]),
      ),
    );
  }
}
