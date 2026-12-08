<?php

namespace MarketCanopy\Sdk\Client\V1\Reports\Conversations\Export;

/**
 * Requires the API key permissions `reports.get` and `reports.export`.
*/
class ExportRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $from Inclusive lower bound. An ISO instant, or `YYYY-MM-DD` read as a local date in the report timezone.
    */
    public ?string $from = null;
    
    /**
     * @var GetGranularityQueryParameterType|null $granularity 
    */
    public ?GetGranularityQueryParameterType $granularity = null;
    
    /**
     * @var string|null $timezone IANA timezone. Defaults to the organization's configured timezone.
    */
    public ?string $timezone = null;
    
    /**
     * @var string|null $to EXCLUSIVE upper bound, same forms as `from`.
    */
    public ?string $to = null;
    
    /**
     * Instantiates a new ExportRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $from Inclusive lower bound. An ISO instant, or `YYYY-MM-DD` read as a local date in the report timezone.
     * @param GetGranularityQueryParameterType|null $granularity 
     * @param string|null $timezone IANA timezone. Defaults to the organization's configured timezone.
     * @param string|null $to EXCLUSIVE upper bound, same forms as `from`.
    */
    public function __construct(?string $from = null, ?GetGranularityQueryParameterType $granularity = null, ?string $timezone = null, ?string $to = null) {
        $this->from = $from;
        $this->granularity = $granularity;
        $this->timezone = $timezone;
        $this->to = $to;
    }

}
