<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyTransactionServiceInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProviderController extends Controller
{
    public function __construct(
        private readonly MobileMoneyTransactionServiceInterface $transactionService,
    ) {}

    /**
     * List all available providers.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => array_map(fn ($provider) => [
                'code' => $provider->value,
                'label' => $provider->label(),
                'country' => $provider->countryCode(),
                'currency' => $provider->currencyCode(),
                'phone_prefixes' => $provider->phonePrefixes(),
                'api_base_url' => $provider->apiBaseUrl(),
                'supports_webhooks' => $provider->supportsWebhooks(),
                'max_transaction_amount' => $provider->maxTransactionAmount(),
                'min_transaction_amount' => $provider->minTransactionAmount(),
                'fee_percent' => $provider->transactionFeePercent(),
                'kyc_required' => $provider->kycRequired(),
                'is_active' => $provider->isActive(),
            ], AfricanMobileMoneyProvider::cases()),
        ]);
    }

    /**
     * List available providers for a currency/country.
     */
    public function available(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'country' => 'sometimes|string|size:2',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        $currency = $request->input('currency') ? AfricanCurrency::tryFrom($request->input('currency')) : null;
        $countryCode = $request->input('country') ? strtoupper($request->input('country')) : null;

        $providers = $this->transactionService->getAvailableProviders($currency, $countryCode);

        return response()->json([
            'success' => true,
            'data' => array_map(fn ($provider) => [
                'code' => $provider->value,
                'label' => $provider->label(),
                'country' => $provider->countryCode(),
                'currency' => $provider->currencyCode(),
                'phone_prefixes' => $provider->phonePrefixes(),
                'api_base_url' => $provider->apiBaseUrl(),
                'supports_webhooks' => $provider->supportsWebhooks(),
                'max_transaction_amount' => $provider->maxTransactionAmount(),
                'min_transaction_amount' => $provider->minTransactionAmount(),
                'fee_percent' => $provider->transactionFeePercent(),
                'kyc_required' => $provider->kycRequired(),
                'is_active' => $provider->isActive(),
            ], $providers),
        ]);
    }

    /**
     * Get provider details.
     */
    public function show(string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $providerEnum->value,
                'label' => $providerEnum->label(),
                'country' => $providerEnum->countryCode(),
                'currency' => $providerEnum->currencyCode(),
                'phone_prefixes' => $providerEnum->phonePrefixes(),
                'api_base_url' => $providerEnum->apiBaseUrl(),
                'supports_webhooks' => $providerEnum->supportsWebhooks(),
                'max_transaction_amount' => $providerEnum->maxTransactionAmount(),
                'min_transaction_amount' => $providerEnum->minTransactionAmount(),
                'fee_percent' => $providerEnum->transactionFeePercent(),
                'kyc_required' => $providerEnum->kycRequired(),
                'is_active' => $providerEnum->isActive(),
                'supported_currencies' => array_map(fn ($c) => [
                    'code' => $c->value,
                    'name' => $c->name(),
                    'symbol' => $c->symbol(),
                ], $providerEnum->supportedCurrencies()),
                'supported_transaction_types' => array_map(fn ($t) => [
                    'code' => $t->value,
                    'label' => $t->label(),
                ], $providerEnum->supportedTransactionTypes()),
                'supported_countries' => $providerEnum->supportedCountries(),
                'metadata' => $providerEnum->getMetadata(),
            ],
        ]);
    }

    /**
     * Get provider status/health.
     */
    public function status(string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        try {
            $health = $providerEnum->healthCheck();

            return response()->json([
                'success' => true,
                'data' => array_merge([
                    'provider' => $providerEnum->value,
                    'label' => $providerEnum->label(),
                    'is_available' => $providerEnum->isAvailable(),
                ], $health),
            ]);
        } catch (MobileMoneyProviderException $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'data' => [
                    'provider' => $providerEnum->value,
                    'label' => $providerEnum->label(),
                    'is_available' => false,
                ],
            ], $e->getCode() ?: 500);
        }
    }

    /**
     * Get provider capabilities.
     */
    public function capabilities(string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'provider' => $providerEnum->value,
                'label' => $providerEnum->label(),
                'supported_currencies' => array_map(fn ($c) => $c->value, $providerEnum->supportedCurrencies()),
                'supported_transaction_types' => array_map(fn ($t) => [
                    'code' => $t->value,
                    'label' => $t->label(),
                    'requires_recipient' => $t->requiresRecipient(),
                    'is_inbound' => $t->isInbound(),
                    'is_outbound' => $t->isOutbound(),
                ], $providerEnum->supportedTransactionTypes()),
                'supported_countries' => $providerEnum->supportedCountries(),
                'supports_webhooks' => $providerEnum->supportsWebhooks(),
                'webhook_url' => $providerEnum->getWebhookUrl(),
                'max_transaction_amount' => $providerEnum->maxTransactionAmount(),
                'min_transaction_amount' => $providerEnum->minTransactionAmount(),
                'fee_percent' => $providerEnum->transactionFeePercent(),
                'kyc_required' => $providerEnum->kycRequired(),
                'metadata' => $providerEnum->getMetadata(),
            ],
        ]);
    }

    /**
     * Get fee schedule for a provider.
     */
    public function feeSchedule(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        $currency = $request->input('currency') ? AfricanCurrency::tryFrom($request->input('currency')) : null;

        if (!$currency) {
            return response()->json([
                'success' => false,
                'error' => 'Currency parameter is required',
            ], 422);
        }

        // This would typically come from a fee calculator service
        return response()->json([
            'success' => true,
            'data' => [
                'provider' => $providerEnum->value,
                'label' => $providerEnum->label(),
                'currency' => $currency->value,
                'currency_name' => $currency->name(),
                'currency_symbol' => $currency->symbol(),
                'fee_percent' => $providerEnum->transactionFeePercent(),
                'fixed_fee' => 0, // Would be provider-specific
                'fee_free_threshold' => $providerEnum->getFeeFreeThreshold($currency, MobileMoneyTransactionType::P2P_TRANSFER),
                'min_fee' => $providerEnum->getMinFee($currency),
                'max_fee' => $providerEnum->getMaxFee($currency),
                'tiers' => $providerEnum->getFeeSchedule($currency),
            ],
        ]);
    }

    /**
     * Get billers for a provider.
     */
    public function billers(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        $countryCode = $request->input('country') ? strtoupper($request->input('country')) : $providerEnum->countryCode();

        // This would come from the transaction service
        $billers = $this->transactionService->getBillers($countryCode);

        return response()->json([
            'success' => true,
            'data' => $billers,
        ]);
    }
}