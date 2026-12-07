<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations\UnreadCount;

/**
 * Returns the current user's total unread thread count, for inbox badge rendering. A single number, not a per-thread breakdown.Requires the API key permission `conversations.get`.
*/
class UnreadCountRequestBuilderGetQueryParameters 
{
    /**
     * @var GetAggregateForQueryParameterType|null $aggregateFor Required when scope=entity (lineage rollup for badge parity)
    */
    public ?GetAggregateForQueryParameterType $aggregateFor = null;
    
    /**
     * @var string|null $aggregateId Lead, Application, or Policy id matching aggregateFor
    */
    public ?string $aggregateId = null;
    
    /**
     * @var bool|null $email Restrict the unread count to email threads (emailReplyToken present) when true, or non-email threads when false
    */
    public ?bool $email = null;
    
    /**
     * @var GetScopeQueryParameterType|null $scope 
    */
    public ?GetScopeQueryParameterType $scope = null;
    
    /**
     * Instantiates a new UnreadCountRequestBuilderGetQueryParameters and sets the default values.
     * @param GetAggregateForQueryParameterType|null $aggregateFor Required when scope=entity (lineage rollup for badge parity)
     * @param string|null $aggregateId Lead, Application, or Policy id matching aggregateFor
     * @param bool|null $email Restrict the unread count to email threads (emailReplyToken present) when true, or non-email threads when false
     * @param GetScopeQueryParameterType|null $scope 
    */
    public function __construct(?GetAggregateForQueryParameterType $aggregateFor = null, ?string $aggregateId = null, ?bool $email = null, ?GetScopeQueryParameterType $scope = null) {
        $this->aggregateFor = $aggregateFor;
        $this->aggregateId = $aggregateId;
        $this->email = $email;
        $this->scope = $scope;
    }

}
