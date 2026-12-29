<?php

namespace App\Support;

use App\Models\CompanyClient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

/**
 * Subscription expiry rules shared by the web app and the mobile API.
 *
 * Dates are compared as calendar days: a subscription is still valid on its
 * end date and counts as expired from the following day.
 */
class SubscriptionAlert
{
    // Apollo's own company; the only mobile login that may see other companies' expiry.
    public const APOLLO_COMPANY_ID = 5;

    public const WARNING_DAYS = 30;

    /**
     * Alert for a company whose subscription ends within the next 30 days or has
     * already expired, or null when there is nothing to show.
     */
    public static function warningFor($companyId): ?array
    {
        $endDate = CompanyClient::where('company_id', $companyId)->value('subscription_end_date');

        if (!$endDate) {
            return null;
        }

        $expiry = Carbon::parse($endDate)->startOfDay();
        $remainingDays = (int) today()->diffInDays($expiry, false);

        if ($remainingDays > self::WARNING_DAYS) {
            return null;
        }

        $expiryDate = $expiry->format('d-m-Y');

        if ($remainingDays < 0) {
            $daysAgo = abs($remainingDays);

            return [
                'is_expired'     => true,
                'expiry_date'    => $expiryDate,
                'remaining_days' => 0,
                'message'        => "Your subscription expired on {$expiryDate} ({$daysAgo} "
                    . ($daysAgo === 1 ? 'day' : 'days') . ' ago). Please renew your subscription.',
            ];
        }

        $remainingText = $remainingDays === 0
            ? 'It expires today.'
            : $remainingDays . ' ' . ($remainingDays === 1 ? 'day' : 'days') . ' remaining.';

        return [
            'is_expired'     => false,
            'expiry_date'    => $expiryDate,
            'remaining_days' => $remainingDays,
            'message'        => "Your subscription will expire on {$expiryDate}. {$remainingText}",
        ];
    }

    public static function canViewExpiredCompanies($companyId): bool
    {
        return (int) $companyId === self::APOLLO_COMPANY_ID;
    }

    /**
     * Number of expired companies for the Apollo mobile login, null for every other company.
     */
    public static function expiredCountFor($companyId): ?int
    {
        return self::canViewExpiredCompanies($companyId)
            ? self::expiredCompaniesQuery()->count()
            : null;
    }

    /**
     * Expired companies, most recently expired first.
     */
    public static function expiredCompaniesQuery(): Builder
    {
        return CompanyClient::select(['company_id', 'company_name', 'subscription_end_date'])
            ->where('isDeleted', 0)
            ->where('subscription_end_date', '<', today())
            ->orderBy('subscription_end_date', 'desc')
            ->orderBy('company_id', 'desc');
    }

    public static function daysSinceExpiry($endDate): int
    {
        return (int) Carbon::parse($endDate)->startOfDay()->diffInDays(today());
    }
}
