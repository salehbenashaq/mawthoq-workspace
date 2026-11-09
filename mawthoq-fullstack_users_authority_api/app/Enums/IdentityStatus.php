<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Chapter 4.1: every self-registered account must prove its identity with a
 * national ID, iqama or passport. The document and the typed number are
 * reviewed together by the authority, so the status is explicit rather than a
 * single boolean.
 */
enum IdentityStatus: string
{
    use HasValues;

    /** No document has been uploaded yet. */
    case Unsubmitted = 'unsubmitted';

    /** Document and number received, waiting for a human review. */
    case Pending = 'pending';

    /** The reviewer confirmed the number matches the document. */
    case Verified = 'verified';

    /** The document was unreadable, expired or the number did not match. */
    case Rejected = 'rejected';

    public function isVerified(): bool
    {
        return $this === self::Verified;
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }
}
