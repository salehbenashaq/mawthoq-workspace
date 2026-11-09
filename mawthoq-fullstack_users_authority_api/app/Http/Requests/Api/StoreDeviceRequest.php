<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Rules\ValidImei;
use Illuminate\Foundation\Http\FormRequest;

final class StoreDeviceRequest extends FormRequest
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
        return [
            'imei' => ['required', new ValidImei()],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
        ];
    }
}
