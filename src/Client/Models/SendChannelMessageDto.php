<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendChannelMessageDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ChannelMessageAttachmentDto>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $body Message body
    */
    private ?string $body = null;
    
    /**
     * @var array<ChannelMessageEntityMentionDto>|null $entityMentions CRM records this message is about (ADR 0294). An agent turn triggered by the message anchors to them.
    */
    private ?array $entityMentions = null;
    
    /**
     * @var ChannelMessageFormResponseDto|null $formResponse Sends a form an agent placed in this channel (ADR 0608 decision 2). Refused with 422 when an answer fails the form's rules, with `error.details` a list of `{field, message}`; with 403 when the form was sent to someone else; with 409 when it was already sent.
    */
    private ?ChannelMessageFormResponseDto $formResponse = null;
    
    /**
     * @var array<ChannelMessageMentionDto>|null $mentions The mentions property
    */
    private ?array $mentions = null;
    
    /**
     * @var string|null $parentMessageId Reply in the thread rooted at this message
    */
    private ?string $parentMessageId = null;
    
    /**
     * @var string|null $replyToMessageId Quote this earlier message of the same channel inline (ADR 0534); independent of `parentMessageId`. The sender must be able to read it.
    */
    private ?string $replyToMessageId = null;
    
    /**
     * Instantiates a new SendChannelMessageDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendChannelMessageDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendChannelMessageDto {
        return new SendChannelMessageDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<ChannelMessageAttachmentDto>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the body property value. Message body
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the entityMentions property value. CRM records this message is about (ADR 0294). An agent turn triggered by the message anchors to them.
     * @return array<ChannelMessageEntityMentionDto>|null
    */
    public function getEntityMentions(): ?array {
        return $this->entityMentions;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([ChannelMessageAttachmentDto::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'entityMentions' => fn(ParseNode $n) => $o->setEntityMentions($n->getCollectionOfObjectValues([ChannelMessageEntityMentionDto::class, 'createFromDiscriminatorValue'])),
            'formResponse' => fn(ParseNode $n) => $o->setFormResponse($n->getObjectValue([ChannelMessageFormResponseDto::class, 'createFromDiscriminatorValue'])),
            'mentions' => fn(ParseNode $n) => $o->setMentions($n->getCollectionOfObjectValues([ChannelMessageMentionDto::class, 'createFromDiscriminatorValue'])),
            'parentMessageId' => fn(ParseNode $n) => $o->setParentMessageId($n->getStringValue()),
            'replyToMessageId' => fn(ParseNode $n) => $o->setReplyToMessageId($n->getStringValue()),
        ];
    }

    /**
     * Gets the formResponse property value. Sends a form an agent placed in this channel (ADR 0608 decision 2). Refused with 422 when an answer fails the form's rules, with `error.details` a list of `{field, message}`; with 403 when the form was sent to someone else; with 409 when it was already sent.
     * @return ChannelMessageFormResponseDto|null
    */
    public function getFormResponse(): ?ChannelMessageFormResponseDto {
        return $this->formResponse;
    }

    /**
     * Gets the mentions property value. The mentions property
     * @return array<ChannelMessageMentionDto>|null
    */
    public function getMentions(): ?array {
        return $this->mentions;
    }

    /**
     * Gets the parentMessageId property value. Reply in the thread rooted at this message
     * @return string|null
    */
    public function getParentMessageId(): ?string {
        return $this->parentMessageId;
    }

    /**
     * Gets the replyToMessageId property value. Quote this earlier message of the same channel inline (ADR 0534); independent of `parentMessageId`. The sender must be able to read it.
     * @return string|null
    */
    public function getReplyToMessageId(): ?string {
        return $this->replyToMessageId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeCollectionOfObjectValues('entityMentions', $this->getEntityMentions());
        $writer->writeObjectValue('formResponse', $this->getFormResponse());
        $writer->writeCollectionOfObjectValues('mentions', $this->getMentions());
        $writer->writeStringValue('parentMessageId', $this->getParentMessageId());
        $writer->writeStringValue('replyToMessageId', $this->getReplyToMessageId());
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
     * Sets the attachments property value. The attachments property
     * @param array<ChannelMessageAttachmentDto>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the body property value. Message body
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the entityMentions property value. CRM records this message is about (ADR 0294). An agent turn triggered by the message anchors to them.
     * @param array<ChannelMessageEntityMentionDto>|null $value Value to set for the entityMentions property.
    */
    public function setEntityMentions(?array $value): void {
        $this->entityMentions = $value;
    }

    /**
     * Sets the formResponse property value. Sends a form an agent placed in this channel (ADR 0608 decision 2). Refused with 422 when an answer fails the form's rules, with `error.details` a list of `{field, message}`; with 403 when the form was sent to someone else; with 409 when it was already sent.
     * @param ChannelMessageFormResponseDto|null $value Value to set for the formResponse property.
    */
    public function setFormResponse(?ChannelMessageFormResponseDto $value): void {
        $this->formResponse = $value;
    }

    /**
     * Sets the mentions property value. The mentions property
     * @param array<ChannelMessageMentionDto>|null $value Value to set for the mentions property.
    */
    public function setMentions(?array $value): void {
        $this->mentions = $value;
    }

    /**
     * Sets the parentMessageId property value. Reply in the thread rooted at this message
     * @param string|null $value Value to set for the parentMessageId property.
    */
    public function setParentMessageId(?string $value): void {
        $this->parentMessageId = $value;
    }

    /**
     * Sets the replyToMessageId property value. Quote this earlier message of the same channel inline (ADR 0534); independent of `parentMessageId`. The sender must be able to read it.
     * @param string|null $value Value to set for the replyToMessageId property.
    */
    public function setReplyToMessageId(?string $value): void {
        $this->replyToMessageId = $value;
    }

}
