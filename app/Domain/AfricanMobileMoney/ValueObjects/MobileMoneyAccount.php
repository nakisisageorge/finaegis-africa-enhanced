<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\ValueObjects;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use Brick\Math\BigDecimal;

/**
 * Value object representing a mobile money account/wallet.
 */
readonly class MobileMoneyAccount
{
    public function __construct(
        public string $phoneNumber,
        public AfricanMobileMoneyProvider $provider,
        public AfricanCurrency $currency,
        public int $availableBalance, // In minor currency units
        public int $pendingBalance = 0, // In minor currency units
        public int $reservedBalance = 0, // In minor currency units
        public int $savingsBalance = 0, // In minor currency units
        public int $loanBalance = 0, // In minor currency units
        public int $creditLimit = 0, // In minor currency units
        public int $usedCredit = 0, // In minor currency units
        public MobileMoneyKYCTier $kycTier = MobileMoneyKYCTier::TIER_1,
        public bool $isActive = true,
        public bool $isFrozen = false,
        public ?\DateTimeImmutable $lastTransactionAt = null,
        public ?\DateTimeImmutable $lastUpdatedAt = null,
        public ?string $accountName = null,
        public ?string $accountEmail = null,
        public array $metadata = [],
    ) {}

    /**
     * Create a new account with zero balances.
     */
    public static function create(
        string $phoneNumber,
        AfricanMobileMoneyProvider $provider,
        AfricanCurrency $currency,
        MobileMoneyKYCTier $kycTier = MobileMoneyKYCTier::TIER_1,
        ?string $accountName = null,
        ?string $accountEmail = null,
    ): self {
        return new self(
            phoneNumber: $phoneNumber,
            provider: $provider,
            currency: $currency,
            availableBalance: 0,
            kycTier: $kycTier,
            accountName: $accountName,
            accountEmail: $accountEmail,
            lastUpdatedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Get total balance (available + pending + reserved).
     */
    public function totalBalance(): int
    {
        return $this->availableBalance + $this->pendingBalance + $this->reservedBalance;
    }

    /**
     * Get formatted available balance.
     */
    public function formattedAvailableBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->availableBalance / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted total balance.
     */
    public function formattedTotalBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->totalBalance() / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted pending balance.
     */
    public function formattedPendingBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->pendingBalance / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted reserved balance.
     */
    public function formattedReservedBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->reservedBalance / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted savings balance.
     */
    public function formattedSavingsBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->savingsBalance / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted loan balance.
     */
    public function formattedLoanBalance(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->loanBalance / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted credit limit.
     */
    public function formattedCreditLimit(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->creditLimit / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted used credit.
     */
    public function formattedUsedCredit(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->usedCredit / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get formatted available credit.
     */
    public function formattedAvailableCredit(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->availableCredit() / (10 ** $this->currency->precision()), $this->currency->precision());
    }

    /**
     * Get available credit (limit - used).
     */
    public function availableCredit(): int
    {
        return max(0, $this->creditLimit - $this->usedCredit);
    }

    /**
     * Check if account has sufficient available balance.
     */
    public function hasSufficientBalance(int $amount): bool
    {
        return $this->availableBalance >= $amount;
    }

    /**
     * Check if account is in good standing.
     */
    public function isInGoodStanding(): bool
    {
        return $this->isActive && !$this->isFrozen && $this->availableBalance >= 0;
    }

    /**
     * Get balance as BigDecimal for precise calculations.
     */
    public function availableBalanceDecimal(): BigDecimal
    {
        return BigDecimal::of($this->availableBalance)->dividedBy(10 ** $this->currency->precision(), 10);
    }

    /**
     * Convert to array for serialization.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'phone_number' => $this->phoneNumber,
            'provider' => $this->provider->value,
            'provider_label' => $this->provider->label(),
            'currency' => $this->currency->value,
            'currency_name' => $this->currency->name(),
            'currency_symbol' => $this->currency->symbol(),
            'available_balance' => $this->availableBalance,
            'available_balance_formatted' => $this->formattedAvailableBalance(),
            'pending_balance' => $this->pendingBalance,
            'pending_balance_formatted' => $this->formattedPendingBalance(),
            'reserved_balance' => $this->reservedBalance,
            'reserved_balance_formatted' => $this->formattedReservedBalance(),
            'savings_balance' => $this->savingsBalance,
            'savings_balance_formatted' => $this->formattedSavingsBalance(),
            'loan_balance' => $this->loanBalance,
            'loan_balance_formatted' => $this->formattedLoanBalance(),
            'total_balance' => $this->totalBalance(),
            'total_balance_formatted' => $this->formattedTotalBalance(),
            'credit_limit' => $this->creditLimit,
            'credit_limit_formatted' => $this->formattedCreditLimit(),
            'used_credit' => $this->usedCredit,
            'used_credit_formatted' => $this->formattedUsedCredit(),
            'available_credit' => $this->availableCredit(),
            'available_credit_formatted' => $this->formattedAvailableCredit(),
            'kyc_tier' => $this->kycTier->value,
            'kyc_tier_label' => $this->kycTier->label(),
            'is_active' => $this->isActive,
            'is_frozen' => $this->isFrozen,
            'is_in_good_standing' => $this->isInGoodStanding(),
            'last_transaction_at' => $this->lastTransactionAt?->format(\DateTimeInterface::ATOM),
            'last_updated_at' => $this->lastUpdatedAt?->format(\DateTimeInterface::ATOM),
            'account_name' => $this->accountName,
            'account_email' => $this->accountEmail,
            'metadata' => $this->metadata,
        ];
    }
}