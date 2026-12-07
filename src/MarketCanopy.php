<?php

namespace MarketCanopy\Sdk;

use MarketCanopy\Sdk\Client\MarketCanopyClient;
use Microsoft\Kiota\Abstractions\Authentication\BaseBearerTokenAuthenticationProvider;
use Microsoft\Kiota\Http\GuzzleRequestAdapter;

/** Entry point for the Market Canopy API client. */
final class MarketCanopy
{
    public const DEFAULT_BASE_URL = 'https://api.marketcanopy.com';

    /** Creates a client that sends the API key as `Authorization: Bearer <key>`. */
    public static function createClient(string $apiKey, string $baseUrl = self::DEFAULT_BASE_URL): MarketCanopyClient
    {
        $auth = new BaseBearerTokenAuthenticationProvider(new ApiKeyTokenProvider($apiKey));
        $adapter = new GuzzleRequestAdapter($auth);
        $adapter->setBaseUrl($baseUrl);
        return new MarketCanopyClient($adapter);
    }
}
