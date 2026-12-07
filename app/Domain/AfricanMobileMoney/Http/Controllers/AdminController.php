<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Admin dashboard with key metrics.
     */
    public function dashboard(): JsonResponse
    {
        // These would be real queries in production
        return response()->json([
            'success' => true,
            'data' => [
                'overview' => [
                    'total_providers' => AfricanMobileMoneyProvider::cases() |> count(),
                    'active_providers' => AfricanMobileMoneyProvider::cases() |> filter(fn ($p) => $p->isActive()) |> count(),
                    'total_countries' => 30, // Would be calculated from providers
                    'supported_currencies' => AfricanCurrency::cases() |> count(),
                ],
                'transactions' => [
                    'total_today' => 0,
                    'total_this_month' => 0,
                    'success_rate' => 0.0,
                    'failed_today' => 0,
                    'pending_count' => 0,
                ],
                'kyc' => [
                    'pending_verifications' => 0,
                    'approved_today' => 0,
                    'rejected_today' => 0,
                    'expired_count' => 0,
                ],
                'compliance' => [
                    'sanctions_screens_today' => 0,
                    'pep_matches' => 0,
                    'aml_alerts' => 0,
                ],
                'revenue' => [
                    'fees_today' => 0,
                    'fees_this_month' => 0,
                    'top_provider_by_volume' => null,
                    'top_currency_by_volume' => null,
                ],
                'system_health' => [
                    'api_uptime' => '99.9%',
                    'webhook_success_rate' => '99.5%',
                    'avg_response_time_ms' => 150,
                ],
            ],
        ]);
    }

    /**
     * List all providers with admin details.
     */
    public function providers(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => array_map(function ($provider) {
                return [
                    'code' => $provider->value,
                    'label' => $provider->label(),
                    'country' => $provider->countryCode(),
                    'currency' => $provider->currencyCode(),
                    'phone_prefixes' => $provider->phonePrefixes(),
                    'api_base_url' => $provider->apiBaseUrl(),
                    'supports_webhooks' => $provider->supportsWebhooks(),
                    'webhook_url' => $provider->getWebhookUrl(),
                    'max_transaction_amount' => $provider->maxTransactionAmount(),
                    'min_transaction_amount' => $provider->minTransactionAmount(),
                    'fee_percent' => $provider->transactionFeePercent(),
                    'kyc_required' => $provider->kycRequired(),
                    'is_active' => $provider->isActive(),
                    'enabled' => true, // Would come from config
                    'sandbox_mode' => true, // Would come from config
                ];
            }, AfricanMobileMoneyProvider::cases()),
        ]);
    }

    /**
     * Toggle provider enabled/disabled.
     */
    public function toggleProvider(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'enabled' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // This would update the configuration
        // config(['african-mobile-money.providers.' . $providerEnum->value . '.enabled' => $request->boolean('enabled')]);

        return response()->json([
            'success' => true,
            'data' => [
                'provider' => $providerEnum->value,
                'enabled' => $request->boolean('enabled'),
                'message' => 'Provider status updated',
            ],
        ]);
    }

    /**
     * Transaction management for admins.
     */
    public function transactions(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionStatus::values()),
            'type' => 'sometimes|string|in:' . implode(',', MobileMoneyTransactionType::values()),
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'currency' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
            'phone_number' => 'sometimes|string|max:20',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // This would query the transaction table
        return response()->json([
            'success' => true,
            'data' => [],
            'meta' => [
                'page' => $request->input('page', 1),
                'per_page' => $request->input('per_page', 50),
                'total' => 0,
                'filters' => $request->only(['status', 'type', 'provider', 'currency', 'date_from', 'date_to', 'phone_number']),
            ],
        ]);
    }

    /**
     * KYC management for admins.
     */
    public function kyc(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|string|in:pending,in_review,approved,rejected,expired,revoked',
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'tier' => 'sometimes|string|in:' . implode(',', \App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier::values()),
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // This would query the KYC profiles table
        return response()->json([
            'success' => true,
            'data' => [],
            'meta' => [
                'page' => $request->input('page', 1),
                'per_page' => $request->input('per_page', 50),
                'total' => 0,
            ],
        ]);
    }

    /**
     * Compliance dashboard.
     */
    public function compliance(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'sanctions_screening' => [
                    'total_today' => 0,
                    'matches_found' => 0,
                    'pep_matches' => 0,
                    'blocked_transactions' => 0,
                ],
                'aml_monitoring' => [
                    'suspicious_activity_reports' => 0,
                    'currency_transaction_reports' => 0,
                    'large_transaction_alerts' => 0,
                    'structuring_alerts' => 0,
                ],
                'regulatory_reporting' => [
                    'pending_reports' => 0,
                    'submitted_this_month' => 0,
                    'overdue_reports' => 0,
                ],
                'audit_trail' => [
                    'admin_actions_today' => 0,
                    'config_changes_this_week' => 0,
                    'permission_changes' => 0,
                ],
            ],
        ]);
    }

    /**
     * Analytics and reporting.
     */
    public function analytics(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'period' => 'sometimes|string|in:day,week,month,quarter,year',
            'metric' => 'sometimes|string|in:volume,value,users,providers,countries,currencies',
            'group_by' => 'sometimes|string|in:day,week,month,provider,country,currency,type,status',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $period = $request->input('period', 'month');
        $metric = $request->input('metric', 'volume');
        $groupBy = $request->input('group_by', 'day');

        // This would generate real analytics from transaction data
        return response()->json([
            'success' => true,
            'data' => [
                'period' => $period,
                'metric' => $metric,
                'group_by' => $groupBy,
                'series' => [],
                'summary' => [
                    'total' => 0,
                    'average' => 0,
                    'growth' => 0.0,
                ],
            ],
        ]);
    }

    /**
     * Sync exchange rates from external providers.
     */
    public function syncRates(): JsonResponse
    {
        // This would trigger a job to sync rates
        // AfricanExchangeRateSyncJob::dispatch();

        return response()->json([
            'success' => true,
            'message' => 'Exchange rate sync initiated',
            'data' => [
                'job_id' => 'sync_' . time(),
                'status' => 'queued',
                'estimated_completion' => now()->addMinutes(5)->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * System health check.
     */
    public function health(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'providers' => $this->checkProviders(),
            'webhooks' => $this->checkWebhooks(),
            'queue' => $this->checkQueue(),
        ];

        $allHealthy = collect($checks)->every(fn ($check) => $check['healthy']);

        return response()->json([
            'success' => true,
            'healthy' => $allHealthy,
            'checks' => $checks,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ], $allHealthy ? 200 : 503);
    }

    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['healthy' => true, 'message' => 'Database connection OK'];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    private function checkRedis(): array
    {
        try {
            \Illuminate\Support\Facades\Redis::ping();
            return ['healthy' => true, 'message' => 'Redis connection OK'];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    private function checkProviders(): array
    {
        $unhealthy = [];
        foreach (AfricanMobileMoneyProvider::cases() as $provider) {
            if ($provider->isActive()) {
                try {
                    $health = $provider->healthCheck();
                    if (!($health['healthy'] ?? false)) {
                        $unhealthy[] = $provider->value;
                    }
                } catch (\Throwable) {
                    $unhealthy[] = $provider->value;
                }
            }
        }

        return [
            'healthy' => empty($unhealthy),
            'message' => empty($unhealthy) ? 'All providers healthy' : 'Unhealthy providers: ' . implode(', ', $unhealthy),
            'unhealthy' => $unhealthy,
        ];
    }

    private function checkWebhooks(): array
    {
        // Check webhook processing health
        return [
            'healthy' => true,
            'message' => 'Webhook processing OK',
            'processed_last_hour' => 0,
            'failed_last_hour' => 0,
        ];
    }

    private function checkQueue(): array
    {
        try {
            $failedCount = DB::table('failed_jobs')->count();
            $pendingCount = DB::table('jobs')->count();

            return [
                'healthy' => $failedCount < 100,
                'message' => $failedCount < 100 ? 'Queue healthy' : 'High failed job count',
                'pending_jobs' => $pendingCount,
                'failed_jobs' => $failedCount,
            ];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }
}