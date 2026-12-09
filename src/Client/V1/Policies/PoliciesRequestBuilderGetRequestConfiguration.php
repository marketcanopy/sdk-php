<?php

namespace MarketCanopy\Sdk\Client\V1\Policies;

use MarketCanopy\Sdk\Client\Models\PoliciesPopulateParam;
use MarketCanopy\Sdk\Client\Models\PolicyRenewalWorkStage;
use MarketCanopy\Sdk\Client\Models\RenewalFollowUpFilter;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PoliciesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PoliciesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PoliciesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PoliciesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PoliciesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PoliciesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PoliciesRequestBuilderGetQueryParameters.
     * @param string|null $applicationId 
     * @param string|null $contactId Filter by canonical Contact ID (ADR-0089). Policies reference a Contact only via their Application, so this resolves to the contact’s applications.
     * @param string|null $customerOrganizationId Filter by customer organization ID (see ADR-0033)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param string|null $expirationDateFrom Filter by policy expirationDate (inclusive lower bound, ISO date)
     * @param string|null $expirationDateTo Filter by policy expirationDate (inclusive upper bound, ISO date)
     * @param string|null $filterId Saved view ID (refType `policy`) to apply. ANDed with the other filters.
     * @param RenewalFollowUpFilter|null $followUp 'due': a follow-up date at or before now. 'snoozed': a follow-up date after now.
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $policyNumber 
     * @param array<PoliciesPopulateParam>|null $populate Repeatable relations to populate. Example: ?populate=quoteId&populate=applicationId. When quoteId is included, the service also populates nested carrierAppointmentId and its carrierId (no extra populate tokens).
     * @param string|null $quoteId 
     * @param string|null $renewalOwnerId Renewal owner: 'me' (the caller), 'unassigned', or a user id.
     * @param array<PolicyRenewalWorkStage>|null $renewalStage Repeatable renewal work stages. A policy whose renewal work was never set is not_started.
     * @param float|null $renewingWithinDays Only policies whose expirationDate is between now and this many days from now.
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @return PoliciesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $applicationId = null, ?string $contactId = null, ?string $customerOrganizationId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $expirationDateFrom = null, ?string $expirationDateTo = null, ?string $filterId = null, ?RenewalFollowUpFilter $followUp = null, ?float $limit = null, ?float $page = null, ?string $policyNumber = null, ?array $populate = null, ?string $quoteId = null, ?string $renewalOwnerId = null, ?array $renewalStage = null, ?float $renewingWithinDays = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null): PoliciesRequestBuilderGetQueryParameters {
        return new PoliciesRequestBuilderGetQueryParameters($applicationId, $contactId, $customerOrganizationId, $dateFrom, $dateTo, $expirationDateFrom, $expirationDateTo, $filterId, $followUp, $limit, $page, $policyNumber, $populate, $quoteId, $renewalOwnerId, $renewalStage, $renewingWithinDays, $search, $sortBy, $sortOrder, $status);
    }

}
