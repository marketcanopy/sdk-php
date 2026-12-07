<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendConversationMessageResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ConversationResponse|null $conversation The conversation property
    */
    private ?ConversationResponse $conversation = null;
    
    /**
     * @var ConversationMessageResponseDto|null $message The message property
    */
    private ?ConversationMessageResponseDto $message = null;
    
    /**
     * Instantiates a new SendConversationMessageResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendConversationMessageResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendConversationMessageResponse {
        return new SendConversationMessageResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'conversation' => fn(ParseNode $n) => $o->setConversation($n->getObjectValue([ConversationResponse::class, 'createFromDiscriminatorValue'])),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getObjectValue([ConversationMessageResponseDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the message property value. The message property
     * @return ConversationMessageResponseDto|null
    */
    public function getMessage(): ?ConversationMessageResponseDto {
        return $this->message;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('conversation', $this->getConversation());
        $writer->writeObjectValue('message', $this->getMessage());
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
     * Sets the conversation property value. The conversation property
     * @param ConversationResponse|null $value Value to set for the conversation property.
    */
    public function setConversation(?ConversationResponse $value): void {
        $this->conversation = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param ConversationMessageResponseDto|null $value Value to set for the message property.
    */
    public function setMessage(?ConversationMessageResponseDto $value): void {
        $this->message = $value;
    }

}
