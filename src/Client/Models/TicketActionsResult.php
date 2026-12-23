<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TicketActionsResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<TicketActionsResult_applied>|null $applied The applied property
    */
    private ?array $applied = null;
    
    /**
     * @var ConversationResponse|null $conversation The conversation property
    */
    private ?ConversationResponse $conversation = null;
    
    /**
     * @var array<SkippedTicketAction>|null $skipped The skipped property
    */
    private ?array $skipped = null;
    
    /**
     * Instantiates a new TicketActionsResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TicketActionsResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TicketActionsResult {
        return new TicketActionsResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applied property value. The applied property
     * @return array<TicketActionsResult_applied>|null
    */
    public function getApplied(): ?array {
        return $this->applied;
    }

    /**
     * Gets the conversation property value. The conversation property
     * @return ConversationResponse|null
    */
    public function getConversation(): ?ConversationResponse {
        return $this->conversation;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applied' => fn(ParseNode $n) => $o->setApplied($n->getCollectionOfEnumValues(TicketActionsResult_applied::class)),
            'conversation' => fn(ParseNode $n) => $o->setConversation($n->getObjectValue([ConversationResponse::class, 'createFromDiscriminatorValue'])),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getCollectionOfObjectValues([SkippedTicketAction::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return array<SkippedTicketAction>|null
    */
    public function getSkipped(): ?array {
        return $this->skipped;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('applied', $this->getApplied());
        $writer->writeObjectValue('conversation', $this->getConversation());
        $writer->writeCollectionOfObjectValues('skipped', $this->getSkipped());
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
     * Sets the applied property value. The applied property
     * @param array<TicketActionsResult_applied>|null $value Value to set for the applied property.
    */
    public function setApplied(?array $value): void {
        $this->applied = $value;
    }

    /**
     * Sets the conversation property value. The conversation property
     * @param ConversationResponse|null $value Value to set for the conversation property.
    */
    public function setConversation(?ConversationResponse $value): void {
        $this->conversation = $value;
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param array<SkippedTicketAction>|null $value Value to set for the skipped property.
    */
    public function setSkipped(?array $value): void {
        $this->skipped = $value;
    }

}
