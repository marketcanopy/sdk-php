<?php

namespace MarketCanopy\Sdk\Client\V1\Leads;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class LeadsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var LeadsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?LeadsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new LeadsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param LeadsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?LeadsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new LeadsRequestBuilderGetQueryParameters.
     * @param string|null $answerKey Filter by an answers.* path. Example: "dealer.wpcontactid" => matches answers.dealer.wpcontactid
     * @param GetAnswerOpQueryParameterType|null $answerOp Answer comparison operator (MVP supports eq, contains).
     * @param string|null $answerValue Value to match at answers.<answerKey>. Parsed into boolean/number/date/null when applicable.
     * @param string|null $assignedUserId Filter by assigned user ID
     * @param GetChannelQueryParameterType|null $channel 
     * @param string|null $contactId Filter by canonical Contact ID (ADR-0089). Matches Lead.contactId.
     * @param string|null $contactPhone Exact E.164 phone match against lead contact phone
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $filterId Saved view ID to apply
     * @param float|null $limit Items per page
     * @param string|null $originOrgId Filter by origin organization ID (e.g., distributor)
     * @param float|null $page Page number (1-indexed)
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $stageId Filter by stageId. Matches Lead.stageId.
     * @param string|null $timezone Exact canonical IANA timezone match
     * @return LeadsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $answerKey = null, ?GetAnswerOpQueryParameterType $answerOp = null, ?string $answerValue = null, ?string $assignedUserId = null, ?GetChannelQueryParameterType $channel = null, ?string $contactId = null, ?string $contactPhone = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $filterId = null, ?float $limit = null, ?string $originOrgId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?string $timezone = null): LeadsRequestBuilderGetQueryParameters {
        return new LeadsRequestBuilderGetQueryParameters($answerKey, $answerOp, $answerValue, $assignedUserId, $channel, $contactId, $contactPhone, $dateFrom, $dateTo, $filterId, $limit, $originOrgId, $page, $search, $sortBy, $sortOrder, $stageId, $timezone);
    }

}
