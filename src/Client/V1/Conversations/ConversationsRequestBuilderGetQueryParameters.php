<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

/**
 * Lists conversation threads for the current organization with filtering, pagination and sort. Returns thread-level records; message bodies are fetched per thread.Requires the API key permission `conversations.get`.
*/
class ConversationsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetAggregateForQueryParameterType|null $aggregateFor 
    */
    public ?GetAggregateForQueryParameterType $aggregateFor = null;
    
    /**
     * @var string|null $aggregateId Lead, Application, or Policy id matching aggregateFor
    */
    public ?string $aggregateId = null;
    
    /**
     * @var string|null $assignedUserId Filter by assignee user id
    */
    public ?string $assignedUserId = null;
    
    /**
     * @var string|null $commentPostId Comments on one published post, by the network's id for the post (ADR 0742)
    */
    public ?string $commentPostId = null;
    
    /**
     * @var bool|null $comments Isolate comments on published posts when true, or every other thread when false (ADR 0742)
    */
    public ?bool $comments = null;
    
    /**
     * @var string|null $contactEmail Filter by anchored Contact's email
    */
    public ?string $contactEmail = null;
    
    /**
     * @var string|null $contactFirstName Filter by anchored Contact's first name
    */
    public ?string $contactFirstName = null;
    
    /**
     * @var string|null $contactLastName Filter by anchored Contact's last name
    */
    public ?string $contactLastName = null;
    
    /**
     * @var string|null $contactPhone Filter by customer phone fragment
    */
    public ?string $contactPhone = null;
    
    /**
     * @var string|null $createdAfter Only conversations created on/after this date (ISO 8601)
    */
    public ?string $createdAfter = null;
    
    /**
     * @var string|null $createdBefore Only conversations created on/before this date (ISO 8601)
    */
    public ?string $createdBefore = null;
    
    /**
     * @var string|null $customerOrganizationId Filter by linked customer organization id
    */
    public ?string $customerOrganizationId = null;
    
    /**
     * @var string|null $customerPhoneE164 Filter by customer phone (E.164 exact match)
    */
    public ?string $customerPhoneE164 = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var bool|null $email Isolate email threads (emailReplyToken present) when true, or non-email threads when false
    */
    public ?bool $email = null;
    
    /**
     * @var string|null $evaluatorKey Conversations whose latest agent run has this evaluator key
    */
    public ?string $evaluatorKey = null;
    
    /**
     * @var array<GetEvaluatorOutcomeQueryParameterType> $evaluatorOutcome Current outcome(s) of `evaluatorKey` when given, else any evaluator (comma-separated)
    */
    public array $evaluatorOutcome;
    
    /**
     * @var GetHandoverStateQueryParameterType|null $handoverState 
    */
    public ?GetHandoverStateQueryParameterType $handoverState = null;
    
    /**
     * @var bool|null $hasTicket Return only promoted conversations (tickets) when true
    */
    public ?bool $hasTicket = null;
    
    /**
     * @var bool|null $hasUnread Filter by unread flag
    */
    public ?bool $hasUnread = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var bool|null $liveChat Isolate live-chat and direct-message threads when true, or threads that are neither (nor comments) when false
    */
    public ?bool $liveChat = null;
    
    /**
     * @var bool|null $needsFollowUp Conversations whose latest agent run has a failed evaluator or a failed evaluation
    */
    public ?bool $needsFollowUp = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var bool|null $populateCustomerOrganization When true, batch-load customer Organization summary for each thread on the page
    */
    public ?bool $populateCustomerOrganization = null;
    
    /**
     * @var GetPriorityQueryParameterType|null $priority 
    */
    public ?GetPriorityQueryParameterType $priority = null;
    
    /**
     * @var string|null $refId Mongo id of Lead or Application
    */
    public ?string $refId = null;
    
    /**
     * @var GetRefTypeQueryParameterType|null $refType 
    */
    public ?GetRefTypeQueryParameterType $refType = null;
    
    /**
     * @var string|null $search Search by phone fragment (customerPhoneE164) and/or customer org name (two-step; see ADR-0029)
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy Sort by recency or triage. When priority, Mongo $switch assigns numeric weight (urgent first); see ADR-0040.
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var string|null $tag Filter by a single ticket tag
    */
    public ?string $tag = null;
    
    /**
     * @var GetTicketStatusQueryParameterType|null $ticketStatus 
    */
    public ?GetTicketStatusQueryParameterType $ticketStatus = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * @var bool|null $unassigned Return only unassigned conversations when true
    */
    public ?bool $unassigned = null;
    
    /**
     * @var string|null $updatedAfter Only conversations updated on/after this date (ISO 8601)
    */
    public ?string $updatedAfter = null;
    
    /**
     * @var string|null $updatedBefore Only conversations updated on/before this date (ISO 8601)
    */
    public ?string $updatedBefore = null;
    
    /**
     * Instantiates a new ConversationsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetAggregateForQueryParameterType|null $aggregateFor 
     * @param string|null $aggregateId Lead, Application, or Policy id matching aggregateFor
     * @param string|null $assignedUserId Filter by assignee user id
     * @param string|null $commentPostId Comments on one published post, by the network's id for the post (ADR 0742)
     * @param bool|null $comments Isolate comments on published posts when true, or every other thread when false (ADR 0742)
     * @param string|null $contactEmail Filter by anchored Contact's email
     * @param string|null $contactFirstName Filter by anchored Contact's first name
     * @param string|null $contactLastName Filter by anchored Contact's last name
     * @param string|null $contactPhone Filter by customer phone fragment
     * @param string|null $createdAfter Only conversations created on/after this date (ISO 8601)
     * @param string|null $createdBefore Only conversations created on/before this date (ISO 8601)
     * @param string|null $customerOrganizationId Filter by linked customer organization id
     * @param string|null $customerPhoneE164 Filter by customer phone (E.164 exact match)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param bool|null $email Isolate email threads (emailReplyToken present) when true, or non-email threads when false
     * @param string|null $evaluatorKey Conversations whose latest agent run has this evaluator key
     * @param array<GetEvaluatorOutcomeQueryParameterType>|null $evaluatorOutcome Current outcome(s) of `evaluatorKey` when given, else any evaluator (comma-separated)
     * @param GetHandoverStateQueryParameterType|null $handoverState 
     * @param bool|null $hasTicket Return only promoted conversations (tickets) when true
     * @param bool|null $hasUnread Filter by unread flag
     * @param float|null $limit Items per page
     * @param bool|null $liveChat Isolate live-chat and direct-message threads when true, or threads that are neither (nor comments) when false
     * @param bool|null $needsFollowUp Conversations whose latest agent run has a failed evaluator or a failed evaluation
     * @param float|null $page Page number (1-indexed)
     * @param bool|null $populateCustomerOrganization When true, batch-load customer Organization summary for each thread on the page
     * @param GetPriorityQueryParameterType|null $priority 
     * @param string|null $refId Mongo id of Lead or Application
     * @param GetRefTypeQueryParameterType|null $refType 
     * @param string|null $search Search by phone fragment (customerPhoneE164) and/or customer org name (two-step; see ADR-0029)
     * @param GetSortByQueryParameterType|null $sortBy Sort by recency or triage. When priority, Mongo $switch assigns numeric weight (urgent first); see ADR-0040.
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param string|null $tag Filter by a single ticket tag
     * @param GetTicketStatusQueryParameterType|null $ticketStatus 
     * @param GetTypeQueryParameterType|null $type 
     * @param bool|null $unassigned Return only unassigned conversations when true
     * @param string|null $updatedAfter Only conversations updated on/after this date (ISO 8601)
     * @param string|null $updatedBefore Only conversations updated on/before this date (ISO 8601)
    */
    public function __construct(?GetAggregateForQueryParameterType $aggregateFor = null, ?string $aggregateId = null, ?string $assignedUserId = null, ?string $commentPostId = null, ?bool $comments = null, ?string $contactEmail = null, ?string $contactFirstName = null, ?string $contactLastName = null, ?string $contactPhone = null, ?string $createdAfter = null, ?string $createdBefore = null, ?string $customerOrganizationId = null, ?string $customerPhoneE164 = null, ?string $dateFrom = null, ?string $dateTo = null, ?bool $email = null, ?string $evaluatorKey = null, ?array $evaluatorOutcome = null, ?GetHandoverStateQueryParameterType $handoverState = null, ?bool $hasTicket = null, ?bool $hasUnread = null, ?float $limit = null, ?bool $liveChat = null, ?bool $needsFollowUp = null, ?float $page = null, ?bool $populateCustomerOrganization = null, ?GetPriorityQueryParameterType $priority = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?string $tag = null, ?GetTicketStatusQueryParameterType $ticketStatus = null, ?GetTypeQueryParameterType $type = null, ?bool $unassigned = null, ?string $updatedAfter = null, ?string $updatedBefore = null) {
        $this->aggregateFor = $aggregateFor;
        $this->aggregateId = $aggregateId;
        $this->assignedUserId = $assignedUserId;
        $this->commentPostId = $commentPostId;
        $this->comments = $comments;
        $this->contactEmail = $contactEmail;
        $this->contactFirstName = $contactFirstName;
        $this->contactLastName = $contactLastName;
        $this->contactPhone = $contactPhone;
        $this->createdAfter = $createdAfter;
        $this->createdBefore = $createdBefore;
        $this->customerOrganizationId = $customerOrganizationId;
        $this->customerPhoneE164 = $customerPhoneE164;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->email = $email;
        $this->evaluatorKey = $evaluatorKey;
        $this->evaluatorOutcome = $evaluatorOutcome?? [];
        $this->handoverState = $handoverState;
        $this->hasTicket = $hasTicket;
        $this->hasUnread = $hasUnread;
        $this->limit = $limit;
        $this->liveChat = $liveChat;
        $this->needsFollowUp = $needsFollowUp;
        $this->page = $page;
        $this->populateCustomerOrganization = $populateCustomerOrganization;
        $this->priority = $priority;
        $this->refId = $refId;
        $this->refType = $refType;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->tag = $tag;
        $this->ticketStatus = $ticketStatus;
        $this->type = $type;
        $this->unassigned = $unassigned;
        $this->updatedAfter = $updatedAfter;
        $this->updatedBefore = $updatedBefore;
    }

}
