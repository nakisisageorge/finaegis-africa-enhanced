<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\ValueObjects;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use Brick\Math\BigDecimal;

/**
 * Value object for fee estimation.
 */
readonly class MobileMoneyFeeEstimate
{
    public function __construct(
        public AfricanMobileMoneyProvider $provider,
        public int $amount, // In minor currency units
        public AfricanCurrency $currency,
        public MobileMoneyTransactionType $type,
        public MobileMoneyKYCTier $kycTier,
        public bool $isCrossBorder = false,
        public ?AfricanMobileMoneyProvider $recipientProvider = null,
        public ?AfricanCurrency $recipientCurrency = null,
        public ?string $senderPhone = null,
        public ?string $recipientPhone = null,
        public int $feePercent = 0, // Basis points (100 = 1%)
        public int $fixedFee = 0, // In minor currency units
        public int $agentCommission = 0, // In minor currency units
        public int $platformFee = 0, // In minor currency units
        public int $regulatoryFee = 0, // In minor currency units
        public int $exchangeRateFee = 0, // In minor currency units
        public int $totalFees = 0, // In minor currency units
        public ?float $exchangeRate = null,
        public ?int $receiveAmount = null, // For cross-border
        public ?AfricanCurrency $receiveCurrency = null,
        public array $breakdown = [],
        public array $promotions = [],
        public bool $isFeeFree = false,
        public ?string $promotionCode = null,
    ) {}

    /**
     * Create a new fee estimate for calculation.
     */
    public static function create(
        AfricanMobileMoneyProvider $provider,
        int $amount,
        AfricanCurrency $currency,
        MobileMoneyTransactionType $type,
        MobileMoneyKYCTier $kycTier,
        bool $isCrossBorder = false,
        ?AfricanMobileMoneyProvider $recipientProvider = null,
        ?AfricanCurrency $recipientCurrency = null,
        ?string $senderPhone = null,
        ?string $recipientPhone = null,
    ): self {
        return new self(
            provider: $provider,
            amount: $amount,
            currency: $currency,
            type: $type,
            kycTier: $kycTier,
            isCrossBorder: $isCrossBorder,
            recipientProvider: $recipientProvider,
            recipientCurrency: $recipientCurrency,
            senderPhone: $senderPhone,
            recipientPhone: $recipientPhone,
        );
    }

    /**
     * Calculate total fees from components.
     */
    public function calculateTotal(): int
    {
        $percentageFee = (int) round(($this->amount * $this->feePercent) / 10000);
        return $percentageFee + $this->fixedFee + $this->agentCommission + $this->platformFee + $this->regulatoryFee + $this->exchangeRateFee;
    }

    /**
     * Get formatted total fees.
     */
    public function formattedTotalFees(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->totalFees / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get net amount after fees.
     */
    public function netAmount(): int
    {
        return $this->amount - $this->totalFees;
    }

    /**
     * Get formatted net amount.
     */
    public function formattedNetAmount(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->netAmount() / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get receive amount for cross-border (after fees and exchange).
     */
    public function receiveAmount(): int
    {
        if ($this->isCrossBorder && $this->exchangeRate !== null && $this->receiveCurrency !== null) {
            $sendNet = $this->netAmount();
            $receiveMinor = (int) round(($sendNet / (10 ** $this->currency->precision())) * $this->exchangeRate * (10 ** $this->receiveCurrency->precision()));
            return $receiveMinor;
        }
        return $this->netAmount();
    }

    /**
     * Get formatted receive amount.
     */
    public function formattedReceiveAmount(): string
    {
        $currency = $this->receiveCurrency ?? $this->currency;
        return $currency->symbol() . ' ' . number_format($this->receiveAmount() / (10 ** $currency->precision()), $currency->precision());
    }

    /**
     * Get effective fee percentage.
     */
    public function effectiveFeePercent(): float
    {
        if ($this->amount === 0) {
            return 0.0;
        }
        return ($this->totalFees / $this->amount) * 100;
    }

    /**
     * Convert to array for serialization.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'provider' => $this->provider->value,
            'provider_label' => $this->provider->label(),
            'amount' => $this->amount,
            'amount_formatted' => $this->currency->symbol() . ' ' . number_format($this->amount / (10 ** $this->currency->precision()), $this->currency->precision()),
            'currency' => $this->currency->value,
            'currency_name' => $this->currency->name(),
            'currency_symbol' => $this->currency->symbol(),
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'kyc_tier' => $this->kycTier->value,
            'kyc_tier_label' => $this->kycTier->label(),
            'is_cross_border' => $this->isCrossBorder,
            'recipient_provider' => $this->recipientProvider?->value,
            'recipient_provider_label' => $this->recipientProvider?->label(),
            'sender_phone' => $this->senderPhone,
            'recipient_phone' => $this->recipientPhone,
            'fee_percent' => $this->feePercent,
            'fee_percent_formatted' => number_format($this->feePercent / 100, 2) . '%',
            'fixed_fee' => $this->fixedFee,
            'fixed_fee_formatted' => $this->currency->symbol() . ' ' . number_format($this->fixedFee / (10 ** $this->currency->precision()), $this->currency->precision()),
            'agent_commission' => $this->agentCommission,
            'platform_fee' => $this->platformFee,
            'regulatory_fee' => $this->regulatoryFee,
            'exchange_rate_fee' => $this->exchangeRateFee,
            'total_fees' => $this->totalFees,
            'total_fees_formatted' => $this->formattedTotalFees(),
            'net_amount' => $this->netAmount(),
            'net_amount_formatted' => $this->formattedNetAmount(),
            'exchange_rate' => $this->exchangeRate,
            'receive_amount' => $this->receiveAmount(),
            'receive_amount_formatted' => $this->formattedReceiveAmount(),
            'receive_currency' => $this->receiveCurrency?->value,
            'receive_currency_name' => $this->receiveCurrency?->name(),
            'receive_currency_symbol' => $this->receiveCurrency?->symbol(),
            'effective_fee_percent' => round($this->effectiveFeePercent(), 2),
            'breakdown' => $this->breakdown,
            'promotions' => $this->promotions,
            'is_fee_free' => $this->isFeeFree,
            'promotion_code' => $this->promotionCode,
        ];
    }
}