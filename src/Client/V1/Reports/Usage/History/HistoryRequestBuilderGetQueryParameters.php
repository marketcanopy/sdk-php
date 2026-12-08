<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Usage\History;

/**
 * Requires the API key permission `metering-usage.get`.
*/
class HistoryRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $limit How many periods to return (1-36).
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new HistoryRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $limit How many periods to return (1-36).
    */
    public function __construct(?float $limit = null) {
        $this->limit = $limit;
    }

}
