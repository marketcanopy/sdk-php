<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\Stats;

/**
 * Requires the API key permission `cdrs.stats`.
*/
class StatsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetDirectionQueryParameterType|null $direction 
    */
    public ?GetDirectionQueryParameterType $direction = null;
    
    /**
     * @var string|null $endDate Inclusive end (ISO date)
    */
    public ?string $endDate = null;
    
    /**
     * @var GetGroupByQueryParameterType|null $groupBy 
    */
    public ?GetGroupByQueryParameterType $groupBy = null;
    
    /**
     * @var GetSessionTypeQueryParameterType|null $sessionType 
    */
    public ?GetSessionTypeQueryParameterType $sessionType = null;
    
    /**
     * @var string|null $startDate Inclusive start (ISO date)
    */
    public ?string $startDate = null;
    
    /**
     * @var string|null $timezone IANA timezone for date/hour bucketing (e.g. America/New_York). Defaults to UTC.
    */
    public ?string $timezone = null;
    
    /**
     * @var string|null $userId Filter by user/agent id
    */
    public ?string $userId = null;
    
    /**
     * Instantiates a new StatsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetDirectionQueryParameterType|null $direction 
     * @param string|null $endDate Inclusive end (ISO date)
     * @param GetGroupByQueryParameterType|null $groupBy 
     * @param GetSessionTypeQueryParameterType|null $sessionType 
     * @param string|null $startDate Inclusive start (ISO date)
     * @param string|null $timezone IANA timezone for date/hour bucketing (e.g. America/New_York). Defaults to UTC.
     * @param string|null $userId Filter by user/agent id
    */
    public function __construct(?GetDirectionQueryParameterType $direction = null, ?string $endDate = null, ?GetGroupByQueryParameterType $groupBy = null, ?GetSessionTypeQueryParameterType $sessionType = null, ?string $startDate = null, ?string $timezone = null, ?string $userId = null) {
        $this->direction = $direction;
        $this->endDate = $endDate;
        $this->groupBy = $groupBy;
        $this->sessionType = $sessionType;
        $this->startDate = $startDate;
        $this->timezone = $timezone;
        $this->userId = $userId;
    }

}
