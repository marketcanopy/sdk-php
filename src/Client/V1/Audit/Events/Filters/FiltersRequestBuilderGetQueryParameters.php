<?php

namespace MarketCanopy\Sdk\Client\V1\Audit\Events\Filters;

/**
 * Requires the API key permission `audit.events.get`.
*/
class FiltersRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
    */
    public ?string $organizationId = null;
    
    /**
     * Instantiates a new FiltersRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $organizationId Organization whose events to read. Platform super admins only; every other caller reads their own active organization.
    */
    public function __construct(?string $organizationId = null) {
        $this->organizationId = $organizationId;
    }

}
