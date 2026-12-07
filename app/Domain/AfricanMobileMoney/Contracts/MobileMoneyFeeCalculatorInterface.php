<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Contracts;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyFeeEstimate;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;

/**
 * Interface for mobile money fee calculation service.
 *
 * Calculates fees for transactions across different providers,
 * considering transaction type, amount, KYC tier, and promotions.
 */
interface MobileMoneyFeeCalculatorInterface
{
    /**
     * Calculate fees for a transaction.
     *
     * @param MobileMoneyFeeEstimate $estimate Fee estimate with transaction details
     * @return MobileMoneyFeeEstimate Updated estimate with calculated fees
     * @throws MobileMoneyProviderException
     */
    public function calculate(MobileMoneyFeeEstimate $estimate): MobileMoneyFeeEstimate;

    /**
     * Calculate fees for a specific provider.
     *
     * @param array<string, mixed> $params {
     *     @var AfricanMobileMoneyProvider $provider
     *     @var int $amount Amount in minor currency units
     *     @var AfricanCurrency $currency
     *     @var MobileMoneyTransactionType $type
     *     @var MobileMoneyKYCTier $kycTier
     *     @var bool $isCrossBorder
     *     @var string|null $recipientPhone
     * }
     * @return MobileMoneyFeeEstimate
     * @throws MobileMoneyProviderException
     */
    public function calculateForProvider(array $params): MobileMoneyFeeEstimate;

    /**
     * Compare fees across all available providers for a transaction.
     *
     * @param array<string, mixed> $params {
     *     @var int $amount
     *     @var AfricanCurrency $currency
     *     @var MobileMoneyTransactionType $type
     *     @var MobileMoneyKYCTier $kycTier
     *     @var string|null $senderPhone
     *     @var string|null $recipientPhone
     * }
     * @return array<MobileMoneyFeeEstimate> Sorted by total cost (cheapest first)
     * @throws MobileMoneyProviderException
     */
    public function compareProviders(array $params): array;

    /**
     * Get fee breakdown for a provider.
     *
     * @return array<string, mixed> Detailed breakdown
     */
    public function getFeeBreakdown(AfricanMobileMoneyProvider $provider, int $amount, AfricanCurrency $currency, MobileMoneyTransactionType $type, MobileMoneyKYCTier $kycTier): array;

    /**
     * Check if a provider has promotional pricing.
     *
     * @return array<string, mixed>|null Promotion details or null
     */
    public function getPromotion(AfricanMobileMoneyProvider $provider, MobileMoneyTransactionType $type): ?array;

    /**
     * Calculate cross-border remittance fees.
     *
     * @param array<string, mixed> $params {
     *     @var AfricanMobileMoneyProvider $senderProvider
     *     @var AfricanMobileMoneyProvider|null $recipientProvider
     *     @var int $amount
     *     @var AfricanCurrency $senderCurrency
     *     @var AfricanCurrency $recipientCurrency
     *     @var MobileMoneyKYCTier $senderKYCTier
     * }
     * @return MobileMoneyFeeEstimate
     * @throws MobileMoneyProviderException
     */
    public function calculateCrossBorder(array $params): MobileMoneyFeeEstimate;

    /**
     * Get minimum fee for a provider.
     */
    public function getMinFee(AfricanMobileMoneyProvider $provider, AfricanCurrency $currency): int;

    /**
     * Get maximum fee for a provider.
     */
    public function getMaxFee(AfricanMobileMoneyProvider $provider, AfricanCurrency $currency): int;

    /**
     * Get fee percentage for a provider and transaction type.
     */
    public function getFeePercent(AfricanMobileMoneyProvider $provider, MobileMoneyTransactionType $type, MobileMoneyKYCTier $kycTier): float;

    /**
     * Get fixed fee for a provider and transaction type.
     */
    public function getFixedFee(AfricanMobileMoneyProvider $provider, MobileMoneyTransactionType $type, AfricanCurrency $currency): int;

    /**
     * Check if amount is within fee-free threshold.
     */
    public function isFeeFree(AfricanMobileMoneyProvider $provider, int $amount, AfricanCurrency $currency, MobileMoneyTransactionType $type): bool;

    /**
     * Get fee-free threshold for a provider.
     */
    public function getFeeFreeThreshold(AfricanMobileMoneyProvider $provider, AfricanCurrency $currency, MobileMoneyTransactionType $type): int;

    /**
     * Calculate agent commission (for cash-in/cash-out agents).
     *
     * @return array<string, int> { agent_commission, platform_fee, total_fee }
     */
    public function calculateAgentCommission(AfricanMobileMoneyProvider $provider, int $amount, AfricanCurrency $currency, MobileMoneyTransactionType $type): array;

    /**
     * Get fee schedule for a provider.
     *
     * @return array<string, mixed> Fee schedule tiers
     */
    public function getFeeSchedule(AfricanMobileMoneyProvider $provider, AfricanCurrency $currency): array;

    /**
     * Estimate total cost including exchange rate (for cross-border).
     *
     * @return array<string, mixed> { send_amount, receive_amount, exchange_rate, total_fees, fee_breakdown }
     */
    public function estimateTotalCost(array $params): array;
}