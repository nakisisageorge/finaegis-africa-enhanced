<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyTransactionServiceInterface;
use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyFeeCalculatorInterface;
use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyBalanceServiceInterface;
use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyKYCServiceInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyTransactionException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyFeeEstimate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function __construct(
        private readonly MobileMoneyTransactionServiceInterface $transactionService,
        private readonly MobileMoneyFeeCalculatorInterface $feeCalculator,
    ) {}

    /**
     * Send money to a mobile money wallet.
     */
    public function sendMoney(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'reference' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'type' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = [
                'phoneNumber' => $request->input('phone_number'),
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'reference' => $request->input('reference'),
                'description' => $request->input('description'),
                'type' => MobileMoneyTransactionType::tryFrom($request->input('type', MobileMoneyTransactionType::CASH_IN->value)) ?? throw new MobileMoneyValidationException('Invalid transaction type'),
                'metadata' => $request->input('metadata', []),
            ];

            $transaction = $this->transactionService->sendMoney($data);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Receive money (cash out / withdrawal).
     */
    public function receiveMoney(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'reference' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = [
                'phoneNumber' => $request->input('phone_number'),
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'reference' => $request->input('reference'),
                'description' => $request->input('description'),
                'type' => MobileMoneyTransactionType::CASH_OUT,
                'metadata' => $request->input('metadata', []),
            ];

            $transaction = $this->transactionService->receiveMoney($data);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Transfer money between wallets (P2P).
     */
    public function transferMoney(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sender_phone' => 'required|string|max:20',
            'recipient_phone' => 'required|string|max:20',
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'reference' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = [
                'senderPhone' => $request->input('sender_phone'),
                'recipientPhone' => $request->input('recipient_phone'),
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'reference' => $request->input('reference'),
                'description' => $request->input('description'),
                'metadata' => $request->input('metadata', []),
            ];

            $transaction = $this->transactionService->transferMoney($data);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Pay a merchant.
     */
    public function payMerchant(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'merchant_id' => 'required|string|max:100',
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'reference' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = [
                'phoneNumber' => $request->input('phone_number'),
                'merchantId' => $request->input('merchant_id'),
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'reference' => $request->input('reference'),
                'description' => $request->input('description'),
                'metadata' => $request->input('metadata', []),
            ];

            $transaction = $this->transactionService->payMerchant($data);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Pay a bill.
     */
    public function payBill(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'biller_code' => 'required|string|max:50',
            'account_number' => 'required|string|max:100',
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'reference' => 'required|string|max:100',
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = [
                'phoneNumber' => $request->input('phone_number'),
                'billerCode' => $request->input('biller_code'),
                'accountNumber' => $request->input('account_number'),
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'reference' => $request->input('reference'),
                'metadata' => $request->input('metadata', []),
            ];

            $transaction = $this->transactionService->payBill($data);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Bulk disbursement (salary, government payments, etc.).
     */
    public function bulkDisburse(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'recipients' => 'required|array|min:1|max:1000',
            'recipients.*.phone_number' => 'required|string|max:20',
            'recipients.*.amount' => 'required|integer|min:1',
            'recipients.*.currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'recipients.*.reference' => 'required|string|max:100',
            'recipients.*.description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $recipients = array_map(function ($recipient) {
                return [
                    'phoneNumber' => $recipient['phone_number'],
                    'amount' => $recipient['amount'],
                    'currency' => AfricanCurrency::from($recipient['currency']),
                    'reference' => $recipient['reference'],
                    'description' => $recipient['description'] ?? null,
                ];
            }, $request->input('recipients'));

            $transactions = $this->transactionService->bulkDisburse($recipients);

            return response()->json([
                'success' => true,
                'data' => array_map(fn ($t) => $t->toArray(), $transactions),
                'count' => count($transactions),
            ], 201);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * List transactions with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'sometimes|string|max:20',
            'status' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionStatus::values()),
            'type' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        // Implementation would query transaction history
        return response()->json([
            'success' => true,
            'data' => [],
            'meta' => [
                'page' => $request->input('page', 1),
                'per_page' => $request->input('per_page', 20),
                'total' => 0,
            ],
        ]);
    }

    /**
     * Get transaction by ID.
     */
    public function show(string $transaction): JsonResponse
    {
        try {
            $transaction = $this->transactionService->getTransaction($transaction);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Get transaction status.
     */
    public function status(string $transaction): JsonResponse
    {
        try {
            $status = $this->transactionService->getTransactionStatus($transaction);

            return response()->json([
                'success' => true,
                'data' => [
                    'transaction_id' => $transaction,
                    'status' => $status->value,
                    'status_label' => $status->label(),
                ],
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Retry a failed transaction.
     */
    public function retry(string $transaction): JsonResponse
    {
        try {
            $transaction = $this->transactionService->retryTransaction($transaction);

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Refund a transaction.
     */
    public function refund(Request $request, string $transaction): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes|integer|min:1',
            'reason' => 'sometimes|string|max:500',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $transaction = $this->transactionService->refundTransaction(
                $transaction,
                $request->input('amount'),
                $request->input('reason')
            );

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Reverse a transaction.
     */
    public function reverse(Request $request, string $transaction): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $transaction = $this->transactionService->reverseTransaction($transaction, $request->input('reason'));

            return response()->json([
                'success' => true,
                'data' => $transaction->toArray(),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Cancel a pending transaction.
     */
    public function cancel(string $transaction): JsonResponse
    {
        try {
            $cancelled = $this->transactionService->cancelTransaction($transaction);

            return response()->json([
                'success' => $cancelled,
                'data' => ['cancelled' => $cancelled],
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Get transaction history for a phone number.
     */
    public function history(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
            'type' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'status' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionStatus::values()),
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $filters = array_filter($request->only([
                'date_from', 'date_to', 'type', 'status', 'provider',
            ]));

            $transactions = $this->transactionService->getTransactionHistory($phoneNumber, $filters);

            return response()->json([
                'success' => true,
                'data' => array_map(fn ($t) => $t->toArray(), $transactions),
                'meta' => [
                    'phone_number' => $phoneNumber,
                    'count' => count($transactions),
                ],
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Validate transaction data.
     */
    public function validate(Request $request): JsonResponse
    {
        $errors = $this->transactionService->validateTransactionData($request->all());

        return response()->json([
            'success' => empty($errors),
            'valid' => empty($errors),
            'errors' => $errors,
        ]);
    }

    /**
     * Estimate fees for a transaction.
     */
    public function estimateFees(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'type' => 'required|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'kyc_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
            'is_cross_border' => 'sometimes|boolean',
            'recipient_provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'recipient_currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'sender_phone' => 'sometimes|string|max:20',
            'recipient_phone' => 'sometimes|string|max:20',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $estimate = MobileMoneyFeeEstimate::create(
                provider: AfricanMobileMoneyProvider::tryFrom($request->input('provider')) ?? throw new MobileMoneyValidationException('Invalid provider'),
                amount: $request->input('amount'),
                currency: AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                type: MobileMoneyTransactionType::tryFrom($request->input('type')) ?? throw new MobileMoneyValidationException('Invalid transaction type'),
                kycTier: MobileMoneyKYCTier::tryFrom($request->input('kyc_tier')) ?? throw new MobileMoneyValidationException('Invalid KYC tier'),
                isCrossBorder: $request->boolean('is_cross_border', false),
                recipientProvider: $request->input('recipient_provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('recipient_provider')) : null,
                recipientCurrency: $request->input('recipient_currency') ? AfricanCurrency::tryFrom($request->input('recipient_currency')) : null,
                senderPhone: $request->input('sender_phone'),
                recipientPhone: $request->input('recipient_phone'),
            );

            $estimate = $this->feeCalculator->calculate($estimate);

            return response()->json([
                'success' => true,
                'data' => $estimate->toArray(),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Compare fees across providers.
     */
    public function compareProviders(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'type' => 'required|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'kyc_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
            'sender_phone' => 'sometimes|string|max:20',
            'recipient_phone' => 'sometimes|string|max:20',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $estimates = $this->feeCalculator->compareProviders([
                'amount' => $request->input('amount'),
                'currency' => AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                'type' => MobileMoneyTransactionType::tryFrom($request->input('type')) ?? throw new MobileMoneyValidationException('Invalid transaction type'),
                'kycTier' => MobileMoneyKYCTier::tryFrom($request->input('kyc_tier')) ?? throw new MobileMoneyValidationException('Invalid KYC tier'),
                'senderPhone' => $request->input('sender_phone'),
                'recipientPhone' => $request->input('recipient_phone'),
            ]);

            return response()->json([
                'success' => true,
                'data' => array_map(fn ($e) => $e->toArray(), $estimates),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        }
    }
}