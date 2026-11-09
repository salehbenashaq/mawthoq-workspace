import 'package:flutter_test/flutter_test.dart';
import 'package:mawthoq_app/core/imei.dart';

void main() {
  group('Imei', () {
    test('normalises separators', () {
      expect(Imei.normalize(' 490154-203237 518 '), '490154203237518');
    });

    test('accepts a checksum-correct IMEI', () {
      expect(Imei.isValid('490154203237518'), isTrue);
    });

    test('rejects a wrong check digit', () {
      expect(Imei.isValid('490154203237519'), isFalse);
    });

    test('rejects values that are not 15 digits', () {
      expect(Imei.isValid('49015420323751'), isFalse);
      expect(Imei.isValid('4901542032375181'), isFalse);
    });

    test('rejects non-numeric input', () {
      expect(Imei.isValid('49015420323751A'), isFalse);
    });
  });
}
