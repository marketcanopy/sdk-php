<?php

namespace MarketCanopy\Sdk\Client\V1\Leads\Item\Emails;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class EmailsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var EmailsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?EmailsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new EmailsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param EmailsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?EmailsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new EmailsRequestBuilderGetQueryParameters.
     * @param string|null $applicationId Application ID whose subtree narrows Application/Quote/Policy email arms. Lead-arm emails are always included.
     * @param string|null $contactId Filter by contact id (emails stamped with this contact)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param string|null $messageId Filter by provider messageId
     * @param float|null $page Page number (1-indexed)
     * @param string|null $recipientEmail Filter by recipient email
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param string|null $templateId Filter by template id
     * @return EmailsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $applicationId = null, ?string $contactId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?string $messageId = null, ?float $page = null, ?string $recipientEmail = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?string $templateId = null): EmailsRequestBuilderGetQueryParameters {
        return new EmailsRequestBuilderGetQueryParameters($applicationId, $contactId, $dateFrom, $dateTo, $limit, $messageId, $page, $recipientEmail, $search, $sortBy, $sortOrder, $status, $templateId);
    }

}
