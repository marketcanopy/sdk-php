<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WorkflowRunTriggerEventPayloadDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var WorkflowRunTriggerEventPayloadDto_activity|null $activity For activity triggers: created activity snapshot (opaque JSON, optional)
    */
    private ?WorkflowRunTriggerEventPayloadDto_activity $activity = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $capturedAt When this trigger payload was captured (event timestamp or ingestion time, ISO 8601)
    */
    private ?string $capturedAt = null;
    
    /**
     * @var WorkflowRunTriggerEventPayloadDto_entity|null $entity Primary related entity snapshot for the trigger (for `activities.create`, this is the parent record)
    */
    private ?WorkflowRunTriggerEventPayloadDto_entity $entity = null;
    
    /**
     * @var string|null $entityId Entity ID that triggered the workflow
    */
    private ?string $entityId = null;
    
    /**
     * @var NexusServices|null $entityType Primary workflow entity type for this trigger payload
    */
    private ?NexusServices $entityType = null;
    
    /**
     * @var WorkflowRunTriggerEventPayloadDto_previousEntity|null $previousEntity Entity snapshot before change, when available (opaque JSON)
    */
    private ?WorkflowRunTriggerEventPayloadDto_previousEntity $previousEntity = null;
    
    /**
     * @var array<string>|null $tags Tag IDs present on the entity at trigger time (if available)
    */
    private ?array $tags = null;
    
    /**
     * Instantiates a new WorkflowRunTriggerEventPayloadDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunTriggerEventPayloadDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunTriggerEventPayloadDto {
        return new WorkflowRunTriggerEventPayloadDto();
    }

    /**
     * Gets the activity property value. For activity triggers: created activity snapshot (opaque JSON, optional)
     * @return WorkflowRunTriggerEventPayloadDto_activity|null
    */
    public function getActivity(): ?WorkflowRunTriggerEventPayloadDto_activity {
        return $this->activity;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the capturedAt property value. When this trigger payload was captured (event timestamp or ingestion time, ISO 8601)
     * @return string|null
    */
    public function getCapturedAt(): ?string {
        return $this->capturedAt;
    }

    /**
     * Gets the entity property value. Primary related entity snapshot for the trigger (for `activities.create`, this is the parent record)
     * @return WorkflowRunTriggerEventPayloadDto_entity|null
    */
    public function getEntity(): ?WorkflowRunTriggerEventPayloadDto_entity {
        return $this->entity;
    }

    /**
     * Gets the entityId property value. Entity ID that triggered the workflow
     * @return string|null
    */
    public function getEntityId(): ?string {
        return $this->entityId;
    }

    /**
     * Gets the entityType property value. Primary workflow entity type for this trigger payload
     * @return NexusServices|null
    */
    public function getEntityType(): ?NexusServices {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activity' => fn(ParseNode $n) => $o->setActivity($n->getObjectValue([WorkflowRunTriggerEventPayloadDto_activity::class, 'createFromDiscriminatorValue'])),
            'capturedAt' => fn(ParseNode $n) => $o->setCapturedAt($n->getStringValue()),
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getObjectValue([WorkflowRunTriggerEventPayloadDto_entity::class, 'createFromDiscriminatorValue'])),
            'entityId' => fn(ParseNode $n) => $o->setEntityId($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(NexusServices::class)),
            'previousEntity' => fn(ParseNode $n) => $o->setPreviousEntity($n->getObjectValue([WorkflowRunTriggerEventPayloadDto_previousEntity::class, 'createFromDiscriminatorValue'])),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
        ];
    }

    /**
     * Gets the previousEntity property value. Entity snapshot before change, when available (opaque JSON)
     * @return WorkflowRunTriggerEventPayloadDto_previousEntity|null
    */
    public function getPreviousEntity(): ?WorkflowRunTriggerEventPayloadDto_previousEntity {
        return $this->previousEntity;
    }

    /**
     * Gets the tags property value. Tag IDs present on the entity at trigger time (if available)
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('activity', $this->getActivity());
        $writer->writeStringValue('capturedAt', $this->getCapturedAt());
        $writer->writeObjectValue('entity', $this->getEntity());
        $writer->writeStringValue('entityId', $this->getEntityId());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeObjectValue('previousEntity', $this->getPreviousEntity());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activity property value. For activity triggers: created activity snapshot (opaque JSON, optional)
     * @param WorkflowRunTriggerEventPayloadDto_activity|null $value Value to set for the activity property.
    */
    public function setActivity(?WorkflowRunTriggerEventPayloadDto_activity $value): void {
        $this->activity = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the capturedAt property value. When this trigger payload was captured (event timestamp or ingestion time, ISO 8601)
     * @param string|null $value Value to set for the capturedAt property.
    */
    public function setCapturedAt(?string $value): void {
        $this->capturedAt = $value;
    }

    /**
     * Sets the entity property value. Primary related entity snapshot for the trigger (for `activities.create`, this is the parent record)
     * @param WorkflowRunTriggerEventPayloadDto_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?WorkflowRunTriggerEventPayloadDto_entity $value): void {
        $this->entity = $value;
    }

    /**
     * Sets the entityId property value. Entity ID that triggered the workflow
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->entityId = $value;
    }

    /**
     * Sets the entityType property value. Primary workflow entity type for this trigger payload
     * @param NexusServices|null $value Value to set for the entityType property.
    */
    public function setEntityType(?NexusServices $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the previousEntity property value. Entity snapshot before change, when available (opaque JSON)
     * @param WorkflowRunTriggerEventPayloadDto_previousEntity|null $value Value to set for the previousEntity property.
    */
    public function setPreviousEntity(?WorkflowRunTriggerEventPayloadDto_previousEntity $value): void {
        $this->previousEntity = $value;
    }

    /**
     * Sets the tags property value. Tag IDs present on the entity at trigger time (if available)
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

}
