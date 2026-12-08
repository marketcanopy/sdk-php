<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithRefItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithRefItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithRefItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithRefItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithRefItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithRefItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithRefItemRequestBuilderGetQueryParameters.
     * @param GetAgentOutcomeQueryParameterType|null $agentOutcome Summary outcome across the call's applicable evaluators
     * @param string|null $agentRef Filter by VoIP agent id (matches voip.agentRef, the agent a call was bridged to). Org-scoped like every other filter.
     * @param string|null $createdAfter createdAt >= (ISO date)
     * @param string|null $createdBefore createdAt <= (ISO date)
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param GetDirectionQueryParameterType|null $direction 
     * @param GetEvaluationQueryParameterType|null $evaluation Evaluation processing state
     * @param string|null $evaluatorKey Calls whose run's evaluator set has this evaluator key
     * @param array<GetEvaluatorOutcomeQueryParameterType>|null $evaluatorOutcome Current outcome(s) of `evaluatorKey` when given, else any evaluator (comma-separated)
     * @param GetExecutionModeQueryParameterType|null $executionMode Only live or only test calls. Test calls are excluded by default.
     * @param string|null $filterId Saved view ID to apply
     * @param string|null $fromNumber Partial match on from.e164
     * @param bool|null $hasRecording Filter by recording presence
     * @param bool|null $hasVoicemail Filter by voicemail presence (calls that ended in a recorded voicemail)
     * @param bool|null $includeQueueCalls Widen `userId` attribution to also match calls served by any queue the user is rostered in (matches voip.queueRef against their expanded queue membership). Ignored without `userId`. A queue call nobody answered names no agent, so without this a missed queue call is invisible to every member of the queue it rang.
     * @param bool|null $includeTestCalls Include marked test calls beside live calls
     * @param GetLegQueryParameterType|null $leg Filter by call leg. 'A' matches session legs (including records created before the leg field existed); 'B' matches provider child legs.
     * @param float|null $limit Items per page
     * @param float|null $maxDuration Maximum durationSeconds
     * @param float|null $minDuration Minimum durationSeconds
     * @param bool|null $needsFollowUp Calls with an evaluator failed or an evaluation that failed
     * @param float|null $page Page number (1-indexed)
     * @param string|null $profileId Calls run by this assistant profile (the agent projection)
     * @param string|null $provider Filter by provider key
     * @param string|null $queueAgentUserRef Filter by the call-center agent who served the queue call (matches voip.queueAgentUserRef). Org-scoped like every other filter.
     * @param string|null $queueRef Filter by call-center queue id (matches voip.queueRef, the queue that served the call). Combine with `queueAgentUserRef` for the calls one agent took on one queue. Org-scoped like every other filter.
     * @param string|null $refId Party reference id (ObjectId)
     * @param string|null $refType Party reference type (e.g. 'lead', 'contact')
     * @param string|null $rootCdrId Filter by root CDR id to list the child legs of a call (the { rootCdrId, leg } index backs this). Org-scoped like every other filter.
     * @param string|null $search Search query
     * @param GetSessionTypeQueryParameterType|null $sessionType 
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param string|null $startedAfter Call window start (ISO date). Matches startedAt >= value, or createdAt when startedAt is null — same logic as GET /cdrs/stats.
     * @param string|null $startedBefore Call window end (ISO date). Matches startedAt <= value, or createdAt when startedAt is null — same logic as GET /cdrs/stats.
     * @param array<GetStatusQueryParameterType>|null $status Filter by status (repeatable or comma-separated)
     * @param string|null $toNumber Partial match on to.e164
     * @param string|null $userId Filter by user/agent id
     * @return WithRefItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetAgentOutcomeQueryParameterType $agentOutcome = null, ?string $agentRef = null, ?string $createdAfter = null, ?string $createdBefore = null, ?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?GetEvaluationQueryParameterType $evaluation = null, ?string $evaluatorKey = null, ?array $evaluatorOutcome = null, ?GetExecutionModeQueryParameterType $executionMode = null, ?string $filterId = null, ?string $fromNumber = null, ?bool $hasRecording = null, ?bool $hasVoicemail = null, ?bool $includeQueueCalls = null, ?bool $includeTestCalls = null, ?GetLegQueryParameterType $leg = null, ?float $limit = null, ?float $maxDuration = null, ?float $minDuration = null, ?bool $needsFollowUp = null, ?float $page = null, ?string $profileId = null, ?string $provider = null, ?string $queueAgentUserRef = null, ?string $queueRef = null, ?string $refId = null, ?string $refType = null, ?string $rootCdrId = null, ?string $search = null, ?GetSessionTypeQueryParameterType $sessionType = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $startedAfter = null, ?string $startedBefore = null, ?array $status = null, ?string $toNumber = null, ?string $userId = null): WithRefItemRequestBuilderGetQueryParameters {
        return new WithRefItemRequestBuilderGetQueryParameters($agentOutcome, $agentRef, $createdAfter, $createdBefore, $dateFrom, $dateTo, $direction, $evaluation, $evaluatorKey, $evaluatorOutcome, $executionMode, $filterId, $fromNumber, $hasRecording, $hasVoicemail, $includeQueueCalls, $includeTestCalls, $leg, $limit, $maxDuration, $minDuration, $needsFollowUp, $page, $profileId, $provider, $queueAgentUserRef, $queueRef, $refId, $refType, $rootCdrId, $search, $sessionType, $sortBy, $sortOrder, $startedAfter, $startedBefore, $status, $toNumber, $userId);
    }

}
