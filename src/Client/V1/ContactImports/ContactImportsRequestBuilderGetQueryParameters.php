<?php

namespace MarketCanopy\Sdk\Client\V1\ContactImports;

/**
 * Requires the API key permission `contacts.get`.
*/
class ContactImportsRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new ContactImportsRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $limit 
    */
    public function __construct(?float $limit = null) {
        $this->limit = $limit;
    }

}
