<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;

/**
 * Exception for validation errors.
 */
class MobileMoneyValidationException extends MobileMoneyProviderException
{
    /** @var array<string, string> */
    public readonly array $errors;

    public function __construct(
        string $message = 'Validation failed',
        int $code = 422,
        ?\Throwable $previous = null,
        array $errors = [],
        public readonly ?AfricanMobileMoneyProvider $provider = null,
    ) {
        $this->errors = $errors;
        parent::__construct($message, $code, $previous);
    }

    public static function phoneNumberInvalid(string $phoneNumber, ?AfricanMobileMoneyProvider $provider = null): self
    {
        return new self(
            message: "Invalid phone number format: $phoneNumber",
            code: 422,
            errors: ['phone_number' => "Invalid phone number format: $phoneNumber"],
            provider: $provider,
        );
    }

    public static function phoneNumberNotSupported(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Phone number not supported by {$provider->label()}: $phoneNumber",
            code: 422,
            errors: ['phone_number' => "Phone number not supported by {$provider->label()}"],
            provider: $provider,
        );
    }

    public static function currencyNotSupported(AfricanCurrency $currency, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Currency {$currency->name()} not supported by {$provider->label()}",
            code: 422,
            errors: ['currency' => "Currency {$currency->name()} not supported by {$provider->label()}"],
            provider: $provider,
        );
    }

    public static function transactionTypeNotSupported(string $type, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "Transaction type not supported by {$provider->label()}: $type",
            code: 422,
            errors: ['type' => "Transaction type not supported by {$provider->label()}"],
            provider: $provider,
        );
    }

    public static function amountTooLow(int $amount, int $minimum, AfricanCurrency $currency): self
    {
        return new self(
            message: "Amount too low. Minimum: {$currency->symbol()} " . number_format($minimum / (10 ** $currency->precision()), $currency->precision()),
            code: 422,
            errors: ['amount' => "Amount must be at least {$currency->symbol()} " . number_format($minimum / (10 ** $currency->precision()), $currency->precision())],
        );
    }

    public static function amountTooHigh(int $amount, int $maximum, AfricanCurrency $currency): self
    {
        return new self(
            message: "Amount too high. Maximum: {$currency->symbol()} " . number_format($maximum / (10 ** $currency->precision()), $currency->precision()),
            code: 422,
            errors: ['amount' => "Amount must not exceed {$currency->symbol()} " . number_format($maximum / (10 ** $currency->precision()), $currency->precision())],
        );
    }

    public static function missingRequiredField(string $field): self
    {
        return new self(
            message: "Missing required field: $field",
            code: 422,
            errors: [$field => "This field is required"],
        );
    }

    public static function invalidFieldFormat(string $field, string $expectedFormat): self
    {
        return new self(
            message: "Invalid format for $field. Expected: $expectedFormat",
            code: 422,
            errors: [$field => "Invalid format. Expected: $expectedFormat"],
        );
    }

    public static function invalidReference(string $reference): self
    {
        return new self(
            message: "Invalid transaction reference format: $reference",
            code: 422,
            errors: ['reference' => "Invalid reference format"],
        );
    }

    public static function fromArray(array $errors): self
    {
        return new self(
            message: 'Validation failed',
            code: 422,
            errors: $errors,
        );
    }

    /**
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}