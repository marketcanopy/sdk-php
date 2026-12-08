<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelAgentPolicyResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $agentToAgent Whether an agent's @mention of another agent starts that agent's turn
    */
    private ?bool $agentToAgent = null;
    
    /**
     * @var float|null $dailyAgentTurns Agent turns the room may start per day
    */
    private ?float $dailyAgentTurns = null;
    
    /**
     * @var float|null $maxConsecutiveAgentTurns Agent messages in a row after which an agent-triggered turn is dropped
    */
    private ?float $maxConsecutiveAgentTurns = null;
    
    /**
     * Instantiates a new ChannelAgentPolicyResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelAgentPolicyResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelAgentPolicyResponse {
        return new ChannelAgentPolicyResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentToAgent property value. Whether an agent's @mention of another agent starts that agent's turn
     * @return bool|null
    */
    public function getAgentToAgent(): ?bool {
        return $this->agentToAgent;
    }

    /**
     * Gets the dailyAgentTurns property value. Agent turns the room may start per day
     * @return float|null
    */
    public function getDailyAgentTurns(): ?float {
        return $this->dailyAgentTurns;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentToAgent' => fn(ParseNode $n) => $o->setAgentToAgent($n->getBooleanValue()),
            'dailyAgentTurns' => fn(ParseNode $n) => $o->setDailyAgentTurns($n->getFloatValue()),
            'maxConsecutiveAgentTurns' => fn(ParseNode $n) => $o->setMaxConsecutiveAgentTurns($n->getFloatValue()),
        ];
    }

    /**
     * Gets the maxConsecutiveAgentTurns property value. Agent messages in a row after which an agent-triggered turn is dropped
     * @return float|null
    */
    public function getMaxConsecutiveAgentTurns(): ?float {
        return $this->maxConsecutiveAgentTurns;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('agentToAgent', $this->getAgentToAgent());
        $writer->writeFloatValue('dailyAgentTurns', $this->getDailyAgentTurns());
        $writer->writeFloatValue('maxConsecutiveAgentTurns', $this->getMaxConsecutiveAgentTurns());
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
     * Sets the agentToAgent property value. Whether an agent's @mention of another agent starts that agent's turn
     * @param bool|null $value Value to set for the agentToAgent property.
    */
    public function setAgentToAgent(?bool $value): void {
        $this->agentToAgent = $value;
    }

    /**
     * Sets the dailyAgentTurns property value. Agent turns the room may start per day
     * @param float|null $value Value to set for the dailyAgentTurns property.
    */
    public function setDailyAgentTurns(?float $value): void {
        $this->dailyAgentTurns = $value;
    }

    /**
     * Sets the maxConsecutiveAgentTurns property value. Agent messages in a row after which an agent-triggered turn is dropped
     * @param float|null $value Value to set for the maxConsecutiveAgentTurns property.
    */
    public function setMaxConsecutiveAgentTurns(?float $value): void {
        $this->maxConsecutiveAgentTurns = $value;
    }

}
