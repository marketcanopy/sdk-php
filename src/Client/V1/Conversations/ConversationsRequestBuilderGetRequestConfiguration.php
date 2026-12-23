<?php

namespace MarketCanopy\Sdk\Client\V1\Conversations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ConversationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ConversationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ConversationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ConversationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ConversationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ConversationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ConversationsRequestBuilderGetQueryParameters.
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
     * @return ConversationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetAggregateForQueryParameterType $aggregateFor = null, ?string $aggregateId = null, ?string $assignedUserId = null, ?string $commentPostId = null, ?bool $comments = null, ?string $contactEmail = null, ?string $contactFirstName = null, ?string $contactLastName = null, ?string $contactPhone = null, ?string $createdAfter = null, ?string $createdBefore = null, ?string $customerOrganizationId = null, ?string $customerPhoneE164 = null, ?string $dateFrom = null, ?string $dateTo = null, ?bool $email = null, ?string $evaluatorKey = null, ?array $evaluatorOutcome = null, ?GetHandoverStateQueryParameterType $handoverState = null, ?bool $hasTicket = null, ?bool $hasUnread = null, ?float $limit = null, ?bool $liveChat = null, ?bool $needsFollowUp = null, ?float $page = null, ?bool $populateCustomerOrganization = null, ?GetPriorityQueryParameterType $priority = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?string $tag = null, ?GetTicketStatusQueryParameterType $ticketStatus = null, ?GetTypeQueryParameterType $type = null, ?bool $unassigned = null, ?string $updatedAfter = null, ?string $updatedBefore = null): ConversationsRequestBuilderGetQueryParameters {
        return new ConversationsRequestBuilderGetQueryParameters($aggregateFor, $aggregateId, $assignedUserId, $commentPostId, $comments, $contactEmail, $contactFirstName, $contactLastName, $contactPhone, $createdAfter, $createdBefore, $customerOrganizationId, $customerPhoneE164, $dateFrom, $dateTo, $email, $evaluatorKey, $evaluatorOutcome, $handoverState, $hasTicket, $hasUnread, $limit, $liveChat, $needsFollowUp, $page, $populateCustomerOrganization, $priority, $refId, $refType, $search, $sortBy, $sortOrder, $status, $tag, $ticketStatus, $type, $unassigned, $updatedAfter, $updatedBefore);
    }

}
