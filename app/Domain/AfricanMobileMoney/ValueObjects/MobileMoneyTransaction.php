<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\ValueObjects;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use Brick\Math\BigDecimal;

/**
 * Value object representing a mobile money transaction.
 */
readonly class MobileMoneyTransaction
{
    public function __construct(
        public string $id,
        public AfricanMobileMoneyProvider $provider,
        public string $reference,
        public MobileMoneyTransactionType $type,
        public MobileMoneyTransactionStatus $status,
        public string $senderPhone,
        public string $recipientPhone,
        public int $amount, // In minor currency units
        public AfricanCurrency $currency,
        public int $fees, // In minor currency units
        public int $netAmount, // Amount after fees
        public \DateTimeImmutable $initiatedAt,
        public ?\DateTimeImmutable $completedAt = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $description = null,
        public ?string $providerTransactionId = null,
        public ?string $providerReference = null,
        public ?array $metadata = null,
        public ?MobileMoneyKYCTier $senderKYCTier = null,
        public ?MobileMoneyKYCTier $recipientKYCTier = null,
        public ?string $failureReason = null,
        public ?string $failureCode = null,
        public bool $isTest = false,
    ) {}

    /**
     * Create a new pending transaction.
     */
    public static function create(
        AfricanMobileMoneyProvider $provider,
        string $reference,
        MobileMoneyTransactionType $type,
        string $senderPhone,
        string $recipientPhone,
        int $amount,
        AfricanCurrency $currency,
        int $fees,
        ?string $description = null,
        ?array $metadata = null,
        ?MobileMoneyKYCTier $senderKYCTier = null,
        ?MobileMoneyKYCTier $recipientKYCTier = null,
        bool $isTest = false,
    ): self {
        return new self(
            id: (string) \Illuminate\Support\Str::uuid(),
            provider: $provider,
            reference: $reference,
            type: $type,
            status: MobileMoneyTransactionStatus::PENDING,
            senderPhone: $senderPhone,
            recipientPhone: $recipientPhone,
            amount: $amount,
            currency: $currency,
            fees: $fees,
            netAmount: $amount - $fees,
            initiatedAt: new \DateTimeImmutable(),
            description: $description,
            metadata: $metadata,
            senderKYCTier: $senderKYCTier,
            recipientKYCTier: $recipientKYCTier,
            isTest: $isTest,
        );
    }

    /**
     * Get formatted amount with currency symbol.
     */
    public function formattedAmount(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->amount / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted fees with currency symbol.
     */
    public function formattedFees(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->fees / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted net amount with currency symbol.
     */
    public function formattedNetAmount(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->netAmount / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get amount as BigDecimal for precise calculations.
     */
    public function amountDecimal(): BigDecimal
    {
        return BigDecimal::of($this->amount)->dividedBy(10 ** $this->currency->precision(), 10);
    }

    /**
     * Check if transaction is in terminal state.
     */
    public function isTerminal(): bool
    {
        return $this->status->isTerminal();
    }

    /**
     * Check if transaction was successful.
     */
    public function isSuccessful(): bool
    {
        return $this->status->isSuccessful();
    }

    /**
     * Check if transaction failed.
     */
    public function isFailed(): bool
    {
        return $this->status->isFailed();
    }

    /**
     * Check if transaction can be retried.
     */
    public function canRetry(): bool
    {
        return $this->isFailed() && in_array($this->status, [
            MobileMoneyTransactionStatus::FAILED,
            MobileMoneyTransactionStatus::EXPIRED,
            MobileMoneyTransactionStatus::ON_HOLD,
        ], true);
    }

    /**
     * Convert to array for serialization.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider->value,
            'provider_label' => $this->provider->label(),
            'reference' => $this->reference,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'sender_phone' => $this->senderPhone,
            'recipient_phone' => $this->recipientPhone,
            'amount' => $this->amount,
            'amount_formatted' => $this->formattedAmount(),
            'currency' => $this->currency->value,
            'currency_name' => $this->currency->name(),
            'currency_symbol' => $this->currency->symbol(),
            'fees' => $this->fees,
            'fees_formatted' => $this->formattedFees(),
            'net_amount' => $this->netAmount,
            'net_amount_formatted' => $this->formattedNetAmount(),
            'initiated_at' => $this->initiatedAt->format(\DateTimeInterface::ATOM),
            'completed_at' => $this->completedAt?->format(\DateTimeInterface::ATOM),
            'expires_at' => $this->expiresAt?->format(\DateTimeInterface::ATOM),
            'description' => $this->description,
            'provider_transaction_id' => $this->providerTransactionId,
            'provider_reference' => $this->providerReference,
            'metadata' => $this->metadata,
            'sender_kyc_tier' => $this->senderKYCTier?->value,
            'recipient_kyc_tier' => $this->recipientKYCTier?->value,
            'failure_reason' => $this->failureReason,
            'failure_code' => $this->failureCode,
            'is_test' => $this->isTest,
            'is_terminal' => $this->isTerminal(),
            'is_successful' => $this->isSuccessful(),
            'can_retry' => $this->canRetry(),
        ];
    }

    /**
     * Create from array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            provider: AfricanMobileMoneyProvider::tryFrom($data['provider']) ?? throw new \InvalidArgumentException('Invalid provider'),
            reference: $data['reference'],
            type: MobileMoneyTransactionType::tryFrom($data['type']) ?? throw new \InvalidArgumentException('Invalid transaction type'),
            status: MobileMoneyTransactionStatus::tryFrom($data['status']) ?? throw new \InvalidArgumentException('Invalid transaction status'),
            senderPhone: $data['sender_phone'],
            recipientPhone: $data['recipient_phone'],
            amount: $data['amount'],
            currency: AfricanCurrency::tryFrom($data['currency']) ?? throw new \InvalidArgumentException('Invalid currency'),
            fees: $data['fees'],
            netAmount: $data['net_amount'],
            initiatedAt: new \DateTimeImmutable($data['initiated_at']),
            completedAt: isset($data['completed_at']) ? new \DateTimeImmutable($data['completed_at']) : null,
            expiresAt: isset($data['expires_at']) ? new \DateTimeImmutable($data['expires_at']) : null,
            description: $data['description'] ?? null,
            providerTransactionId: $data['provider_transaction_id'] ?? null,
            providerReference: $data['provider_reference'] ?? null,
            metadata: $data['metadata'] ?? null,
            senderKYCTier: isset($data['sender_kyc_tier']) ? MobileMoneyKYCTier::tryFrom($data['sender_kyc_tier']) : null,
            recipientKYCTier: isset($data['recipient_kyc_tier']) ? MobileMoneyKYCTier::tryFrom($data['recipient_kyc_tier']) : null,
            failureReason: $data['failure_reason'] ?? null,
            failureCode: $data['failure_code'] ?? null,
            isTest: $data['is_test'] ?? false,
        );
    }
}