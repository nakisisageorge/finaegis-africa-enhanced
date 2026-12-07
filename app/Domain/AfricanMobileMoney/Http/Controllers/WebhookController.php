<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyWebhookHandlerInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyWebhookException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Handle incoming webhook from a mobile money provider.
     */
    public function handle(Request $request, string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            Log::warning('Webhook received for unknown provider', ['provider' => $provider]);

            return response()->json([
                'success' => false,
                'error' => "Unknown provider: $provider",
            ], 404);
        }

        // Get the webhook handler for this provider
        $handler = app(MobileMoneyWebhookHandlerInterface::class . ':' . $providerEnum->value);

        if (!$handler) {
            Log::warning('No webhook handler registered for provider', ['provider' => $providerEnum->value]);

            return response()->json([
                'success' => false,
                'error' => "No handler for provider: {$providerEnum->label()}",
            ], 501);
        }

        try {
            $payload = $request->all();
            $headers = $request->headers->all();

            // Verify signature
            $rawPayload = $request->getContent();
            if (!$handler->verifySignature($rawPayload, $headers)) {
                throw MobileMoneyWebhookException::invalidSignature($providerEnum, '', '');
            }

            // Check if test event in production
            if ($handler->isTestEvent($payload) && app()->environment('production')) {
                throw MobileMoneyWebhookException::testEventInProduction($providerEnum);
            }

            // Process the webhook
            $result = $handler->handle($payload, $headers);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'data' => $result->toArray(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Webhook processed successfully',
            ]);
        } catch (MobileMoneyWebhookException $e) {
            Log::error('Webhook processing failed', [
                'provider' => $providerEnum->value,
                'error' => $e->getMessage(),
                'event_type' => $e->eventType,
                'transaction_id' => $e->transactionId,
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        } catch (MobileMoneyProviderException $e) {
            Log::error('Provider error processing webhook', [
                'provider' => $providerEnum->value,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ], $e->getCode() ?: 500);
        } catch (\Throwable $e) {
            Log::error('Unexpected error processing webhook', [
                'provider' => $providerEnum->value,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Internal server error',
            ], 500);
        }
    }

    /**
     * Test webhook endpoint (for development/testing).
     */
    public function test(Request $request, string $provider): JsonResponse
    {
        if (!app()->environment('local', 'testing', 'staging')) {
            return response()->json([
                'success' => false,
                'error' => 'Test endpoint only available in non-production environments',
            ], 403);
        }

        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Unknown provider: $provider",
            ], 404);
        }

        $handler = app(MobileMoneyWebhookHandlerInterface::class . ':' . $providerEnum->value);

        if (!$handler) {
            return response()->json([
                'success' => false,
                'error' => "No handler for provider: {$providerEnum->label()}",
            ], 501);
        }

        // Generate a test payload based on provider
        $testPayload = $this->generateTestPayload($providerEnum);
        $testHeaders = $this->generateTestHeaders($providerEnum, $testPayload);

        try {
            $result = $handler->handle($testPayload, $testHeaders);

            return response()->json([
                'success' => true,
                'message' => 'Test webhook processed successfully',
                'data' => $result ? $result->toArray() : null,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => app()->environment('local') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }

    /**
     * Generate test payload for a provider.
     *
     * @return array<string, mixed>
     */
    private function generateTestPayload(AfricanMobileMoneyProvider $provider): array
    {
        return match ($provider) {
            AfricanMobileMoneyProvider::MPESA_KENYA => [
                'TransactionType' => 'CustomerPayBillOnline',
                'TransID' => 'TEST' . time(),
                'TransTime' => date('YmdHms'),
                'TransAmount' => '100.00',
                'BusinessShortCode' => '174379',
                'BillRefNumber' => 'TEST_REF',
                'InvoiceNumber' => '',
                'OrgAccountBalance' => '10000.00',
                'ThirdPartyTransID' => '',
                'MSISDN' => '254700000001',
                'FirstName' => 'John',
                'MiddleName' => '',
                'LastName' => 'Doe',
            ],
            AfricanMobileMoneyProvider::MTN_MOMO_UGANDA => [
                'transaction_id' => 'TEST' . time(),
                'amount' => '10000',
                'currency' => 'UGX',
                'payer' => [
                    'partyId' => '256770000001',
                    'partyIdType' => 'MSISDN',
                ],
                'payee' => [
                    'partyId' => '256770000002',
                    'partyIdType' => 'MSISDN',
                ],
                'status' => 'SUCCESSFUL',
                'reason' => 'Payment completed',
            ],
            AfricanMobileMoneyProvider::AIRTEL_KENYA => [
                'transaction' => [
                    'id' => 'TEST' . time(),
                    'amount' => '100.00',
                    'currency' => 'KES',
                    'status' => 'COMPLETED',
                    'type' => 'CASH_IN',
                    'sender' => '254730000001',
                    'receiver' => '254730000002',
                    'reference' => 'TEST_REF',
                    'timestamp' => date('c'),
                ],
            ],
            default => [
                'test' => true,
                'provider' => $provider->value,
                'timestamp' => date('c'),
                'transaction_id' => 'TEST' . time(),
                'amount' => '100.00',
                'currency' => $provider->currencyCode(),
                'phone_number' => $provider->phonePrefixes()[0] . '000000',
            ],
        };
    }

    /**
     * Generate test headers for a provider.
     *
     * @return array<string, string>
     */
    private function generateTestHeaders(AfricanMobileMoneyProvider $provider, array $payload): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'User-Agent' => 'FinAegis-Test/1.0',
        ];

        // Add provider-specific signature headers
        switch ($provider) {
            case AfricanMobileMoneyProvider::MPESA_KENYA:
                $headers['X-Callback-Signature'] = hash_hmac('sha256', json_encode($payload), 'test_secret');
                break;
            case AfricanMobileMoneyProvider::MTN_MOMO_UGANDA:
            case AfricanMobileMoneyProvider::MTN_MOMO_GHANA:
                $headers['X-Signature'] = hash_hmac('sha256', json_encode($payload), 'test_secret');
                break;
            case AfricanMobileMoneyProvider::PAYSTACK_NIGERIA:
            case AfricanMobileMoneyProvider::PAYSTACK_GHANA:
            case AfricanMobileMoneyProvider::PAYSTACK_KENYA:
            case AfricanMobileMoneyProvider::PAYSTACK_SOUTH_AFRICA:
                $headers['X-Paystack-Signature'] = hash_hmac('sha512', json_encode($payload), 'test_secret');
                break;
            case AfricanMobileMoneyProvider::FLUTTERWAVE_PAN_AFRICA:
                $headers['Verif-Hash'] = hash_hmac('sha256', json_encode($payload), 'test_secret');
                break;
        }

        return $headers;
    }
}