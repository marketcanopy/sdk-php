<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, FieldSetItemOverrides_defaultValueMember1, FieldSetItemOverrides_defaultValueMember2, float, string
*/
class FieldSetItemOverrides_defaultValue implements ComposedTypeWrapper, Parsable 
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
     * @var FieldSetItemOverrides_defaultValueMember1|null $fieldSetItemOverrides_defaultValueMember1 Composed type representation for type FieldSetItemOverrides_defaultValueMember1
    */
    private ?FieldSetItemOverrides_defaultValueMember1 $fieldSetItemOverrides_defaultValueMember1 = null;
    
    /**
     * @var FieldSetItemOverrides_defaultValueMember2|null $fieldSetItemOverrides_defaultValueMember2 Composed type representation for type FieldSetItemOverrides_defaultValueMember2
    */
    private ?FieldSetItemOverrides_defaultValueMember2 $fieldSetItemOverrides_defaultValueMember2 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetItemOverrides_defaultValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetItemOverrides_defaultValue {
        $result = new FieldSetItemOverrides_defaultValue();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFieldSetItemOverridesDefaultValueMember1() !== null) {
            return $this->getFieldSetItemOverridesDefaultValueMember1()->getFieldDeserializers();
        } else if ($this->getFieldSetItemOverridesDefaultValueMember2() !== null) {
            return $this->getFieldSetItemOverridesDefaultValueMember2()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the FieldSetItemOverrides_defaultValueMember1 property value. Composed type representation for type FieldSetItemOverrides_defaultValueMember1
     * @return FieldSetItemOverrides_defaultValueMember1|null
    */
    public function getFieldSetItemOverridesDefaultValueMember1(): ?FieldSetItemOverrides_defaultValueMember1 {
        return $this->fieldSetItemOverrides_defaultValueMember1;
    }

    /**
     * Gets the FieldSetItemOverrides_defaultValueMember2 property value. Composed type representation for type FieldSetItemOverrides_defaultValueMember2
     * @return FieldSetItemOverrides_defaultValueMember2|null
    */
    public function getFieldSetItemOverridesDefaultValueMember2(): ?FieldSetItemOverrides_defaultValueMember2 {
        return $this->fieldSetItemOverrides_defaultValueMember2;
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
        if ($this->getFieldSetItemOverridesDefaultValueMember1() !== null) {
            $writer->writeObjectValue(null, $this->getFieldSetItemOverridesDefaultValueMember1());
        } else if ($this->getFieldSetItemOverridesDefaultValueMember2() !== null) {
            $writer->writeObjectValue(null, $this->getFieldSetItemOverridesDefaultValueMember2());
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
     * Sets the FieldSetItemOverrides_defaultValueMember1 property value. Composed type representation for type FieldSetItemOverrides_defaultValueMember1
     * @param FieldSetItemOverrides_defaultValueMember1|null $value Value to set for the FieldSetItemOverrides_defaultValueMember1 property.
    */
    public function setFieldSetItemOverridesDefaultValueMember1(?FieldSetItemOverrides_defaultValueMember1 $value): void {
        $this->fieldSetItemOverrides_defaultValueMember1 = $value;
    }

    /**
     * Sets the FieldSetItemOverrides_defaultValueMember2 property value. Composed type representation for type FieldSetItemOverrides_defaultValueMember2
     * @param FieldSetItemOverrides_defaultValueMember2|null $value Value to set for the FieldSetItemOverrides_defaultValueMember2 property.
    */
    public function setFieldSetItemOverridesDefaultValueMember2(?FieldSetItemOverrides_defaultValueMember2 $value): void {
        $this->fieldSetItemOverrides_defaultValueMember2 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
