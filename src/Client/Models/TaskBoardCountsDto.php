<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskBoardCountsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskBoardCountsDto_byStageId|null $byStageId Task counts keyed by stageId. Stages with no matching tasks are omitted.
    */
    private ?TaskBoardCountsDto_byStageId $byStageId = null;
    
    /**
     * @var TaskBoardCountsDto_groupBy|null $groupBy The groupBy property
    */
    private ?TaskBoardCountsDto_groupBy $groupBy = null;
    
    /**
     * @var array<TaskBoardCountGroupDto>|null $groups Present when `groupBy` was sent. The groups sum to `total`.
    */
    private ?array $groups = null;
    
    /**
     * @var TaskBoardCountsDto_olderByStageId|null $olderByStageId Present when `completedAfter` was sent: per closed column, how many tasks closed before the done window and are not counted in `byStageId` or `total`.
    */
    private ?TaskBoardCountsDto_olderByStageId $olderByStageId = null;
    
    /**
     * @var float|null $total Total tasks matching the filter
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new TaskBoardCountsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskBoardCountsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskBoardCountsDto {
        return new TaskBoardCountsDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the byStageId property value. Task counts keyed by stageId. Stages with no matching tasks are omitted.
     * @return TaskBoardCountsDto_byStageId|null
    */
    public function getByStageId(): ?TaskBoardCountsDto_byStageId {
        return $this->byStageId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'byStageId' => fn(ParseNode $n) => $o->setByStageId($n->getObjectValue([TaskBoardCountsDto_byStageId::class, 'createFromDiscriminatorValue'])),
            'groupBy' => fn(ParseNode $n) => $o->setGroupBy($n->getEnumValue(TaskBoardCountsDto_groupBy::class)),
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([TaskBoardCountGroupDto::class, 'createFromDiscriminatorValue'])),
            'olderByStageId' => fn(ParseNode $n) => $o->setOlderByStageId($n->getObjectValue([TaskBoardCountsDto_olderByStageId::class, 'createFromDiscriminatorValue'])),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the groupBy property value. The groupBy property
     * @return TaskBoardCountsDto_groupBy|null
    */
    public function getGroupBy(): ?TaskBoardCountsDto_groupBy {
        return $this->groupBy;
    }

    /**
     * Gets the groups property value. Present when `groupBy` was sent. The groups sum to `total`.
     * @return array<TaskBoardCountGroupDto>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the olderByStageId property value. Present when `completedAfter` was sent: per closed column, how many tasks closed before the done window and are not counted in `byStageId` or `total`.
     * @return TaskBoardCountsDto_olderByStageId|null
    */
    public function getOlderByStageId(): ?TaskBoardCountsDto_olderByStageId {
        return $this->olderByStageId;
    }

    /**
     * Gets the total property value. Total tasks matching the filter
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
        $writer->writeEnumValue('groupBy', $this->getGroupBy());
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeObjectValue('olderByStageId', $this->getOlderByStageId());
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
     * Sets the byStageId property value. Task counts keyed by stageId. Stages with no matching tasks are omitted.
     * @param TaskBoardCountsDto_byStageId|null $value Value to set for the byStageId property.
    */
    public function setByStageId(?TaskBoardCountsDto_byStageId $value): void {
        $this->byStageId = $value;
    }

    /**
     * Sets the groupBy property value. The groupBy property
     * @param TaskBoardCountsDto_groupBy|null $value Value to set for the groupBy property.
    */
    public function setGroupBy(?TaskBoardCountsDto_groupBy $value): void {
        $this->groupBy = $value;
    }

    /**
     * Sets the groups property value. Present when `groupBy` was sent. The groups sum to `total`.
     * @param array<TaskBoardCountGroupDto>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the olderByStageId property value. Present when `completedAfter` was sent: per closed column, how many tasks closed before the done window and are not counted in `byStageId` or `total`.
     * @param TaskBoardCountsDto_olderByStageId|null $value Value to set for the olderByStageId property.
    */
    public function setOlderByStageId(?TaskBoardCountsDto_olderByStageId $value): void {
        $this->olderByStageId = $value;
    }

    /**
     * Sets the total property value. Total tasks matching the filter
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
