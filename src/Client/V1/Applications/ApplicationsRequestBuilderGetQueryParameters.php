<?php

namespace MarketCanopy\Sdk\Client\V1\Applications;

use MarketCanopy\Sdk\Client\Models\ApplicationsPopulateParam;

/**
 * Lists applications with filtering, sort and pagination. Returns summaries; use the by-id route for the full record including answers.Requires the API key permission `applications.get`.
*/
class ApplicationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $assignedUserId 
    */
    public ?string $assignedUserId = null;
    
    /**
     * @var string|null $contactId Filter by canonical Contact ID (ADR-0089). Matches Application.contactId.
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $contactPhone Exact E.164 phone match against application contact phone
    */
    public ?string $contactPhone = null;
    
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
     * @var string|null $fieldSetId 
    */
    public ?string $fieldSetId = null;
    
    /**
     * @var string|null $filterId Saved view ID to apply
    */
    public ?string $filterId = null;
    
    /**
     * @var string|null $leadId 
    */
    public ?string $leadId = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var array<ApplicationsPopulateParam> $populate Repeatable relations to populate. Example: ?populate=productId
    */
    public array $populate;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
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
     * @var string|null $stageId Filter by stageId. Matches Application.stageId.
    */
    public ?string $stageId = null;
    
    /**
     * @var GetStateQueryParameterType|null $state 
    */
    public ?GetStateQueryParameterType $state = null;
    
    /**
     * Instantiates a new ApplicationsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $assignedUserId = null, ?string $contactId = null, ?string $contactPhone = null, ?string $customerOrganizationId = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $fieldSetId = null, ?string $filterId = null, ?string $leadId = null, ?float $limit = null, ?float $page = null, ?array $populate = null, ?string $productId = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?GetStateQueryParameterType $state = null) {
        $this->assignedUserId = $assignedUserId;
        $this->contactId = $contactId;
        $this->contactPhone = $contactPhone;
        $this->customerOrganizationId = $customerOrganizationId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->fieldSetId = $fieldSetId;
        $this->filterId = $filterId;
        $this->leadId = $leadId;
        $this->limit = $limit;
        $this->page = $page;
        $this->populate = $populate?? [];
        $this->productId = $productId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->stageId = $stageId;
        $this->state = $state;
    }

}
