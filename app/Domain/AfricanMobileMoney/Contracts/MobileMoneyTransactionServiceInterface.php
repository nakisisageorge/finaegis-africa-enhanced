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
 * Interface for mobile money transaction orchestration service.
 *
 * This service coordinates transactions across multiple providers,
 * handles routing, retries, and provides a unified API.
 */
interface MobileMoneyTransactionServiceInterface
{
    /**
     * Send money to a mobile money wallet.
     *
     * @param array<string, mixed> $data {
     *     @var string $phoneNumber Recipient phone number (international format)
     *     @var int $amount Amount in minor currency units
     *     @var AfricanCurrency $currency Currency
     *     @var string $reference Transaction reference
     *     @var string|null $description Optional description
     *     @var MobileMoneyTransactionType $type Transaction type
     *     @var array<string, mixed> $metadata Additional metadata
     * }
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function sendMoney(array $data): MobileMoneyTransaction;

    /**
     * Receive money from a mobile money wallet (cash out / withdrawal).
     *
     * @param array<string, mixed> $data
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function receiveMoney(array $data): MobileMoneyTransaction;

    /**
     * Transfer between two mobile money wallets (P2P).
     *
     * @param array<string, mixed> $data {
     *     @var string $senderPhone Sender phone number
     *     @var string $recipientPhone Recipient phone number
     *     @var int $amount Amount in minor currency units
     *     @var AfricanCurrency $currency Currency
     *     @var string $reference Transaction reference
     * }
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function transferMoney(array $data): MobileMoneyTransaction;

    /**
     * Pay a merchant.
     *
     * @param array<string, mixed> $data {
     *     @var string $phoneNumber Customer phone number
     *     @var string $merchantId Merchant identifier
     *     @var int $amount Amount in minor currency units
     *     @var AfricanCurrency $currency Currency
     *     @var string $reference Transaction reference
     *     @var string|null $description Optional description
     * }
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function payMerchant(array $data): MobileMoneyTransaction;

    /**
     * Pay a bill (utilities, airtime, TV, etc.).
     *
     * @param array<string, mixed> $data {
     *     @var string $phoneNumber Customer phone number
     *     @var string $billerCode Biller code
     *     @var string $accountNumber Customer account number with biller
     *     @var int $amount Amount in minor currency units
     *     @var AfricanCurrency $currency Currency
     *     @var string $reference Transaction reference
     * }
     * @return MobileMoneyTransaction
     * @throws MobileMoneyProviderException
     */
    public function payBill(array $data): MobileMoneyTransaction;

    /**
     * Get transaction by ID.
     *
     * @throws MobileMoneyProviderException
     */
    public function getTransaction(string $transactionId): MobileMoneyTransaction;

    /**
     * Get transaction status.
     *
     * @throws MobileMoneyProviderException
     */
    public function getTransactionStatus(string $transactionId): MobileMoneyTransactionStatus;

    /**
     * Get transaction history for a phone number.
     *
     * @param array<string, mixed> $filters Optional filters (date range, type, status)
     * @return array<MobileMoneyTransaction>
     * @throws MobileMoneyProviderException
     */
    public function getTransactionHistory(string $phoneNumber, array $filters = []): array;

    /**
     * Estimate fees for a transaction.
     *
     * @throws MobileMoneyProviderException
     */
    public function estimateFees(MobileMoneyFeeEstimate $estimate): MobileMoneyFeeEstimate;

    /**
     * Get wallet balance.
     *
     * @throws MobileMoneyProviderException
     */
    public function getBalance(string $phoneNumber, ?AfricanCurrency $currency = null): MobileMoneyAccount;

    /**
     * Detect provider from phone number.
     */
    public function detectProvider(string $phoneNumber): ?AfricanMobileMoneyProvider;

    /**
     * Get all available providers for a currency/country.
     *
     * @return array<AfricanMobileMoneyProvider>
     */
    public function getAvailableProviders(?AfricanCurrency $currency = null, ?string $countryCode = null): array;

    /**
     * Check if a transaction can be retried.
     */
    public function canRetry(string $transactionId): bool;

    /**
     * Retry a failed transaction.
     *
     * @throws MobileMoneyProviderException
     */
    public function retryTransaction(string $transactionId): MobileMoneyTransaction;

    /**
     * Refund a completed transaction.
     *
     * @throws MobileMoneyProviderException
     */
    public function refundTransaction(string $transactionId, ?int $amount = null, ?string $reason = null): MobileMoneyTransaction;

    /**
     * Reverse a transaction (for failed/duplicate transactions).
     *
     * @throws MobileMoneyProviderException
     */
    public function reverseTransaction(string $transactionId, string $reason): MobileMoneyTransaction;

    /**
     * Get transaction limits for a phone number (based on KYC tier).
     *
     * @return array<string, int> { daily_limit, monthly_limit, max_balance, max_per_transaction }
     * @throws MobileMoneyProviderException
     */
    public function getTransactionLimits(string $phoneNumber): array;

    /**
     * Validate transaction data before submission.
     *
     * @return array<string, string> Validation errors (empty if valid)
     */
    public function validateTransactionData(array $data): array;

    /**
     * Bulk disbursement (salary, government payments, etc.).
     *
     * @param array<array<string, mixed>> $recipients Array of recipient data
     * @return array<MobileMoneyTransaction>
     * @throws MobileMoneyProviderException
     */
    public function bulkDisburse(array $recipients): array;

    /**
     * Get supported billers for a country.
     *
     * @return array<array<string, mixed>>
     */
    public function getBillers(string $countryCode): array;

    /**
     * Validate biller account number.
     *
     * @return array{valid: bool, account_name?: string, error?: string}
     */
    public function validateBillerAccount(string $billerCode, string $accountNumber): array;
}