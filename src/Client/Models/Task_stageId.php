<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Stage, string
*/
class Task_stageId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Stage|null $stage Composed type representation for type Stage
    */
    private ?Stage $stage = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Task_stageId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Task_stageId {
        $result = new Task_stageId();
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
        if ($this->getStage() !== null) {
            return $this->getStage()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the Stage property value. Composed type representation for type Stage
     * @return Stage|null
    */
    public function getStage(): ?Stage {
        return $this->stage;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getStage() !== null) {
            $writer->writeObjectValue(null, $this->getStage());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the Stage property value. Composed type representation for type Stage
     * @param Stage|null $value Value to set for the Stage property.
    */
    public function setStage(?Stage $value): void {
        $this->stage = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
