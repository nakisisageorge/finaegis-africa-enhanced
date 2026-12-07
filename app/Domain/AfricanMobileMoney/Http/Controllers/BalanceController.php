<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyBalanceServiceInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BalanceController extends Controller
{
    public function __construct(
        private readonly MobileMoneyBalanceServiceInterface $balanceService,
    ) {}

    /**
     * Get wallet balance for a phone number.
     */
    public function show(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $currency = $request->input('currency') ? AfricanCurrency::tryFrom($request->input('currency')) : null;
            $provider = $request->input('provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('provider')) : null;

            $balance = $provider
                ? $this->balanceService->getBalanceFromProvider($phoneNumber, $provider, $currency)
                : $this->balanceService->getBalance($phoneNumber, $currency);

            return response()->json([
                'success' => true,
                'data' => $balance->toArray(),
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
     * Get all balances from all providers for a phone number.
     */
    public function allBalances(string $phoneNumber): JsonResponse
    {
        try {
            $balances = $this->balanceService->getAllBalances($phoneNumber);

            return response()->json([
                'success' => true,
                'data' => array_map(function ($b) { return $b->toArray(); }, $balances),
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
     * Get balance history for a phone number.
     */
    public function history(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $filters = array_filter($request->only([
                'currency', 'provider', 'date_from', 'date_to',
            ]));

            $currency = $filters['currency'] ? AfricanCurrency::tryFrom($filters['currency']) : null;
            $provider = $filters['provider'] ? AfricanMobileMoneyProvider::tryFrom($filters['provider']) : null;
            unset($filters['currency'], $filters['provider']);

            $history = $this->balanceService->getBalanceHistory($phoneNumber, $filters);

            return response()->json([
                'success' => true,
                'data' => array_map(function ($b) { return $b->toArray(); }, $history),
                'meta' => [
                    'phone_number' => $phoneNumber,
                    'count' => count($history),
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
     * Refresh balance from provider.
     */
    public function refresh(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $provider = $request->input('provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('provider')) : null;

            $balance = $this->balanceService->refreshBalance($phoneNumber, $provider);

            return response()->json([
                'success' => true,
                'data' => $balance->toArray(),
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
     * Set up balance notifications.
     */
    public function setupNotifications(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'threshold' => 'required|integer|min:1',
            'notification_type' => 'required|string|in:email,sms,push,webhook',
            'target' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $result = $this->balanceService->setupBalanceNotifications($phoneNumber, [
                'threshold' => $request->input('threshold'),
                'notificationType' => $request->input('notification_type'),
                'target' => $request->input('target'),
            ]);

            return response()->json([
                'success' => $result,
                'data' => ['configured' => $result],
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
     * Get balance alerts for a phone number.
     */
    public function alerts(string $phoneNumber): JsonResponse
    {
        try {
            $alerts = $this->balanceService->getBalanceAlerts($phoneNumber);

            return response()->json([
                'success' => true,
                'data' => $alerts,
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
     * Get transaction limits for a phone number.
     */
    public function limits(string $phoneNumber): JsonResponse
    {
        // This would typically come from the transaction service
        return response()->json([
            'success' => true,
            'data' => [
                'phone_number' => $phoneNumber,
                'daily_limit' => 0,
                'monthly_limit' => 0,
                'max_balance' => 0,
                'max_per_transaction' => 0,
            ],
        ]);
    }
}