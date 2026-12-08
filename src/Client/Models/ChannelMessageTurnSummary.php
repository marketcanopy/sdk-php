<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageTurnSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ChannelMessageTurnApprovalLine>|null $approvals The approvals property
    */
    private ?array $approvals = null;
    
    /**
     * @var ChannelMessageAuthor|null $askedBy Whose message the turn answered; a form on the reply is theirs to send (ADR 0608 decision 2)
    */
    private ?ChannelMessageAuthor $askedBy = null;
    
    /**
     * @var string|null $ledger The turn-ledger summary line (ADR 0345)
    */
    private ?string $ledger = null;
    
    /**
     * @var ChannelMessageTurnSummary_outcome|null $outcome The outcome property
    */
    private ?ChannelMessageTurnSummary_outcome $outcome = null;
    
    /**
     * @var ChannelMessageTurnSummary_reason|null $reason The reason property
    */
    private ?ChannelMessageTurnSummary_reason $reason = null;
    
    /**
     * @var string|null $sessionId The agent's owner's session; only the owner can open it (ADR 0413 decision 7)
    */
    private ?string $sessionId = null;
    
    /**
     * @var array<ChannelMessageTurnToolCall>|null $tools The tools property
    */
    private ?array $tools = null;
    
    /**
     * @var ChannelMessageTurnUsageSummary|null $usage Present only for the agent's owner and the room's owners (ADR 0415 decision 7)
    */
    private ?ChannelMessageTurnUsageSummary $usage = null;
    
    /**
     * Instantiates a new ChannelMessageTurnSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageTurnSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageTurnSummary {
        return new ChannelMessageTurnSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the approvals property value. The approvals property
     * @return array<ChannelMessageTurnApprovalLine>|null
    */
    public function getApprovals(): ?array {
        return $this->approvals;
    }

    /**
     * Gets the askedBy property value. Whose message the turn answered; a form on the reply is theirs to send (ADR 0608 decision 2)
     * @return ChannelMessageAuthor|null
    */
    public function getAskedBy(): ?ChannelMessageAuthor {
        return $this->askedBy;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'approvals' => fn(ParseNode $n) => $o->setApprovals($n->getCollectionOfObjectValues([ChannelMessageTurnApprovalLine::class, 'createFromDiscriminatorValue'])),
            'askedBy' => fn(ParseNode $n) => $o->setAskedBy($n->getObjectValue([ChannelMessageAuthor::class, 'createFromDiscriminatorValue'])),
            'ledger' => fn(ParseNode $n) => $o->setLedger($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(ChannelMessageTurnSummary_outcome::class)),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(ChannelMessageTurnSummary_reason::class)),
            'sessionId' => fn(ParseNode $n) => $o->setSessionId($n->getStringValue()),
            'tools' => fn(ParseNode $n) => $o->setTools($n->getCollectionOfObjectValues([ChannelMessageTurnToolCall::class, 'createFromDiscriminatorValue'])),
            'usage' => fn(ParseNode $n) => $o->setUsage($n->getObjectValue([ChannelMessageTurnUsageSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ledger property value. The turn-ledger summary line (ADR 0345)
     * @return string|null
    */
    public function getLedger(): ?string {
        return $this->ledger;
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return ChannelMessageTurnSummary_outcome|null
    */
    public function getOutcome(): ?ChannelMessageTurnSummary_outcome {
        return $this->outcome;
    }

    /**
     * Gets the reason property value. The reason property
     * @return ChannelMessageTurnSummary_reason|null
    */
    public function getReason(): ?ChannelMessageTurnSummary_reason {
        return $this->reason;
    }

    /**
     * Gets the sessionId property value. The agent's owner's session; only the owner can open it (ADR 0413 decision 7)
     * @return string|null
    */
    public function getSessionId(): ?string {
        return $this->sessionId;
    }

    /**
     * Gets the tools property value. The tools property
     * @return array<ChannelMessageTurnToolCall>|null
    */
    public function getTools(): ?array {
        return $this->tools;
    }

    /**
     * Gets the usage property value. Present only for the agent's owner and the room's owners (ADR 0415 decision 7)
     * @return ChannelMessageTurnUsageSummary|null
    */
    public function getUsage(): ?ChannelMessageTurnUsageSummary {
        return $this->usage;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('approvals', $this->getApprovals());
        $writer->writeObjectValue('askedBy', $this->getAskedBy());
        $writer->writeStringValue('ledger', $this->getLedger());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeStringValue('sessionId', $this->getSessionId());
        $writer->writeCollectionOfObjectValues('tools', $this->getTools());
        $writer->writeObjectValue('usage', $this->getUsage());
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
     * Sets the approvals property value. The approvals property
     * @param array<ChannelMessageTurnApprovalLine>|null $value Value to set for the approvals property.
    */
    public function setApprovals(?array $value): void {
        $this->approvals = $value;
    }

    /**
     * Sets the askedBy property value. Whose message the turn answered; a form on the reply is theirs to send (ADR 0608 decision 2)
     * @param ChannelMessageAuthor|null $value Value to set for the askedBy property.
    */
    public function setAskedBy(?ChannelMessageAuthor $value): void {
        $this->askedBy = $value;
    }

    /**
     * Sets the ledger property value. The turn-ledger summary line (ADR 0345)
     * @param string|null $value Value to set for the ledger property.
    */
    public function setLedger(?string $value): void {
        $this->ledger = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param ChannelMessageTurnSummary_outcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?ChannelMessageTurnSummary_outcome $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param ChannelMessageTurnSummary_reason|null $value Value to set for the reason property.
    */
    public function setReason(?ChannelMessageTurnSummary_reason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the sessionId property value. The agent's owner's session; only the owner can open it (ADR 0413 decision 7)
     * @param string|null $value Value to set for the sessionId property.
    */
    public function setSessionId(?string $value): void {
        $this->sessionId = $value;
    }

    /**
     * Sets the tools property value. The tools property
     * @param array<ChannelMessageTurnToolCall>|null $value Value to set for the tools property.
    */
    public function setTools(?array $value): void {
        $this->tools = $value;
    }

    /**
     * Sets the usage property value. Present only for the agent's owner and the room's owners (ADR 0415 decision 7)
     * @param ChannelMessageTurnUsageSummary|null $value Value to set for the usage property.
    */
    public function setUsage(?ChannelMessageTurnUsageSummary $value): void {
        $this->usage = $value;
    }

}
