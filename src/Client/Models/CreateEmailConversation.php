<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateEmailConversation implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $applySignature Whether to apply the sender's email signature. If omitted, server falls back to user.settings.signatures.email.enabledByDefault.
    */
    private ?bool $applySignature = null;
    
    /**
     * @var array<SendConversationMessageAttachment>|null $attachments Optional file attachments. Max 10.
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $bodyHtml Agent message body (HTML). A text part is derived downstream.
    */
    private ?string $bodyHtml = null;
    
    /**
     * @var string|null $contactId Contact _id the email thread anchors to.
    */
    private ?string $contactId = null;
    
    /**
     * @var string|null $id Optional client-generated message ObjectId for optimistic-send dedup.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $idempotencyKey The idempotencyKey property
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var string|null $subject Email subject. Defaults to a conversation subject when omitted.
    */
    private ?string $subject = null;
    
    /**
     * Instantiates a new CreateEmailConversation and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateEmailConversation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateEmailConversation {
        return new CreateEmailConversation();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applySignature property value. Whether to apply the sender's email signature. If omitted, server falls back to user.settings.signatures.email.enabledByDefault.
     * @return bool|null
    */
    public function getApplySignature(): ?bool {
        return $this->applySignature;
    }

    /**
     * Gets the attachments property value. Optional file attachments. Max 10.
     * @return array<SendConversationMessageAttachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the bodyHtml property value. Agent message body (HTML). A text part is derived downstream.
     * @return string|null
    */
    public function getBodyHtml(): ?string {
        return $this->bodyHtml;
    }

    /**
     * Gets the contactId property value. Contact _id the email thread anchors to.
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applySignature' => fn(ParseNode $n) => $o->setApplySignature($n->getBooleanValue()),
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([SendConversationMessageAttachment::class, 'createFromDiscriminatorValue'])),
            'bodyHtml' => fn(ParseNode $n) => $o->setBodyHtml($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Optional client-generated message ObjectId for optimistic-send dedup.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the idempotencyKey property value. The idempotencyKey property
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the subject property value. Email subject. Defaults to a conversation subject when omitted.
     * @return string|null
    */
    public function getSubject(): ?string {
        return $this->subject;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('applySignature', $this->getApplySignature());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('bodyHtml', $this->getBodyHtml());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeStringValue('subject', $this->getSubject());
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
     * Sets the applySignature property value. Whether to apply the sender's email signature. If omitted, server falls back to user.settings.signatures.email.enabledByDefault.
     * @param bool|null $value Value to set for the applySignature property.
    */
    public function setApplySignature(?bool $value): void {
        $this->applySignature = $value;
    }

    /**
     * Sets the attachments property value. Optional file attachments. Max 10.
     * @param array<SendConversationMessageAttachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the bodyHtml property value. Agent message body (HTML). A text part is derived downstream.
     * @param string|null $value Value to set for the bodyHtml property.
    */
    public function setBodyHtml(?string $value): void {
        $this->bodyHtml = $value;
    }

    /**
     * Sets the contactId property value. Contact _id the email thread anchors to.
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the id property value. Optional client-generated message ObjectId for optimistic-send dedup.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the idempotencyKey property value. The idempotencyKey property
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the subject property value. Email subject. Defaults to a conversation subject when omitted.
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

}
