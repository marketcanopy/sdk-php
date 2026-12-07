<?php

namespace MarketCanopy\Sdk\Client\V1\Activities;

use MarketCanopy\Sdk\Client\Models\ActivitiesPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ActivitiesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ActivitiesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ActivitiesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ActivitiesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ActivitiesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ActivitiesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ActivitiesRequestBuilderGetQueryParameters.
     * @param array<string>|null $activityType Filter by activity type string(s)
     * @param string|null $activityTypeId Filter by ActivityType id
     * @param float|null $limit Items per page
     * @param string|null $occurredAtFrom OccurredAt >= (ISO date)
     * @param string|null $occurredAtTo OccurredAt <= (ISO date)
     * @param float|null $page Page number (1-indexed)
     * @param array<ActivitiesPopulateParam>|null $populate Repeatable relations to populate. Supported: activityTypeId, createdBy
     * @param string|null $refId Referenced entity id
     * @param GetRefTypeQueryParameterType|null $refType 
     * @param GetSourceQueryParameterType|null $source 
     * @return ActivitiesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $activityType = null, ?string $activityTypeId = null, ?float $limit = null, ?string $occurredAtFrom = null, ?string $occurredAtTo = null, ?float $page = null, ?array $populate = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?GetSourceQueryParameterType $source = null): ActivitiesRequestBuilderGetQueryParameters {
        return new ActivitiesRequestBuilderGetQueryParameters($activityType, $activityTypeId, $limit, $occurredAtFrom, $occurredAtTo, $page, $populate, $refId, $refType, $source);
    }

}
