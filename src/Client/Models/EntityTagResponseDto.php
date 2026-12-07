<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EntityTagResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $createdAt Applied timestamp (createdAt) as ISO string
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdBy User id who applied the tag (createdBy)
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $entityId Tagged entity id
    */
    private ?string $entityId = null;
    
    /**
     * @var EntityTagResponseDto_entityType|null $entityType Entity type being tagged
    */
    private ?EntityTagResponseDto_entityType $entityType = null;
    
    /**
     * @var string|null $id EntityTag id
    */
    private ?string $id = null;
    
    /**
     * @var TagResponseDto|null $tag Populated tag (when requested)
    */
    private ?TagResponseDto $tag = null;
    
    /**
     * @var string|null $tagId Tag id
    */
    private ?string $tagId = null;
    
    /**
     * @var string|null $workflowRunId Workflow run id (when applied by workflow)
    */
    private ?string $workflowRunId = null;
    
    /**
     * Instantiates a new EntityTagResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EntityTagResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EntityTagResponseDto {
        return new EntityTagResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. Applied timestamp (createdAt) as ISO string
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User id who applied the tag (createdBy)
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the entityId property value. Tagged entity id
     * @return string|null
    */
    public function getEntityId(): ?string {
        return $this->entityId;
    }

    /**
     * Gets the entityType property value. Entity type being tagged
     * @return EntityTagResponseDto_entityType|null
    */
    public function getEntityType(): ?EntityTagResponseDto_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'entityId' => fn(ParseNode $n) => $o->setEntityId($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(EntityTagResponseDto_entityType::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getObjectValue([TagResponseDto::class, 'createFromDiscriminatorValue'])),
            'tagId' => fn(ParseNode $n) => $o->setTagId($n->getStringValue()),
            'workflowRunId' => fn(ParseNode $n) => $o->setWorkflowRunId($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. EntityTag id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the tag property value. Populated tag (when requested)
     * @return TagResponseDto|null
    */
    public function getTag(): ?TagResponseDto {
        return $this->tag;
    }

    /**
     * Gets the tagId property value. Tag id
     * @return string|null
    */
    public function getTagId(): ?string {
        return $this->tagId;
    }

    /**
     * Gets the workflowRunId property value. Workflow run id (when applied by workflow)
     * @return string|null
    */
    public function getWorkflowRunId(): ?string {
        return $this->workflowRunId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('entityId', $this->getEntityId());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('tag', $this->getTag());
        $writer->writeStringValue('tagId', $this->getTagId());
        $writer->writeStringValue('workflowRunId', $this->getWorkflowRunId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the createdAt property value. Applied timestamp (createdAt) as ISO string
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User id who applied the tag (createdBy)
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the entityId property value. Tagged entity id
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->entityId = $value;
    }

    /**
     * Sets the entityType property value. Entity type being tagged
     * @param EntityTagResponseDto_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?EntityTagResponseDto_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the id property value. EntityTag id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the tag property value. Populated tag (when requested)
     * @param TagResponseDto|null $value Value to set for the tag property.
    */
    public function setTag(?TagResponseDto $value): void {
        $this->tag = $value;
    }

    /**
     * Sets the tagId property value. Tag id
     * @param string|null $value Value to set for the tagId property.
    */
    public function setTagId(?string $value): void {
        $this->tagId = $value;
    }

    /**
     * Sets the workflowRunId property value. Workflow run id (when applied by workflow)
     * @param string|null $value Value to set for the workflowRunId property.
    */
    public function setWorkflowRunId(?string $value): void {
        $this->workflowRunId = $value;
    }

}
