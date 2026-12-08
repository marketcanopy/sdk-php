<?php

namespace MarketCanopy\Sdk\Client\V1\Metering\Usage\Statements;

/**
 * Requires the API key permission `metering-usage.get`.
*/
class StatementsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $limit 
    */
    public ?string $limit = null;
    
    /**
     * Instantiates a new StatementsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $limit 
    */
    public function __construct(?string $limit = null) {
        $this->limit = $limit;
    }

}
