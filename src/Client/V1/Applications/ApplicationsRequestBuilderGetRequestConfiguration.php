<?php

namespace MarketCanopy\Sdk\Client\V1\Applications;

use MarketCanopy\Sdk\Client\Models\ApplicationsPopulateParam;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ApplicationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ApplicationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ApplicationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ApplicationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ApplicationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ApplicationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ApplicationsRequestBuilderGetQueryParameters.
     * @param string|null $assignedUserId 
     * @param string|null $contactId Filter by canonical Contact ID (ADR-0089). Matches Application.contactId.
     * @param string|null $contactPhone Exact E.164 phone match against application contact phone
     * @param string|null $customerOrganizationId Filter by customer organization ID (see ADR-0033)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $fieldSetId 
     * @param string|null $filterId Saved view ID to apply
     * @param string|null $leadId 
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param array<ApplicationsPopulateParam>|null $populate Repeatable relations to populate. Example: ?populate=productId
     * @param string|null $productId 
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $stageId Filter by stageId. Matches Application.stageId.
     * @param GetStateQueryParameterType|null $state 
     * @return ApplicationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $assignedUserId = null, ?string $contactId = null, ?string $contactPhone = null, ?string $customerOrganizationId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $fieldSetId = null, ?string $filterId = null, ?string $leadId = null, ?float $limit = null, ?float $page = null, ?array $populate = null, ?string $productId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?GetStateQueryParameterType $state = null): ApplicationsRequestBuilderGetQueryParameters {
        return new ApplicationsRequestBuilderGetQueryParameters($assignedUserId, $contactId, $contactPhone, $customerOrganizationId, $dateFrom, $dateTo, $fieldSetId, $filterId, $leadId, $limit, $page, $populate, $productId, $search, $sortBy, $sortOrder, $stageId, $state);
    }

}
