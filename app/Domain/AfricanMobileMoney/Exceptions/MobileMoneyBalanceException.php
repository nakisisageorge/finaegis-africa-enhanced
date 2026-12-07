<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;

/**
 * Exception for balance-related errors.
 */
class MobileMoneyBalanceException extends MobileMoneyProviderException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?string $phoneNumber = null,
        public readonly ?AfricanMobileMoneyProvider $provider = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function accountNotFound(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Account not found for $phoneNumber with {$provider->label()}",
            code: 404,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function accountFrozen(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Account frozen for $phoneNumber with {$provider->label()}",
            code: 403,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function accountClosed(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Account closed for $phoneNumber with {$provider->label()}",
            code: 410,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function balanceUnavailable(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Balance temporarily unavailable for $phoneNumber with {$provider->label()}",
            code: 503,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function insufficientBalance(string $phoneNumber, int $required, int $available, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Insufficient balance for $phoneNumber. Required: $required, Available: $available",
            code: 402,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function negativeBalance(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Negative balance detected for $phoneNumber with {$provider->label()}",
            code: 500,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function balanceMismatch(string $phoneNumber, int $expected, int $actual, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Balance mismatch for $phoneNumber. Expected: $expected, Actual: $actual",
            code: 500,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function creditLimitExceeded(string $phoneNumber, int $limit, int $attempted, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Credit limit exceeded for $phoneNumber. Limit: $limit, Attempted: $attempted",
            code: 402,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }
}