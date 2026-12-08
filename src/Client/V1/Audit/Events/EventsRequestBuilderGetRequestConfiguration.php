<?php

namespace MarketCanopy\Sdk\Client\V1\Audit\Events;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class EventsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var EventsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?EventsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new EventsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param EventsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?EventsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new EventsRequestBuilderGetQueryParameters.
     * @param GetActionQueryParameterType|null $action 
     * @param string|null $actorUserId 
     * @param string|null $cursor Opaque continuation token from the previous page. Keyset-based, so a page never shifts under a reader while new events are appended.
     * @param float|null $limit 
     * @param DateTime|null $occurredFrom Inclusive lower bound on occurredAt (ISO 8601)
     * @param DateTime|null $occurredTo Exclusive upper bound on occurredAt (ISO 8601)
     * @param string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
     * @param string|null $subjectId 
     * @param string|null $subjectType 
     * @return EventsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetActionQueryParameterType $action = null, ?string $actorUserId = null, ?string $cursor = null, ?float $limit = null, ?DateTime $occurredFrom = null, ?DateTime $occurredTo = null, ?string $organizationId = null, ?string $subjectId = null, ?string $subjectType = null): EventsRequestBuilderGetQueryParameters {
        return new EventsRequestBuilderGetQueryParameters($action, $actorUserId, $cursor, $limit, $occurredFrom, $occurredTo, $organizationId, $subjectId, $subjectType);
    }

}
