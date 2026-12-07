<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, UserPublicRef
*/
class ActivityListItem_createdBy implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var UserPublicRef|null $userPublicRef Composed type representation for type UserPublicRef
    */
    private ?UserPublicRef $userPublicRef = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityListItem_createdBy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityListItem_createdBy {
        $result = new ActivityListItem_createdBy();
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
        if ($this->getUserPublicRef() !== null) {
            return $this->getUserPublicRef()->getFieldDeserializers();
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
     * Gets the UserPublicRef property value. Composed type representation for type UserPublicRef
     * @return UserPublicRef|null
    */
    public function getUserPublicRef(): ?UserPublicRef {
        return $this->userPublicRef;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getUserPublicRef() !== null) {
            $writer->writeObjectValue(null, $this->getUserPublicRef());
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
     * Sets the UserPublicRef property value. Composed type representation for type UserPublicRef
     * @param UserPublicRef|null $value Value to set for the UserPublicRef property.
    */
    public function setUserPublicRef(?UserPublicRef $value): void {
        $this->userPublicRef = $value;
    }

}
