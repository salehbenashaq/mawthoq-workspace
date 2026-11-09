<?php

declare(strict_types=1);

namespace App\Rules;

use App\Support\Imei;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class ValidImei implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $imei = Imei::normalize(is_string($value) ? $value : (string) $value);

        if (! preg_match('/^\d{15}$/', $imei)) {
            $fail('رقم IMEI يجب أن يتكون من 15 رقماً.');

            return;
        }

        if (! Imei::passesLuhn($imei)) {
            $fail('رقم IMEI غير صالح، تحقق من الرقم المدخل.');
        }
    }
}
