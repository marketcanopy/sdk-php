<?php

namespace MarketCanopy\Sdk\Client\V1\Leads\Item;

use MarketCanopy\Sdk\Client\Models\LeadGetPopulateParam;

/**
 * Returns one lead by id, including its questionnaire answers.Requires the API key permission `leads.get`.
*/
class LeadsItemRequestBuilderGetQueryParameters 
{
    /**
     * @var array<LeadGetPopulateParam> $populate Repeatable relations to populate. Supported: siteId. Example: ?populate=siteId
    */
    public array $populate;
    
    /**
     * Instantiates a new LeadsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<LeadGetPopulateParam>|null $populate Repeatable relations to populate. Supported: siteId. Example: ?populate=siteId
    */
    public function __construct(?array $populate = null) {
        $this->populate = $populate?? [];
    }

}
