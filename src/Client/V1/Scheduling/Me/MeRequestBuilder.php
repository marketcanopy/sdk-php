<?php

namespace MarketCanopy\Sdk\Client\V1\Scheduling\Me;

use MarketCanopy\Sdk\Client\V1\Scheduling\Me\Bookings\BookingsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Scheduling\Me\EventTypes\EventTypesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Scheduling\Me\Schedules\SchedulesRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/scheduling/me
*/
class MeRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The bookings property
    */
    public function bookings(): BookingsRequestBuilder {
        return new BookingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The eventTypes property
    */
    public function eventTypes(): EventTypesRequestBuilder {
        return new EventTypesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The schedules property
    */
    public function schedules(): SchedulesRequestBuilder {
        return new SchedulesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new MeRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/scheduling/me');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
