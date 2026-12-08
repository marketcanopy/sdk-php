<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Faxes\Stats;

/**
 * Requires the API key permission `voip_faxes.get`.
*/
class StatsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $faxAccountRef Only count faxes on this box
    */
    public ?string $faxAccountRef = null;
    
    /**
     * Instantiates a new StatsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $faxAccountRef Only count faxes on this box
    */
    public function __construct(?string $faxAccountRef = null) {
        $this->faxAccountRef = $faxAccountRef;
    }

}
