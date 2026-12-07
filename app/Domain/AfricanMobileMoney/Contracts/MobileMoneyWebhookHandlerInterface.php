<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Contracts;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyTransaction;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyKYCProfile;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;

/**
 * Interface for handling mobile money provider webhooks.
 *
 * Each provider has different webhook formats and events.
 * This interface standardizes webhook processing across providers.
 */
interface MobileMoneyWebhookHandlerInterface
{
    /**
     * Get the provider this handler is for.
     */
    public function provider(): AfricanMobileMoneyProvider;

    /**
     * Process an incoming webhook payload.
     *
     * @param array<string, mixed> $payload Raw webhook payload
     * @param array<string, string> $headers HTTP headers
     * @return MobileMoneyTransaction|MobileMoneyKYCProfile|null
     * @throws MobileMoneyProviderException
     */
    public function handle(array $payload, array $headers = []): MobileMoneyTransaction|MobileMoneyKYCProfile|null;

    /**
     * Verify the webhook signature.
     *
     * @param string $payload Raw request body
     * @param array<string, string> $headers HTTP headers
     * @return bool
     */
    public function verifySignature(string $payload, array $headers): bool;

    /**
     * Get the webhook event type from payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null
     */
    public function getEventType(array $payload): ?string;

    /**
     * Get supported event types for this provider.
     *
     * @return array<string>
     */
    public function getSupportedEvents(): array;

    /**
     * Extract transaction ID from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null
     */
    public function extractTransactionId(array $payload): ?string;

    /**
     * Extract phone number from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null
     */
    public function extractPhoneNumber(array $payload): ?string;

    /**
     * Extract amount from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return int|null Amount in minor currency units
     */
    public function extractAmount(array $payload): ?int;

    /**
     * Extract currency from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null ISO 4217 currency code
     */
    public function extractCurrency(array $payload): ?string;

    /**
     * Extract status from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null
     */
    public function extractStatus(array $payload): ?string;

    /**
     * Extract reference from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return string|null
     */
    public function extractReference(array $payload): ?string;

    /**
     * Extract fees from webhook payload.
     *
     * @param array<string, mixed> $payload
     * @return int|null Fees in minor currency units
     */
    public function extractFees(array $payload): ?int;

    /**
     * Convert provider-specific status to standard status.
     *
     * @param string $providerStatus
     * @return \App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus
     */
    public function mapStatus(string $providerStatus): \App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;

    /**
     * Convert provider-specific transaction type to standard type.
     *
     * @param string $providerType
     * @return \App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType
     */
    public function mapTransactionType(string $providerType): \App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;

    /**
     * Check if webhook is a test/sandbox event.
     *
     * @param array<string, mixed> $payload
     * @return bool
     */
    public function isTestEvent(array $payload): bool;

    /**
     * Get webhook endpoint path for this provider.
     */
    public function getWebhookPath(): string;

    /**
     * Get required headers for signature verification.
     *
     * @return array<string>
     */
    public function getRequiredHeaders(): array;
}