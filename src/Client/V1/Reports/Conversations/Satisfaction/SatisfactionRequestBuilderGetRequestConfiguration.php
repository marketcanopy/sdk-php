<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Conversations\Satisfaction;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SatisfactionRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SatisfactionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SatisfactionRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SatisfactionRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SatisfactionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SatisfactionRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SatisfactionRequestBuilderGetQueryParameters.
     * @param string|null $from Inclusive lower bound on when the conversation opened. An ISO instant, or `YYYY-MM-DD` in the report timezone.
     * @param float|null $limit 
     * @param float|null $maxScore Only conversations whose rating or AI score is at most this value.
     * @param float|null $page 
     * @param string|null $timezone IANA timezone
     * @param string|null $to EXCLUSIVE upper bound, same forms.
     * @return SatisfactionRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $from = null, ?float $limit = null, ?float $maxScore = null, ?float $page = null, ?string $timezone = null, ?string $to = null): SatisfactionRequestBuilderGetQueryParameters {
        return new SatisfactionRequestBuilderGetQueryParameters($from, $limit, $maxScore, $page, $timezone, $to);
    }

}
