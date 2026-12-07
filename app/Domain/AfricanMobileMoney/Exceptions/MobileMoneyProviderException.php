<?php

declare(strict_types=1);

namespace App\Domain\AfricanMobileMoney\Exceptions;

use Exception;

/**
 * Base exception for African Mobile Money domain.
 */
class MobileMoneyProviderException extends Exception
{
    public function __construct(
        string $message = 'Mobile money provider error',
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?string $providerCode = null,
        public readonly ?string $providerMessage = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Create exception from provider response.
     *
     * @param array<string, mixed> $response
     */
    public static function fromProviderResponse(array $response, string $provider): self
    {
        $code = $response['code'] ?? $response['error_code'] ?? $response['status_code'] ?? 0;
        $message = $response['message'] ?? $response['error_message'] ?? $response['error'] ?? 'Unknown provider error';

        return new self(
            message: "[$provider] $message",
            code: (int) $code,
            providerCode: (string) $code,
            providerMessage: $message,
        );
    }
}