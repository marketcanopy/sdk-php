<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdatePhoneNumber implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var UpdatePhoneNumber_outboundCallers|null $outboundCallers Who may present this number as their outbound caller ID in "Call as", whatever its inbound routing (ADR 0702). Pass null to remove the setting; omit to leave it unchanged.
    */
    private ?UpdatePhoneNumber_outboundCallers $outboundCallers = null;
    
    /**
     * @var UpdatePhoneNumber_smsAgent|null $smsAgent The agent that answers inbound SMS to this number (ADR 0423). Pass null to remove it; omit to leave unchanged. Refused unless the number receives SMS and can send it.
    */
    private ?UpdatePhoneNumber_smsAgent $smsAgent = null;
    
    /**
     * @var UpdatePhoneNumber_smsVisibility|null $smsVisibility When this number is a member's work number: who reads new text threads on it. `private` (the default when unset): the member and admins; `team`: everyone with the SMS inbox (ADR 0704).
    */
    private ?UpdatePhoneNumber_smsVisibility $smsVisibility = null;
    
    /**
     * @var UpdatePhoneNumber_voipDestination|null $voipDestination VoIP routing destination for inbound calls. Pass null to clear routing; omit to leave unchanged.
    */
    private ?UpdatePhoneNumber_voipDestination $voipDestination = null;
    
    /**
     * Instantiates a new UpdatePhoneNumber and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdatePhoneNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdatePhoneNumber {
        return new UpdatePhoneNumber();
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
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'outboundCallers' => fn(ParseNode $n) => $o->setOutboundCallers($n->getObjectValue([UpdatePhoneNumber_outboundCallers::class, 'createFromDiscriminatorValue'])),
            'smsAgent' => fn(ParseNode $n) => $o->setSmsAgent($n->getObjectValue([UpdatePhoneNumber_smsAgent::class, 'createFromDiscriminatorValue'])),
            'smsVisibility' => fn(ParseNode $n) => $o->setSmsVisibility($n->getEnumValue(UpdatePhoneNumber_smsVisibility::class)),
            'voipDestination' => fn(ParseNode $n) => $o->setVoipDestination($n->getObjectValue([UpdatePhoneNumber_voipDestination::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the outboundCallers property value. Who may present this number as their outbound caller ID in "Call as", whatever its inbound routing (ADR 0702). Pass null to remove the setting; omit to leave it unchanged.
     * @return UpdatePhoneNumber_outboundCallers|null
    */
    public function getOutboundCallers(): ?UpdatePhoneNumber_outboundCallers {
        return $this->outboundCallers;
    }

    /**
     * Gets the smsAgent property value. The agent that answers inbound SMS to this number (ADR 0423). Pass null to remove it; omit to leave unchanged. Refused unless the number receives SMS and can send it.
     * @return UpdatePhoneNumber_smsAgent|null
    */
    public function getSmsAgent(): ?UpdatePhoneNumber_smsAgent {
        return $this->smsAgent;
    }

    /**
     * Gets the smsVisibility property value. When this number is a member's work number: who reads new text threads on it. `private` (the default when unset): the member and admins; `team`: everyone with the SMS inbox (ADR 0704).
     * @return UpdatePhoneNumber_smsVisibility|null
    */
    public function getSmsVisibility(): ?UpdatePhoneNumber_smsVisibility {
        return $this->smsVisibility;
    }

    /**
     * Gets the voipDestination property value. VoIP routing destination for inbound calls. Pass null to clear routing; omit to leave unchanged.
     * @return UpdatePhoneNumber_voipDestination|null
    */
    public function getVoipDestination(): ?UpdatePhoneNumber_voipDestination {
        return $this->voipDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('outboundCallers', $this->getOutboundCallers());
        $writer->writeObjectValue('smsAgent', $this->getSmsAgent());
        $writer->writeEnumValue('smsVisibility', $this->getSmsVisibility());
        $writer->writeObjectValue('voipDestination', $this->getVoipDestination());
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
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the outboundCallers property value. Who may present this number as their outbound caller ID in "Call as", whatever its inbound routing (ADR 0702). Pass null to remove the setting; omit to leave it unchanged.
     * @param UpdatePhoneNumber_outboundCallers|null $value Value to set for the outboundCallers property.
    */
    public function setOutboundCallers(?UpdatePhoneNumber_outboundCallers $value): void {
        $this->outboundCallers = $value;
    }

    /**
     * Sets the smsAgent property value. The agent that answers inbound SMS to this number (ADR 0423). Pass null to remove it; omit to leave unchanged. Refused unless the number receives SMS and can send it.
     * @param UpdatePhoneNumber_smsAgent|null $value Value to set for the smsAgent property.
    */
    public function setSmsAgent(?UpdatePhoneNumber_smsAgent $value): void {
        $this->smsAgent = $value;
    }

    /**
     * Sets the smsVisibility property value. When this number is a member's work number: who reads new text threads on it. `private` (the default when unset): the member and admins; `team`: everyone with the SMS inbox (ADR 0704).
     * @param UpdatePhoneNumber_smsVisibility|null $value Value to set for the smsVisibility property.
    */
    public function setSmsVisibility(?UpdatePhoneNumber_smsVisibility $value): void {
        $this->smsVisibility = $value;
    }

    /**
     * Sets the voipDestination property value. VoIP routing destination for inbound calls. Pass null to clear routing; omit to leave unchanged.
     * @param UpdatePhoneNumber_voipDestination|null $value Value to set for the voipDestination property.
    */
    public function setVoipDestination(?UpdatePhoneNumber_voipDestination $value): void {
        $this->voipDestination = $value;
    }

}
