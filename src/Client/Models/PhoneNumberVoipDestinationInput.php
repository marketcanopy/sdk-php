<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberVoipDestinationInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberVoipDestinationInput_params|null $params Free-form handler options
    */
    private ?PhoneNumberVoipDestinationInput_params $params = null;
    
    /**
     * @var string|null $ref Identifier of a referenced entity (menu/agent/endpoint id)
    */
    private ?string $ref = null;
    
    /**
     * @var PhoneNumberVoipDestinationInput_type|null $type Which routing handler resolves this destination
    */
    private ?PhoneNumberVoipDestinationInput_type $type = null;
    
    /**
     * @var string|null $value Inline literal target
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new PhoneNumberVoipDestinationInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberVoipDestinationInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberVoipDestinationInput {
        return new PhoneNumberVoipDestinationInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'params' => fn(ParseNode $n) => $o->setParams($n->getObjectValue([PhoneNumberVoipDestinationInput_params::class, 'createFromDiscriminatorValue'])),
            'ref' => fn(ParseNode $n) => $o->setRef($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PhoneNumberVoipDestinationInput_type::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the params property value. Free-form handler options
     * @return PhoneNumberVoipDestinationInput_params|null
    */
    public function getParams(): ?PhoneNumberVoipDestinationInput_params {
        return $this->params;
    }

    /**
     * Gets the ref property value. Identifier of a referenced entity (menu/agent/endpoint id)
     * @return string|null
    */
    public function getRef(): ?string {
        return $this->ref;
    }

    /**
     * Gets the type property value. Which routing handler resolves this destination
     * @return PhoneNumberVoipDestinationInput_type|null
    */
    public function getType(): ?PhoneNumberVoipDestinationInput_type {
        return $this->type;
    }

    /**
     * Gets the value property value. Inline literal target
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('params', $this->getParams());
        $writer->writeStringValue('ref', $this->getRef());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the params property value. Free-form handler options
     * @param PhoneNumberVoipDestinationInput_params|null $value Value to set for the params property.
    */
    public function setParams(?PhoneNumberVoipDestinationInput_params $value): void {
        $this->params = $value;
    }

    /**
     * Sets the ref property value. Identifier of a referenced entity (menu/agent/endpoint id)
     * @param string|null $value Value to set for the ref property.
    */
    public function setRef(?string $value): void {
        $this->ref = $value;
    }

    /**
     * Sets the type property value. Which routing handler resolves this destination
     * @param PhoneNumberVoipDestinationInput_type|null $value Value to set for the type property.
    */
    public function setType(?PhoneNumberVoipDestinationInput_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the value property value. Inline literal target
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
