import 'dart:async';

class Subscriber {
  final String name;
  final String email;
  final DateTime createdAt;
  Subscriber(this.name, this.email) : createdAt = DateTime.now();
}

final List<Subscriber> _subscribers = [];

class ApiStats {
  final int count;
  final Subscriber? last;
  ApiStats({required this.count, required this.last});
}

bool existsEmail(String email) {
  final s = email.trim().toLowerCase();
  if (s.isEmpty) return false;
  return _subscribers.any((e) => e.email.toLowerCase() == s);
}

Future<ApiStats> getStats() async {
  await Future.delayed(const Duration(milliseconds: 150));
  final last = _subscribers.isNotEmpty ? _subscribers.last : null;
  return ApiStats(count: _subscribers.length, last: last);
}

Future<bool> subscribe({required String name, required String email}) async {
  await Future.delayed(const Duration(milliseconds: 200));
  _subscribers.add(Subscriber(name.trim(), email.trim()));
  return true;
}

void resetForTests() {
  _subscribers.clear();
}

