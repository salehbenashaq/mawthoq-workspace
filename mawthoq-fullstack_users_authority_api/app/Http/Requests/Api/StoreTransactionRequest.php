<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

final class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $min = (int) config('mawthoq.holding.min_hours');
        $max = (int) config('mawthoq.holding.max_hours');

        return [
            'device_id' => ['required', 'integer', 'exists:devices,id'],
            'buyer_full_name' => ['required', 'string', 'max:150'],
            'buyer_national_id_or_passport' => ['required', 'string', 'max:32'],
            'buyer_phone' => ['nullable', 'string', 'max:32'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'holding_hours' => ['nullable', 'integer', "between:{$min},{$max}"],
        ];
    }
}
