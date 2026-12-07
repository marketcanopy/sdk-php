<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendConversationMessageDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $applySignature Whether to apply the sender's SMS signature to the outbound message. If omitted, server falls back to user.settings.signatures.sms.enabledByDefault. Empty signature content results in no append regardless of this flag.
    */
    private ?bool $applySignature = null;
    
    /**
     * @var array<SendConversationMessageAttachment>|null $attachments Optional file attachments to send as MMS. Max 10.
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $body SMS/MMS text; omit or leave empty for attachment-only MMS.
    */
    private ?string $body = null;
    
    /**
     * @var string|null $conversationId Optional existing thread; must match find-or-create result
    */
    private ?string $conversationId = null;
    
    /**
     * @var string|null $customerPhoneE164 Explicit recipient (E.164), sent to as given. Omit to text the Contact: its primary phone, else the thread's stored number. With no Contact it is required and the Contact is resolved from it.
    */
    private ?string $customerPhoneE164 = null;
    
    /**
     * @var string|null $id Optional client-generated message ObjectId. Used by the inbox FE for optimistic-send dedup against inbox:message.appended realtime events. If provided, must be a valid 24-char hex ObjectId; will be used as the persisted message _id. Idempotency replay takes precedence: if idempotencyKey matches an existing message in this org, that message is returned regardless of this field.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $idempotencyKey The idempotencyKey property
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var string|null $orgPhoneE164 Org outbound phone (E.164); defaults to org default SMS number
    */
    private ?string $orgPhoneE164 = null;
    
    /**
     * @var string|null $refId Contact _id this thread belongs to (ADR-0089). Optional: when omitted the server resolves (or creates) the Contact from customerPhoneE164.
    */
    private ?string $refId = null;
    
    /**
     * @var SendConversationMessageDto_refType|null $refType Subject anchor for the thread. SMS threads anchor on Contact.
    */
    private ?SendConversationMessageDto_refType $refType = null;
    
    /**
     * Instantiates a new SendConversationMessageDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendConversationMessageDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendConversationMessageDto {
        return new SendConversationMessageDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applySignature property value. Whether to apply the sender's SMS signature to the outbound message. If omitted, server falls back to user.settings.signatures.sms.enabledByDefault. Empty signature content results in no append regardless of this flag.
     * @return bool|null
    */
    public function getApplySignature(): ?bool {
        return $this->applySignature;
    }

    /**
     * Gets the attachments property value. Optional file attachments to send as MMS. Max 10.
     * @return array<SendConversationMessageAttachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the body property value. SMS/MMS text; omit or leave empty for attachment-only MMS.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the conversationId property value. Optional existing thread; must match find-or-create result
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
    }

    /**
     * Gets the customerPhoneE164 property value. Explicit recipient (E.164), sent to as given. Omit to text the Contact: its primary phone, else the thread's stored number. With no Contact it is required and the Contact is resolved from it.
     * @return string|null
    */
    public function getCustomerPhoneE164(): ?string {
        return $this->customerPhoneE164;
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
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'customerPhoneE164' => fn(ParseNode $n) => $o->setCustomerPhoneE164($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'orgPhoneE164' => fn(ParseNode $n) => $o->setOrgPhoneE164($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(SendConversationMessageDto_refType::class)),
        ];
    }

    /**
     * Gets the id property value. Optional client-generated message ObjectId. Used by the inbox FE for optimistic-send dedup against inbox:message.appended realtime events. If provided, must be a valid 24-char hex ObjectId; will be used as the persisted message _id. Idempotency replay takes precedence: if idempotencyKey matches an existing message in this org, that message is returned regardless of this field.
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
     * Gets the orgPhoneE164 property value. Org outbound phone (E.164); defaults to org default SMS number
     * @return string|null
    */
    public function getOrgPhoneE164(): ?string {
        return $this->orgPhoneE164;
    }

    /**
     * Gets the refId property value. Contact _id this thread belongs to (ADR-0089). Optional: when omitted the server resolves (or creates) the Contact from customerPhoneE164.
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Subject anchor for the thread. SMS threads anchor on Contact.
     * @return SendConversationMessageDto_refType|null
    */
    public function getRefType(): ?SendConversationMessageDto_refType {
        return $this->refType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('applySignature', $this->getApplySignature());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeStringValue('customerPhoneE164', $this->getCustomerPhoneE164());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeStringValue('orgPhoneE164', $this->getOrgPhoneE164());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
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
     * Sets the applySignature property value. Whether to apply the sender's SMS signature to the outbound message. If omitted, server falls back to user.settings.signatures.sms.enabledByDefault. Empty signature content results in no append regardless of this flag.
     * @param bool|null $value Value to set for the applySignature property.
    */
    public function setApplySignature(?bool $value): void {
        $this->applySignature = $value;
    }

    /**
     * Sets the attachments property value. Optional file attachments to send as MMS. Max 10.
     * @param array<SendConversationMessageAttachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the body property value. SMS/MMS text; omit or leave empty for attachment-only MMS.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the conversationId property value. Optional existing thread; must match find-or-create result
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the customerPhoneE164 property value. Explicit recipient (E.164), sent to as given. Omit to text the Contact: its primary phone, else the thread's stored number. With no Contact it is required and the Contact is resolved from it.
     * @param string|null $value Value to set for the customerPhoneE164 property.
    */
    public function setCustomerPhoneE164(?string $value): void {
        $this->customerPhoneE164 = $value;
    }

    /**
     * Sets the id property value. Optional client-generated message ObjectId. Used by the inbox FE for optimistic-send dedup against inbox:message.appended realtime events. If provided, must be a valid 24-char hex ObjectId; will be used as the persisted message _id. Idempotency replay takes precedence: if idempotencyKey matches an existing message in this org, that message is returned regardless of this field.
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
     * Sets the orgPhoneE164 property value. Org outbound phone (E.164); defaults to org default SMS number
     * @param string|null $value Value to set for the orgPhoneE164 property.
    */
    public function setOrgPhoneE164(?string $value): void {
        $this->orgPhoneE164 = $value;
    }

    /**
     * Sets the refId property value. Contact _id this thread belongs to (ADR-0089). Optional: when omitted the server resolves (or creates) the Contact from customerPhoneE164.
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Subject anchor for the thread. SMS threads anchor on Contact.
     * @param SendConversationMessageDto_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?SendConversationMessageDto_refType $value): void {
        $this->refType = $value;
    }

}
