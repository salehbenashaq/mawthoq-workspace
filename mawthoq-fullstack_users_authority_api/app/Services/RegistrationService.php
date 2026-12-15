<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\IdentityStatus;
use App\Enums\ShopVerificationStatus;
use App\Enums\UserType;
use App\Mail\WelcomeMail;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Chapter 4: creates the unified account and, for shop accounts, the
 * commercial profile that stays pending until the authority approves it.
 */
final class RegistrationService
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function register(
        array $data,
        ?UploadedFile $identityDocument = null,
        ?UploadedFile $commercialRegisterDocument = null
    ): User {
        $user = DB::transaction(function () use ($data, $identityDocument, $commercialRegisterDocument): User {
            $user = new User();
            $user->full_name = (string) $data['full_name'];
            $user->national_id_or_passport = $data['national_id_or_passport'] ?? null;
            $user->email = (string) $data['email'];
            $user->password = (string) $data['password'];
            $user->phone_number = $data['phone_number'] ?? null;
            $user->user_type = UserType::from((string) $data['user_type']);

            if ($identityDocument !== null) {
                // Chapter 4.1 + 16.4: the identity number is only trusted
                // after a human matches it with this private document.
                $user->id_document_path = $identityDocument->store(
                    (string) config('mawthoq.documents.identity'),
                    'local'
                );
                $user->identity_document_type = (string) ($data['identity_document_type'] ?? 'national_id');
                $user->identity_status = IdentityStatus::Pending;
                $user->identity_submitted_at = now();
            }

            $user->save();

            if ($user->user_type === UserType::ShopOwner) {
                $shopData = (array) ($data['shop'] ?? []);

                $user->shop()->create([
                    'shop_name' => $shopData['shop_name'],
                    'owner_name' => $shopData['owner_name'],
                    'commercial_register_number' => $shopData['commercial_register_number'],
                    'phone' => $shopData['phone'],
                    'email' => $shopData['email'],
                    'commercial_register_path' => $commercialRegisterDocument?->store(
                        (string) config('mawthoq.documents.shop'),
                        'local'
                    ),
                    'verification_status' => ShopVerificationStatus::Pending,
                ]);
            }

            $this->auditLogger->log(
                $user,
                'user.registered',
                $user,
                [],
                [
                    'user_type' => $user->user_type->value,
                    'identity_status' => $user->identity_status->value,
                ]
            );

            AppNotification::send(
                $user,
                'account',
                'مرحباً بك في موثوق',
                $user->isShopOwner()
                    ? 'تم إنشاء حساب المحل، وستتم مراجعة وثيقة الهوية والبيانات التجارية ثم إشعارك بالنتيجة.'
                    : 'تم إنشاء حسابك، وستتم مطابقة رقم الهوية مع الصورة المرفقة ثم إشعارك بالنتيجة.'
            );

            return $user->load('shop');
        });

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (Throwable $exception) {
            // The account is already committed; a temporary mail outage must
            // not turn a successful registration into a server error.
            Log::error('Welcome email could not be sent.', [
                'user_id' => $user->getKey(),
                'email' => $user->email,
                'error' => $exception->getMessage(),
            ]);
        }

        return $user;
    }
}
