<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyTransactionServiceInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\AfricanRegulatoryAuthority;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UtilityController extends Controller
{
    public function __construct(
        private readonly MobileMoneyTransactionServiceInterface $transactionService,
    ) {}

    /**
     * List all African currencies.
     */
    public function currencies(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => array_map(function ($currency) {
                return [
                    'code' => $currency->value,
                    'name' => $currency->name(),
                    'symbol' => $currency->symbol(),
                    'precision' => $currency->precision(),
                    'countries' => $currency->countries(),
                    'is_cfa_franc' => $currency->isCfaFranc(),
                    'is_pegged_to_euro' => $currency->isPeggedToEuro(),
                    'euro_rate' => $currency->euroRate(),
                    'is_active' => $currency->isActive(),
                ];
            }, AfricanCurrency::cases()),
        ]);
    }

    /**
     * Get currency details.
     */
    public function currency(string $currency): JsonResponse
    {
        $currencyEnum = AfricanCurrency::tryFrom($currency);

        if (!$currencyEnum) {
            return response()->json([
                'success' => false,
                'error' => "Currency not found: $currency",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'code' => $currencyEnum->value,
                'name' => $currencyEnum->name(),
                'symbol' => $currencyEnum->symbol(),
                'precision' => $currencyEnum->precision(),
                'countries' => $currencyEnum->countries(),
                'is_cfa_franc' => $currencyEnum->isCfaFranc(),
                'is_pegged_to_euro' => $currencyEnum->isPeggedToEuro(),
                'euro_rate' => $currencyEnum->euroRate(),
                'is_active' => $currencyEnum->isActive(),
            ],
        ]);
    }

    /**
     * List African countries with their currencies.
     */
    public function countries(): JsonResponse
    {
        $countries = [
            'DZ' => ['name' => 'Algeria', 'currency' => 'DZD', 'region' => 'North Africa'],
            'AO' => ['name' => 'Angola', 'currency' => 'AOA', 'region' => 'Central Africa'],
            'BJ' => ['name' => 'Benin', 'currency' => 'XOF', 'region' => 'West Africa'],
            'BW' => ['name' => 'Botswana', 'currency' => 'BWP', 'region' => 'Southern Africa'],
            'BF' => ['name' => 'Burkina Faso', 'currency' => 'XOF', 'region' => 'West Africa'],
            'BI' => ['name' => 'Burundi', 'currency' => 'BIF', 'region' => 'East Africa'],
            'CM' => ['name' => 'Cameroon', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'CV' => ['name' => 'Cabo Verde', 'currency' => 'CVE', 'region' => 'West Africa'],
            'CF' => ['name' => 'Central African Republic', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'TD' => ['name' => 'Chad', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'KM' => ['name' => 'Comoros', 'currency' => 'KMF', 'region' => 'East Africa'],
            'CG' => ['name' => 'Congo', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'CD' => ['name' => 'DR Congo', 'currency' => 'CDF', 'region' => 'Central Africa'],
            'CI' => ['name' => "Côte d'Ivoire", 'currency' => 'XOF', 'region' => 'West Africa'],
            'DJ' => ['name' => 'Djibouti', 'currency' => 'DJF', 'region' => 'East Africa'],
            'EG' => ['name' => 'Egypt', 'currency' => 'EGP', 'region' => 'North Africa'],
            'GQ' => ['name' => 'Equatorial Guinea', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'ER' => ['name' => 'Eritrea', 'currency' => 'ERN', 'region' => 'East Africa'],
            'SZ' => ['name' => 'Eswatini', 'currency' => 'SZL', 'region' => 'Southern Africa'],
            'ET' => ['name' => 'Ethiopia', 'currency' => 'ETB', 'region' => 'East Africa'],
            'GA' => ['name' => 'Gabon', 'currency' => 'XAF', 'region' => 'Central Africa'],
            'GM' => ['name' => 'Gambia', 'currency' => 'GMD', 'region' => 'West Africa'],
            'GH' => ['name' => 'Ghana', 'currency' => 'GHS', 'region' => 'West Africa'],
            'GN' => ['name' => 'Guinea', 'currency' => 'GNF', 'region' => 'West Africa'],
            'GW' => ['name' => 'Guinea-Bissau', 'currency' => 'XOF', 'region' => 'West Africa'],
            'KE' => ['name' => 'Kenya', 'currency' => 'KES', 'region' => 'East Africa'],
            'LS' => ['name' => 'Lesotho', 'currency' => 'LSL', 'region' => 'Southern Africa'],
            'LR' => ['name' => 'Liberia', 'currency' => 'LRD', 'region' => 'West Africa'],
            'LY' => ['name' => 'Libya', 'currency' => 'LYD', 'region' => 'North Africa'],
            'MG' => ['name' => 'Madagascar', 'currency' => 'MGA', 'region' => 'East Africa'],
            'MW' => ['name' => 'Malawi', 'currency' => 'MWK', 'region' => 'East Africa'],
            'ML' => ['name' => 'Mali', 'currency' => 'XOF', 'region' => 'West Africa'],
            'MR' => ['name' => 'Mauritania', 'currency' => 'MRU', 'region' => 'West Africa'],
            'MU' => ['name' => 'Mauritius', 'currency' => 'MUR', 'region' => 'East Africa'],
            'MA' => ['name' => 'Morocco', 'currency' => 'MAD', 'region' => 'North Africa'],
            'MZ' => ['name' => 'Mozambique', 'currency' => 'MZN', 'region' => 'East Africa'],
            'NA' => ['name' => 'Namibia', 'currency' => 'NAD', 'region' => 'Southern Africa'],
            'NE' => ['name' => 'Niger', 'currency' => 'XOF', 'region' => 'West Africa'],
            'NG' => ['name' => 'Nigeria', 'currency' => 'NGN', 'region' => 'West Africa'],
            'RW' => ['name' => 'Rwanda', 'currency' => 'RWF', 'region' => 'East Africa'],
            'ST' => ['name' => 'São Tomé and Príncipe', 'currency' => 'STN', 'region' => 'Central Africa'],
            'SN' => ['name' => 'Senegal', 'currency' => 'XOF', 'region' => 'West Africa'],
            'SC' => ['name' => 'Seychelles', 'currency' => 'SCR', 'region' => 'East Africa'],
            'SL' => ['name' => 'Sierra Leone', 'currency' => 'SLL', 'region' => 'West Africa'],
            'SO' => ['name' => 'Somalia', 'currency' => 'SOS', 'region' => 'East Africa'],
            'ZA' => ['name' => 'South Africa', 'currency' => 'ZAR', 'region' => 'Southern Africa'],
            'SS' => ['name' => 'South Sudan', 'currency' => 'SSP', 'region' => 'East Africa'],
            'SD' => ['name' => 'Sudan', 'currency' => 'SDG', 'region' => 'North Africa'],
            'TZ' => ['name' => 'Tanzania', 'currency' => 'TZS', 'region' => 'East Africa'],
            'TG' => ['name' => 'Togo', 'currency' => 'XOF', 'region' => 'West Africa'],
            'TN' => ['name' => 'Tunisia', 'currency' => 'TND', 'region' => 'North Africa'],
            'UG' => ['name' => 'Uganda', 'currency' => 'UGX', 'region' => 'East Africa'],
            'ZM' => ['name' => 'Zambia', 'currency' => 'ZMW', 'region' => 'East Africa'],
            'ZW' => ['name' => 'Zimbabwe', 'currency' => 'ZWL', 'region' => 'East Africa'],
        ];

        return response()->json([
            'success' => true,
            'data' => array_map(function ($country, $code) {
                return array_merge(['code' => $code], $country);
            }, $countries, array_keys($countries)),
        ]);
    }

    /**
     * Get providers for a country.
     */
    public function countryProviders(string $code): JsonResponse
    {
        $code = strtoupper($code);
        $providers = AfricanMobileMoneyProvider::forCountry($code);

        return response()->json([
            'success' => true,
            'data' => array_map(function ($provider) {
                return [
                    'code' => $provider->value,
                    'label' => $provider->label(),
                    'phone_prefixes' => $provider->phonePrefixes(),
                    'supports_webhooks' => $provider->supportsWebhooks(),
                    'max_transaction_amount' => $provider->maxTransactionAmount(),
                    'fee_percent' => $provider->transactionFeePercent(),
                ];
            }, $providers),
        ]);
    }

    /**
     * Get currency for a country.
     */
    public function countryCurrency(string $code): JsonResponse
    {
        $code = strtoupper($code);
        $currency = AfricanCurrency::fromCountryCode($code);

        if (!$currency) {
            return response()->json([
                'success' => false,
                'error' => "Currency not found for country: $code",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'country_code' => $code,
                'currency_code' => $currency->value,
                'currency_name' => $currency->name(),
                'currency_symbol' => $currency->symbol(),
                'precision' => $currency->precision(),
            ],
        ]);
    }

    /**
     * Get regulators for a country.
     */
    public function countryRegulators(string $code): JsonResponse
    {
        $code = strtoupper($code);
        $regulators = AfricanRegulatoryAuthority::forCountry($code);

        return response()->json([
            'success' => true,
            'data' => array_map(function ($regulator) {
                return [
                    'code' => $regulator->value,
                    'name' => $regulator->name(),
                    'type' => $regulator->type(),
                    'country' => $regulator->countryCode(),
                    'website' => $regulator->website(),
                ];
            }, $regulators),
        ]);
    }

    /**
     * Detect provider from phone number.
     */
    public function detectProvider(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        $phoneNumber = $request->input('phone_number');
        $provider = AfricanMobileMoneyProvider::detectFromPhoneNumber($phoneNumber);

        if (!$provider) {
            return response()->json([
                'success' => false,
                'error' => "No provider detected for phone number: $phoneNumber",
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'phone_number' => $phoneNumber,
                'provider' => $provider->value,
                'provider_label' => $provider->label(),
                'country' => $provider->countryCode(),
                'currency' => $provider->currencyCode(),
            ],
        ]);
    }

    /**
     * Normalize phone number to international format.
     */
    public function normalizePhone(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        $phoneNumber = $request->input('phone_number');
        $providerCode = $request->input('provider');

        if ($providerCode) {
            $provider = AfricanMobileMoneyProvider::tryFrom($providerCode);
            if ($provider) {
                $normalized = $provider->normalizePhoneNumber($phoneNumber);
                return response()->json([
                    'success' => true,
                    'data' => [
                        'original' => $phoneNumber,
                        'normalized' => $normalized,
                        'provider' => $provider->value,
                    ],
                ]);
            }
        }

        // Try to detect provider and normalize
        $provider = AfricanMobileMoneyProvider::detectFromPhoneNumber($phoneNumber);
        if ($provider) {
            $normalized = $provider->normalizePhoneNumber($phoneNumber);
            return response()->json([
                'success' => true,
                'data' => [
                    'original' => $phoneNumber,
                    'normalized' => $normalized,
                    'provider' => $provider->value,
                    'detected' => true,
                ],
            ]);
        }

        // Basic normalization (remove non-digits, ensure country code)
        $normalized = preg_replace('/\D/', '', $phoneNumber);
        if (!str_starts_with($normalized, '2')) {
            // Assume Kenya if no country code
            $normalized = '254' . ltrim($normalized, '0');
        }

        return response()->json([
            'success' => true,
            'data' => [
                'original' => $phoneNumber,
                'normalized' => $normalized,
                'provider' => null,
                'detected' => false,
            ],
        ]);
    }

    /**
     * Get current exchange rates for African currencies.
     */
    public function exchangeRates(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'base' => 'sometimes|string|in:' . implode(',', AfricanCurrency::values()),
            'symbols' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        // This would typically come from an exchange rate service
        // For now, return mock data
        $base = $request->input('base', 'USD');
        $baseCurrency = AfricanCurrency::tryFrom($base) ?? AfricanCurrency::NGN;

        return response()->json([
            'success' => true,
            'data' => [
                'base' => $baseCurrency->value,
                'date' => now()->format('Y-m-d'),
                'rates' => [
                    'NGN' => 1500.00,
                    'KES' => 130.00,
                    'GHS' => 15.50,
                    'ZAR' => 18.50,
                    'UGX' => 3800.00,
                    'TZS' => 2600.00,
                    'RWF' => 1350.00,
                    'XOF' => 600.00,
                    'XAF' => 600.00,
                    'EGP' => 49.50,
                    'MAD' => 10.00,
                    'ETB' => 55.00,
                    'ZMW' => 26.00,
                    'MWK' => 1100.00,
                    'BWP' => 13.50,
                    'MZN' => 63.00,
                    'MUR' => 45.00,
                    'SCR' => 13.50,
                    'ZWL' => 32000.00,
                    'TND' => 3.10,
                    'DZD' => 135.00,
                    'LYD' => 4.80,
                    'AOA' => 830.00,
                    'CDF' => 2800.00,
                ],
            ],
        ]);
    }

    /**
     * Get exchange rate between two currencies.
     */
    public function exchangeRate(string $from, string $to): JsonResponse
    {
        $fromCurrency = AfricanCurrency::tryFrom($from);
        $toCurrency = AfricanCurrency::tryFrom($to);

        if (!$fromCurrency || !$toCurrency) {
            return response()->json([
                'success' => false,
                'error' => "Invalid currency code: $from or $to",
            ], 404);
        }

        // This would come from an exchange rate service
        // Mock rate calculation
        $rates = [
            'USD' => [
                'NGN' => 1500.00,
                'KES' => 130.00,
                'GHS' => 15.50,
                'ZAR' => 18.50,
                'UGX' => 3800.00,
                'TZS' => 2600.00,
            ],
        ];

        $rate = $rates[$fromCurrency->value][$toCurrency->value] ?? 1.0;

        return response()->json([
            'success' => true,
            'data' => [
                'from' => $fromCurrency->value,
                'to' => $toCurrency->value,
                'rate' => $rate,
                'date' => now()->format('Y-m-d'),
                'inverse' => round(1 / $rate, 6),
            ],
        ]);
    }

    /**
     * Get bank holidays for a country.
     */
    public function bankHolidays(string $country): JsonResponse
    {
        $country = strtoupper($country);

        // This would come from a holiday calendar service
        // Mock data for major African countries
        $holidays = [
            'KE' => ['2026-01-01', '2026-04-10', '2026-04-13', '2026-05-01', '2026-06-01', '2026-10-10', '2026-10-20', '2026-12-12', '2026-12-25', '2026-12-26'],
            'NG' => ['2026-01-01', '2026-04-10', '2026-04-13', '2026-05-01', '2026-05-27', '2026-06-12', '2026-10-01', '2026-12-25', '2026-12-26'],
            'GH' => ['2026-01-01', '2026-03-06', '2026-04-10', '2026-04-13', '2026-05-01', '2026-07-01', '2026-08-04', '2026-09-21', '2026-12-03', '2026-12-25', '2026-12-26'],
            'ZA' => ['2026-01-01', '2026-03-21', '2026-04-10', '2026-04-13', '2026-04-27', '2026-05-01', '2026-06-16', '2026-08-09', '2026-09-24', '2026-12-16', '2026-12-25', '2026-12-26'],
            'UG' => ['2026-01-01', '2026-01-26', '2026-04-10', '2026-04-13', '2026-05-01', '2026-06-03', '2026-06-09', '2026-10-09', '2026-12-25', '2026-12-26'],
            'TZ' => ['2026-01-01', '2026-01-12', '2026-04-10', '2026-04-13', '2026-04-26', '2026-05-01', '2026-07-07', '2026-10-14', '2026-12-09', '2026-12-25', '2026-12-26'],
            'RW' => ['2026-01-01', '2026-02-01', '2026-04-10', '2026-04-13', '2026-05-01', '2026-07-01', '2026-07-04', '2026-08-15', '2026-10-01', '2026-12-25', '2026-12-26'],
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'country' => $country,
                'year' => 2026,
                'holidays' => $holidays[$country] ?? [],
            ],
        ]);
    }
}