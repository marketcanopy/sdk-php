<?php

namespace MarketCanopy\Sdk\Client\V1\PhoneNumbers\Ports\PaymentOptions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentOptionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentOptionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentOptionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentOptionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentOptionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentOptionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentOptionsRequestBuilderGetQueryParameters.
     * @param string|null $organizationId Reviewers only: the organization that will pay. Everyone else gets their active organization.
     * @return PaymentOptionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $organizationId = null): PaymentOptionsRequestBuilderGetQueryParameters {
        return new PaymentOptionsRequestBuilderGetQueryParameters($organizationId);
    }

}
