<?php

namespace MarketCanopy\Sdk\Client\V1\Scheduling\Me\Schedules;

use Exception;
use Http\Promise\Promise;
use MarketCanopy\Sdk\Client\Models\ErrorEnvelopeResponse;
use MarketCanopy\Sdk\Client\Models\SchedulingSchedule;
use MarketCanopy\Sdk\Client\V1\Scheduling\Me\Schedules\EscapedDefault\DefaultRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Scheduling\Me\Schedules\Item\WithScheduleItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Builds and executes requests for operations under /v1/scheduling/me/schedules
*/
class SchedulesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The default property
    */
    public function escapedDefault(): DefaultRequestBuilder {
        return new DefaultRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the MarketCanopy/Sdk/Client.v1.scheduling.me.schedules.item collection
     * @param float $scheduleId Unique identifier of the item
     * @return WithScheduleItemRequestBuilder
    */
    public function byScheduleId(float $scheduleId): WithScheduleItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['scheduleId'] = $scheduleId;
        return new WithScheduleItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SchedulesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/scheduling/me/schedules');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The current user's booking availability
     * @param SchedulesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<array<SchedulingSchedule>|null>
     * @throws Exception
    */
    public function get(?SchedulesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '401' => [ErrorEnvelopeResponse::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendCollectionAsync($requestInfo, [SchedulingSchedule::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The current user's booking availability
     * @param SchedulesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SchedulesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return SchedulesRequestBuilder
    */
    public function withUrl(string $rawUrl): SchedulesRequestBuilder {
        return new SchedulesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
