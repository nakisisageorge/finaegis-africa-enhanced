<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * Mobile money transaction status.
 */
enum MobileMoneyTransactionStatus: string
{
    case PENDING = 'pending';
    case INITIATED = 'initiated';
    case PROCESSING = 'processing';
    case AUTHORIZED = 'authorized';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case EXPIRED = 'expired';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
    case REVERSED = 'reversed';
    case DISPUTED = 'disputed';
    case ON_HOLD = 'on_hold';
    case AWAITING_KYC = 'awaiting_kyc';
    case KYC_REJECTED = 'kyc_rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::INITIATED => 'Initiated',
            self::PROCESSING => 'Processing',
            self::AUTHORIZED => 'Authorized',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
            self::EXPIRED => 'Expired',
            self::CANCELLED => 'Cancelled',
            self::REFUNDED => 'Refunded',
            self::REVERSED => 'Reversed',
            self::DISPUTED => 'Disputed',
            self::ON_HOLD => 'On Hold',
            self::AWAITING_KYC => 'Awaiting KYC',
            self::KYC_REJECTED => 'KYC Rejected',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::COMPLETED,
            self::FAILED,
            self::EXPIRED,
            self::CANCELLED,
            self::REFUNDED,
            self::REVERSED,
        ], true);
    }

    public function isSuccessful(): bool
    {
        return $this === self::COMPLETED;
    }

    public function isFailed(): bool
    {
        return in_array($this, [
            self::FAILED,
            self::EXPIRED,
            self::CANCELLED,
            self::KYC_REJECTED,
        ], true);
    }

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}