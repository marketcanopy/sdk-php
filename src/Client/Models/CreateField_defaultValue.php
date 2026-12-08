<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes bool, CreateField_defaultValueMember1, CreateField_defaultValueMember2, float, string
*/
class CreateField_defaultValue implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * @var CreateField_defaultValueMember1|null $createField_defaultValueMember1 Composed type representation for type CreateField_defaultValueMember1
    */
    private ?CreateField_defaultValueMember1 $createField_defaultValueMember1 = null;
    
    /**
     * @var CreateField_defaultValueMember2|null $createField_defaultValueMember2 Composed type representation for type CreateField_defaultValueMember2
    */
    private ?CreateField_defaultValueMember2 $createField_defaultValueMember2 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateField_defaultValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateField_defaultValue {
        $result = new CreateField_defaultValue();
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
     * Gets the CreateField_defaultValueMember1 property value. Composed type representation for type CreateField_defaultValueMember1
     * @return CreateField_defaultValueMember1|null
    */
    public function getCreateFieldDefaultValueMember1(): ?CreateField_defaultValueMember1 {
        return $this->createField_defaultValueMember1;
    }

    /**
     * Gets the CreateField_defaultValueMember2 property value. Composed type representation for type CreateField_defaultValueMember2
     * @return CreateField_defaultValueMember2|null
    */
    public function getCreateFieldDefaultValueMember2(): ?CreateField_defaultValueMember2 {
        return $this->createField_defaultValueMember2;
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
        if ($this->getCreateFieldDefaultValueMember1() !== null) {
            return $this->getCreateFieldDefaultValueMember1()->getFieldDeserializers();
        } else if ($this->getCreateFieldDefaultValueMember2() !== null) {
            return $this->getCreateFieldDefaultValueMember2()->getFieldDeserializers();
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
        if ($this->getCreateFieldDefaultValueMember1() !== null) {
            $writer->writeObjectValue(null, $this->getCreateFieldDefaultValueMember1());
        } else if ($this->getCreateFieldDefaultValueMember2() !== null) {
            $writer->writeObjectValue(null, $this->getCreateFieldDefaultValueMember2());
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
     * Sets the CreateField_defaultValueMember1 property value. Composed type representation for type CreateField_defaultValueMember1
     * @param CreateField_defaultValueMember1|null $value Value to set for the CreateField_defaultValueMember1 property.
    */
    public function setCreateFieldDefaultValueMember1(?CreateField_defaultValueMember1 $value): void {
        $this->createField_defaultValueMember1 = $value;
    }

    /**
     * Sets the CreateField_defaultValueMember2 property value. Composed type representation for type CreateField_defaultValueMember2
     * @param CreateField_defaultValueMember2|null $value Value to set for the CreateField_defaultValueMember2 property.
    */
    public function setCreateFieldDefaultValueMember2(?CreateField_defaultValueMember2 $value): void {
        $this->createField_defaultValueMember2 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
