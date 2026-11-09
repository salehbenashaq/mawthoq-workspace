<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum UserType: string
{
    use HasValues;

    case Individual = 'individual';

    case ShopOwner = 'shop_owner';

    case AuthorityAdmin = 'authority_admin';

    /**
     * Account types a visitor is allowed to self-register with. Authority
     * accounts are created administratively only, never through the public
     * registration endpoint.
     *
     * @return array<int, self>
     */
    public static function selfRegistrable(): array
    {
        return [self::Individual, self::ShopOwner];
    }

    public function isAuthorityAdmin(): bool
    {
        return $this === self::AuthorityAdmin;
    }
}
