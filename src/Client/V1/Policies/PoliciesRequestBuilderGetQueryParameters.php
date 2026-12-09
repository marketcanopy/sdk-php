<?php

namespace MarketCanopy\Sdk\Client\V1\Policies;

use MarketCanopy\Sdk\Client\Models\PoliciesPopulateParam;
use MarketCanopy\Sdk\Client\Models\PolicyRenewalWorkStage;
use MarketCanopy\Sdk\Client\Models\RenewalFollowUpFilter;

/**
 * Requires the API key permission `policies.get`.
*/
class PoliciesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $applicationId 
    */
    public ?string $applicationId = null;
    
    /**
     * @var string|null $contactId Filter by canonical Contact ID (ADR-0089). Policies reference a Contact only via their Application, so this resolves to the contact’s applications.
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $customerOrganizationId Filter by customer organization ID (see ADR-0033)
    */
    public ?string $customerOrganizationId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var string|null $expirationDateFrom Filter by policy expirationDate (inclusive lower bound, ISO date)
    */
    public ?string $expirationDateFrom = null;
    
    /**
     * @var string|null $expirationDateTo Filter by policy expirationDate (inclusive upper bound, ISO date)
    */
    public ?string $expirationDateTo = null;
    
    /**
     * @var string|null $filterId Saved view ID (refType `policy`) to apply. ANDed with the other filters.
    */
    public ?string $filterId = null;
    
    /**
     * @var RenewalFollowUpFilter|null $followUp 'due': a follow-up date at or before now. 'snoozed': a follow-up date after now.
    */
    public ?RenewalFollowUpFilter $followUp = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $policyNumber 
    */
    public ?string $policyNumber = null;
    
    /**
     * @var array<PoliciesPopulateParam> $populate Repeatable relations to populate. Example: ?populate=quoteId&populate=applicationId. When quoteId is included, the service also populates nested carrierAppointmentId and its carrierId (no extra populate tokens).
    */
    public array $populate;
    
    /**
     * @var string|null $quoteId 
    */
    public ?string $quoteId = null;
    
    /**
     * @var string|null $renewalOwnerId Renewal owner: 'me' (the caller), 'unassigned', or a user id.
    */
    public ?string $renewalOwnerId = null;
    
    /**
     * @var array<PolicyRenewalWorkStage> $renewalStage Repeatable renewal work stages. A policy whose renewal work was never set is not_started.
    */
    public array $renewalStage;
    
    /**
     * @var float|null $renewingWithinDays Only policies whose expirationDate is between now and this many days from now.
    */
    public ?float $renewingWithinDays = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new PoliciesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $applicationId = null, ?string $contactId = null, ?string $customerOrganizationId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $expirationDateFrom = null, ?string $expirationDateTo = null, ?string $filterId = null, ?RenewalFollowUpFilter $followUp = null, ?float $limit = null, ?float $page = null, ?string $policyNumber = null, ?array $populate = null, ?string $quoteId = null, ?string $renewalOwnerId = null, ?array $renewalStage = null, ?float $renewingWithinDays = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null) {
        $this->applicationId = $applicationId;
        $this->contactId = $contactId;
        $this->customerOrganizationId = $customerOrganizationId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->expirationDateFrom = $expirationDateFrom;
        $this->expirationDateTo = $expirationDateTo;
        $this->filterId = $filterId;
        $this->followUp = $followUp;
        $this->limit = $limit;
        $this->page = $page;
        $this->policyNumber = $policyNumber;
        $this->populate = $populate?? [];
        $this->quoteId = $quoteId;
        $this->renewalOwnerId = $renewalOwnerId;
        $this->renewalStage = $renewalStage?? [];
        $this->renewingWithinDays = $renewingWithinDays;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
    }

}
