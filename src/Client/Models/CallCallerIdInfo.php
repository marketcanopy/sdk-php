<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallCallerIdInfo implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var string|null $id Org-owned PhoneNumber id for this `e164` when listed from inventory (e.g. Twilio provider). Use for persistence keys; omit when not tied to a stored number.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var string|null $providerCallerId Provider-specific id (optional)
    */
    private ?string $providerCallerId = null;
    
    /**
     * Instantiates a new CallCallerIdInfo and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallCallerIdInfo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallCallerIdInfo {
        return new CallCallerIdInfo();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'providerCallerId' => fn(ParseNode $n) => $o->setProviderCallerId($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Org-owned PhoneNumber id for this `e164` when listed from inventory (e.g. Twilio provider). Use for persistence keys; omit when not tied to a stored number.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the providerCallerId property value. Provider-specific id (optional)
     * @return string|null
    */
    public function getProviderCallerId(): ?string {
        return $this->providerCallerId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('providerCallerId', $this->getProviderCallerId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the id property value. Org-owned PhoneNumber id for this `e164` when listed from inventory (e.g. Twilio provider). Use for persistence keys; omit when not tied to a stored number.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the providerCallerId property value. Provider-specific id (optional)
     * @param string|null $value Value to set for the providerCallerId property.
    */
    public function setProviderCallerId(?string $value): void {
        $this->providerCallerId = $value;
    }

}
