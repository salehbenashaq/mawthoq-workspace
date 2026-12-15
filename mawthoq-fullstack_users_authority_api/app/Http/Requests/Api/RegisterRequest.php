<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Enums\UserType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class RegisterRequest extends FormRequest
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
        $shopRequired = 'required_if:user_type,'.UserType::ShopOwner->value;

        return [
            'full_name' => ['required', 'string', 'max:150'],
            'identity_document_type' => ['required', Rule::in(['national_id', 'iqama', 'passport'])],
            'national_id_or_passport' => [
                'required',
                'string',
                'max:32',
                'unique:users,national_id_or_passport',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $type = (string) $this->input('identity_document_type');
                    $value = (string) $value;

                    if ($type === 'passport') {
                        if (preg_match('/^[A-Za-z0-9]{6,20}$/', $value) !== 1) {
                            $fail('رقم الجواز يجب أن يتكون من 6 إلى 20 حرفاً أو رقماً.');
                        }

                        return;
                    }

                    if (preg_match('/^[0-9]{10}$/', $value) !== 1) {
                        $fail('رقم الهوية أو الإقامة يجب أن يكون 10 أرقام كما هو مطبوع على الوثيقة.');
                    }
                },
            ],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'phone_number' => ['nullable', 'string', 'max:32'],
            // Chapter 23 (rule 15): authority accounts can never be created
            // through public registration.
            'user_type' => ['required', Rule::in(UserType::valuesOf(UserType::selfRegistrable()))],
            // Chapter 4.1: no account without a document the authority can
            // compare with the typed number.
            'id_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],

            'shop' => [$shopRequired, 'array'],
            'shop.shop_name' => [$shopRequired, 'nullable', 'string', 'max:150'],
            'shop.owner_name' => [$shopRequired, 'nullable', 'string', 'max:150'],
            'shop.commercial_register_number' => [
                $shopRequired,
                'nullable',
                'string',
                'max:64',
                'unique:shops,commercial_register_number',
            ],
            'shop.phone' => [$shopRequired, 'nullable', 'string', 'max:32'],
            'shop.email' => [$shopRequired, 'nullable', 'string', 'email', 'max:190'],
            'shop.commercial_register_document' => [$shopRequired, 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shop.required_if' => 'بيانات المحل مطلوبة عند اختيار نوع الحساب التجاري.',
            'shop.commercial_register_number.unique' => 'رقم السجل التجاري مسجل مسبقاً.',
            'identity_document_type.required' => 'حدد نوع الوثيقة: هوية وطنية أو إقامة أو جواز سفر.',
            'national_id_or_passport.required' => 'رقم الهوية أو الإقامة أو الجواز مطلوب.',
            'national_id_or_passport.unique' => 'هذا الرقم مسجل في حساب آخر.',
            'id_document.required' => 'أرفق صورة الهوية أو الإقامة أو الجواز.',
            'id_document.mimes' => 'صيغة الوثيقة يجب أن تكون صورة أو PDF.',
            'id_document.max' => 'حجم الوثيقة يجب ألا يتجاوز 5 ميجابايت.',
        ];
    }
}
