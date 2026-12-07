<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Contracts;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyAccount;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;

/**
 * Interface for mobile money balance inquiry service.
 *
 * Provides unified balance checking across multiple providers.
 */
interface MobileMoneyBalanceServiceInterface
{
    /**
     * Get wallet balance for a phone number.
     *
     * @throws MobileMoneyProviderException
     */
    public function getBalance(string $phoneNumber, ?AfricanCurrency $currency = null): MobileMoneyAccount;

    /**
     * Get balance from a specific provider.
     *
     * @throws MobileMoneyProviderException
     */
    public function getBalanceFromProvider(string $phoneNumber, AfricanMobileMoneyProvider $provider, ?AfricanCurrency $currency = null): MobileMoneyAccount;

    /**
     * Get balances from all providers for a phone number.
     *
     * @return array<MobileMoneyAccount>
     * @throws MobileMoneyProviderException
     */
    public function getAllBalances(string $phoneNumber): array;

    /**
     * Check if a phone number has sufficient balance.
     *
     * @throws MobileMoneyProviderException
     */
    public function hasSufficientBalance(string $phoneNumber, int $amount, AfricanCurrency $currency): bool;

    /**
     * Get balance history for a phone number.
     *
     * @param array<string, mixed> $filters Date range, provider, etc.
     * @return array<MobileMoneyAccount>
     * @throws MobileMoneyProviderException
     */
    public function getBalanceHistory(string $phoneNumber, array $filters = []): array;

    /**
     * Get available balance (excluding holds/pending).
     *
     * @throws MobileMoneyProviderException
     */
    public function getAvailableBalance(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get pending balance (held funds).
     *
     * @throws MobileMoneyProviderException
     */
    public function getPendingBalance(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get reserved balance (locked for pending transactions).
     *
     * @throws MobileMoneyProviderException
     */
    public function getReservedBalance(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get savings balance (if provider supports savings products).
     *
     * @throws MobileMoneyProviderException
     */
    public function getSavingsBalance(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get loan balance (outstanding loans).
     *
     * @throws MobileMoneyProviderException
     */
    public function getLoanBalance(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get credit limit (overdraft/credit facility).
     *
     * @throws MobileMoneyProviderException
     */
    public function getCreditLimit(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get used credit.
     *
     * @throws MobileMoneyProviderException
     */
    public function getUsedCredit(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Get available credit.
     *
     * @throws MobileMoneyProviderException
     */
    public function getAvailableCredit(string $phoneNumber, AfricanCurrency $currency): int;

    /**
     * Refresh balance from provider (force update).
     *
     * @throws MobileMoneyProviderException
     */
    public function refreshBalance(string $phoneNumber, ?AfricanMobileMoneyProvider $provider = null): MobileMoneyAccount;

    /**
     * Set up balance notifications (low balance alerts).
     *
     * @param array<string, mixed> $config {
     *     @var int $threshold Amount in minor units
     *     @var string $notificationType (email, sms, push, webhook)
     *     @var string $target Notification target
     * }
     * @return bool
     */
    public function setupBalanceNotifications(string $phoneNumber, array $config): bool;

    /**
     * Get balance alerts for a phone number.
     *
     * @return array<array<string, mixed>>
     */
    public function getBalanceAlerts(string $phoneNumber): array;

    /**
     * Detect currency from phone number/provider.
     */
    public function detectCurrency(string $phoneNumber, ?AfricanMobileMoneyProvider $provider = null): AfricanCurrency;
}