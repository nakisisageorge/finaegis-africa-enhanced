<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Contracts;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\ValueObjects\MobileMoneyKYCProfile;
use App\Domain\AfricanMobileMoney\Exceptions\MobileMoneyProviderException;

/**
 * Interface for mobile money KYC (Know Your Customer) verification service.
 *
 * Handles identity verification across different providers and regulatory regimes.
 */
interface MobileMoneyKYCServiceInterface
{
    /**
     * Initiate KYC verification for a user.
     *
     * @param array<string, mixed> $data {
     *     @var string $phoneNumber User's phone number
     *     @var string $provider Provider code
     *     @var string $firstName First name
     *     @var string $lastName Last name
     *     @var string $idType ID document type (national_id, passport, drivers_license, voter_id)
     *     @var string $idNumber ID document number
     *     @var string|null $idExpiry ID expiry date (YYYY-MM-DD)
     *     @var string $selfieBase64 Base64 encoded selfie image
     *     @var string|null $addressLine1 Address line 1
     *     @var string|null $addressLine2 Address line 2
     *     @var string|null $city City
     *     @var string|null $state State/Province
     *     @var string|null $postalCode Postal code
     *     @var string $country ISO 3166-1 alpha-2 country code
     *     @var string|null $dateOfBirth Date of birth (YYYY-MM-DD)
     *     @var string|null $gender Gender (M/F/O)
     *     @var array<string, mixed> $metadata Additional metadata
     * }
     * @return MobileMoneyKYCProfile
     * @throws MobileMoneyProviderException
     */
    public function initiateKYC(array $data): MobileMoneyKYCProfile;

    /**
     * Get KYC status for a phone number.
     *
     * @throws MobileMoneyProviderException
     */
    public function getKYCStatus(string $phoneNumber, ?AfricanMobileMoneyProvider $provider = null): MobileMoneyKYCProfile;

    /**
     * Submit additional documents for KYC.
     *
     * @param array<string, mixed> $documents {
     *     @var string $documentType Type of document (proof_of_address, source_of_funds, business_registration, tax_certificate)
     *     @var string $fileBase64 Base64 encoded document
     *     @var string $mimeType MIME type
     * }
     * @return MobileMoneyKYCProfile
     * @throws MobileMoneyProviderException
     */
    public function submitDocuments(string $phoneNumber, array $documents): MobileMoneyKYCProfile;

    /**
     * Upgrade KYC tier for a user.
     *
     * @throws MobileMoneyProviderException
     */
    public function upgradeTier(string $phoneNumber, MobileMoneyKYCTier $targetTier, array $additionalData = []): MobileMoneyKYCProfile;

    /**
     * Check if KYC is required for a transaction.
     *
     * @return bool
     */
    public function isKYCRequired(string $phoneNumber, int $amount, AfricanMobileMoneyProvider $provider): bool;

    /**
     * Get KYC requirements for a provider and tier.
     *
     * @return array<string, mixed> Requirements checklist
     */
    public function getKYCRequirements(AfricanMobileMoneyProvider $provider, MobileMoneyKYCTier $tier): array;

    /**
     * Verify a document using OCR/AI.
     *
     * @param array<string, mixed> $data {
     *     @var string $documentType
     *     @var string $fileBase64
     *     @var string $mimeType
     * }
     * @return array{valid: bool, extracted_data: array<string, mixed>, confidence: float, errors: array<string>}
     */
    public function verifyDocument(array $data): array;

    /**
     * Perform face match between selfie and ID photo.
     *
     * @return array{matched: bool, confidence: float, liveness_check: bool}
     */
    public function faceMatch(string $selfieBase64, string $idPhotoBase64): array;

    /**
     * Check against sanctions/PEP lists.
     *
     * @return array{clear: bool, matches: array<string, mixed>}
     */
    public function sanctionsScreen(string $firstName, string $lastName, string $dateOfBirth, string $country): array;

    /**
     * Get KYC profile by reference ID.
     *
     * @throws MobileMoneyProviderException
     */
    public function getKYCProfile(string $referenceId): MobileMoneyKYCProfile;

    /**
     * List KYC profiles for a user (across providers).
     *
     * @return array<MobileMoneyKYCProfile>
     */
    public function listKYCProfiles(string $phoneNumber): array;

    /**
     * Expire/revoke a KYC profile.
     *
     * @throws MobileMoneyProviderException
     */
    public function revokeKYC(string $phoneNumber, AfricanMobileMoneyProvider $provider, string $reason): bool;

    /**
     * Get KYC statistics for a provider.
     *
     * @return array<string, mixed>
     */
    public function getKYCStatistics(AfricanMobileMoneyProvider $provider): array;

    /**
     * Batch KYC verification for bulk onboarding.
     *
     * @param array<array<string, mixed>> $applicants
     * @return array<MobileMoneyKYCProfile>
     */
    public function batchKYC(array $applicants): array;
}