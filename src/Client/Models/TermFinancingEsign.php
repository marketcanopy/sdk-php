<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TermFinancingEsign implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $agentSignedAt When the agent completed their signature.
    */
    private ?DateTime $agentSignedAt = null;
    
    /**
     * @var string|null $agentUrl Agent-side signing URL returned by the finance provider.
    */
    private ?string $agentUrl = null;
    
    /**
     * @var DateTime|null $insuredSignedAt When the insured completed their signature.
    */
    private ?DateTime $insuredSignedAt = null;
    
    /**
     * @var string|null $insuredUrl Insured-side signing URL returned by the finance provider.
    */
    private ?string $insuredUrl = null;
    
    /**
     * @var bool|null $requiresAgentFirst Whether the producing agent must sign before the insured can sign.
    */
    private ?bool $requiresAgentFirst = null;
    
    /**
     * @var DateTime|null $sentToInsuredAt When the eSign link was sent to the insured by the agent.
    */
    private ?DateTime $sentToInsuredAt = null;
    
    /**
     * @var TermFinancingEsign_status|null $status Generic signing status. `agent_pending`: the producing agent must sign first (e.g. IPFS eSignOption 3). `insured_pending`: ready for / sent to the insured. `signed`: all required parties signed.
    */
    private ?TermFinancingEsign_status $status = null;
    
    /**
     * Instantiates a new TermFinancingEsign and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TermFinancingEsign
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TermFinancingEsign {
        return new TermFinancingEsign();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentSignedAt property value. When the agent completed their signature.
     * @return DateTime|null
    */
    public function getAgentSignedAt(): ?DateTime {
        return $this->agentSignedAt;
    }

    /**
     * Gets the agentUrl property value. Agent-side signing URL returned by the finance provider.
     * @return string|null
    */
    public function getAgentUrl(): ?string {
        return $this->agentUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentSignedAt' => fn(ParseNode $n) => $o->setAgentSignedAt($n->getDateTimeValue()),
            'agentUrl' => fn(ParseNode $n) => $o->setAgentUrl($n->getStringValue()),
            'insuredSignedAt' => fn(ParseNode $n) => $o->setInsuredSignedAt($n->getDateTimeValue()),
            'insuredUrl' => fn(ParseNode $n) => $o->setInsuredUrl($n->getStringValue()),
            'requiresAgentFirst' => fn(ParseNode $n) => $o->setRequiresAgentFirst($n->getBooleanValue()),
            'sentToInsuredAt' => fn(ParseNode $n) => $o->setSentToInsuredAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TermFinancingEsign_status::class)),
        ];
    }

    /**
     * Gets the insuredSignedAt property value. When the insured completed their signature.
     * @return DateTime|null
    */
    public function getInsuredSignedAt(): ?DateTime {
        return $this->insuredSignedAt;
    }

    /**
     * Gets the insuredUrl property value. Insured-side signing URL returned by the finance provider.
     * @return string|null
    */
    public function getInsuredUrl(): ?string {
        return $this->insuredUrl;
    }

    /**
     * Gets the requiresAgentFirst property value. Whether the producing agent must sign before the insured can sign.
     * @return bool|null
    */
    public function getRequiresAgentFirst(): ?bool {
        return $this->requiresAgentFirst;
    }

    /**
     * Gets the sentToInsuredAt property value. When the eSign link was sent to the insured by the agent.
     * @return DateTime|null
    */
    public function getSentToInsuredAt(): ?DateTime {
        return $this->sentToInsuredAt;
    }

    /**
     * Gets the status property value. Generic signing status. `agent_pending`: the producing agent must sign first (e.g. IPFS eSignOption 3). `insured_pending`: ready for / sent to the insured. `signed`: all required parties signed.
     * @return TermFinancingEsign_status|null
    */
    public function getStatus(): ?TermFinancingEsign_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('agentSignedAt', $this->getAgentSignedAt());
        $writer->writeStringValue('agentUrl', $this->getAgentUrl());
        $writer->writeDateTimeValue('insuredSignedAt', $this->getInsuredSignedAt());
        $writer->writeStringValue('insuredUrl', $this->getInsuredUrl());
        $writer->writeBooleanValue('requiresAgentFirst', $this->getRequiresAgentFirst());
        $writer->writeDateTimeValue('sentToInsuredAt', $this->getSentToInsuredAt());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the agentSignedAt property value. When the agent completed their signature.
     * @param DateTime|null $value Value to set for the agentSignedAt property.
    */
    public function setAgentSignedAt(?DateTime $value): void {
        $this->agentSignedAt = $value;
    }

    /**
     * Sets the agentUrl property value. Agent-side signing URL returned by the finance provider.
     * @param string|null $value Value to set for the agentUrl property.
    */
    public function setAgentUrl(?string $value): void {
        $this->agentUrl = $value;
    }

    /**
     * Sets the insuredSignedAt property value. When the insured completed their signature.
     * @param DateTime|null $value Value to set for the insuredSignedAt property.
    */
    public function setInsuredSignedAt(?DateTime $value): void {
        $this->insuredSignedAt = $value;
    }

    /**
     * Sets the insuredUrl property value. Insured-side signing URL returned by the finance provider.
     * @param string|null $value Value to set for the insuredUrl property.
    */
    public function setInsuredUrl(?string $value): void {
        $this->insuredUrl = $value;
    }

    /**
     * Sets the requiresAgentFirst property value. Whether the producing agent must sign before the insured can sign.
     * @param bool|null $value Value to set for the requiresAgentFirst property.
    */
    public function setRequiresAgentFirst(?bool $value): void {
        $this->requiresAgentFirst = $value;
    }

    /**
     * Sets the sentToInsuredAt property value. When the eSign link was sent to the insured by the agent.
     * @param DateTime|null $value Value to set for the sentToInsuredAt property.
    */
    public function setSentToInsuredAt(?DateTime $value): void {
        $this->sentToInsuredAt = $value;
    }

    /**
     * Sets the status property value. Generic signing status. `agent_pending`: the producing agent must sign first (e.g. IPFS eSignOption 3). `insured_pending`: ready for / sent to the insured. `signed`: all required parties signed.
     * @param TermFinancingEsign_status|null $value Value to set for the status property.
    */
    public function setStatus(?TermFinancingEsign_status $value): void {
        $this->status = $value;
    }

}
