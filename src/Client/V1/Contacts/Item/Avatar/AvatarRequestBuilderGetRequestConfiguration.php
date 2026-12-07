<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Item\Avatar;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AvatarRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AvatarRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AvatarRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AvatarRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AvatarRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AvatarRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AvatarRequestBuilderGetQueryParameters.
     * @param bool|null $redirect Set to false to receive the storage URL as JSON instead of a 302. Clients that cannot follow a cookie-authenticated redirect from an <img> tag — the desktop shell, which proxies API calls over IPC — use this form and load the returned URL directly.
     * @param string|null $v Cache-busting token. Ignored by the server; it carries the avatar file id so a replaced avatar gets a new URL.
     * @return AvatarRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $redirect = null, ?string $v = null): AvatarRequestBuilderGetQueryParameters {
        return new AvatarRequestBuilderGetQueryParameters($redirect, $v);
    }

}
