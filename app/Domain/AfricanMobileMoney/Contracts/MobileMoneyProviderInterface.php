<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Contracts;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyTransaction;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyFeeEstimate;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyAccount;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyKYCProfile;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;

/**
 * Interface for mobile money provider implementations.
 *
 * Each provider (M-Pesa, MTN MoMo, Airtel Money, etc.) implements this interface
 * to provide a unified abstraction for the platform.
 */
interface MobileMoneyProviderInterface
{
    /**
     * Get the provider enum.
     */
    public function provider(): AfricanMobileMoneyProvider;

    /**
     * Check if the provider is available/healthy.
     */
    public function isAvailable(): bool;

    /**
     * Get the provider's supported currencies.
     *
     * @return array<AfricanCurrency>
     */
    public function supportedCurrencies(): array;

    /**
     * Get the provider's supported transaction types.
     *
     * @return array<MobileMoneyTransactionType>
     */
    public function supportedTransactionTypes(): array;

    /**
     * Get the provider's supported countries.
     *
     * @return array<string> ISO 3166-1 alpha-2 country codes
     */
    public function supportedCountries(): array;

    /**
     * Initiate a transaction.
     *
     * @param array<string, mixed> $data Transaction data (amount, recipient, type, etc.)
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function initiateTransaction(array $data): MobileMoneyTransaction;

    /**
     * Get transaction status.
     *
     * @throws MobileMoneyProviderException
     */
    public function getTransactionStatus(string $transactionId): MobileMoneyTransactionStatus;

    /**
     * Get full transaction details.
     *
     * @throws MobileMoneyProviderException
     */
    public function getTransaction(string $transactionId): MobileMoneyTransaction;

    /**
     * Cancel a pending transaction.
     *
     * @throws MobileMoneyProviderException
     */
    public function cancelTransaction(string $transactionId): bool;

    /**
     * Calculate fees for a transaction.
     *
     * @throws MobileMoneyProviderException
     */
    public function estimateFees(MobileMoneyFeeEstimate $estimate): MobileMoneyFeeEstimate;

    /**
     * Get account balance for a phone number.
     *
     * @throws MobileMoneyProviderException
     */
    public function getBalance(string $phoneNumber, ?AfricanCurrency $currency = null): MobileMoneyAccount;

    /**
     * Initiate KYC verification for a user.
     *
     * @param array<string, mixed> $data KYC data (ID document, selfie, etc.)
     * @throws MobileMoneyProviderException
     */
    public function initiateKYC(string $phoneNumber, array $data): MobileMoneyKYCProfile;

    /**
     * Get KYC status for a user.
     *
     * @throws MobileMoneyProviderException
     */
    public function getKYCStatus(string $phoneNumber): MobileMoneyKYCProfile;

    /**
     * Validate a phone number for this provider.
     */
    public function validatePhoneNumber(string $phoneNumber): bool;

    /**
     * Normalize a phone number to international format.
     */
    public function normalizePhoneNumber(string $phoneNumber): string;

    /**
     * Detect if a phone number belongs to this provider.
     */
    public function ownsPhoneNumber(string $phoneNumber): bool;

    /**
     * Process incoming webhook from provider.
     *
     * @param array<string, mixed> $payload Webhook payload
     * @throws MobileMoneyProviderException
     */
    public function processWebhook(array $payload): MobileMoneyTransaction;

    /**
     * Verify webhook signature.
     */
    public function verifyWebhookSignature(string $payload, string $signature, ?string $header = null): bool;

    /**
     * Get provider-specific transaction type mapping.
     *
     * @return array<string, MobileMoneyTransactionType>
     */
    public function getTransactionTypeMap(): array;

    /**
     * Get provider-specific status mapping.
     *
     * @return array<string, MobileMoneyTransactionStatus>
     */
    public function getStatusMap(): array;

    /**
     * Get minimum transaction amount.
     */
    public function getMinAmount(AfricanCurrency $currency): int;

    /**
     * Get maximum transaction amount for a KYC tier.
     */
    public function getMaxAmount(AfricanCurrency $currency, MobileMoneyKYCTier $tier): int;

    /**
     * Get daily transaction limit for a KYC tier.
     */
    public function getDailyLimit(AfricanCurrency $currency, MobileMoneyKYCTier $tier): int;

    /**
     * Get monthly transaction limit for a KYC tier.
     */
    public function getMonthlyLimit(AfricanCurrency $currency, MobileMoneyKYCTier $tier): int;

    /**
     * Get maximum wallet balance for a KYC tier.
     */
    public function getMaxWalletBalance(AfricanCurrency $currency, MobileMoneyKYCTier $tier): int;

    /**
     * Check if provider supports webhooks.
     */
    public function supportsWebhooks(): bool;

    /**
     * Get webhook endpoint URL for this provider.
     */
    public function getWebhookUrl(): string;

    /**
     * Health check for the provider API.
     *
     * @return array<string, mixed>
     */
    public function healthCheck(): array;

    /**
     * Get provider metadata (name, version, capabilities).
     *
     * @return array<string, mixed>
     */
    public function getMetadata(): array;
}