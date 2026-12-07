<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateTaskDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<TaskAcceptanceCriterionDto>|null $acceptance The acceptance property
    */
    private ?array $acceptance = null;
    
    /**
     * @var string|null $activityTypeId Activity type ID for categorization
    */
    private ?string $activityTypeId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assignedTo User to assign the task to
    */
    private ?string $assignedTo = null;
    
    /**
     * @var array<string>|null $blockedBy Tasks that must close before this one can be worked
    */
    private ?array $blockedBy = null;
    
    /**
     * @var string|null $delegateId Agent profile the task is delegated to
    */
    private ?string $delegateId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $dueAt Due date ISO string
    */
    private ?string $dueAt = null;
    
    /**
     * @var string|null $idempotencyKey A retried create with the same key returns the first task instead of making a second
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var CreateTaskDto_kind|null $kind A task when omitted
    */
    private ?CreateTaskDto_kind $kind = null;
    
    /**
     * @var CreateTaskDto_metadata|null $metadata Flexible metadata (module-specific data)
    */
    private ?CreateTaskDto_metadata $metadata = null;
    
    /**
     * @var string|null $parentId Epic or parent task
    */
    private ?string $parentId = null;
    
    /**
     * @var CreateTaskDto_priority|null $priority The priority property
    */
    private ?CreateTaskDto_priority $priority = null;
    
    /**
     * @var string|null $projectId Canopy project an agent works the task in (ADR 0648). The person who delegates must be an owner or contributor of it when the run starts.
    */
    private ?string $projectId = null;
    
    /**
     * @var string|null $refId The refId property
    */
    private ?string $refId = null;
    
    /**
     * @var string|null $refLabel Display label for linked entity
    */
    private ?string $refLabel = null;
    
    /**
     * @var CreateTaskDto_refType|null $refType The refType property
    */
    private ?CreateTaskDto_refType $refType = null;
    
    /**
     * @var array<TaskReminderDto>|null $reminders Reminder offsets in minutes before dueAt
    */
    private ?array $reminders = null;
    
    /**
     * @var string|null $stageId Board stage to create the task in. Defaults to the default Stage for tasks, and is what the task’s status is derived from.
    */
    private ?string $stageId = null;
    
    /**
     * @var string|null $startAt Planned start, ISO string
    */
    private ?string $startAt = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var CreateTaskDto_visibility|null $visibility Who may see the task. Off (organization) by default; private hides it from everyone except the assignee, requester, creator, watchers, and tasks.get_all holders.
    */
    private ?CreateTaskDto_visibility $visibility = null;
    
    /**
     * @var array<string>|null $watchers User IDs to watch this task
    */
    private ?array $watchers = null;
    
    /**
     * Instantiates a new CreateTaskDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setVisibility(new CreateTaskDto_visibility('organization'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateTaskDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateTaskDto {
        return new CreateTaskDto();
    }

    /**
     * Gets the acceptance property value. The acceptance property
     * @return array<TaskAcceptanceCriterionDto>|null
    */
    public function getAcceptance(): ?array {
        return $this->acceptance;
    }

    /**
     * Gets the activityTypeId property value. Activity type ID for categorization
     * @return string|null
    */
    public function getActivityTypeId(): ?string {
        return $this->activityTypeId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedTo property value. User to assign the task to
     * @return string|null
    */
    public function getAssignedTo(): ?string {
        return $this->assignedTo;
    }

    /**
     * Gets the blockedBy property value. Tasks that must close before this one can be worked
     * @return array<string>|null
    */
    public function getBlockedBy(): ?array {
        return $this->blockedBy;
    }

    /**
     * Gets the delegateId property value. Agent profile the task is delegated to
     * @return string|null
    */
    public function getDelegateId(): ?string {
        return $this->delegateId;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the dueAt property value. Due date ISO string
     * @return string|null
    */
    public function getDueAt(): ?string {
        return $this->dueAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'acceptance' => fn(ParseNode $n) => $o->setAcceptance($n->getCollectionOfObjectValues([TaskAcceptanceCriterionDto::class, 'createFromDiscriminatorValue'])),
            'activityTypeId' => fn(ParseNode $n) => $o->setActivityTypeId($n->getStringValue()),
            'assignedTo' => fn(ParseNode $n) => $o->setAssignedTo($n->getStringValue()),
            'blockedBy' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBlockedBy($val);
            },
            'delegateId' => fn(ParseNode $n) => $o->setDelegateId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dueAt' => fn(ParseNode $n) => $o->setDueAt($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(CreateTaskDto_kind::class)),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([CreateTaskDto_metadata::class, 'createFromDiscriminatorValue'])),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(CreateTaskDto_priority::class)),
            'projectId' => fn(ParseNode $n) => $o->setProjectId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refLabel' => fn(ParseNode $n) => $o->setRefLabel($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(CreateTaskDto_refType::class)),
            'reminders' => fn(ParseNode $n) => $o->setReminders($n->getCollectionOfObjectValues([TaskReminderDto::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'startAt' => fn(ParseNode $n) => $o->setStartAt($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(CreateTaskDto_visibility::class)),
            'watchers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setWatchers($val);
            },
        ];
    }

    /**
     * Gets the idempotencyKey property value. A retried create with the same key returns the first task instead of making a second
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the kind property value. A task when omitted
     * @return CreateTaskDto_kind|null
    */
    public function getKind(): ?CreateTaskDto_kind {
        return $this->kind;
    }

    /**
     * Gets the metadata property value. Flexible metadata (module-specific data)
     * @return CreateTaskDto_metadata|null
    */
    public function getMetadata(): ?CreateTaskDto_metadata {
        return $this->metadata;
    }

    /**
     * Gets the parentId property value. Epic or parent task
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the priority property value. The priority property
     * @return CreateTaskDto_priority|null
    */
    public function getPriority(): ?CreateTaskDto_priority {
        return $this->priority;
    }

    /**
     * Gets the projectId property value. Canopy project an agent works the task in (ADR 0648). The person who delegates must be an owner or contributor of it when the run starts.
     * @return string|null
    */
    public function getProjectId(): ?string {
        return $this->projectId;
    }

    /**
     * Gets the refId property value. The refId property
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refLabel property value. Display label for linked entity
     * @return string|null
    */
    public function getRefLabel(): ?string {
        return $this->refLabel;
    }

    /**
     * Gets the refType property value. The refType property
     * @return CreateTaskDto_refType|null
    */
    public function getRefType(): ?CreateTaskDto_refType {
        return $this->refType;
    }

    /**
     * Gets the reminders property value. Reminder offsets in minutes before dueAt
     * @return array<TaskReminderDto>|null
    */
    public function getReminders(): ?array {
        return $this->reminders;
    }

    /**
     * Gets the stageId property value. Board stage to create the task in. Defaults to the default Stage for tasks, and is what the task’s status is derived from.
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the startAt property value. Planned start, ISO string
     * @return string|null
    */
    public function getStartAt(): ?string {
        return $this->startAt;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the visibility property value. Who may see the task. Off (organization) by default; private hides it from everyone except the assignee, requester, creator, watchers, and tasks.get_all holders.
     * @return CreateTaskDto_visibility|null
    */
    public function getVisibility(): ?CreateTaskDto_visibility {
        return $this->visibility;
    }

    /**
     * Gets the watchers property value. User IDs to watch this task
     * @return array<string>|null
    */
    public function getWatchers(): ?array {
        return $this->watchers;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('acceptance', $this->getAcceptance());
        $writer->writeStringValue('activityTypeId', $this->getActivityTypeId());
        $writer->writeStringValue('assignedTo', $this->getAssignedTo());
        $writer->writeCollectionOfPrimitiveValues('blockedBy', $this->getBlockedBy());
        $writer->writeStringValue('delegateId', $this->getDelegateId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('dueAt', $this->getDueAt());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeStringValue('projectId', $this->getProjectId());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeStringValue('refLabel', $this->getRefLabel());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeCollectionOfObjectValues('reminders', $this->getReminders());
        $writer->writeStringValue('stageId', $this->getStageId());
        $writer->writeStringValue('startAt', $this->getStartAt());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeEnumValue('visibility', $this->getVisibility());
        $writer->writeCollectionOfPrimitiveValues('watchers', $this->getWatchers());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the acceptance property value. The acceptance property
     * @param array<TaskAcceptanceCriterionDto>|null $value Value to set for the acceptance property.
    */
    public function setAcceptance(?array $value): void {
        $this->acceptance = $value;
    }

    /**
     * Sets the activityTypeId property value. Activity type ID for categorization
     * @param string|null $value Value to set for the activityTypeId property.
    */
    public function setActivityTypeId(?string $value): void {
        $this->activityTypeId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the assignedTo property value. User to assign the task to
     * @param string|null $value Value to set for the assignedTo property.
    */
    public function setAssignedTo(?string $value): void {
        $this->assignedTo = $value;
    }

    /**
     * Sets the blockedBy property value. Tasks that must close before this one can be worked
     * @param array<string>|null $value Value to set for the blockedBy property.
    */
    public function setBlockedBy(?array $value): void {
        $this->blockedBy = $value;
    }

    /**
     * Sets the delegateId property value. Agent profile the task is delegated to
     * @param string|null $value Value to set for the delegateId property.
    */
    public function setDelegateId(?string $value): void {
        $this->delegateId = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dueAt property value. Due date ISO string
     * @param string|null $value Value to set for the dueAt property.
    */
    public function setDueAt(?string $value): void {
        $this->dueAt = $value;
    }

    /**
     * Sets the idempotencyKey property value. A retried create with the same key returns the first task instead of making a second
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the kind property value. A task when omitted
     * @param CreateTaskDto_kind|null $value Value to set for the kind property.
    */
    public function setKind(?CreateTaskDto_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the metadata property value. Flexible metadata (module-specific data)
     * @param CreateTaskDto_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?CreateTaskDto_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the parentId property value. Epic or parent task
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param CreateTaskDto_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?CreateTaskDto_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the projectId property value. Canopy project an agent works the task in (ADR 0648). The person who delegates must be an owner or contributor of it when the run starts.
     * @param string|null $value Value to set for the projectId property.
    */
    public function setProjectId(?string $value): void {
        $this->projectId = $value;
    }

    /**
     * Sets the refId property value. The refId property
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refLabel property value. Display label for linked entity
     * @param string|null $value Value to set for the refLabel property.
    */
    public function setRefLabel(?string $value): void {
        $this->refLabel = $value;
    }

    /**
     * Sets the refType property value. The refType property
     * @param CreateTaskDto_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?CreateTaskDto_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the reminders property value. Reminder offsets in minutes before dueAt
     * @param array<TaskReminderDto>|null $value Value to set for the reminders property.
    */
    public function setReminders(?array $value): void {
        $this->reminders = $value;
    }

    /**
     * Sets the stageId property value. Board stage to create the task in. Defaults to the default Stage for tasks, and is what the task’s status is derived from.
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the startAt property value. Planned start, ISO string
     * @param string|null $value Value to set for the startAt property.
    */
    public function setStartAt(?string $value): void {
        $this->startAt = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the visibility property value. Who may see the task. Off (organization) by default; private hides it from everyone except the assignee, requester, creator, watchers, and tasks.get_all holders.
     * @param CreateTaskDto_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?CreateTaskDto_visibility $value): void {
        $this->visibility = $value;
    }

    /**
     * Sets the watchers property value. User IDs to watch this task
     * @param array<string>|null $value Value to set for the watchers property.
    */
    public function setWatchers(?array $value): void {
        $this->watchers = $value;
    }

}
