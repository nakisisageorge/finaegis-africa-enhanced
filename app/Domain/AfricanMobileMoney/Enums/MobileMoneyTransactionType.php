<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Enums;

/**
 * Mobile money transaction types.
 */
enum MobileMoneyTransactionType: string
{
    case CASH_IN = 'cash_in';           // Deposit to wallet
    case CASH_OUT = 'cash_out';         // Withdraw from wallet
    case P2P_TRANSFER = 'p2p_transfer'; // Person-to-person transfer
    case MERCHANT_PAYMENT = 'merchant_payment'; // Pay merchant
    case BILL_PAYMENT = 'bill_payment'; // Utility bills, airtime, etc.
    case SALARY_DISBURSEMENT = 'salary_disbursement'; // Bulk salary payments
    case GOVERNMENT_PAYMENT = 'government_payment'; // Social benefits, tax refunds
    case INTERNATIONAL_REMITTANCE = 'international_remittance'; // Cross-border
    case BANK_TRANSFER = 'bank_transfer'; // Wallet to bank / bank to wallet
    case CARD_PAYMENT = 'card_payment';   // Virtual/physical card payments
    case LOAN_DISBURSEMENT = 'loan_disbursement'; // Microloan disbursement
    case LOAN_REPAYMENT = 'loan_repayment'; // Loan repayment
    case SAVINGS_DEPOSIT = 'savings_deposit'; // Savings product deposit
    case SAVINGS_WITHDRAWAL = 'savings_withdrawal'; // Savings withdrawal
    case INSURANCE_PREMIUM = 'insurance_premium'; // Insurance payment
    case INVESTMENT = 'investment';       // Investment product purchase

    public function label(): string
    {
        return match ($this) {
            self::CASH_IN => 'Cash In (Deposit)',
            self::CASH_OUT => 'Cash Out (Withdrawal)',
            self::P2P_TRANSFER => 'P2P Transfer',
            self::MERCHANT_PAYMENT => 'Merchant Payment',
            self::BILL_PAYMENT => 'Bill Payment',
            self::SALARY_DISBURSEMENT => 'Salary Disbursement',
            self::GOVERNMENT_PAYMENT => 'Government Payment',
            self::INTERNATIONAL_REMITTANCE => 'International Remittance',
            self::BANK_TRANSFER => 'Bank Transfer',
            self::CARD_PAYMENT => 'Card Payment',
            self::LOAN_DISBURSEMENT => 'Loan Disbursement',
            self::LOAN_REPAYMENT => 'Loan Repayment',
            self::SAVINGS_DEPOSIT => 'Savings Deposit',
            self::SAVINGS_WITHDRAWAL => 'Savings Withdrawal',
            self::INSURANCE_PREMIUM => 'Insurance Premium',
            self::INVESTMENT => 'Investment',
        };
    }

    public function requiresRecipient(): bool
    {
        return in_array($this, [
            self::P2P_TRANSFER,
            self::MERCHANT_PAYMENT,
            self::BILL_PAYMENT,
            self::SALARY_DISBURSEMENT,
            self::GOVERNMENT_PAYMENT,
            self::INTERNATIONAL_REMITTANCE,
            self::BANK_TRANSFER,
            self::INSURANCE_PREMIUM,
            self::INVESTMENT,
        ], true);
    }

    public function isInbound(): bool
    {
        return in_array($this, [
            self::CASH_IN,
            self::P2P_TRANSFER,       // Can be inbound or outbound
            self::SALARY_DISBURSEMENT,
            self::GOVERNMENT_PAYMENT,
            self::INTERNATIONAL_REMITTANCE,
            self::BANK_TRANSFER,      // Bank to wallet
            self::LOAN_DISBURSEMENT,
            self::SAVINGS_WITHDRAWAL, // From savings to wallet
        ], true);
    }

    public function isOutbound(): bool
    {
        return in_array($this, [
            self::CASH_OUT,
            self::P2P_TRANSFER,       // Can be inbound or outbound
            self::MERCHANT_PAYMENT,
            self::BILL_PAYMENT,
            self::BANK_TRANSFER,      // Wallet to bank
            self::LOAN_REPAYMENT,
            self::SAVINGS_DEPOSIT,    // Wallet to savings
            self::INSURANCE_PREMIUM,
            self::INVESTMENT,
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