<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCopilotReplyDrafts implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $generatedByVersion The generatedByVersion property
    */
    private ?string $generatedByVersion = null;
    
    /**
     * @var DateTime|null $invalidatedAt The invalidatedAt property
    */
    private ?DateTime $invalidatedAt = null;
    
    /**
     * @var array<ConversationCopilotReplyDraftItem>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var string|null $sessionId AssistantSession that produced the drafts
    */
    private ?string $sessionId = null;
    
    /**
     * @var ConversationCopilotReplyDrafts_status|null $status The status property
    */
    private ?ConversationCopilotReplyDrafts_status $status = null;
    
    /**
     * @var string|null $traceId DecisionTrace for the producing turn
    */
    private ?string $traceId = null;
    
    /**
     * @var string|null $triggeredByMessageId ConversationMessage that triggered the draft generation
    */
    private ?string $triggeredByMessageId = null;
    
    /**
     * Instantiates a new ConversationCopilotReplyDrafts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCopilotReplyDrafts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCopilotReplyDrafts {
        return new ConversationCopilotReplyDrafts();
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
            'generatedByVersion' => fn(ParseNode $n) => $o->setGeneratedByVersion($n->getStringValue()),
            'invalidatedAt' => fn(ParseNode $n) => $o->setInvalidatedAt($n->getDateTimeValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([ConversationCopilotReplyDraftItem::class, 'createFromDiscriminatorValue'])),
            'sessionId' => fn(ParseNode $n) => $o->setSessionId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationCopilotReplyDrafts_status::class)),
            'traceId' => fn(ParseNode $n) => $o->setTraceId($n->getStringValue()),
            'triggeredByMessageId' => fn(ParseNode $n) => $o->setTriggeredByMessageId($n->getStringValue()),
        ];
    }

    /**
     * Gets the generatedByVersion property value. The generatedByVersion property
     * @return string|null
    */
    public function getGeneratedByVersion(): ?string {
        return $this->generatedByVersion;
    }

    /**
     * Gets the invalidatedAt property value. The invalidatedAt property
     * @return DateTime|null
    */
    public function getInvalidatedAt(): ?DateTime {
        return $this->invalidatedAt;
    }

    /**
     * Gets the items property value. The items property
     * @return array<ConversationCopilotReplyDraftItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the sessionId property value. AssistantSession that produced the drafts
     * @return string|null
    */
    public function getSessionId(): ?string {
        return $this->sessionId;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationCopilotReplyDrafts_status|null
    */
    public function getStatus(): ?ConversationCopilotReplyDrafts_status {
        return $this->status;
    }

    /**
     * Gets the traceId property value. DecisionTrace for the producing turn
     * @return string|null
    */
    public function getTraceId(): ?string {
        return $this->traceId;
    }

    /**
     * Gets the triggeredByMessageId property value. ConversationMessage that triggered the draft generation
     * @return string|null
    */
    public function getTriggeredByMessageId(): ?string {
        return $this->triggeredByMessageId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('generatedByVersion', $this->getGeneratedByVersion());
        $writer->writeDateTimeValue('invalidatedAt', $this->getInvalidatedAt());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeStringValue('sessionId', $this->getSessionId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('traceId', $this->getTraceId());
        $writer->writeStringValue('triggeredByMessageId', $this->getTriggeredByMessageId());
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
     * Sets the generatedByVersion property value. The generatedByVersion property
     * @param string|null $value Value to set for the generatedByVersion property.
    */
    public function setGeneratedByVersion(?string $value): void {
        $this->generatedByVersion = $value;
    }

    /**
     * Sets the invalidatedAt property value. The invalidatedAt property
     * @param DateTime|null $value Value to set for the invalidatedAt property.
    */
    public function setInvalidatedAt(?DateTime $value): void {
        $this->invalidatedAt = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<ConversationCopilotReplyDraftItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the sessionId property value. AssistantSession that produced the drafts
     * @param string|null $value Value to set for the sessionId property.
    */
    public function setSessionId(?string $value): void {
        $this->sessionId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationCopilotReplyDrafts_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationCopilotReplyDrafts_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the traceId property value. DecisionTrace for the producing turn
     * @param string|null $value Value to set for the traceId property.
    */
    public function setTraceId(?string $value): void {
        $this->traceId = $value;
    }

    /**
     * Sets the triggeredByMessageId property value. ConversationMessage that triggered the draft generation
     * @param string|null $value Value to set for the triggeredByMessageId property.
    */
    public function setTriggeredByMessageId(?string $value): void {
        $this->triggeredByMessageId = $value;
    }

}
