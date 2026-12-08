<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrVoipTransfer implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at When the transfer was executed
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $byAgentRef Who initiated the transfer (ObjectId as string): a VoipAgent id for an AI-agent transfer, a user id for a call-center transfer
    */
    private ?string $byAgentRef = null;
    
    /**
     * @var string|null $destinationLabel Human-readable destination label: the configured destination name for an AI-agent transfer, or the dialed destination for a call-center transfer
    */
    private ?string $destinationLabel = null;
    
    /**
     * @var string|null $kind Destination kind ("number" | "user")
    */
    private ?string $kind = null;
    
    /**
     * @var string|null $value Destination value: an E.164 number when kind=number, a user id when kind=user
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new CdrVoipTransfer and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoipTransfer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoipTransfer {
        return new CdrVoipTransfer();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. When the transfer was executed
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the byAgentRef property value. Who initiated the transfer (ObjectId as string): a VoipAgent id for an AI-agent transfer, a user id for a call-center transfer
     * @return string|null
    */
    public function getByAgentRef(): ?string {
        return $this->byAgentRef;
    }

    /**
     * Gets the destinationLabel property value. Human-readable destination label: the configured destination name for an AI-agent transfer, or the dialed destination for a call-center transfer
     * @return string|null
    */
    public function getDestinationLabel(): ?string {
        return $this->destinationLabel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'byAgentRef' => fn(ParseNode $n) => $o->setByAgentRef($n->getStringValue()),
            'destinationLabel' => fn(ParseNode $n) => $o->setDestinationLabel($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. Destination kind ("number" | "user")
     * @return string|null
    */
    public function getKind(): ?string {
        return $this->kind;
    }

    /**
     * Gets the value property value. Destination value: an E.164 number when kind=number, a user id when kind=user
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
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('byAgentRef', $this->getByAgentRef());
        $writer->writeStringValue('destinationLabel', $this->getDestinationLabel());
        $writer->writeStringValue('kind', $this->getKind());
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
     * Sets the at property value. When the transfer was executed
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the byAgentRef property value. Who initiated the transfer (ObjectId as string): a VoipAgent id for an AI-agent transfer, a user id for a call-center transfer
     * @param string|null $value Value to set for the byAgentRef property.
    */
    public function setByAgentRef(?string $value): void {
        $this->byAgentRef = $value;
    }

    /**
     * Sets the destinationLabel property value. Human-readable destination label: the configured destination name for an AI-agent transfer, or the dialed destination for a call-center transfer
     * @param string|null $value Value to set for the destinationLabel property.
    */
    public function setDestinationLabel(?string $value): void {
        $this->destinationLabel = $value;
    }

    /**
     * Sets the kind property value. Destination kind ("number" | "user")
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the value property value. Destination value: an E.164 number when kind=number, a user id when kind=user
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
