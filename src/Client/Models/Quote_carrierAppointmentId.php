<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CarrierAppointment, string
*/
class Quote_carrierAppointmentId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CarrierAppointment|null $carrierAppointment Composed type representation for type CarrierAppointment
    */
    private ?CarrierAppointment $carrierAppointment = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Quote_carrierAppointmentId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Quote_carrierAppointmentId {
        $result = new Quote_carrierAppointmentId();
        if ($parseNode->getStringValue() !== null) {
            $finalValue = $parseNode->getStringValue();
            $result->setString($finalValue);
        }
        return $result;
    }

    /**
     * Gets the CarrierAppointment property value. Composed type representation for type CarrierAppointment
     * @return CarrierAppointment|null
    */
    public function getCarrierAppointment(): ?CarrierAppointment {
        return $this->carrierAppointment;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCarrierAppointment() !== null) {
            return $this->getCarrierAppointment()->getFieldDeserializers();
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
        if ($this->getCarrierAppointment() !== null) {
            $writer->writeObjectValue(null, $this->getCarrierAppointment());
        } else if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        }
    }

    /**
     * Sets the CarrierAppointment property value. Composed type representation for type CarrierAppointment
     * @param CarrierAppointment|null $value Value to set for the CarrierAppointment property.
    */
    public function setCarrierAppointment(?CarrierAppointment $value): void {
        $this->carrierAppointment = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
