<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Carrier, string
*/
class CarrierAppointment_carrierId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Carrier|null $carrier Composed type representation for type Carrier
    */
    private ?Carrier $carrier = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointment_carrierId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointment_carrierId {
        $result = new CarrierAppointment_carrierId();
        if ($parseNode->getStringValue() !== null) {
            $finalValue = $parseNode->getStringValue();
            $result->setString($finalValue);
        }
        return $result;
    }

    /**
     * Gets the Carrier property value. Composed type representation for type Carrier
     * @return Carrier|null
    */
    public function getCarrier(): ?Carrier {
        return $this->carrier;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCarrier() !== null) {
            return $this->getCarrier()->getFieldDeserializers();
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
        if ($this->getCarrier() !== null) {
            $writer->writeObjectValue(null, $this->getCarrier());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the Carrier property value. Composed type representation for type Carrier
     * @param Carrier|null $value Value to set for the Carrier property.
    */
    public function setCarrier(?Carrier $value): void {
        $this->carrier = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
