<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;

/**
 * Exception for KYC-related errors.
 */
class MobileMoneyKYCException extends MobileMoneyProviderException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?string $phoneNumber = null,
        public readonly ?AfricanMobileMoneyProvider $provider = null,
        public readonly ?MobileMoneyKYCTier $tier = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function kycRequired(string $phoneNumber, AfricanMobileMoneyProvider $provider, MobileMoneyKYCTier $requiredTier): self
    {
        return new self(
            message: "KYC required for this transaction. Required tier: {$requiredTier->label()}",
            code: 403,
            phoneNumber: $phoneNumber,
            provider: $provider,
            tier: $requiredTier,
        );
    }

    public static function kycPending(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "KYC verification is pending for $phoneNumber",
            code: 425,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function kycRejected(string $phoneNumber, string $reason, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "KYC rejected: $reason",
            code: 403,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function kycExpired(string $phoneNumber, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "KYC has expired for $phoneNumber. Re-verification required.",
            code: 401,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function kycRevoked(string $phoneNumber, string $reason, AfricanMobileMoneyProvider $provider): self
    {
        return new self(
            message: "KYC revoked: $reason",
            code: 403,
            phoneNumber: $phoneNumber,
            provider: $provider,
        );
    }

    public static function invalidDocument(string $documentType, string $reason): self
    {
        return new self(
            message: "Invalid $documentType document: $reason",
            code: 400,
        );
    }

    public static function documentExpired(string $documentType): self
    {
        return new self(
            message: "$documentType document has expired",
            code: 400,
        );
    }

    public static function faceMatchFailed(float $confidence): self
    {
        return new self(
            message: "Face match failed. Confidence: " . round($confidence * 100, 1) . "%",
            code: 400,
        );
    }

    public static function sanctionsMatch(string $name): self
    {
        return new self(
            message: "Sanctions screening match for $name. Transaction blocked.",
            code: 403,
        );
    }

    public static function pepMatch(string $name): self
    {
        return new self(
            message: "PEP (Politically Exposed Person) match for $name. Enhanced due diligence required.",
            code: 403,
        );
    }

    public static function tierUpgradeNotAllowed(MobileMoneyKYCTier $current, MobileMoneyKYCTier $target): self
    {
        return new self(
            message: "Cannot upgrade from {$current->label()} to {$target->label()}. Missing requirements.",
            code: 403,
            tier: $target,
        );
    }

    public static function missingRequirement(string $requirement, MobileMoneyKYCTier $tier): self
    {
        return new self(
            message: "Missing requirement for {$tier->label()}: $requirement",
            code: 400,
            tier: $tier,
        );
    }
}