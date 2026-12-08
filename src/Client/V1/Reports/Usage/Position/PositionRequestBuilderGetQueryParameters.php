<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Usage\Position;

/**
 * Resolved at the billing root and split by brand. Never exposes a provider rate.Requires the API key permission `metering-usage.get`.
*/
class PositionRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $periodId Period to report on. Defaults to the newest period.
    */
    public ?string $periodId = null;
    
    /**
     * Instantiates a new PositionRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $periodId Period to report on. Defaults to the newest period.
    */
    public function __construct(?string $periodId = null) {
        $this->periodId = $periodId;
    }

}
