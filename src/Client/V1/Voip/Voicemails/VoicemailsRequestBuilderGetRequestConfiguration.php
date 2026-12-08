<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Voicemails;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class VoicemailsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var VoicemailsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?VoicemailsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new VoicemailsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param VoicemailsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?VoicemailsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new VoicemailsRequestBuilderGetQueryParameters.
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param bool|null $unread When true, return only unread messages
     * @param string|null $userRef Narrow to the voicemail of a single user (ADR 0177)
     * @return VoicemailsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?bool $unread = null, ?string $userRef = null): VoicemailsRequestBuilderGetQueryParameters {
        return new VoicemailsRequestBuilderGetQueryParameters($dateFrom, $dateTo, $limit, $page, $search, $sortBy, $sortOrder, $unread, $userRef);
    }

}
