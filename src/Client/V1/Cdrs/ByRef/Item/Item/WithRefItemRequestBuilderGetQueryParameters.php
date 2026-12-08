<?php

namespace MarketCanopy\Sdk\Client\V1\Cdrs\ByRef\Item\Item;

/**
 * Requires the API key permission `cdrs.get`.
*/
class WithRefItemRequestBuilderGetQueryParameters 
{
    /**
     * @var GetAgentOutcomeQueryParameterType|null $agentOutcome Summary outcome across the call's applicable evaluators
    */
    public ?GetAgentOutcomeQueryParameterType $agentOutcome = null;
    
    /**
     * @var string|null $agentRef Filter by VoIP agent id (matches voip.agentRef, the agent a call was bridged to). Org-scoped like every other filter.
    */
    public ?string $agentRef = null;
    
    /**
     * @var string|null $createdAfter createdAt >= (ISO date)
    */
    public ?string $createdAfter = null;
    
    /**
     * @var string|null $createdBefore createdAt <= (ISO date)
    */
    public ?string $createdBefore = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var GetDirectionQueryParameterType|null $direction 
    */
    public ?GetDirectionQueryParameterType $direction = null;
    
    /**
     * @var GetEvaluationQueryParameterType|null $evaluation Evaluation processing state
    */
    public ?GetEvaluationQueryParameterType $evaluation = null;
    
    /**
     * @var string|null $evaluatorKey Calls whose run's evaluator set has this evaluator key
    */
    public ?string $evaluatorKey = null;
    
    /**
     * @var array<GetEvaluatorOutcomeQueryParameterType> $evaluatorOutcome Current outcome(s) of `evaluatorKey` when given, else any evaluator (comma-separated)
    */
    public array $evaluatorOutcome;
    
    /**
     * @var GetExecutionModeQueryParameterType|null $executionMode Only live or only test calls. Test calls are excluded by default.
    */
    public ?GetExecutionModeQueryParameterType $executionMode = null;
    
    /**
     * @var string|null $filterId Saved view ID to apply
    */
    public ?string $filterId = null;
    
    /**
     * @var string|null $fromNumber Partial match on from.e164
    */
    public ?string $fromNumber = null;
    
    /**
     * @var bool|null $hasRecording Filter by recording presence
    */
    public ?bool $hasRecording = null;
    
    /**
     * @var bool|null $hasVoicemail Filter by voicemail presence (calls that ended in a recorded voicemail)
    */
    public ?bool $hasVoicemail = null;
    
    /**
     * @var bool|null $includeQueueCalls Widen `userId` attribution to also match calls served by any queue the user is rostered in (matches voip.queueRef against their expanded queue membership). Ignored without `userId`. A queue call nobody answered names no agent, so without this a missed queue call is invisible to every member of the queue it rang.
    */
    public ?bool $includeQueueCalls = null;
    
    /**
     * @var bool|null $includeTestCalls Include marked test calls beside live calls
    */
    public ?bool $includeTestCalls = null;
    
    /**
     * @var GetLegQueryParameterType|null $leg Filter by call leg. 'A' matches session legs (including records created before the leg field existed); 'B' matches provider child legs.
    */
    public ?GetLegQueryParameterType $leg = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $maxDuration Maximum durationSeconds
    */
    public ?float $maxDuration = null;
    
    /**
     * @var float|null $minDuration Minimum durationSeconds
    */
    public ?float $minDuration = null;
    
    /**
     * @var bool|null $needsFollowUp Calls with an evaluator failed or an evaluation that failed
    */
    public ?bool $needsFollowUp = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $profileId Calls run by this assistant profile (the agent projection)
    */
    public ?string $profileId = null;
    
    /**
     * @var string|null $provider Filter by provider key
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $queueAgentUserRef Filter by the call-center agent who served the queue call (matches voip.queueAgentUserRef). Org-scoped like every other filter.
    */
    public ?string $queueAgentUserRef = null;
    
    /**
     * @var string|null $queueRef Filter by call-center queue id (matches voip.queueRef, the queue that served the call). Combine with `queueAgentUserRef` for the calls one agent took on one queue. Org-scoped like every other filter.
    */
    public ?string $queueRef = null;
    
    /**
     * @var string|null $refId Party reference id (ObjectId)
    */
    public ?string $refId = null;
    
    /**
     * @var string|null $refType Party reference type (e.g. 'lead', 'contact')
    */
    public ?string $refType = null;
    
    /**
     * @var string|null $rootCdrId Filter by root CDR id to list the child legs of a call (the { rootCdrId, leg } index backs this). Org-scoped like every other filter.
    */
    public ?string $rootCdrId = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var GetSessionTypeQueryParameterType|null $sessionType 
    */
    public ?GetSessionTypeQueryParameterType $sessionType = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var string|null $startedAfter Call window start (ISO date). Matches startedAt >= value, or createdAt when startedAt is null — same logic as GET /cdrs/stats.
    */
    public ?string $startedAfter = null;
    
    /**
     * @var string|null $startedBefore Call window end (ISO date). Matches startedAt <= value, or createdAt when startedAt is null — same logic as GET /cdrs/stats.
    */
    public ?string $startedBefore = null;
    
    /**
     * @var array<GetStatusQueryParameterType> $status Filter by status (repeatable or comma-separated)
    */
    public array $status;
    
    /**
     * @var string|null $toNumber Partial match on to.e164
    */
    public ?string $toNumber = null;
    
    /**
     * @var string|null $userId Filter by user/agent id
    */
    public ?string $userId = null;
    
    /**
     * Instantiates a new WithRefItemRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?GetAgentOutcomeQueryParameterType $agentOutcome = null, ?string $agentRef = null, ?string $createdAfter = null, ?string $createdBefore = null, ?string $dateFrom = null, ?string $dateTo = null, ?GetDirectionQueryParameterType $direction = null, ?GetEvaluationQueryParameterType $evaluation = null, ?string $evaluatorKey = null, ?array $evaluatorOutcome = null, ?GetExecutionModeQueryParameterType $executionMode = null, ?string $filterId = null, ?string $fromNumber = null, ?bool $hasRecording = null, ?bool $hasVoicemail = null, ?bool $includeQueueCalls = null, ?bool $includeTestCalls = null, ?GetLegQueryParameterType $leg = null, ?float $limit = null, ?float $maxDuration = null, ?float $minDuration = null, ?bool $needsFollowUp = null, ?float $page = null, ?string $profileId = null, ?string $provider = null, ?string $queueAgentUserRef = null, ?string $queueRef = null, ?string $refId = null, ?string $refType = null, ?string $rootCdrId = null, ?string $search = null, ?GetSessionTypeQueryParameterType $sessionType = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?string $startedAfter = null, ?string $startedBefore = null, ?array $status = null, ?string $toNumber = null, ?string $userId = null) {
        $this->agentOutcome = $agentOutcome;
        $this->agentRef = $agentRef;
        $this->createdAfter = $createdAfter;
        $this->createdBefore = $createdBefore;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->direction = $direction;
        $this->evaluation = $evaluation;
        $this->evaluatorKey = $evaluatorKey;
        $this->evaluatorOutcome = $evaluatorOutcome?? [];
        $this->executionMode = $executionMode;
        $this->filterId = $filterId;
        $this->fromNumber = $fromNumber;
        $this->hasRecording = $hasRecording;
        $this->hasVoicemail = $hasVoicemail;
        $this->includeQueueCalls = $includeQueueCalls;
        $this->includeTestCalls = $includeTestCalls;
        $this->leg = $leg;
        $this->limit = $limit;
        $this->maxDuration = $maxDuration;
        $this->minDuration = $minDuration;
        $this->needsFollowUp = $needsFollowUp;
        $this->page = $page;
        $this->profileId = $profileId;
        $this->provider = $provider;
        $this->queueAgentUserRef = $queueAgentUserRef;
        $this->queueRef = $queueRef;
        $this->refId = $refId;
        $this->refType = $refType;
        $this->rootCdrId = $rootCdrId;
        $this->search = $search;
        $this->sessionType = $sessionType;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->startedAfter = $startedAfter;
        $this->startedBefore = $startedBefore;
        $this->status = $status?? [];
        $this->toNumber = $toNumber;
        $this->userId = $userId;
    }

}
