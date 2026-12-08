<?php

namespace MarketCanopy\Sdk\Client\V1\AutomationRules\Stats;

/**
 * Requires the API key permission `automation_rules.stats`.
*/
class StatsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $endDate Inclusive end (ISO date)
    */
    public ?string $endDate = null;
    
    /**
     * @var GetGroupByQueryParameterType|null $groupBy 
    */
    public ?GetGroupByQueryParameterType $groupBy = null;
    
    /**
     * @var string|null $startDate Inclusive start (ISO date)
    */
    public ?string $startDate = null;
    
    /**
     * @var string|null $timezone IANA timezone for date bucketing (e.g. America/New_York). Defaults to UTC.
    */
    public ?string $timezone = null;
    
    /**
     * @var string|null $widgetId Restrict the overview to a single ChatWidget
    */
    public ?string $widgetId = null;
    
    /**
     * Instantiates a new StatsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $endDate Inclusive end (ISO date)
     * @param GetGroupByQueryParameterType|null $groupBy 
     * @param string|null $startDate Inclusive start (ISO date)
     * @param string|null $timezone IANA timezone for date bucketing (e.g. America/New_York). Defaults to UTC.
     * @param string|null $widgetId Restrict the overview to a single ChatWidget
    */
    public function __construct(?string $endDate = null, ?GetGroupByQueryParameterType $groupBy = null, ?string $startDate = null, ?string $timezone = null, ?string $widgetId = null) {
        $this->endDate = $endDate;
        $this->groupBy = $groupBy;
        $this->startDate = $startDate;
        $this->timezone = $timezone;
        $this->widgetId = $widgetId;
    }

}
