<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskDelegateRefDto
*/
class Task_delegateId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskDelegateRefDto|null $taskDelegateRefDto Composed type representation for type TaskDelegateRefDto
    */
    private ?TaskDelegateRefDto $taskDelegateRefDto = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Task_delegateId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Task_delegateId {
        $result = new Task_delegateId();
        if ($parseNode->getStringValue() !== null) {
            $finalValue = $parseNode->getStringValue();
            $result->setString($finalValue);
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskDelegateRefDto() !== null) {
            return $this->getTaskDelegateRefDto()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the TaskDelegateRefDto property value. Composed type representation for type TaskDelegateRefDto
     * @return TaskDelegateRefDto|null
    */
    public function getTaskDelegateRefDto(): ?TaskDelegateRefDto {
        return $this->taskDelegateRefDto;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getTaskDelegateRefDto() !== null) {
            $writer->writeObjectValue(null, $this->getTaskDelegateRefDto());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the TaskDelegateRefDto property value. Composed type representation for type TaskDelegateRefDto
     * @param TaskDelegateRefDto|null $value Value to set for the TaskDelegateRefDto property.
    */
    public function setTaskDelegateRefDto(?TaskDelegateRefDto $value): void {
        $this->taskDelegateRefDto = $value;
    }

}
