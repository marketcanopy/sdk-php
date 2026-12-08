<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InsuranceProduct, string
*/
class Quote_productId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InsuranceProduct|null $insuranceProduct Composed type representation for type InsuranceProduct
    */
    private ?InsuranceProduct $insuranceProduct = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Quote_productId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Quote_productId {
        $result = new Quote_productId();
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
        if ($this->getInsuranceProduct() !== null) {
            return $this->getInsuranceProduct()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the InsuranceProduct property value. Composed type representation for type InsuranceProduct
     * @return InsuranceProduct|null
    */
    public function getInsuranceProduct(): ?InsuranceProduct {
        return $this->insuranceProduct;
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
        if ($this->getInsuranceProduct() !== null) {
            $writer->writeObjectValue(null, $this->getInsuranceProduct());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the InsuranceProduct property value. Composed type representation for type InsuranceProduct
     * @param InsuranceProduct|null $value Value to set for the InsuranceProduct property.
    */
    public function setInsuranceProduct(?InsuranceProduct $value): void {
        $this->insuranceProduct = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
