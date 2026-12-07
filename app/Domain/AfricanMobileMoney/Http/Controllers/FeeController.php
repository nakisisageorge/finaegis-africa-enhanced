<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyFeeCalculatorInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyFeeEstimate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeeController extends Controller
{
    public function __construct(
        private readonly MobileMoneyFeeCalculatorInterface $feeCalculator,
    ) {}

    /**
     * Estimate fees for a transaction.
     */
    public function estimate(Request $request): JsonResponse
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
     * Compare fees across all available providers.
     */
    public function compare(Request $request): JsonResponse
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
                'data' => array_map(function ($e) { return $e->toArray(); }, $estimates),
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
     * Get fee breakdown for a provider.
     */
    public function breakdown(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|integer|min:1',
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'type' => 'required|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'kyc_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $breakdown = $this->feeCalculator->getFeeBreakdown(
                $providerEnum,
                $request->input('amount'),
                AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency'),
                MobileMoneyTransactionType::tryFrom($request->input('type')) ?? throw new MobileMoneyValidationException('Invalid transaction type'),
                MobileMoneyKYCTier::tryFrom($request->input('kyc_tier')) ?? throw new MobileMoneyValidationException('Invalid KYC tier')
            );

            return response()->json([
                'success' => true,
                'data' => $breakdown,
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
     * Get fee schedule for a provider and currency.
     */
    public function schedule(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $schedule = $this->feeCalculator->getFeeSchedule(
                $providerEnum,
                AfricanCurrency::tryFrom($request->input('currency')) ?? throw new MobileMoneyValidationException('Invalid currency')
            );

            return response()->json([
                'success' => true,
                'data' => $schedule,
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
     * Calculate cross-border remittance fees.
     */
    public function crossBorder(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sender_provider' => 'required|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'recipient_provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'amount' => 'required|integer|min:1',
            'sender_currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'recipient_currency' => 'required|string|in:' . implode(',', AfricanCurrency::values()),
            'sender_kyc_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $estimate = $this->feeCalculator->calculateCrossBorder([
                'senderProvider' => AfricanMobileMoneyProvider::tryFrom($request->input('sender_provider')) ?? throw new MobileMoneyValidationException('Invalid sender provider'),
                'recipientProvider' => $request->input('recipient_provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('recipient_provider')) : null,
                'amount' => $request->input('amount'),
                'senderCurrency' => AfricanCurrency::tryFrom($request->input('sender_currency')) ?? throw new MobileMoneyValidationException('Invalid sender currency'),
                'recipientCurrency' => AfricanCurrency::tryFrom($request->input('recipient_currency')) ?? throw new MobileMoneyValidationException('Invalid recipient currency'),
                'senderKYCTier' => MobileMoneyKYCTier::tryFrom($request->input('sender_kyc_tier')) ?? throw new MobileMoneyValidationException('Invalid KYC tier'),
            ]);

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
     * Get promotions for a provider.
     */
    public function promotions(string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        try {
            $promotions = [];

            foreach (MobileMoneyTransactionType::cases() as $type) {
                $promotion = $this->feeCalculator->getPromotion($providerEnum, $type);
                if ($promotion) {
                    $promotions[] = array_merge([
                        'transaction_type' => $type->value,
                        'transaction_type_label' => $type->label(),
                    ], $promotion);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $promotions,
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