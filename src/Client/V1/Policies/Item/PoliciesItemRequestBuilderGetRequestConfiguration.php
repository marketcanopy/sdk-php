<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item;

use MarketCanopy\Sdk\Client\Models\PoliciesPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PoliciesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PoliciesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PoliciesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PoliciesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PoliciesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PoliciesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PoliciesItemRequestBuilderGetQueryParameters.
     * @param array<PoliciesPopulateParam>|null $populate Repeatable relations to populate. Example: ?populate=quoteId&populate=applicationId. When quoteId is included, the service also populates nested carrierAppointmentId and its carrierId (no extra populate tokens).
     * @return PoliciesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $populate = null): PoliciesItemRequestBuilderGetQueryParameters {
        return new PoliciesItemRequestBuilderGetQueryParameters($populate);
    }

}
