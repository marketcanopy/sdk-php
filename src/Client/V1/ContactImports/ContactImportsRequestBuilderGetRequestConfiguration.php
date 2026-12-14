<?php

namespace MarketCanopy\Sdk\Client\V1\ContactImports;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ContactImportsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ContactImportsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ContactImportsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ContactImportsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ContactImportsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ContactImportsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ContactImportsRequestBuilderGetQueryParameters.
     * @param float|null $limit 
     * @return ContactImportsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $limit = null): ContactImportsRequestBuilderGetQueryParameters {
        return new ContactImportsRequestBuilderGetQueryParameters($limit);
    }

}
