<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class Task implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<TaskAcceptanceCriterion>|null $acceptance The acceptance property
    */
    private ?array $acceptance = null;
    
    /**
     * @var Task_activityTypeId|null $activityTypeId Activity type for this task. Populated via populateCoreFields.
    */
    private ?Task_activityTypeId $activityTypeId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var Task_assignedTo|null $assignedTo User the task is assigned to. Populated via populateCoreFields to the public user reference shape.
    */
    private ?Task_assignedTo $assignedTo = null;
    
    /**
     * @var array<string>|null $blockedBy Tasks that must close before this one can be worked
    */
    private ?array $blockedBy = null;
    
    /**
     * @var DateTime|null $completedAt When the task was completed
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var Task_completedBy|null $completedBy User who completed the task. Populated via populateCoreFields to the public user reference shape.
    */
    private ?Task_completedBy $completedBy = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var Task_delegateId|null $delegateId Agent the task is delegated to. The owner stays assignedTo. Populated to { _id, name }.
    */
    private ?Task_delegateId $delegateId = null;
    
    /**
     * @var string|null $description Additional details or notes
    */
    private ?string $description = null;
    
    /**
     * @var DateTime|null $dueAt When the task is due
    */
    private ?DateTime $dueAt = null;
    
    /**
     * @var DateTime|null $dueNotifiedAt When the due alert fired. Absent means it has not.
    */
    private ?DateTime $dueNotifiedAt = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $idempotencyKey Caller-chosen key that makes a retried create return the first task instead of a second one
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var string|null $key Human-readable key, unique in the organization and never reused (TSK-118). Absent on tasks created before keys existed until the backfill runs.
    */
    private ?string $key = null;
    
    /**
     * @var float|null $keyNumber The number in the key
    */
    private ?float $keyNumber = null;
    
    /**
     * @var Task_kind|null $kind The kind property
    */
    private ?Task_kind $kind = null;
    
    /**
     * @var Task_metadata|null $metadata Flexible metadata for integrations and modules
    */
    private ?Task_metadata $metadata = null;
    
    /**
     * @var bool|null $needsInput Derived: the agent asked a question and waits on a person
    */
    private ?bool $needsInput = null;
    
    /**
     * @var ObjectId|null $organizationId Organization ID (tenant boundary)
    */
    private ?ObjectId $organizationId = null;
    
    /**
     * @var string|null $outcome Outcome/result note upon completion
    */
    private ?string $outcome = null;
    
    /**
     * @var DateTime|null $overdueNotifiedAt When the overdue alert fired. Absent means it has not.
    */
    private ?DateTime $overdueNotifiedAt = null;
    
    /**
     * @var string|null $parentId The epic or parent task this task belongs to
    */
    private ?string $parentId = null;
    
    /**
     * @var Task_priority|null $priority The priority property
    */
    private ?Task_priority $priority = null;
    
    /**
     * @var string|null $projectId The Canopy project an agent works the task in: its thread starts there, with that project's repositories, computer, limits and coordinator. Absent, the epic's project is used, else the organization's Tasks project (ADR 0648).
    */
    private ?string $projectId = null;
    
    /**
     * @var bool|null $ready Derived: delegated, in an unfinished column, no open blocker and its run queued, so an agent may claim it
    */
    private ?bool $ready = null;
    
    /**
     * @var ObjectId|null $refId Reference ID for linked entity
    */
    private ?ObjectId $refId = null;
    
    /**
     * @var string|null $refLabel Display label when refType is OTHER or for quick display without lookup
    */
    private ?string $refLabel = null;
    
    /**
     * @var Task_refType|null $refType Reference type for linked entity
    */
    private ?Task_refType $refType = null;
    
    /**
     * @var array<TaskReminder>|null $reminders The reminders property
    */
    private ?array $reminders = null;
    
    /**
     * @var Task_requestedBy|null $requestedBy User who created or requested the task. Populated via populateCoreFields to the public user reference shape.
    */
    private ?Task_requestedBy $requestedBy = null;
    
    /**
     * @var TaskRun|null $run The run property
    */
    private ?TaskRun $run = null;
    
    /**
     * @var DateTime|null $snoozedUntil Snoozed until this date
    */
    private ?DateTime $snoozedUntil = null;
    
    /**
     * @var TaskSourceInfo|null $source The source property
    */
    private ?TaskSourceInfo $source = null;
    
    /**
     * @var Task_stageId|null $stageId Board stage (Stage with entityType "tasks"). Populated via populateCoreFields.
    */
    private ?Task_stageId $stageId = null;
    
    /**
     * @var DateTime|null $startAt When work is planned to start
    */
    private ?DateTime $startAt = null;
    
    /**
     * @var DateTime|null $startedAt When the task first moved into a started column. Cycle time is measured from here.
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var string|null $title Task title
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var Task_visibility|null $visibility Who may see the task. Private tasks are visible to the assignee, requester, creator, watchers, and holders of tasks.get_all.
    */
    private ?Task_visibility $visibility = null;
    
    /**
     * @var array<string>|null $watchers Users watching this task (receive updates but not assigned)
    */
    private ?array $watchers = null;
    
    /**
     * Instantiates a new Task and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setKind(new Task_kind('task'));
        $this->setNeedsInput(false);
        $this->setPriority(new Task_priority('normal'));
        $this->setReady(false);
        $this->setVisibility(new Task_visibility('organization'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Task
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Task {
        return new Task();
    }

    /**
     * Gets the acceptance property value. The acceptance property
     * @return array<TaskAcceptanceCriterion>|null
    */
    public function getAcceptance(): ?array {
        return $this->acceptance;
    }

    /**
     * Gets the activityTypeId property value. Activity type for this task. Populated via populateCoreFields.
     * @return Task_activityTypeId|null
    */
    public function getActivityTypeId(): ?Task_activityTypeId {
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
     * Gets the assignedTo property value. User the task is assigned to. Populated via populateCoreFields to the public user reference shape.
     * @return Task_assignedTo|null
    */
    public function getAssignedTo(): ?Task_assignedTo {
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
     * Gets the completedAt property value. When the task was completed
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the completedBy property value. User who completed the task. Populated via populateCoreFields to the public user reference shape.
     * @return Task_completedBy|null
    */
    public function getCompletedBy(): ?Task_completedBy {
        return $this->completedBy;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the delegateId property value. Agent the task is delegated to. The owner stays assignedTo. Populated to { _id, name }.
     * @return Task_delegateId|null
    */
    public function getDelegateId(): ?Task_delegateId {
        return $this->delegateId;
    }

    /**
     * Gets the description property value. Additional details or notes
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the dueAt property value. When the task is due
     * @return DateTime|null
    */
    public function getDueAt(): ?DateTime {
        return $this->dueAt;
    }

    /**
     * Gets the dueNotifiedAt property value. When the due alert fired. Absent means it has not.
     * @return DateTime|null
    */
    public function getDueNotifiedAt(): ?DateTime {
        return $this->dueNotifiedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'acceptance' => fn(ParseNode $n) => $o->setAcceptance($n->getCollectionOfObjectValues([TaskAcceptanceCriterion::class, 'createFromDiscriminatorValue'])),
            'activityTypeId' => fn(ParseNode $n) => $o->setActivityTypeId($n->getObjectValue([Task_activityTypeId::class, 'createFromDiscriminatorValue'])),
            'assignedTo' => fn(ParseNode $n) => $o->setAssignedTo($n->getObjectValue([Task_assignedTo::class, 'createFromDiscriminatorValue'])),
            'blockedBy' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBlockedBy($val);
            },
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'completedBy' => fn(ParseNode $n) => $o->setCompletedBy($n->getObjectValue([Task_completedBy::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'delegateId' => fn(ParseNode $n) => $o->setDelegateId($n->getObjectValue([Task_delegateId::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dueAt' => fn(ParseNode $n) => $o->setDueAt($n->getDateTimeValue()),
            'dueNotifiedAt' => fn(ParseNode $n) => $o->setDueNotifiedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'keyNumber' => fn(ParseNode $n) => $o->setKeyNumber($n->getFloatValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(Task_kind::class)),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([Task_metadata::class, 'createFromDiscriminatorValue'])),
            'needsInput' => fn(ParseNode $n) => $o->setNeedsInput($n->getBooleanValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getStringValue()),
            'overdueNotifiedAt' => fn(ParseNode $n) => $o->setOverdueNotifiedAt($n->getDateTimeValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(Task_priority::class)),
            'projectId' => fn(ParseNode $n) => $o->setProjectId($n->getStringValue()),
            'ready' => fn(ParseNode $n) => $o->setReady($n->getBooleanValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'refLabel' => fn(ParseNode $n) => $o->setRefLabel($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(Task_refType::class)),
            'reminders' => fn(ParseNode $n) => $o->setReminders($n->getCollectionOfObjectValues([TaskReminder::class, 'createFromDiscriminatorValue'])),
            'requestedBy' => fn(ParseNode $n) => $o->setRequestedBy($n->getObjectValue([Task_requestedBy::class, 'createFromDiscriminatorValue'])),
            'run' => fn(ParseNode $n) => $o->setRun($n->getObjectValue([TaskRun::class, 'createFromDiscriminatorValue'])),
            'snoozedUntil' => fn(ParseNode $n) => $o->setSnoozedUntil($n->getDateTimeValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([TaskSourceInfo::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getObjectValue([Task_stageId::class, 'createFromDiscriminatorValue'])),
            'startAt' => fn(ParseNode $n) => $o->setStartAt($n->getDateTimeValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(Task_visibility::class)),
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
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the idempotencyKey property value. Caller-chosen key that makes a retried create return the first task instead of a second one
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the key property value. Human-readable key, unique in the organization and never reused (TSK-118). Absent on tasks created before keys existed until the backfill runs.
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the keyNumber property value. The number in the key
     * @return float|null
    */
    public function getKeyNumber(): ?float {
        return $this->keyNumber;
    }

    /**
     * Gets the kind property value. The kind property
     * @return Task_kind|null
    */
    public function getKind(): ?Task_kind {
        return $this->kind;
    }

    /**
     * Gets the metadata property value. Flexible metadata for integrations and modules
     * @return Task_metadata|null
    */
    public function getMetadata(): ?Task_metadata {
        return $this->metadata;
    }

    /**
     * Gets the needsInput property value. Derived: the agent asked a question and waits on a person
     * @return bool|null
    */
    public function getNeedsInput(): ?bool {
        return $this->needsInput;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return ObjectId|null
    */
    public function getOrganizationId(): ?ObjectId {
        return $this->organizationId;
    }

    /**
     * Gets the outcome property value. Outcome/result note upon completion
     * @return string|null
    */
    public function getOutcome(): ?string {
        return $this->outcome;
    }

    /**
     * Gets the overdueNotifiedAt property value. When the overdue alert fired. Absent means it has not.
     * @return DateTime|null
    */
    public function getOverdueNotifiedAt(): ?DateTime {
        return $this->overdueNotifiedAt;
    }

    /**
     * Gets the parentId property value. The epic or parent task this task belongs to
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the priority property value. The priority property
     * @return Task_priority|null
    */
    public function getPriority(): ?Task_priority {
        return $this->priority;
    }

    /**
     * Gets the projectId property value. The Canopy project an agent works the task in: its thread starts there, with that project's repositories, computer, limits and coordinator. Absent, the epic's project is used, else the organization's Tasks project (ADR 0648).
     * @return string|null
    */
    public function getProjectId(): ?string {
        return $this->projectId;
    }

    /**
     * Gets the ready property value. Derived: delegated, in an unfinished column, no open blocker and its run queued, so an agent may claim it
     * @return bool|null
    */
    public function getReady(): ?bool {
        return $this->ready;
    }

    /**
     * Gets the refId property value. Reference ID for linked entity
     * @return ObjectId|null
    */
    public function getRefId(): ?ObjectId {
        return $this->refId;
    }

    /**
     * Gets the refLabel property value. Display label when refType is OTHER or for quick display without lookup
     * @return string|null
    */
    public function getRefLabel(): ?string {
        return $this->refLabel;
    }

    /**
     * Gets the refType property value. Reference type for linked entity
     * @return Task_refType|null
    */
    public function getRefType(): ?Task_refType {
        return $this->refType;
    }

    /**
     * Gets the reminders property value. The reminders property
     * @return array<TaskReminder>|null
    */
    public function getReminders(): ?array {
        return $this->reminders;
    }

    /**
     * Gets the requestedBy property value. User who created or requested the task. Populated via populateCoreFields to the public user reference shape.
     * @return Task_requestedBy|null
    */
    public function getRequestedBy(): ?Task_requestedBy {
        return $this->requestedBy;
    }

    /**
     * Gets the run property value. The run property
     * @return TaskRun|null
    */
    public function getRun(): ?TaskRun {
        return $this->run;
    }

    /**
     * Gets the snoozedUntil property value. Snoozed until this date
     * @return DateTime|null
    */
    public function getSnoozedUntil(): ?DateTime {
        return $this->snoozedUntil;
    }

    /**
     * Gets the source property value. The source property
     * @return TaskSourceInfo|null
    */
    public function getSource(): ?TaskSourceInfo {
        return $this->source;
    }

    /**
     * Gets the stageId property value. Board stage (Stage with entityType "tasks"). Populated via populateCoreFields.
     * @return Task_stageId|null
    */
    public function getStageId(): ?Task_stageId {
        return $this->stageId;
    }

    /**
     * Gets the startAt property value. When work is planned to start
     * @return DateTime|null
    */
    public function getStartAt(): ?DateTime {
        return $this->startAt;
    }

    /**
     * Gets the startedAt property value. When the task first moved into a started column. Cycle time is measured from here.
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the title property value. Task title
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Gets the visibility property value. Who may see the task. Private tasks are visible to the assignee, requester, creator, watchers, and holders of tasks.get_all.
     * @return Task_visibility|null
    */
    public function getVisibility(): ?Task_visibility {
        return $this->visibility;
    }

    /**
     * Gets the watchers property value. Users watching this task (receive updates but not assigned)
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
        $writer->writeObjectValue('activityTypeId', $this->getActivityTypeId());
        $writer->writeObjectValue('assignedTo', $this->getAssignedTo());
        $writer->writeCollectionOfPrimitiveValues('blockedBy', $this->getBlockedBy());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeObjectValue('completedBy', $this->getCompletedBy());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeObjectValue('delegateId', $this->getDelegateId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeDateTimeValue('dueAt', $this->getDueAt());
        $writer->writeDateTimeValue('dueNotifiedAt', $this->getDueNotifiedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeFloatValue('keyNumber', $this->getKeyNumber());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeBooleanValue('needsInput', $this->getNeedsInput());
        $writer->writeObjectValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('outcome', $this->getOutcome());
        $writer->writeDateTimeValue('overdueNotifiedAt', $this->getOverdueNotifiedAt());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeStringValue('projectId', $this->getProjectId());
        $writer->writeBooleanValue('ready', $this->getReady());
        $writer->writeObjectValue('refId', $this->getRefId());
        $writer->writeStringValue('refLabel', $this->getRefLabel());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeCollectionOfObjectValues('reminders', $this->getReminders());
        $writer->writeObjectValue('requestedBy', $this->getRequestedBy());
        $writer->writeObjectValue('run', $this->getRun());
        $writer->writeDateTimeValue('snoozedUntil', $this->getSnoozedUntil());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeObjectValue('stageId', $this->getStageId());
        $writer->writeDateTimeValue('startAt', $this->getStartAt());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeEnumValue('visibility', $this->getVisibility());
        $writer->writeCollectionOfPrimitiveValues('watchers', $this->getWatchers());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the acceptance property value. The acceptance property
     * @param array<TaskAcceptanceCriterion>|null $value Value to set for the acceptance property.
    */
    public function setAcceptance(?array $value): void {
        $this->acceptance = $value;
    }

    /**
     * Sets the activityTypeId property value. Activity type for this task. Populated via populateCoreFields.
     * @param Task_activityTypeId|null $value Value to set for the activityTypeId property.
    */
    public function setActivityTypeId(?Task_activityTypeId $value): void {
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
     * Sets the assignedTo property value. User the task is assigned to. Populated via populateCoreFields to the public user reference shape.
     * @param Task_assignedTo|null $value Value to set for the assignedTo property.
    */
    public function setAssignedTo(?Task_assignedTo $value): void {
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
     * Sets the completedAt property value. When the task was completed
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the completedBy property value. User who completed the task. Populated via populateCoreFields to the public user reference shape.
     * @param Task_completedBy|null $value Value to set for the completedBy property.
    */
    public function setCompletedBy(?Task_completedBy $value): void {
        $this->completedBy = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the delegateId property value. Agent the task is delegated to. The owner stays assignedTo. Populated to { _id, name }.
     * @param Task_delegateId|null $value Value to set for the delegateId property.
    */
    public function setDelegateId(?Task_delegateId $value): void {
        $this->delegateId = $value;
    }

    /**
     * Sets the description property value. Additional details or notes
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dueAt property value. When the task is due
     * @param DateTime|null $value Value to set for the dueAt property.
    */
    public function setDueAt(?DateTime $value): void {
        $this->dueAt = $value;
    }

    /**
     * Sets the dueNotifiedAt property value. When the due alert fired. Absent means it has not.
     * @param DateTime|null $value Value to set for the dueNotifiedAt property.
    */
    public function setDueNotifiedAt(?DateTime $value): void {
        $this->dueNotifiedAt = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the idempotencyKey property value. Caller-chosen key that makes a retried create return the first task instead of a second one
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the key property value. Human-readable key, unique in the organization and never reused (TSK-118). Absent on tasks created before keys existed until the backfill runs.
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the keyNumber property value. The number in the key
     * @param float|null $value Value to set for the keyNumber property.
    */
    public function setKeyNumber(?float $value): void {
        $this->keyNumber = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param Task_kind|null $value Value to set for the kind property.
    */
    public function setKind(?Task_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the metadata property value. Flexible metadata for integrations and modules
     * @param Task_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?Task_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the needsInput property value. Derived: the agent asked a question and waits on a person
     * @param bool|null $value Value to set for the needsInput property.
    */
    public function setNeedsInput(?bool $value): void {
        $this->needsInput = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param ObjectId|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?ObjectId $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the outcome property value. Outcome/result note upon completion
     * @param string|null $value Value to set for the outcome property.
    */
    public function setOutcome(?string $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the overdueNotifiedAt property value. When the overdue alert fired. Absent means it has not.
     * @param DateTime|null $value Value to set for the overdueNotifiedAt property.
    */
    public function setOverdueNotifiedAt(?DateTime $value): void {
        $this->overdueNotifiedAt = $value;
    }

    /**
     * Sets the parentId property value. The epic or parent task this task belongs to
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param Task_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?Task_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the projectId property value. The Canopy project an agent works the task in: its thread starts there, with that project's repositories, computer, limits and coordinator. Absent, the epic's project is used, else the organization's Tasks project (ADR 0648).
     * @param string|null $value Value to set for the projectId property.
    */
    public function setProjectId(?string $value): void {
        $this->projectId = $value;
    }

    /**
     * Sets the ready property value. Derived: delegated, in an unfinished column, no open blocker and its run queued, so an agent may claim it
     * @param bool|null $value Value to set for the ready property.
    */
    public function setReady(?bool $value): void {
        $this->ready = $value;
    }

    /**
     * Sets the refId property value. Reference ID for linked entity
     * @param ObjectId|null $value Value to set for the refId property.
    */
    public function setRefId(?ObjectId $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refLabel property value. Display label when refType is OTHER or for quick display without lookup
     * @param string|null $value Value to set for the refLabel property.
    */
    public function setRefLabel(?string $value): void {
        $this->refLabel = $value;
    }

    /**
     * Sets the refType property value. Reference type for linked entity
     * @param Task_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?Task_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the reminders property value. The reminders property
     * @param array<TaskReminder>|null $value Value to set for the reminders property.
    */
    public function setReminders(?array $value): void {
        $this->reminders = $value;
    }

    /**
     * Sets the requestedBy property value. User who created or requested the task. Populated via populateCoreFields to the public user reference shape.
     * @param Task_requestedBy|null $value Value to set for the requestedBy property.
    */
    public function setRequestedBy(?Task_requestedBy $value): void {
        $this->requestedBy = $value;
    }

    /**
     * Sets the run property value. The run property
     * @param TaskRun|null $value Value to set for the run property.
    */
    public function setRun(?TaskRun $value): void {
        $this->run = $value;
    }

    /**
     * Sets the snoozedUntil property value. Snoozed until this date
     * @param DateTime|null $value Value to set for the snoozedUntil property.
    */
    public function setSnoozedUntil(?DateTime $value): void {
        $this->snoozedUntil = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param TaskSourceInfo|null $value Value to set for the source property.
    */
    public function setSource(?TaskSourceInfo $value): void {
        $this->source = $value;
    }

    /**
     * Sets the stageId property value. Board stage (Stage with entityType "tasks"). Populated via populateCoreFields.
     * @param Task_stageId|null $value Value to set for the stageId property.
    */
    public function setStageId(?Task_stageId $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the startAt property value. When work is planned to start
     * @param DateTime|null $value Value to set for the startAt property.
    */
    public function setStartAt(?DateTime $value): void {
        $this->startAt = $value;
    }

    /**
     * Sets the startedAt property value. When the task first moved into a started column. Cycle time is measured from here.
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the title property value. Task title
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

    /**
     * Sets the visibility property value. Who may see the task. Private tasks are visible to the assignee, requester, creator, watchers, and holders of tasks.get_all.
     * @param Task_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?Task_visibility $value): void {
        $this->visibility = $value;
    }

    /**
     * Sets the watchers property value. Users watching this task (receive updates but not assigned)
     * @param array<string>|null $value Value to set for the watchers property.
    */
    public function setWatchers(?array $value): void {
        $this->watchers = $value;
    }

}
