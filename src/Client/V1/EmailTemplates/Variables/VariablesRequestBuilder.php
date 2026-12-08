<?php

namespace MarketCanopy\Sdk\Client\V1\EmailTemplates\Variables;

use MarketCanopy\Sdk\Client\V1\EmailTemplates\Variables\Item\WithContextTypeItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/email-templates/variables
*/
class VariablesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.emailTemplates.variables.item collection
     * @param string $contextType Nexus service context type
     * @return WithContextTypeItemRequestBuilder
    */
    public function byContextType(string $contextType): WithContextTypeItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['contextType'] = $contextType;
        return new WithContextTypeItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new VariablesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/email-templates/variables');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
