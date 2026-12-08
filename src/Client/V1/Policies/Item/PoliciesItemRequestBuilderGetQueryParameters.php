<?php

namespace MarketCanopy\Sdk\Client\V1\Policies\Item;

use MarketCanopy\Sdk\Client\Models\PoliciesPopulateParam;

/**
 * Requires the API key permission `policies.get`.
*/
class PoliciesItemRequestBuilderGetQueryParameters 
{
    /**
     * @var array<PoliciesPopulateParam> $populate Repeatable relations to populate. Example: ?populate=quoteId&populate=applicationId. When quoteId is included, the service also populates nested carrierAppointmentId and its carrierId (no extra populate tokens).
    */
    public array $populate;
    
    /**
     * Instantiates a new PoliciesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<PoliciesPopulateParam>|null $populate Repeatable relations to populate. Example: ?populate=quoteId&populate=applicationId. When quoteId is included, the service also populates nested carrierAppointmentId and its carrierId (no extra populate tokens).
    */
    public function __construct(?array $populate = null) {
        $this->populate = $populate?? [];
    }

}
