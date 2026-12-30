<?php

namespace App\Services\WhatsApp;

use RuntimeException;
use Throwable;

/**
 * Raised whenever the WhatsApp API cannot fulfil a request.
 *
 * The exception message is meant for logs and never contains credentials,
 * recipients or message contents. Use userMessage() for the interface.
 */
class WhatsAppException extends RuntimeException
{
    private function __construct(string $message, private readonly string $userMessageKey, ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }

    public static function notConfigured(): self
    {
        return new self(
            'The WhatsApp API URL or key is not configured.',
            'The WhatsApp API is not configured. Ask an administrator to review the environment settings.',
        );
    }

    public static function unreachable(string $operation): self
    {
        return new self(
            "WhatsApp API unreachable during [{$operation}].",
            'The WhatsApp API is not responding. Try again in a few moments.',
        );
    }

    public static function rejected(string $operation, int $status): self
    {
        return new self(
            "WhatsApp API rejected [{$operation}] with HTTP status {$status}.",
            'The WhatsApp API could not complete the request. Check the instance and try again.',
        );
    }

    public static function duplicateInstance(): self
    {
        return new self(
            'The instance already exists.',
            'An instance with this name already exists.',
        );
    }

    public function userMessage(): string
    {
        return __($this->userMessageKey);
    }
}
