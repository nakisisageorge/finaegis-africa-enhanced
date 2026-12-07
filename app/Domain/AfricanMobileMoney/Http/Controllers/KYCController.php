<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Http\Controllers;

use App\Domain\AfricanMobileMoney\Contracts\MobileMoneyKYCServiceInterface;
use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\AfricanCurrency;
use App\Domain\AfricanMobileMoney\Enums\AfricanRegulatoryAuthority;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyValidationException;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyKYCProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KYCController extends Controller
{
    public function __construct(
        private readonly MobileMoneyKYCServiceInterface $kycService,
    ) {}

    /**
     * Initiate KYC verification.
     */
    public function initiate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:20',
            'provider' => 'required|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'target_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'id_type' => 'required|string|in:national_id,passport,drivers_license,voter_id',
            'id_number' => 'required|string|max:50',
            'id_expiry' => 'sometimes|date|after:today',
            'selfie_base64' => 'required|string',
            'address_line1' => 'sometimes|string|max:255',
            'address_line2' => 'sometimes|string|max:255',
            'city' => 'sometimes|string|max:100',
            'state' => 'sometimes|string|max:100',
            'postal_code' => 'sometimes|string|max:20',
            'country' => 'required|string|size:2',
            'date_of_birth' => 'sometimes|date|before:today',
            'gender' => 'sometimes|string|in:M,F,O',
            'email' => 'sometimes|email|max:255',
            'metadata' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $data = $request->only([
                'phone_number', 'provider', 'target_tier', 'first_name', 'last_name',
                'id_type', 'id_number', 'id_expiry', 'selfie_base64', 'address_line1',
                'address_line2', 'city', 'state', 'postal_code', 'country', 'date_of_birth',
                'gender', 'email', 'metadata',
            ]);

            $data['provider'] = AfricanMobileMoneyProvider::tryFrom($data['provider']) ?? throw new MobileMoneyValidationException('Invalid provider');
            $data['target_tier'] = MobileMoneyKYCTier::tryFrom($data['target_tier']) ?? throw new MobileMoneyValidationException('Invalid KYC tier');

            $profile = $this->kycService->initiateKYC($data);

            return response()->json([
                'success' => true,
                'data' => $profile->toArray(),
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
     * Get KYC status for a phone number.
     */
    public function show(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'sometimes|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $provider = $request->input('provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('provider')) : null;

            $profile = $this->kycService->getKYCStatus($phoneNumber, $provider);

            return response()->json([
                'success' => true,
                'data' => $profile->toArray(),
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
     * Get all KYC profiles for a phone number across providers.
     */
    public function allProfiles(string $phoneNumber): JsonResponse
    {
        try {
            $profiles = $this->kycService->listKYCProfiles($phoneNumber);

            return response()->json([
                'success' => true,
                'data' => array_map(function ($p) { return $p->toArray(); }, $profiles),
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
     * Submit additional documents for KYC.
     */
    public function submitDocuments(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'documents' => 'required|array|min:1',
            'documents.*.document_type' => 'required|string|in:proof_of_address,source_of_funds,business_registration,tax_certificate',
            'documents.*.file_base64' => 'required|string',
            'documents.*.mime_type' => 'required|string|in:application/pdf,image/jpeg,image/png',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $documents = $request->input('documents');
            $profile = $this->kycService->submitDocuments($phoneNumber, $documents);

            return response()->json([
                'success' => true,
                'data' => $profile->toArray(),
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
     * Upgrade KYC tier.
     */
    public function upgradeTier(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'target_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
            'additional_data' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $targetTier = MobileMoneyKYCTier::from($request->input('target_tier'));
            $additionalData = $request->input('additional_data', []);

            $profile = $this->kycService->upgradeTier($phoneNumber, $targetTier, $additionalData);

            return response()->json([
                'success' => true,
                'data' => $profile->toArray(),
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
     * Verify a document using OCR/AI.
     */
    public function verifyDocument(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'document_type' => 'required|string',
            'file_base64' => 'required|string',
            'mime_type' => 'required|string|in:application/pdf,image/jpeg,image/png',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $result = $this->kycService->verifyDocument($request->only(['document_type', 'file_base64', 'mime_type']));

            return response()->json([
                'success' => true,
                'data' => $result,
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
     * Perform face match between selfie and ID photo.
     */
    public function faceMatch(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'selfie_base64' => 'required|string',
            'id_photo_base64' => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $result = $this->kycService->faceMatch(
                $request->input('selfie_base64'),
                $request->input('id_photo_base64')
            );

            return response()->json([
                'success' => true,
                'data' => $result,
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
     * Check against sanctions/PEP lists.
     */
    public function sanctionsScreen(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before:today',
            'country' => 'required|string|size:2',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $result = $this->kycService->sanctionsScreen(
                $request->input('first_name'),
                $request->input('last_name'),
                $request->input('date_of_birth'),
                $request->input('country')
            );

            return response()->json([
                'success' => true,
                'data' => $result,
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
     * Batch KYC verification for bulk onboarding.
     */
    public function batchKYC(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'applicants' => 'required|array|min:1|max:100',
            'applicants.*.phone_number' => 'required|string|max:20',
            'applicants.*.provider' => 'required|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'applicants.*.target_tier' => 'required|string|in:' . implode(',', MobileMoneyKYCTier::values()),
            'applicants.*.first_name' => 'required|string|max:100',
            'applicants.*.last_name' => 'required|string|max:100',
            'applicants.*.id_type' => 'required|string|in:national_id,passport,drivers_license,voter_id',
            'applicants.*.id_number' => 'required|string|max:50',
            'applicants.*.id_expiry' => 'sometimes|date|after:today',
            'applicants.*.selfie_base64' => 'required|string',
            'applicants.*.country' => 'required|string|size:2',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $applicants = $request->input('applicants');
            $profiles = $this->kycService->batchKYC($applicants);

            return response()->json([
                'success' => true,
                'data' => array_map(function ($p) { return $p->toArray(); }, $profiles),
                'count' => count($profiles),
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
     * Get KYC statistics for a provider.
     */
    public function statistics(string $provider): JsonResponse
    {
        $providerEnum = AfricanMobileMoneyProvider::tryFrom($provider);

        if (!$providerEnum) {
            return response()->json([
                'success' => false,
                'error' => "Provider not found: $provider",
            ], 404);
        }

        try {
            $stats = $this->kycService->getKYCStatistics($providerEnum);

            return response()->json([
                'success' => true,
                'data' => $stats,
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
     * Revoke KYC for a phone number.
     */
    public function revoke(Request $request, string $phoneNumber): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|string|in:' . implode(',', AfricanMobileMoneyProvider::values()),
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            throw new MobileMoneyValidationException::fromArray($validator->errors()->toArray());
        }

        try {
            $provider = $request->input('provider') ? AfricanMobileMoneyProvider::tryFrom($request->input('provider')) : null;
            $reason = $request->input('reason');

            $result = $this->kycService->revokeKYC($phoneNumber, $provider, $reason);

            return response()->json([
                'success' => $result,
                'data' => ['revoked' => $result],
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