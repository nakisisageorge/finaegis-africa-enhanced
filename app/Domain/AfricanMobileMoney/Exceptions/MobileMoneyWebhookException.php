<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;

/**
 * Exception for webhook-related errors.
 */
class MobileMoneyWebhookException extends MobileMoneyProviderException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?AfricanMobileMoneyProvider $provider = null,
        public readonly ?string $eventType = null,
        public readonly ?string $transactionId = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function invalidSignature(AfricanMobileMoneyProvider $provider, string $expected, string $received): self
    {
        return new self(
            message: "Invalid webhook signature for {$provider->label()}",
            code: 401,
            provider: $provider,
        );
    }

    public static function missingSignature(AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Missing webhook signature for {$provider->label()}",
            code: 401,
            provider: $provider,
        );
    }

    public static function invalidPayload(AfricanMobileMoneyProvider $provider, string $reason): self
    {
        return new self(
            message: "Invalid webhook payload for {$provider->label()}: $reason",
            code: 400,
            provider: $provider,
        );
    }

    public static function unknownEventType(AfricanMobileMoneyProvider $provider, string $eventType): self
    {
        return new self(
            message: "Unknown webhook event type for {$provider->label()}: $eventType",
            code: 400,
            provider: $provider,
            eventType: $eventType,
        );
    }

    public static function duplicateEvent(AfricanMobileMoneyProvider $provider, string $eventId): self
    {
        return new self(
            message: "Duplicate webhook event for {$provider->label()}: $eventId",
            code: 409,
            provider: $provider,
        );
    }

    public static function eventProcessingFailed(AfricanMobileMoneyProvider $provider, string $eventType, string $reason): self
    {
        return new self(
            message: "Failed to process {$provider->label()} webhook event $eventType: $reason",
            code: 500,
            provider: $provider,
            eventType: $eventType,
        );
    }

    public static function transactionNotFound(AfricanMobileMoneyProvider $provider, string $transactionId): self
    {
        return new self(
            message: "Transaction not found for webhook: $transactionId",
            code: 404,
            provider: $provider,
            transactionId: $transactionId,
        );
    }

    public static function testEventInProduction(AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Test/sandbox webhook event received in production for {$provider->label()}",
            code: 400,
            provider: $provider,
        );
    }
}