<?php

namespace MarketCanopy\Sdk\Client\V1;

use MarketCanopy\Sdk\Client\V1\Activities\ActivitiesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Blogs\BlogsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Contacts\ContactsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Conversations\ConversationsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Forms\FormsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Leads\LeadsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Pipelines\PipelinesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Stages\StagesRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tags\TagsRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Tasks\TasksRequestBuilder;
use MarketCanopy\Sdk\Client\V1\Webhooks\WebhooksRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /v1
*/
class V1RequestBuilder extends BaseRequestBuilder 
{
    /**
     * The activities property
    */
    public function activities(): ActivitiesRequestBuilder {
        return new ActivitiesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The blogs property
    */
    public function blogs(): BlogsRequestBuilder {
        return new BlogsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contacts property
    */
    public function contacts(): ContactsRequestBuilder {
        return new ContactsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The conversations property
    */
    public function conversations(): ConversationsRequestBuilder {
        return new ConversationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The forms property
    */
    public function forms(): FormsRequestBuilder {
        return new FormsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The leads property
    */
    public function leads(): LeadsRequestBuilder {
        return new LeadsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pipelines property
    */
    public function pipelines(): PipelinesRequestBuilder {
        return new PipelinesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The stages property
    */
    public function stages(): StagesRequestBuilder {
        return new StagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tags property
    */
    public function tags(): TagsRequestBuilder {
        return new TagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tasks property
    */
    public function tasks(): TasksRequestBuilder {
        return new TasksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The webhooks property
    */
    public function webhooks(): WebhooksRequestBuilder {
        return new WebhooksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new V1RequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/v1');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
