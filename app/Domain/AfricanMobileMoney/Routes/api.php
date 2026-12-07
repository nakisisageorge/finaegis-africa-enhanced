<?php

declare(strict_types=1);

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionStatus;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyTransactionType;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| African Mobile Money API Routes
|--------------------------------------------------------------------------
|
| These routes expose the African Mobile Money functionality via REST API.
| All routes are protected by Sanctum authentication and tenant isolation.
|
*/

// Provider management
Route::prefix('african-mobile-money/providers')->group(function () {
    Route::get('/', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'index'])
        ->name('african-mobile-money.providers.index');

    Route::get('/available', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'available'])
        ->name('african-mobile-money.providers.available');

    Route::get('/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'show'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.providers.show');

    Route::get('/{provider}/status', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'status'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.providers.status');

    Route::get('/{provider}/capabilities', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'capabilities'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.providers.capabilities');

    Route::get('/{provider}/fee-schedule', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'feeSchedule'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.providers.fee-schedule');

    Route::get('/{provider}/billers', [\App\Domain\AfricanMobileMoney\Http\Controllers\ProviderController::class, 'billers'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.providers.billers');
});

// Transaction operations
Route::prefix('african-mobile-money/transactions')->group(function () {
    Route::post('/send', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'sendMoney'])
        ->name('african-mobile-money.transactions.send');

    Route::post('/receive', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'receiveMoney'])
        ->name('african-mobile-money.transactions.receive');

    Route::post('/transfer', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'transferMoney'])
        ->name('african-mobile-money.transactions.transfer');

    Route::post('/pay-merchant', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'payMerchant'])
        ->name('african-mobile-money.transactions.pay-merchant');

    Route::post('/pay-bill', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'payBill'])
        ->name('african-mobile-money.transactions.pay-bill');

    Route::post('/bulk-disburse', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'bulkDisburse'])
        ->name('african-mobile-money.transactions.bulk-disburse');

    Route::get('/', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'index'])
        ->name('african-mobile-money.transactions.index');

    Route::get('/{transaction}', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'show'])
        ->name('african-mobile-money.transactions.show');

    Route::get('/{transaction}/status', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'status'])
        ->name('african-mobile-money.transactions.status');

    Route::post('/{transaction}/retry', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'retry'])
        ->name('african-mobile-money.transactions.retry');

    Route::post('/{transaction}/refund', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'refund'])
        ->name('african-mobile-money.transactions.refund');

    Route::post('/{transaction}/reverse', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'reverse'])
        ->name('african-mobile-money.transactions.reverse');

    Route::post('/{transaction}/cancel', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'cancel'])
        ->name('african-mobile-money.transactions.cancel');

    Route::get('/phone/{phoneNumber}/history', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'history'])
        ->name('african-mobile-money.transactions.history');

    Route::post('/validate', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'validate'])
        ->name('african-mobile-money.transactions.validate');

    Route::post('/estimate-fees', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'estimateFees'])
        ->name('african-mobile-money.transactions.estimate-fees');

    Route::post('/compare-providers', [\App\Domain\AfricanMobileMoney\Http\Controllers\TransactionController::class, 'compareProviders'])
        ->name('african-mobile-money.transactions.compare-providers');
});

// Balance operations
Route::prefix('african-mobile-money/balance')->group(function () {
    Route::get('/{phoneNumber}', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'show'])
        ->name('african-mobile-money.balance.show');

    Route::get('/{phoneNumber}/all', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'allBalances'])
        ->name('african-mobile-money.balance.all');

    Route::get('/{phoneNumber}/history', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'history'])
        ->name('african-mobile-money.balance.history');

    Route::post('/{phoneNumber}/refresh', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'refresh'])
        ->name('african-mobile-money.balance.refresh');

    Route::post('/{phoneNumber}/notifications', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'setupNotifications'])
        ->name('african-mobile-money.balance.notifications');

    Route::get('/{phoneNumber}/alerts', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'alerts'])
        ->name('african-mobile-money.balance.alerts');

    Route::get('/{phoneNumber}/limits', [\App\Domain\AfricanMobileMoney\Http\Controllers\BalanceController::class, 'limits'])
        ->name('african-mobile-money.balance.limits');
});

// KYC operations
Route::prefix('african-mobile-money/kyc')->group(function () {
    Route::post('/', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'initiate'])
        ->name('african-mobile-money.kyc.initiate');

    Route::get('/{phoneNumber}', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'show'])
        ->name('african-mobile-money.kyc.show');

    Route::get('/{phoneNumber}/all', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'allProfiles'])
        ->name('african-mobile-money.kyc.all');

    Route::post('/{phoneNumber}/documents', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'submitDocuments'])
        ->name('african-mobile-money.kyc.documents');

    Route::post('/{phoneNumber}/upgrade', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'upgradeTier'])
        ->name('african-mobile-money.kyc.upgrade');

    Route::post('/{phoneNumber}/verify-document', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'verifyDocument'])
        ->name('african-mobile-money.kyc.verify-document');

    Route::post('/{phoneNumber}/face-match', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'faceMatch'])
        ->name('african-mobile-money.kyc.face-match');

    Route::post('/{phoneNumber}/sanctions-screen', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'sanctionsScreen'])
        ->name('african-mobile-money.kyc.sanctions-screen');

    Route::post('/batch', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'batchKYC'])
        ->name('african-mobile-money.kyc.batch');

    Route::delete('/{phoneNumber}', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'revoke'])
        ->name('african-mobile-money.kyc.revoke');

    Route::get('/statistics/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\KYCController::class, 'statistics'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.kyc.statistics');
});

// Fee estimation
Route::prefix('african-mobile-money/fees')->group(function () {
    Route::post('/estimate', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'estimate'])
        ->name('african-mobile-money.fees.estimate');

    Route::post('/compare', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'compare'])
        ->name('african-mobile-money.fees.compare');

    Route::get('/breakdown/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'breakdown'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.fees.breakdown');

    Route::get('/schedule/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'schedule'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.fees.schedule');

    Route::post('/cross-border', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'crossBorder'])
        ->name('african-mobile-money.fees.cross-border');

    Route::get('/promotions/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\FeeController::class, 'promotions'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.fees.promotions');
});

// Currency and country utilities
Route::prefix('african-mobile-money/utils')->group(function () {
    Route::get('/currencies', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'currencies'])
        ->name('african-mobile-money.utils.currencies');

    Route::get('/currency/{currency}', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'currency'])
        ->where('currency', implode('|', AfricanCurrency::values()))
        ->name('african-mobile-money.utils.currency');

    Route::get('/countries', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'countries'])
        ->name('african-mobile-money.utils.countries');

    Route::get('/country/{code}/providers', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'countryProviders'])
        ->name('african-mobile-money.utils.country-providers');

    Route::get('/country/{code}/currency', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'countryCurrency'])
        ->name('african-mobile-money.utils.country-currency');

    Route::get('/country/{code}/regulators', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'countryRegulators'])
        ->name('african-mobile-money.utils.country-regulators');

    Route::post('/detect-provider', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'detectProvider'])
        ->name('african-mobile-money.utils.detect-provider');

    Route::post('/normalize-phone', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'normalizePhone'])
        ->name('african-mobile-money.utils.normalize-phone');

    Route::get('/exchange-rates', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'exchangeRates'])
        ->name('african-mobile-money.utils.exchange-rates');

    Route::get('/exchange-rate/{from}/{to}', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'exchangeRate'])
        ->where('from', implode('|', AfricanCurrency::values()))
        ->where('to', implode('|', AfricanCurrency::values()))
        ->name('african-mobile-money.utils.exchange-rate');

    Route::get('/bank-holidays/{country}', [\App\Domain\AfricanMobileMoney\Http\Controllers\UtilityController::class, 'bankHolidays'])
        ->name('african-mobile-money.utils.bank-holidays');
});

// Webhook endpoints (public, no auth)
Route::prefix('african-mobile-money/webhooks')->group(function () {
    Route::post('/{provider}', [\App\Domain\AfricanMobileMoney\Http\Controllers\WebhookController::class, 'handle'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.webhooks.handle')
        ->withoutMiddleware(['auth:sanctum', 'tenant']);

    Route::post('/{provider}/test', [\App\Domain\AfricanMobileMoney\Http\Controllers\WebhookController::class, 'test'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('african-mobile-money.webhooks.test')
        ->withoutMiddleware(['auth:sanctum', 'tenant']);
});

// Admin routes
Route::prefix('admin/african-mobile-money')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/dashboard', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'dashboard'])
        ->name('admin.african-mobile-money.dashboard');

    Route::get('/providers', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'providers'])
        ->name('admin.african-mobile-money.providers');

    Route::post('/providers/{provider}/toggle', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'toggleProvider'])
        ->where('provider', implode('|', AfricanMobileMoneyProvider::values()))
        ->name('admin.african-mobile-money.providers.toggle');

    Route::get('/transactions', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'transactions'])
        ->name('admin.african-mobile-money.transactions');

    Route::get('/kyc', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'kyc'])
        ->name('admin.african-mobile-money.kyc');

    Route::get('/compliance', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'compliance'])
        ->name('admin.african-mobile-money.compliance');

    Route::get('/analytics', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'analytics'])
        ->name('admin.african-mobile-money.analytics');

    Route::post('/sync-rates', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'syncRates'])
        ->name('admin.african-mobile-money.sync-rates');

    Route::get('/health', [\App\Domain\AfricanMobileMoney\Http\Controllers\AdminController::class, 'health'])
        ->name('admin.african-mobile-money.health');
});