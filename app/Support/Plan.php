<?php

namespace App\Support;

use App\Models\BusinessSetup;

/**
 * Which plan the current business is on (business_setup.plan: core | business).
 * Plans are set by the platform (billing), never from the business's own settings form.
 */
class Plan
{
    public const CORE = 'core';
    public const BUSINESS = 'business';

    public static function current(): string
    {
        $businessId = CurrentBusiness::id();
        if ($businessId === null || $businessId === CurrentBusiness::platform()) {
            return self::BUSINESS;
        }
        if ($businessId === CurrentBusiness::NONE) {
            return self::CORE;
        }

        return BusinessSetup::current()->plan ?: self::BUSINESS;
    }

    /** Stock management is a Business plan feature. */
    public static function hasStock(): bool
    {
        return self::current() === self::BUSINESS;
    }
}
