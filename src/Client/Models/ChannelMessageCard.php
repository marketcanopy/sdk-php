<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageCard implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $callerIdE164 The callerIdE164 property
    */
    private ?string $callerIdE164 = null;
    
    /**
     * @var string|null $callId Call (CDR) id the card tracks
    */
    private ?string $callId = null;
    
    /**
     * @var string|null $cdrId Alias of callId, set when written
    */
    private ?string $cdrId = null;
    
    /**
     * @var ChannelMessageCard_kind|null $kind The kind property
    */
    private ?ChannelMessageCard_kind $kind = null;
    
    /**
     * @var string|null $objective The objective property
    */
    private ?string $objective = null;
    
    /**
     * @var string|null $outcome Call disposition, once ended
    */
    private ?string $outcome = null;
    
    /**
     * @var ChannelMessageCard_status|null $status The status property
    */
    private ?ChannelMessageCard_status $status = null;
    
    /**
     * @var string|null $targetName The targetName property
    */
    private ?string $targetName = null;
    
    /**
     * @var string|null $targetPhoneMasked Masked target number, as a viewer without cdrs.get sees it
    */
    private ?string $targetPhoneMasked = null;
    
    /**
     * Instantiates a new ChannelMessageCard and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageCard
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageCard {
        return new ChannelMessageCard();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the callerIdE164 property value. The callerIdE164 property
     * @return string|null
    */
    public function getCallerIdE164(): ?string {
        return $this->callerIdE164;
    }

    /**
     * Gets the callId property value. Call (CDR) id the card tracks
     * @return string|null
    */
    public function getCallId(): ?string {
        return $this->callId;
    }

    /**
     * Gets the cdrId property value. Alias of callId, set when written
     * @return string|null
    */
    public function getCdrId(): ?string {
        return $this->cdrId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'callerIdE164' => fn(ParseNode $n) => $o->setCallerIdE164($n->getStringValue()),
            'callId' => fn(ParseNode $n) => $o->setCallId($n->getStringValue()),
            'cdrId' => fn(ParseNode $n) => $o->setCdrId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ChannelMessageCard_kind::class)),
            'objective' => fn(ParseNode $n) => $o->setObjective($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ChannelMessageCard_status::class)),
            'targetName' => fn(ParseNode $n) => $o->setTargetName($n->getStringValue()),
            'targetPhoneMasked' => fn(ParseNode $n) => $o->setTargetPhoneMasked($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return ChannelMessageCard_kind|null
    */
    public function getKind(): ?ChannelMessageCard_kind {
        return $this->kind;
    }

    /**
     * Gets the objective property value. The objective property
     * @return string|null
    */
    public function getObjective(): ?string {
        return $this->objective;
    }

    /**
     * Gets the outcome property value. Call disposition, once ended
     * @return string|null
    */
    public function getOutcome(): ?string {
        return $this->outcome;
    }

    /**
     * Gets the status property value. The status property
     * @return ChannelMessageCard_status|null
    */
    public function getStatus(): ?ChannelMessageCard_status {
        return $this->status;
    }

    /**
     * Gets the targetName property value. The targetName property
     * @return string|null
    */
    public function getTargetName(): ?string {
        return $this->targetName;
    }

    /**
     * Gets the targetPhoneMasked property value. Masked target number, as a viewer without cdrs.get sees it
     * @return string|null
    */
    public function getTargetPhoneMasked(): ?string {
        return $this->targetPhoneMasked;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('callerIdE164', $this->getCallerIdE164());
        $writer->writeStringValue('callId', $this->getCallId());
        $writer->writeStringValue('cdrId', $this->getCdrId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('objective', $this->getObjective());
        $writer->writeStringValue('outcome', $this->getOutcome());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('targetName', $this->getTargetName());
        $writer->writeStringValue('targetPhoneMasked', $this->getTargetPhoneMasked());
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
     * Sets the callerIdE164 property value. The callerIdE164 property
     * @param string|null $value Value to set for the callerIdE164 property.
    */
    public function setCallerIdE164(?string $value): void {
        $this->callerIdE164 = $value;
    }

    /**
     * Sets the callId property value. Call (CDR) id the card tracks
     * @param string|null $value Value to set for the callId property.
    */
    public function setCallId(?string $value): void {
        $this->callId = $value;
    }

    /**
     * Sets the cdrId property value. Alias of callId, set when written
     * @param string|null $value Value to set for the cdrId property.
    */
    public function setCdrId(?string $value): void {
        $this->cdrId = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param ChannelMessageCard_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ChannelMessageCard_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the objective property value. The objective property
     * @param string|null $value Value to set for the objective property.
    */
    public function setObjective(?string $value): void {
        $this->objective = $value;
    }

    /**
     * Sets the outcome property value. Call disposition, once ended
     * @param string|null $value Value to set for the outcome property.
    */
    public function setOutcome(?string $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ChannelMessageCard_status|null $value Value to set for the status property.
    */
    public function setStatus(?ChannelMessageCard_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the targetName property value. The targetName property
     * @param string|null $value Value to set for the targetName property.
    */
    public function setTargetName(?string $value): void {
        $this->targetName = $value;
    }

    /**
     * Sets the targetPhoneMasked property value. Masked target number, as a viewer without cdrs.get sees it
     * @param string|null $value Value to set for the targetPhoneMasked property.
    */
    public function setTargetPhoneMasked(?string $value): void {
        $this->targetPhoneMasked = $value;
    }

}
