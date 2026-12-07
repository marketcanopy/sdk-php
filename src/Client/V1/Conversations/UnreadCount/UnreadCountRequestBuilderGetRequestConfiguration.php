<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\UnreadCount;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnreadCountRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnreadCountRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnreadCountRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnreadCountRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnreadCountRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnreadCountRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnreadCountRequestBuilderGetQueryParameters.
     * @param GetAggregateForQueryParameterType|null $aggregateFor Required when scope=entity (lineage rollup for badge parity)
     * @param string|null $aggregateId Lead, Application, or Policy id matching aggregateFor
     * @param bool|null $email Restrict the unread count to email threads (emailReplyToken present) when true, or non-email threads when false
     * @param GetScopeQueryParameterType|null $scope 
     * @return UnreadCountRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetAggregateForQueryParameterType $aggregateFor = null, ?string $aggregateId = null, ?bool $email = null, ?GetScopeQueryParameterType $scope = null): UnreadCountRequestBuilderGetQueryParameters {
        return new UnreadCountRequestBuilderGetQueryParameters($aggregateFor, $aggregateId, $email, $scope);
    }

}
