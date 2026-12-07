<?php

namespace MarketCanopy\Sdk;

use Http\Promise\FulfilledPromise;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\Authentication\AccessTokenProvider;
use Microsoft\Kiota\Abstractions\Authentication\AllowedHostsValidator;

/** Hands the API key to Kiota's bearer provider. */
final class ApiKeyTokenProvider implements AccessTokenProvider
{
    private AllowedHostsValidator $hosts;

    public function __construct(private readonly string $apiKey)
    {
        $this->hosts = new AllowedHostsValidator();
    }

    public function getAuthorizationTokenAsync(string $url, array $additionalAuthenticationContext = []): Promise
    {
        return new FulfilledPromise($this->apiKey);
    }

    public function getAllowedHostsValidator(): AllowedHostsValidator
    {
        return $this->hosts;
    }
}
