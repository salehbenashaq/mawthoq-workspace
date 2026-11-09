import 'package:flutter_test/flutter_test.dart';
import 'package:mawthoq_app/core/formatters.dart';

void main() {
  test('maskImei groups 15 digits as 4-4-4-3 inside an LTR isolate', () {
    expect(maskImei('356938035643809'), '\u20663569 3803 5643 809\u2069');
  });

  test('maskImei ignores separators in the input', () {
    expect(maskImei('3569-380356-43809'), '\u20663569 3803 5643 809\u2069');
  });
}
