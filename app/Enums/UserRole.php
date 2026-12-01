<?php

namespace App\Enums;

enum UserRole: string
{
    case Donor = 'donor';
    case SuperAdmin = 'super_admin';
    case ContentManager = 'content_manager';
    case DonationOperator = 'donation_operator';
    case FinanceReviewer = 'finance_reviewer';
    case SupportAgent = 'support_agent';

    public function label(): string
    {
        return match ($this) {
            self::Donor => 'Donor',
            self::SuperAdmin => 'Super Admin',
            self::ContentManager => 'Content Manager',
            self::DonationOperator => 'Donation Operator',
            self::FinanceReviewer => 'Finance Reviewer',
            self::SupportAgent => 'Support Agent',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::Donor;
    }

    /**
     * @return list<string>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Donor => [
                'donor.dashboard.view',
                'donor.receipts.download_own',
            ],
            self::SuperAdmin => [
                'admin.dashboard.view',
                'temples.view', 'temples.create', 'temples.update', 'temples.publish', 'temples.verify', 'temples.archive',
                'campaigns.view', 'campaigns.create', 'campaigns.update', 'campaigns.publish', 'campaigns.adjust',
                'categories.manage',
                'content.manage',
                'donations.view', 'donations.resend_receipt',
                'donors.view',
                'finance.view', 'finance.reconcile', 'finance.export', 'finance.refund',
                'support.view', 'support.manage',
                'users.manage', 'roles.view',
                'audit.view', 'system.health.view',
            ],
            self::ContentManager => [
                'admin.dashboard.view',
                'temples.view', 'temples.create', 'temples.update', 'temples.publish', 'temples.archive',
                'campaigns.view', 'campaigns.create', 'campaigns.update', 'campaigns.publish',
                'categories.manage',
                'content.manage',
            ],
            self::DonationOperator => [
                'admin.dashboard.view',
                'temples.view',
                'campaigns.view',
                'donations.view', 'donations.resend_receipt',
                'donors.view',
                'support.view',
            ],
            self::FinanceReviewer => [
                'admin.dashboard.view',
                'donations.view',
                'finance.view', 'finance.reconcile', 'finance.export', 'finance.refund',
                'audit.view',
            ],
            self::SupportAgent => [
                'admin.dashboard.view',
                'donations.view_limited',
                'donations.resend_receipt',
                'donors.view_limited',
                'support.view', 'support.manage',
            ],
        };
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }
}

