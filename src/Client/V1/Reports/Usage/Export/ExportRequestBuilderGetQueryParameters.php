<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Usage\Export;

/**
 * Requires the API key permissions `metering-usage.get` and `reports.export`.
*/
class ExportRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $periodId Period to report on. Defaults to the newest period.
    */
    public ?string $periodId = null;
    
    /**
     * Instantiates a new ExportRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $periodId Period to report on. Defaults to the newest period.
    */
    public function __construct(?string $periodId = null) {
        $this->periodId = $periodId;
    }

}
