<?php

namespace MarketCanopy\Sdk\Client\V1\OneZerodlc\Campaigns;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CampaignsRequestBuilderPostRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CampaignsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public ?CampaignsRequestBuilderPostQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CampaignsRequestBuilderPostRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CampaignsRequestBuilderPostQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CampaignsRequestBuilderPostQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CampaignsRequestBuilderPostQueryParameters.
     * @param bool|null $draft Save as a draft without submitting (no fee, no completeness check)
     * @return CampaignsRequestBuilderPostQueryParameters
    */
    public static function createQueryParameters(?bool $draft = null): CampaignsRequestBuilderPostQueryParameters {
        return new CampaignsRequestBuilderPostQueryParameters($draft);
    }

}
