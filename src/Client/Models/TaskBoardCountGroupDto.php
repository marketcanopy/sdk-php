<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskBoardCountGroupDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskBoardCountGroupDto_byStageId|null $byStageId Task counts keyed by stageId, for this group only
    */
    private ?TaskBoardCountGroupDto_byStageId $byStageId = null;
    
    /**
     * @var string|null $id The group: a user id, an agent profile id, a priority or a run state. `none` holds the tasks with no value.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The name to show for the group
    */
    private ?string $label = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new TaskBoardCountGroupDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskBoardCountGroupDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskBoardCountGroupDto {
        return new TaskBoardCountGroupDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the byStageId property value. Task counts keyed by stageId, for this group only
     * @return TaskBoardCountGroupDto_byStageId|null
    */
    public function getByStageId(): ?TaskBoardCountGroupDto_byStageId {
        return $this->byStageId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'byStageId' => fn(ParseNode $n) => $o->setByStageId($n->getObjectValue([TaskBoardCountGroupDto_byStageId::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. The group: a user id, an agent profile id, a priority or a run state. `none` holds the tasks with no value.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. The name to show for the group
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('byStageId', $this->getByStageId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the byStageId property value. Task counts keyed by stageId, for this group only
     * @param TaskBoardCountGroupDto_byStageId|null $value Value to set for the byStageId property.
    */
    public function setByStageId(?TaskBoardCountGroupDto_byStageId $value): void {
        $this->byStageId = $value;
    }

    /**
     * Sets the id property value. The group: a user id, an agent profile id, a priority or a run state. `none` holds the tasks with no value.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. The name to show for the group
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
