<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MyUpcomingTasksDataDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskCountsDto|null $counts The counts property
    */
    private ?TaskCountsDto $counts = null;
    
    /**
     * @var array<Task>|null $overdue The overdue property
    */
    private ?array $overdue = null;
    
    /**
     * @var array<Task>|null $today The today property
    */
    private ?array $today = null;
    
    /**
     * @var array<Task>|null $upcoming The upcoming property
    */
    private ?array $upcoming = null;
    
    /**
     * Instantiates a new MyUpcomingTasksDataDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MyUpcomingTasksDataDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MyUpcomingTasksDataDto {
        return new MyUpcomingTasksDataDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the counts property value. The counts property
     * @return TaskCountsDto|null
    */
    public function getCounts(): ?TaskCountsDto {
        return $this->counts;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'counts' => fn(ParseNode $n) => $o->setCounts($n->getObjectValue([TaskCountsDto::class, 'createFromDiscriminatorValue'])),
            'overdue' => fn(ParseNode $n) => $o->setOverdue($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'today' => fn(ParseNode $n) => $o->setToday($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'upcoming' => fn(ParseNode $n) => $o->setUpcoming($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the overdue property value. The overdue property
     * @return array<Task>|null
    */
    public function getOverdue(): ?array {
        return $this->overdue;
    }

    /**
     * Gets the today property value. The today property
     * @return array<Task>|null
    */
    public function getToday(): ?array {
        return $this->today;
    }

    /**
     * Gets the upcoming property value. The upcoming property
     * @return array<Task>|null
    */
    public function getUpcoming(): ?array {
        return $this->upcoming;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('counts', $this->getCounts());
        $writer->writeCollectionOfObjectValues('overdue', $this->getOverdue());
        $writer->writeCollectionOfObjectValues('today', $this->getToday());
        $writer->writeCollectionOfObjectValues('upcoming', $this->getUpcoming());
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
     * Sets the counts property value. The counts property
     * @param TaskCountsDto|null $value Value to set for the counts property.
    */
    public function setCounts(?TaskCountsDto $value): void {
        $this->counts = $value;
    }

    /**
     * Sets the overdue property value. The overdue property
     * @param array<Task>|null $value Value to set for the overdue property.
    */
    public function setOverdue(?array $value): void {
        $this->overdue = $value;
    }

    /**
     * Sets the today property value. The today property
     * @param array<Task>|null $value Value to set for the today property.
    */
    public function setToday(?array $value): void {
        $this->today = $value;
    }

    /**
     * Sets the upcoming property value. The upcoming property
     * @param array<Task>|null $value Value to set for the upcoming property.
    */
    public function setUpcoming(?array $value): void {
        $this->upcoming = $value;
    }

}
