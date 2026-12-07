<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityType, string
*/
class ActivityListItem_activityTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityType|null $activityType Composed type representation for type ActivityType
    */
    private ?ActivityType $activityType = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityListItem_activityTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityListItem_activityTypeId {
        $result = new ActivityListItem_activityTypeId();
        if ($parseNode->getStringValue() !== null) {
            $finalValue = $parseNode->getStringValue();
            $result->setString($finalValue);
        }
        return $result;
    }

    /**
     * Gets the ActivityType property value. Composed type representation for type ActivityType
     * @return ActivityType|null
    */
    public function getActivityType(): ?ActivityType {
        return $this->activityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityType() !== null) {
            return $this->getActivityType()->getFieldDeserializers();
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getActivityType() !== null) {
            $writer->writeObjectValue(null, $this->getActivityType());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the ActivityType property value. Composed type representation for type ActivityType
     * @param ActivityType|null $value Value to set for the ActivityType property.
    */
    public function setActivityType(?ActivityType $value): void {
        $this->activityType = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
