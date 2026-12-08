<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowSideEffectSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $carrier Count of nodes that submit to a carrier (Get carrier quote)
    */
    private ?float $carrier = null;
    
    /**
     * @var float|null $communication Count of customer-facing send nodes (email/SMS)
    */
    private ?float $communication = null;
    
    /**
     * @var float|null $entityMutation Count of nodes that mutate platform records (tags, stages)
    */
    private ?float $entityMutation = null;
    
    /**
     * @var float|null $external Count of nodes that act on an external website (Run Browser Agent)
    */
    private ?float $external = null;
    
    /**
     * Instantiates a new WorkflowSideEffectSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowSideEffectSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowSideEffectSummary {
        return new WorkflowSideEffectSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrier property value. Count of nodes that submit to a carrier (Get carrier quote)
     * @return float|null
    */
    public function getCarrier(): ?float {
        return $this->carrier;
    }

    /**
     * Gets the communication property value. Count of customer-facing send nodes (email/SMS)
     * @return float|null
    */
    public function getCommunication(): ?float {
        return $this->communication;
    }

    /**
     * Gets the entityMutation property value. Count of nodes that mutate platform records (tags, stages)
     * @return float|null
    */
    public function getEntityMutation(): ?float {
        return $this->entityMutation;
    }

    /**
     * Gets the external property value. Count of nodes that act on an external website (Run Browser Agent)
     * @return float|null
    */
    public function getExternal(): ?float {
        return $this->external;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrier' => fn(ParseNode $n) => $o->setCarrier($n->getFloatValue()),
            'communication' => fn(ParseNode $n) => $o->setCommunication($n->getFloatValue()),
            'entityMutation' => fn(ParseNode $n) => $o->setEntityMutation($n->getFloatValue()),
            'external' => fn(ParseNode $n) => $o->setExternal($n->getFloatValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('carrier', $this->getCarrier());
        $writer->writeFloatValue('communication', $this->getCommunication());
        $writer->writeFloatValue('entityMutation', $this->getEntityMutation());
        $writer->writeFloatValue('external', $this->getExternal());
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
     * Sets the carrier property value. Count of nodes that submit to a carrier (Get carrier quote)
     * @param float|null $value Value to set for the carrier property.
    */
    public function setCarrier(?float $value): void {
        $this->carrier = $value;
    }

    /**
     * Sets the communication property value. Count of customer-facing send nodes (email/SMS)
     * @param float|null $value Value to set for the communication property.
    */
    public function setCommunication(?float $value): void {
        $this->communication = $value;
    }

    /**
     * Sets the entityMutation property value. Count of nodes that mutate platform records (tags, stages)
     * @param float|null $value Value to set for the entityMutation property.
    */
    public function setEntityMutation(?float $value): void {
        $this->entityMutation = $value;
    }

    /**
     * Sets the external property value. Count of nodes that act on an external website (Run Browser Agent)
     * @param float|null $value Value to set for the external property.
    */
    public function setExternal(?float $value): void {
        $this->external = $value;
    }

}
