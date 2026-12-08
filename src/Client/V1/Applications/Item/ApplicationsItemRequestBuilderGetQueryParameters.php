<?php

namespace MarketCanopy\Sdk\Client\V1\Applications\Item;

use MarketCanopy\Sdk\Client\Models\ApplicationGetPopulateParam;

/**
 * Returns one application by id, including its questionnaire answers.Requires the API key permission `applications.get`.
*/
class ApplicationsItemRequestBuilderGetQueryParameters 
{
    /**
     * @var array<ApplicationGetPopulateParam> $populate Repeatable relations to populate. Supported: productId, siteId. Example: ?populate=siteId
    */
    public array $populate;
    
    /**
     * Instantiates a new ApplicationsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<ApplicationGetPopulateParam>|null $populate Repeatable relations to populate. Supported: productId, siteId. Example: ?populate=siteId
    */
    public function __construct(?array $populate = null) {
        $this->populate = $populate?? [];
    }

}
