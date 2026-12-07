<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskCountsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $completed The completed property
    */
    private ?float $completed = null;
    
    /**
     * @var float|null $dueToday The dueToday property
    */
    private ?float $dueToday = null;
    
    /**
     * @var float|null $overdue The overdue property
    */
    private ?float $overdue = null;
    
    /**
     * @var float|null $upcoming The upcoming property
    */
    private ?float $upcoming = null;
    
    /**
     * Instantiates a new TaskCountsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskCountsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskCountsDto {
        return new TaskCountsDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the completed property value. The completed property
     * @return float|null
    */
    public function getCompleted(): ?float {
        return $this->completed;
    }

    /**
     * Gets the dueToday property value. The dueToday property
     * @return float|null
    */
    public function getDueToday(): ?float {
        return $this->dueToday;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'completed' => fn(ParseNode $n) => $o->setCompleted($n->getFloatValue()),
            'dueToday' => fn(ParseNode $n) => $o->setDueToday($n->getFloatValue()),
            'overdue' => fn(ParseNode $n) => $o->setOverdue($n->getFloatValue()),
            'upcoming' => fn(ParseNode $n) => $o->setUpcoming($n->getFloatValue()),
        ];
    }

    /**
     * Gets the overdue property value. The overdue property
     * @return float|null
    */
    public function getOverdue(): ?float {
        return $this->overdue;
    }

    /**
     * Gets the upcoming property value. The upcoming property
     * @return float|null
    */
    public function getUpcoming(): ?float {
        return $this->upcoming;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('completed', $this->getCompleted());
        $writer->writeFloatValue('dueToday', $this->getDueToday());
        $writer->writeFloatValue('overdue', $this->getOverdue());
        $writer->writeFloatValue('upcoming', $this->getUpcoming());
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
     * Sets the completed property value. The completed property
     * @param float|null $value Value to set for the completed property.
    */
    public function setCompleted(?float $value): void {
        $this->completed = $value;
    }

    /**
     * Sets the dueToday property value. The dueToday property
     * @param float|null $value Value to set for the dueToday property.
    */
    public function setDueToday(?float $value): void {
        $this->dueToday = $value;
    }

    /**
     * Sets the overdue property value. The overdue property
     * @param float|null $value Value to set for the overdue property.
    */
    public function setOverdue(?float $value): void {
        $this->overdue = $value;
    }

    /**
     * Sets the upcoming property value. The upcoming property
     * @param float|null $value Value to set for the upcoming property.
    */
    public function setUpcoming(?float $value): void {
        $this->upcoming = $value;
    }

}
