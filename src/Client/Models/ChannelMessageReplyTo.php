<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageReplyTo implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ChannelMessageAuthor|null $authorRef The authorRef property
    */
    private ?ChannelMessageAuthor $authorRef = null;
    
    /**
     * @var bool|null $deleted The quoted message was deleted: show "Original message deleted"
    */
    private ?bool $deleted = null;
    
    /**
     * @var string|null $messageId The messageId property
    */
    private ?string $messageId = null;
    
    /**
     * @var string|null $snippet The quoted message as it read when quoted, at most 200 characters; empty once deleted
    */
    private ?string $snippet = null;
    
    /**
     * Instantiates a new ChannelMessageReplyTo and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageReplyTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageReplyTo {
        return new ChannelMessageReplyTo();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorRef property value. The authorRef property
     * @return ChannelMessageAuthor|null
    */
    public function getAuthorRef(): ?ChannelMessageAuthor {
        return $this->authorRef;
    }

    /**
     * Gets the deleted property value. The quoted message was deleted: show "Original message deleted"
     * @return bool|null
    */
    public function getDeleted(): ?bool {
        return $this->deleted;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorRef' => fn(ParseNode $n) => $o->setAuthorRef($n->getObjectValue([ChannelMessageAuthor::class, 'createFromDiscriminatorValue'])),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'messageId' => fn(ParseNode $n) => $o->setMessageId($n->getStringValue()),
            'snippet' => fn(ParseNode $n) => $o->setSnippet($n->getStringValue()),
        ];
    }

    /**
     * Gets the messageId property value. The messageId property
     * @return string|null
    */
    public function getMessageId(): ?string {
        return $this->messageId;
    }

    /**
     * Gets the snippet property value. The quoted message as it read when quoted, at most 200 characters; empty once deleted
     * @return string|null
    */
    public function getSnippet(): ?string {
        return $this->snippet;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('authorRef', $this->getAuthorRef());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeStringValue('messageId', $this->getMessageId());
        $writer->writeStringValue('snippet', $this->getSnippet());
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
     * Sets the authorRef property value. The authorRef property
     * @param ChannelMessageAuthor|null $value Value to set for the authorRef property.
    */
    public function setAuthorRef(?ChannelMessageAuthor $value): void {
        $this->authorRef = $value;
    }

    /**
     * Sets the deleted property value. The quoted message was deleted: show "Original message deleted"
     * @param bool|null $value Value to set for the deleted property.
    */
    public function setDeleted(?bool $value): void {
        $this->deleted = $value;
    }

    /**
     * Sets the messageId property value. The messageId property
     * @param string|null $value Value to set for the messageId property.
    */
    public function setMessageId(?string $value): void {
        $this->messageId = $value;
    }

    /**
     * Sets the snippet property value. The quoted message as it read when quoted, at most 200 characters; empty once deleted
     * @param string|null $value Value to set for the snippet property.
    */
    public function setSnippet(?string $value): void {
        $this->snippet = $value;
    }

}
