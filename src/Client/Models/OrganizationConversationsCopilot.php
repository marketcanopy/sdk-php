<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationConversationsCopilot implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoSendEnabled When true, reply chips at or below `autoSendRiskCeiling` may auto-send for opted-in users.
    */
    private ?bool $autoSendEnabled = null;
    
    /**
     * @var OrganizationConversationsCopilot_autoSendRiskCeiling|null $autoSendRiskCeiling Highest risk level eligible for auto-send (when org and user both opt in).
    */
    private ?OrganizationConversationsCopilot_autoSendRiskCeiling $autoSendRiskCeiling = null;
    
    /**
     * @var float|null $replyChipDebounceMs Debounce window (ms) between inbound messages and reply-chip generation.
    */
    private ?float $replyChipDebounceMs = null;
    
    /**
     * @var bool|null $replyChipsEnabled Master switch for reply-chip generation. When false the org never generates new chips.
    */
    private ?bool $replyChipsEnabled = null;
    
    /**
     * @var float|null $undoWindowMs Undo window (ms) between a reply-chip click and the actual outbound send.
    */
    private ?float $undoWindowMs = null;
    
    /**
     * Instantiates a new OrganizationConversationsCopilot and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoSendEnabled(false);
        $this->setAutoSendRiskCeiling(new OrganizationConversationsCopilot_autoSendRiskCeiling('medium'));
        $this->setReplyChipDebounceMs(8000);
        $this->setReplyChipsEnabled(true);
        $this->setUndoWindowMs(4000);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationConversationsCopilot
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationConversationsCopilot {
        return new OrganizationConversationsCopilot();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoSendEnabled property value. When true, reply chips at or below `autoSendRiskCeiling` may auto-send for opted-in users.
     * @return bool|null
    */
    public function getAutoSendEnabled(): ?bool {
        return $this->autoSendEnabled;
    }

    /**
     * Gets the autoSendRiskCeiling property value. Highest risk level eligible for auto-send (when org and user both opt in).
     * @return OrganizationConversationsCopilot_autoSendRiskCeiling|null
    */
    public function getAutoSendRiskCeiling(): ?OrganizationConversationsCopilot_autoSendRiskCeiling {
        return $this->autoSendRiskCeiling;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoSendEnabled' => fn(ParseNode $n) => $o->setAutoSendEnabled($n->getBooleanValue()),
            'autoSendRiskCeiling' => fn(ParseNode $n) => $o->setAutoSendRiskCeiling($n->getEnumValue(OrganizationConversationsCopilot_autoSendRiskCeiling::class)),
            'replyChipDebounceMs' => fn(ParseNode $n) => $o->setReplyChipDebounceMs($n->getFloatValue()),
            'replyChipsEnabled' => fn(ParseNode $n) => $o->setReplyChipsEnabled($n->getBooleanValue()),
            'undoWindowMs' => fn(ParseNode $n) => $o->setUndoWindowMs($n->getFloatValue()),
        ];
    }

    /**
     * Gets the replyChipDebounceMs property value. Debounce window (ms) between inbound messages and reply-chip generation.
     * @return float|null
    */
    public function getReplyChipDebounceMs(): ?float {
        return $this->replyChipDebounceMs;
    }

    /**
     * Gets the replyChipsEnabled property value. Master switch for reply-chip generation. When false the org never generates new chips.
     * @return bool|null
    */
    public function getReplyChipsEnabled(): ?bool {
        return $this->replyChipsEnabled;
    }

    /**
     * Gets the undoWindowMs property value. Undo window (ms) between a reply-chip click and the actual outbound send.
     * @return float|null
    */
    public function getUndoWindowMs(): ?float {
        return $this->undoWindowMs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoSendEnabled', $this->getAutoSendEnabled());
        $writer->writeEnumValue('autoSendRiskCeiling', $this->getAutoSendRiskCeiling());
        $writer->writeFloatValue('replyChipDebounceMs', $this->getReplyChipDebounceMs());
        $writer->writeBooleanValue('replyChipsEnabled', $this->getReplyChipsEnabled());
        $writer->writeFloatValue('undoWindowMs', $this->getUndoWindowMs());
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
     * Sets the autoSendEnabled property value. When true, reply chips at or below `autoSendRiskCeiling` may auto-send for opted-in users.
     * @param bool|null $value Value to set for the autoSendEnabled property.
    */
    public function setAutoSendEnabled(?bool $value): void {
        $this->autoSendEnabled = $value;
    }

    /**
     * Sets the autoSendRiskCeiling property value. Highest risk level eligible for auto-send (when org and user both opt in).
     * @param OrganizationConversationsCopilot_autoSendRiskCeiling|null $value Value to set for the autoSendRiskCeiling property.
    */
    public function setAutoSendRiskCeiling(?OrganizationConversationsCopilot_autoSendRiskCeiling $value): void {
        $this->autoSendRiskCeiling = $value;
    }

    /**
     * Sets the replyChipDebounceMs property value. Debounce window (ms) between inbound messages and reply-chip generation.
     * @param float|null $value Value to set for the replyChipDebounceMs property.
    */
    public function setReplyChipDebounceMs(?float $value): void {
        $this->replyChipDebounceMs = $value;
    }

    /**
     * Sets the replyChipsEnabled property value. Master switch for reply-chip generation. When false the org never generates new chips.
     * @param bool|null $value Value to set for the replyChipsEnabled property.
    */
    public function setReplyChipsEnabled(?bool $value): void {
        $this->replyChipsEnabled = $value;
    }

    /**
     * Sets the undoWindowMs property value. Undo window (ms) between a reply-chip click and the actual outbound send.
     * @param float|null $value Value to set for the undoWindowMs property.
    */
    public function setUndoWindowMs(?float $value): void {
        $this->undoWindowMs = $value;
    }

}
