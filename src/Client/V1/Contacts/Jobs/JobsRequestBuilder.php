<?php

namespace MarketCanopy\Sdk\Client\V1\Contacts\Jobs;

use MarketCanopy\Sdk\Client\V1\Contacts\Jobs\Item\WithJobItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/contacts/jobs
*/
class JobsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.contacts.jobs.item collection
     * @param string $jobId Job id
     * @return WithJobItemRequestBuilder
    */
    public function byJobId(string $jobId): WithJobItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['jobId'] = $jobId;
        return new WithJobItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new JobsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/contacts/jobs');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
