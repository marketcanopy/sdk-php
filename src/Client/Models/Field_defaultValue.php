<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, Field_defaultValueMember1, Field_defaultValueMember2, float, string
*/
class Field_defaultValue implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var Field_defaultValueMember1|null $field_defaultValueMember1 Composed type representation for type Field_defaultValueMember1
    */
    private ?Field_defaultValueMember1 $field_defaultValueMember1 = null;
    
    /**
     * @var Field_defaultValueMember2|null $field_defaultValueMember2 Composed type representation for type Field_defaultValueMember2
    */
    private ?Field_defaultValueMember2 $field_defaultValueMember2 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Field_defaultValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Field_defaultValue {
        $result = new Field_defaultValue();
        if ($parseNode->getBooleanValue() !== null) {
            $finalValue = $parseNode->getBooleanValue();
            $result->setBoolean($finalValue);
        } else if ($parseNode->getFloatValue() !== null) {
            $finalValue = $parseNode->getFloatValue();
            $result->setDouble($finalValue);
        } else if ($parseNode->getStringValue() !== null) {
            $finalValue = $parseNode->getStringValue();
            $result->setString($finalValue);
        }
        return $result;
    }

    /**
     * Gets the boolean property value. Composed type representation for type bool
     * @return bool|null
    */
    public function getBoolean(): ?bool {
        return $this->boolean;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * Gets the Field_defaultValueMember1 property value. Composed type representation for type Field_defaultValueMember1
     * @return Field_defaultValueMember1|null
    */
    public function getFieldDefaultValueMember1(): ?Field_defaultValueMember1 {
        return $this->field_defaultValueMember1;
    }

    /**
     * Gets the Field_defaultValueMember2 property value. Composed type representation for type Field_defaultValueMember2
     * @return Field_defaultValueMember2|null
    */
    public function getFieldDefaultValueMember2(): ?Field_defaultValueMember2 {
        return $this->field_defaultValueMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFieldDefaultValueMember1() !== null) {
            return $this->getFieldDefaultValueMember1()->getFieldDeserializers();
        } else if ($this->getFieldDefaultValueMember2() !== null) {
            return $this->getFieldDefaultValueMember2()->getFieldDeserializers();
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
        if ($this->getFieldDefaultValueMember1() !== null) {
            $writer->writeObjectValue(null, $this->getFieldDefaultValueMember1());
        } else if ($this->getFieldDefaultValueMember2() !== null) {
            $writer->writeObjectValue(null, $this->getFieldDefaultValueMember2());
        } else if ($this->getBoolean() !== null) {
            $writer->writeBooleanValue(null, $this->getBoolean());
        } else if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the boolean property value. Composed type representation for type bool
     * @param bool|null $value Value to set for the boolean property.
    */
    public function setBoolean(?bool $value): void {
        $this->boolean = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the Field_defaultValueMember1 property value. Composed type representation for type Field_defaultValueMember1
     * @param Field_defaultValueMember1|null $value Value to set for the Field_defaultValueMember1 property.
    */
    public function setFieldDefaultValueMember1(?Field_defaultValueMember1 $value): void {
        $this->field_defaultValueMember1 = $value;
    }

    /**
     * Sets the Field_defaultValueMember2 property value. Composed type representation for type Field_defaultValueMember2
     * @param Field_defaultValueMember2|null $value Value to set for the Field_defaultValueMember2 property.
    */
    public function setFieldDefaultValueMember2(?Field_defaultValueMember2 $value): void {
        $this->field_defaultValueMember2 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
