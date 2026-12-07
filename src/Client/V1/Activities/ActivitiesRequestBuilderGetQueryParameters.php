<?php

namespace MarketCanopy\Sdk\Client\V1\Activities;

use MarketCanopy\Sdk\Client\Models\ActivitiesPopulateParam;

/**
 * Returns the activity timeline for a single referenced entity, identified by refType and refId. Scoped to one entity — it never returns activities across entities; use the reports endpoints for cross-entity views.Requires the API key permission `activities.get`.
*/
class ActivitiesRequestBuilderGetQueryParameters 
{
    /**
     * @var array<string>|null $activityType Filter by activity type string(s)
    */
    public ?array $activityType = null;
    
    /**
     * @var string|null $activityTypeId Filter by ActivityType id
    */
    public ?string $activityTypeId = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $occurredAtFrom OccurredAt >= (ISO date)
    */
    public ?string $occurredAtFrom = null;
    
    /**
     * @var string|null $occurredAtTo OccurredAt <= (ISO date)
    */
    public ?string $occurredAtTo = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var array<ActivitiesPopulateParam> $populate Repeatable relations to populate. Supported: activityTypeId, createdBy
    */
    public array $populate;
    
    /**
     * @var string|null $refId Referenced entity id
    */
    public ?string $refId = null;
    
    /**
     * @var GetRefTypeQueryParameterType|null $refType 
    */
    public ?GetRefTypeQueryParameterType $refType = null;
    
    /**
     * @var GetSourceQueryParameterType|null $source 
    */
    public ?GetSourceQueryParameterType $source = null;
    
    /**
     * Instantiates a new ActivitiesRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $activityType Filter by activity type string(s)
     * @param string|null $activityTypeId Filter by ActivityType id
     * @param float|null $limit Items per page
     * @param string|null $occurredAtFrom OccurredAt >= (ISO date)
     * @param string|null $occurredAtTo OccurredAt <= (ISO date)
     * @param float|null $page Page number (1-indexed)
     * @param array<ActivitiesPopulateParam>|null $populate Repeatable relations to populate. Supported: activityTypeId, createdBy
     * @param string|null $refId Referenced entity id
     * @param GetRefTypeQueryParameterType|null $refType 
     * @param GetSourceQueryParameterType|null $source 
    */
    public function __construct(?array $activityType = null, ?string $activityTypeId = null, ?float $limit = null, ?string $occurredAtFrom = null, ?string $occurredAtTo = null, ?float $page = null, ?array $populate = null, ?string $refId = null, ?GetRefTypeQueryParameterType $refType = null, ?GetSourceQueryParameterType $source = null) {
        $this->activityType = $activityType;
        $this->activityTypeId = $activityTypeId;
        $this->limit = $limit;
        $this->occurredAtFrom = $occurredAtFrom;
        $this->occurredAtTo = $occurredAtTo;
        $this->page = $page;
        $this->populate = $populate?? [];
        $this->refId = $refId;
        $this->refType = $refType;
        $this->source = $source;
    }

}
