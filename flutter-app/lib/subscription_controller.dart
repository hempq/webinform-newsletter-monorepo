import 'dart:async';
import 'package:flutter/widgets.dart';
import 'mock_api.dart' as api;

class SubscriptionController extends StatefulWidget {
  final Widget child;

  const SubscriptionController({Key? key, required this.child}) : super(key: key);

  static _SubscriptionControllerState of(BuildContext context) {
    final inherited = context.dependOnInheritedWidgetOfExactType<_SubscriptionInherited>();
    if (inherited == null) {
      throw FlutterError(
        'SubscriptionController.of() hívás sikertelen. '
            'Győződj meg róla, hogy a hívó widget felett található egy SubscriptionController a fában.',
      );
    }
    return inherited.state;
  }

  @override
  State<SubscriptionController> createState() => _SubscriptionControllerState();
}

class _SubscriptionInherited extends InheritedWidget {
  final _SubscriptionControllerState state;

  const _SubscriptionInherited({
    required this.state,
    required Widget child,
    Key? key,
  }) : super(key: key, child: child);

  @override
  bool updateShouldNotify(covariant _SubscriptionInherited oldWidget) {
    return true;
  }
}

class _SubscriptionControllerState extends State<SubscriptionController> {
  int _count = 0;
  api.Subscriber? _last;
  Timer? _timer;

  int get count => _count;
  api.Subscriber? get last => _last;

  @override
  void initState() {
    super.initState();
    _refresh();
    _timer = Timer.periodic(const Duration(seconds: 5), (_) {
      if (!mounted) return;
      _refresh();
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    _timer = null;
    super.dispose();
  }

  String? validateName(String? v) {
    final s = (v ?? '').trim();
    if (s.length < 5 || s.length > 40) return 'A név 5–40 karakter.';
    return null;
  }

  String? validateEmail(String? v) {
    final s = (v ?? '').trim();
    final ok = RegExp(r'.+@.+\..+').hasMatch(s);
    if (!ok) return 'Érvénytelen email.';
    if (api.existsEmail(s)) return 'Már feliratkozott.';
    return null;
  }

  Future<void> _refresh() async {
    final stats = await api.getStats();
    if (!mounted) return;
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      setState(() {
        _count = stats.count;
        _last = stats.last;
      });
    });
  }

  Future<bool> subscribe(String name, String email) async {
    final ne = validateName(name);
    final ee = validateEmail(email);
    if (ne != null || ee != null) return false;

    final ok = await api.subscribe(name: name, email: email);
    if (ok && mounted) {
      setState(() {
        _count += 1;
        _last = api.Subscriber(name.trim(), email.trim());
      });
    }
    return ok;
  }

  @override
  Widget build(BuildContext context) {
    return _SubscriptionInherited(
      state: this,
      child: widget.child,
    );
  }
}
