<?php

namespace MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item;

use MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item\Recording\RecordingRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item\Transcript\TranscriptRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item\Transcription\TranscriptionRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Voip\Cdrs\Item\VideoRecording\VideoRecordingRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1/voip/cdrs/{id}
*/
class CdrsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The recording property
    */
    public function recording(): RecordingRequestBuilder {
        return new RecordingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The transcript property
    */
    public function transcript(): TranscriptRequestBuilder {
        return new TranscriptRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The transcription property
    */
    public function transcription(): TranscriptionRequestBuilder {
        return new TranscriptionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The videoRecording property
    */
    public function videoRecording(): VideoRecordingRequestBuilder {
        return new VideoRecordingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new CdrsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1/voip/cdrs/{id}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
