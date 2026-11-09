<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Arabic display labels shared by the web views, so the same status is never
 * named differently on two screens.
 */
final class Labels
{
    public static function status(string $status): string
    {
        return match ($status) {
            'clean' => 'سجل نظيف',
            'stolen' => 'مسروق',
            'pending_transfer' => 'نقل ملكية معلق',
            'pending' => 'قيد التعليق',
            'completed' => 'مكتملة',
            'cancelled' => 'ملغاة',
            'disputed' => 'قيد النزاع',
            'active' => 'بلاغ نشط',
            'resolved' => 'مؤكد',
            'rejected' => 'مرفوض',
            'approved' => 'معتمد',
            'unregistered' => 'غير مسجل',
            default => $status,
        };
    }

    public static function userType(string $type): string
    {
        return match ($type) {
            'shop_owner' => 'حساب محل',
            'authority_admin' => 'جهة مختصة',
            default => 'حساب فرد',
        };
    }

    public static function identity(string $status): string
    {
        return match ($status) {
            'verified' => 'هوية موثّقة',
            'pending' => 'هوية قيد المراجعة',
            'rejected' => 'هوية مرفوضة',
            default => 'لم تُرفع الهوية',
        };
    }

    public static function identityType(?string $type): string
    {
        return match ($type) {
            'iqama' => 'إقامة',
            'passport' => 'جواز سفر',
            'national_id' => 'هوية وطنية',
            default => 'غير محدد',
        };
    }

    public static function lookupTone(string $status): string
    {
        return match ($status) {
            'clean' => 'ok',
            'stolen' => 'danger',
            'pending_transfer' => 'warn',
            default => 'neutral',
        };
    }
}
