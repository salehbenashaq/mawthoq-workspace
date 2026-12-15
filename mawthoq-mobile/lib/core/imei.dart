/// IMEI helpers shared by the forms and the lookup screen. The server applies
/// the same rules, so the client only prevents avoidable round trips.
class Imei {
  const Imei._();

  static String normalize(String value) =>
      value.replaceAll(RegExp(r'[^0-9]'), '');

  static bool passesLuhn(String digits) {
    if (digits.isEmpty || digits.length != 15) return false;

    var sum = 0;
    var double = true;

    for (var i = digits.length - 2; i >= 0; i--) {
      var digit = int.parse(digits[i]);

      if (double) {
        digit *= 2;
        if (digit > 9) digit -= 9;
      }

      sum += digit;
      double = !double;
    }

    final check = int.parse(digits[14]);

    return (sum + check) % 10 == 0;
  }

  static bool isValid(String value) {
    final normalized = normalize(value);

    return normalized.length == 15 && passesLuhn(normalized);
  }
}
