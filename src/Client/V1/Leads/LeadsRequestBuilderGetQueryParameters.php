<?php

namespace MarketCanopy\Sdk\Client\V1\Leads;

/**
 * Lists leads with filtering, search, sort and pagination. Returns lead summaries; use the by-id route for the full record including answers.Requires the API key permission `leads.get`.
*/
class LeadsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $answerKey Filter by an answers.* path. Example: "dealer.wpcontactid" => matches answers.dealer.wpcontactid
    */
    public ?string $answerKey = null;
    
    /**
     * @var GetAnswerOpQueryParameterType|null $answerOp Answer comparison operator (MVP supports eq, contains).
    */
    public ?GetAnswerOpQueryParameterType $answerOp = null;
    
    /**
     * @var string|null $answerValue Value to match at answers.<answerKey>. Parsed into boolean/number/date/null when applicable.
    */
    public ?string $answerValue = null;
    
    /**
     * @var string|null $assignedUserId Filter by assigned user ID
    */
    public ?string $assignedUserId = null;
    
    /**
     * @var GetChannelQueryParameterType|null $channel 
    */
    public ?GetChannelQueryParameterType $channel = null;
    
    /**
     * @var string|null $contactId Filter by canonical Contact ID (ADR-0089). Matches Lead.contactId.
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $contactPhone Exact E.164 phone match against lead contact phone
    */
    public ?string $contactPhone = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var string|null $filterId Saved view ID to apply
    */
    public ?string $filterId = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $originOrgId Filter by origin organization ID (e.g., distributor)
    */
    public ?string $originOrgId = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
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
     * @var string|null $stageId Filter by stageId. Matches Lead.stageId.
    */
    public ?string $stageId = null;
    
    /**
     * @var string|null $timezone Exact canonical IANA timezone match
    */
    public ?string $timezone = null;
    
    /**
     * Instantiates a new LeadsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $answerKey = null, ?GetAnswerOpQueryParameterType $answerOp = null, ?string $answerValue = null, ?string $assignedUserId = null, ?GetChannelQueryParameterType $channel = null, ?string $contactId = null, ?string $contactPhone = null, ?string $dateFrom = null, ?string $dateTo = null, ?string $filterId = null, ?float $limit = null, ?string $originOrgId = null, ?float $page = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $stageId = null, ?string $timezone = null) {
        $this->answerKey = $answerKey;
        $this->answerOp = $answerOp;
        $this->answerValue = $answerValue;
        $this->assignedUserId = $assignedUserId;
        $this->channel = $channel;
        $this->contactId = $contactId;
        $this->contactPhone = $contactPhone;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->filterId = $filterId;
        $this->limit = $limit;
        $this->originOrgId = $originOrgId;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->stageId = $stageId;
        $this->timezone = $timezone;
    }

}
