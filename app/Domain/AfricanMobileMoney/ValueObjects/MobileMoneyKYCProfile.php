<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\ValueObjects;

use App\Domain\AfricanMobileMoney\Enums\AfricanMobileMoneyProvider;
use App\Domain\AfricanMobileMoney\Enums\MobileMoneyKYCTier;
use App\Domain\AfricanMobileMoney\Enums\AfricanRegulatoryAuthority;

/**
 * Value object representing a mobile money KYC profile.
 */
readonly class MobileMoneyKYCProfile
{
    /**
     * @param array<string, mixed> $documents Submitted documents
     * @param array<string, mixed> $verificationChecks Verification check results
     * @param array<string, mixed> $metadata Additional metadata
     */
    public function __construct(
        public string $id,
        public string $phoneNumber,
        public AfricanMobileMoneyProvider $provider,
        public MobileMoneyKYCTier $currentTier,
        public MobileMoneyKYCTier $targetTier,
        public string $status, // pending, in_review, approved, rejected, expired, revoked
        public string $firstName,
        public string $lastName,
        public string $idType, // national_id, passport, drivers_license, voter_id
        public string $idNumber,
        public ?string $idExpiry = null,
        public ?string $selfieHash = null,
        public ?string $addressLine1 = null,
        public ?string $addressLine2 = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $postalCode = null,
        public string $country = 'KE',
        public ?string $dateOfBirth = null,
        public ?string $gender = null,
        public ?string $email = null,
        public array $documents = [],
        public array $verificationChecks = [],
        public ?\DateTimeImmutable $submittedAt = null,
        public ?\DateTimeImmutable $reviewedAt = null,
        public ?\DateTimeImmutable $approvedAt = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $rejectionReason = null,
        public ?string $rejectionCode = null,
        public ?AfricanRegulatoryAuthority $regulator = null,
        public array $metadata = [],
    ) {}

    /**
     * Create a new KYC profile submission.
     */
    public static function create(
        string $phoneNumber,
        AfricanMobileMoneyProvider $provider,
        MobileMoneyKYCTier $targetTier,
        string $firstName,
        string $lastName,
        string $idType,
        string $idNumber,
        string $country,
        ?string $idExpiry = null,
        ?string $selfieBase64 = null,
        ?string $addressLine1 = null,
        ?string $addressLine2 = null,
        ?string $city = null,
        ?string $state = null,
        ?string $postalCode = null,
        ?string $dateOfBirth = null,
        ?string $gender = null,
        ?string $email = null,
        ?AfricanRegulatoryAuthority $regulator = null,
        array $metadata = [],
    ): self {
        $selfieHash = $selfieBase64 ? hash('sha256', $selfieBase64) : null;

        return new self(
            id: (string) \Illuminate\Support\Str::uuid(),
            phoneNumber: $phoneNumber,
            provider: $provider,
            currentTier: MobileMoneyKYCTier::TIER_0,
            targetTier: $targetTier,
            status: 'pending',
            firstName: $firstName,
            lastName: $lastName,
            idType: $idType,
            idNumber: $idNumber,
            idExpiry: $idExpiry,
            selfieHash: $selfieHash,
            addressLine1: $addressLine1,
            addressLine2: $addressLine2,
            city: $city,
            state: $state,
            postalCode: $postalCode,
            country: $country,
            dateOfBirth: $dateOfBirth,
            gender: $gender,
            email: $email,
            regulator: $regulator,
            metadata: $metadata,
            submittedAt: new \DateTimeImmutable(),
        );
    }

    /**
     * Get full name.
     */
    public function fullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    /**
     * Check if KYC is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if KYC is pending.
     */
    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'in_review'], true);
    }

    /**
     * Check if KYC was rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if KYC is expired.
     */
    public function isExpired(): bool
    {
        if ($this->expiresAt === null) {
            return false;
        }
        return $this->expiresAt < new \DateTimeImmutable();
    }

    /**
     * Check if KYC is revoked.
     */
    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    /**
     * Check if KYC is active (approved and not expired).
     */
    public function isActive(): bool
    {
        return $this->isApproved() && !$this->isExpired() && !$this->isRevoked();
    }

    /**
     * Get current effective tier.
     */
    public function effectiveTier(): MobileMoneyKYCTier
    {
        if ($this->isActive()) {
            return $this->currentTier;
        }
        return MobileMoneyKYCTier::TIER_0;
    }

    /**
     * Get formatted address.
     */
    public function formattedAddress(): string
    {
        $parts = array_filter([
            $this->addressLine1,
            $this->addressLine2,
            $this->city,
            $this->state,
            $this->postalCode,
            $this->country,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get verification completion percentage.
     */
    public function completionPercentage(): int
    {
        $checks = [
            'id_document' => !empty($this->idNumber),
            'selfie' => !empty($this->selfieHash),
            'address' => !empty($this->addressLine1) && !empty($this->city),
            'date_of_birth' => !empty($this->dateOfBirth),
        ];

        if ($this->targetTier >= MobileMoneyKYCTier::TIER_3) {
            $checks['biometric'] = isset($this->verificationChecks['biometric_verified']) && $this->verificationChecks['biometric_verified'];
            $checks['proof_of_address'] = isset($this->documents['proof_of_address']);
        }

        if ($this->targetTier === MobileMoneyKYCTier::TIER_4) {
            $checks['source_of_funds'] = isset($this->documents['source_of_funds']);
            $checks['business_registration'] = isset($this->documents['business_registration']);
            $checks['tax_certificate'] = isset($this->documents['tax_certificate']);
        }

        $completed = array_filter($checks);
        return (int) round((count($completed) / count($checks)) * 100);
    }

    /**
     * Convert to array for serialization.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'phone_number' => $this->phoneNumber,
            'provider' => $this->provider->value,
            'provider_label' => $this->provider->label(),
            'current_tier' => $this->currentTier->value,
            'current_tier_label' => $this->currentTier->label(),
            'target_tier' => $this->targetTier->value,
            'target_tier_label' => $this->targetTier->label(),
            'effective_tier' => $this->effectiveTier()->value,
            'effective_tier_label' => $this->effectiveTier()->label(),
            'status' => $this->status,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'full_name' => $this->fullName(),
            'id_type' => $this->idType,
            'id_number' => $this->idNumber,
            'id_expiry' => $this->idExpiry,
            'address' => $this->formattedAddress(),
            'address_line1' => $this->addressLine1,
            'address_line2' => $this->addressLine2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
            'date_of_birth' => $this->dateOfBirth,
            'gender' => $this->gender,
            'email' => $this->email,
            'documents' => $this->documents,
            'verification_checks' => $this->verificationChecks,
            'submitted_at' => $this->submittedAt?->format(\DateTimeInterface::ATOM),
            'reviewed_at' => $this->reviewedAt?->format(\DateTimeInterface::ATOM),
            'approved_at' => $this->approvedAt?->format(\DateTimeInterface::ATOM),
            'expires_at' => $this->expiresAt?->format(\DateTimeInterface::ATOM),
            'rejection_reason' => $this->rejectionReason,
            'rejection_code' => $this->rejectionCode,
            'regulator' => $this->regulator?->value,
            'regulator_name' => $this->regulator?->name(),
            'metadata' => $this->metadata,
            'is_approved' => $this->isApproved(),
            'is_pending' => $this->isPending(),
            'is_rejected' => $this->isRejected(),
            'is_expired' => $this->isExpired(),
            'is_revoked' => $this->isRevoked(),
            'is_active' => $this->isActive(),
            'completion_percentage' => $this->completionPercentage(),
        ];
    }
}