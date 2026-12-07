<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * KYC tiers for African mobile money providers.
 *
 * Most African regulators define 3-4 KYC tiers with increasing limits.
 * Tier 1: Basic (phone number only) - Low limits
 * Tier 2: Semi-verified (ID + selfie) - Medium limits
 * Tier 3: Fully verified (biometric + proof of address) - High limits
 * Tier 4: Enhanced (corporate/high-value) - Highest limits
 */
enum MobileMoneyKYCTier: string
{
    case TIER_0 = 'tier_0'; // Unregistered / Anonymous (very limited)
    case TIER_1 = 'tier_1'; // Basic registration (phone + name)
    case TIER_2 = 'tier_2'; // Verified (ID document + selfie)
    case TIER_3 = 'tier_3'; // Fully verified (biometric + address + source of funds)
    case TIER_4 = 'tier_4'; // Enhanced / Corporate (full due diligence)

    public function label(): string
    {
        return match ($this) {
            self::TIER_0 => 'Tier 0 (Unregistered)',
            self::TIER_1 => 'Tier 1 (Basic)',
            self::TIER_2 => 'Tier 2 (Verified)',
            self::TIER_3 => 'Tier 3 (Fully Verified)',
            self::TIER_4 => 'Tier 4 (Enhanced/Corporate)',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::TIER_0 => 'Anonymous user, phone number only. Very low limits, no P2P.',
            self::TIER_1 => 'Registered with phone number and name. Basic limits.',
            self::TIER_2 => 'Identity verified with government ID and selfie. Medium limits.',
            self::TIER_3 => 'Full KYC with biometric, proof of address, source of funds. High limits.',
            self::TIER_4 => 'Enhanced due diligence for corporates/high-value. Highest limits.',
        };
    }

    public function maxDailyTransactionLimit(int $currencyMinorUnit = 100): int
    {
        // Base limits in minor currency units (cents/kobo/etc.)
        // These are typical values - actual limits vary by provider and country
        return match ($this) {
            self::TIER_0 => 10_000 * $currencyMinorUnit,      // ~$10-50 equivalent
            self::TIER_1 => 100_000 * $currencyMinorUnit,     // ~$100-500 equivalent
            self::TIER_2 => 1_000_000 * $currencyMinorUnit,   // ~$1,000-5,000 equivalent
            self::TIER_3 => 10_000_000 * $currencyMinorUnit,  // ~$10,000-50,000 equivalent
            self::TIER_4 => 100_000_000 * $currencyMinorUnit, // ~$100,000+ equivalent
        };
    }

    public function maxMonthlyTransactionLimit(int $currencyMinorUnit = 100): int
    {
        return match ($this) {
            self::TIER_0 => 50_000 * $currencyMinorUnit,
            self::TIER_1 => 500_000 * $currencyMinorUnit,
            self::TIER_2 => 5_000_000 * $currencyMinorUnit,
            self::TIER_3 => 50_000_000 * $currencyMinorUnit,
            self::TIER_4 => 500_000_000 * $currencyMinorUnit,
        };
    }

    public function maxWalletBalance(int $currencyMinorUnit = 100): int
    {
        return match ($this) {
            self::TIER_0 => 20_000 * $currencyMinorUnit,
            self::TIER_1 => 200_000 * $currencyMinorUnit,
            self::TIER_2 => 2_000_000 * $currencyMinorUnit,
            self::TIER_3 => 20_000_000 * $currencyMinorUnit,
            self::TIER_4 => 200_000_000 * $currencyMinorUnit,
        };
    }

    public function allowsP2P(): bool
    {
        return $this !== self::TIER_0;
    }

    public function allowsMerchantPayments(): bool
    {
        return $this !== self::TIER_0;
    }

    public function allowsInternationalRemittance(): bool
    {
        return in_array($this, [self::TIER_2, self::TIER_3, self::TIER_4], true);
    }

    public function allowsBankTransfers(): bool
    {
        return in_array($this, [self::TIER_2, self::TIER_3, self::TIER_4], true);
    }

    public function requiresBiometric(): bool
    {
        return in_array($this, [self::TIER_3, self::TIER_4], true);
    }

    public function requiresProofOfAddress(): bool
    {
        return in_array($this, [self::TIER_3, self::TIER_4], true);
    }

    public function requiresSourceOfFunds(): bool
    {
        return $this === self::TIER_4;
    }

    public function requiredDocuments(): array
    {
        return match ($this) {
            self::TIER_0 => [],
            self::TIER_1 => ['phone_number', 'full_name'],
            self::TIER_2 => ['phone_number', 'full_name', 'government_id', 'selfie'],
            self::TIER_3 => ['phone_number', 'full_name', 'government_id', 'selfie', 'biometric', 'proof_of_address'],
            self::TIER_4 => ['phone_number', 'full_name', 'government_id', 'selfie', 'biometric', 'proof_of_address', 'source_of_funds', 'business_registration', 'tax_certificate'],
        };
    }

    /**
     * Get KYC tier by provider-specific tier name.
     *
     * Different providers use different naming conventions.
     */
    public static function fromProviderTier(string $providerTier): self
    {
        $normalized = strtolower($providerTier);

        return match (true) {
            str_contains($normalized, 'tier 0') || str_contains($normalized, 'unregistered') || str_contains($normalized, 'anonymous') => self::TIER_0,
            str_contains($normalized, 'tier 1') || str_contains($normalized, 'basic') || str_contains($normalized, 'starter') || str_contains($normalized, 'level 1') => self::TIER_1,
            str_contains($normalized, 'tier 2') || str_contains($normalized, 'verified') || str_contains($normalized, 'silver') || str_contains($normalized, 'level 2') => self::TIER_2,
            str_contains($normalized, 'tier 3') || str_contains($normalized, 'full') || str_contains($normalized, 'gold') || str_contains($normalized, 'level 3') => self::TIER_3,
            str_contains($normalized, 'tier 4') || str_contains($normalized, 'enhanced') || str_contains($normalized, 'corporate') || str_contains($normalized, 'platinum') || str_contains($normalized, 'level 4') => self::TIER_4,
            default => self::TIER_1,
        };
    }

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}