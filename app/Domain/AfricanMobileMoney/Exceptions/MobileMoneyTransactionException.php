<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;

/**
 * Exception for transaction-related errors.
 */
class MobileMoneyTransactionException extends MobileMoneyProviderException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?string $transactionId = null,
        public readonly ?AfricanMobileMoneyProvider $provider = null,
        public readonly ?MobileMoneyTransactionStatus $status = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function transactionNotFound(string $transactionId, ?AfricanMobileMoneyProvider $provider = null): self
    {
        return new self(
            message: "Transaction not found: $transactionId",
            code: 404,
            transactionId: $transactionId,
            provider: $provider,
        );
    }

    public static function transactionFailed(string $transactionId, string $reason, ?AfricanMobileMoneyProvider $provider = null): self
    {
        return new self(
            message: "Transaction failed: $reason",
            code: 400,
            transactionId: $transactionId,
            provider: $provider,
            status: MobileMoneyTransactionStatus::FAILED,
        );
    }

    public static function transactionExpired(string $transactionId, ?AfricanMobileMoneyProvider $provider = null): self
    {
        return new self(
            message: "Transaction expired: $transactionId",
            code: 408,
            transactionId: $transactionId,
            provider: $provider,
            status: MobileMoneyTransactionStatus::EXPIRED,
        );
    }

    public static function invalidStateTransition(string $transactionId, MobileMoneyTransactionStatus $currentStatus, string $targetStatus): self
    {
        return new self(
            message: "Invalid state transition from $currentStatus->value to $targetStatus",
            code: 409,
            transactionId: $transactionId,
            status: $currentStatus,
        );
    }

    public static function insufficientBalance(string $transactionId, int $required, int $available): self
    {
        return new self(
            message: "Insufficient balance. Required: $required, Available: $available",
            code: 402,
            transactionId: $transactionId,
        );
    }

    public static function limitExceeded(string $transactionId, string $limitType, int $limit, int $attempted): self
    {
        return new self(
            message: "$limitType limit exceeded. Limit: $limit, Attempted: $attempted",
            code: 429,
            transactionId: $transactionId,
        );
    }

    public static function invalidAmount(int $amount, int $min, int $max): self
    {
        return new self(
            message: "Invalid amount: $amount. Must be between $min and $max",
            code: 400,
        );
    }

    public static function duplicateTransaction(string $reference): self
    {
        return new self(
            message: "Duplicate transaction reference: $reference",
            code: 409,
        );
    }

    public static function providerUnavailable(AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Provider {$provider->label()} is currently unavailable",
            code: 503,
            provider: $provider,
        );
    }
}