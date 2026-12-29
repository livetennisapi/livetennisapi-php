<?php

declare(strict_types=1);

namespace LiveTennisApi\Exception;

/**
 * 403. The endpoint exists but your tier does not unlock it.
 *
 * This is NOT an authentication failure. The key is valid. The plan is too low.
 * The API names the plan it needs in the body's `upgrade_tier`, and
 * `requiredTier` is that plan. When the body names none, `requiredTier`
 * falls back to the library's own path table, and the message says
 * "a higher plan" instead of naming one.
 */
class UpgradeRequired extends ApiStatusError
{
    private readonly ?string $requiredTier;

    /**
     * @param mixed                 $body
     * @param array<string, string> $headers
     * @param string|null           $requiredTier Fallback plan for a body that names none.
     */
    public function __construct(
        string $message,
        int $statusCode,
        mixed $body = null,
        array $headers = [],
        ?string $requestUrl = null,
        ?string $requiredTier = null,
    ) {
        $named = ErrorFactory::tierFromBody($body);
        $this->requiredTier = $named ?? $requiredTier;

        $plan = $named !== null ? "the {$named} plan" : 'a higher plan';
        $message = "{$message}: this endpoint needs {$plan}. See https://livetennisapi.com/#pricing";

        parent::__construct($message, $statusCode, $body, $headers, $requestUrl);
    }

    /**
     * The plan that unlocks the endpoint: the body's `upgrade_tier` when it
     * names one, else the library's path table. Null for an unknown path.
     */
    public function getRequiredTier(): ?string
    {
        return $this->requiredTier;
    }
}
