<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCopilot implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ConversationCopilotReplyDrafts|null $replyDrafts The replyDrafts property
    */
    private ?ConversationCopilotReplyDrafts $replyDrafts = null;
    
    /**
     * @var ConversationCopilotSummary|null $summary The summary property
    */
    private ?ConversationCopilotSummary $summary = null;
    
    /**
     * Instantiates a new ConversationCopilot and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCopilot
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCopilot {
        return new ConversationCopilot();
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
            'replyDrafts' => fn(ParseNode $n) => $o->setReplyDrafts($n->getObjectValue([ConversationCopilotReplyDrafts::class, 'createFromDiscriminatorValue'])),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([ConversationCopilotSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the replyDrafts property value. The replyDrafts property
     * @return ConversationCopilotReplyDrafts|null
    */
    public function getReplyDrafts(): ?ConversationCopilotReplyDrafts {
        return $this->replyDrafts;
    }

    /**
     * Gets the summary property value. The summary property
     * @return ConversationCopilotSummary|null
    */
    public function getSummary(): ?ConversationCopilotSummary {
        return $this->summary;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('replyDrafts', $this->getReplyDrafts());
        $writer->writeObjectValue('summary', $this->getSummary());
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
     * Sets the replyDrafts property value. The replyDrafts property
     * @param ConversationCopilotReplyDrafts|null $value Value to set for the replyDrafts property.
    */
    public function setReplyDrafts(?ConversationCopilotReplyDrafts $value): void {
        $this->replyDrafts = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param ConversationCopilotSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?ConversationCopilotSummary $value): void {
        $this->summary = $value;
    }

}
