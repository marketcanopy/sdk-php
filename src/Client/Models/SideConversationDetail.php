<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SideConversationDetail implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $conversationId The conversationId property
    */
    private ?string $conversationId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdByUserId The createdByUserId property
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var bool|null $hasUnread A reply came in that nobody has opened yet.
    */
    private ?bool $hasUnread = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var string|null $lastMessagePreview The lastMessagePreview property
    */
    private ?string $lastMessagePreview = null;
    
    /**
     * @var float|null $messageCount The messageCount property
    */
    private ?float $messageCount = null;
    
    /**
     * @var array<SideConversationMessage>|null $messages Oldest first; the newest 200.
    */
    private ?array $messages = null;
    
    /**
     * @var string|null $recipientEmail The recipientEmail property
    */
    private ?string $recipientEmail = null;
    
    /**
     * @var string|null $recipientName The recipientName property
    */
    private ?string $recipientName = null;
    
    /**
     * @var SideConversationDetail_status|null $status The status property
    */
    private ?SideConversationDetail_status $status = null;
    
    /**
     * @var string|null $subject The subject property
    */
    private ?string $subject = null;
    
    /**
     * Instantiates a new SideConversationDetail and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SideConversationDetail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SideConversationDetail {
        return new SideConversationDetail();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the conversationId property value. The conversationId property
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByUserId property value. The createdByUserId property
     * @return string|null
    */
    public function getCreatedByUserId(): ?string {
        return $this->createdByUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'hasUnread' => fn(ParseNode $n) => $o->setHasUnread($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'lastMessagePreview' => fn(ParseNode $n) => $o->setLastMessagePreview($n->getStringValue()),
            'messageCount' => fn(ParseNode $n) => $o->setMessageCount($n->getFloatValue()),
            'messages' => fn(ParseNode $n) => $o->setMessages($n->getCollectionOfObjectValues([SideConversationMessage::class, 'createFromDiscriminatorValue'])),
            'recipientEmail' => fn(ParseNode $n) => $o->setRecipientEmail($n->getStringValue()),
            'recipientName' => fn(ParseNode $n) => $o->setRecipientName($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SideConversationDetail_status::class)),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasUnread property value. A reply came in that nobody has opened yet.
     * @return bool|null
    */
    public function getHasUnread(): ?bool {
        return $this->hasUnread;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessagePreview property value. The lastMessagePreview property
     * @return string|null
    */
    public function getLastMessagePreview(): ?string {
        return $this->lastMessagePreview;
    }

    /**
     * Gets the messageCount property value. The messageCount property
     * @return float|null
    */
    public function getMessageCount(): ?float {
        return $this->messageCount;
    }

    /**
     * Gets the messages property value. Oldest first; the newest 200.
     * @return array<SideConversationMessage>|null
    */
    public function getMessages(): ?array {
        return $this->messages;
    }

    /**
     * Gets the recipientEmail property value. The recipientEmail property
     * @return string|null
    */
    public function getRecipientEmail(): ?string {
        return $this->recipientEmail;
    }

    /**
     * Gets the recipientName property value. The recipientName property
     * @return string|null
    */
    public function getRecipientName(): ?string {
        return $this->recipientName;
    }

    /**
     * Gets the status property value. The status property
     * @return SideConversationDetail_status|null
    */
    public function getStatus(): ?SideConversationDetail_status {
        return $this->status;
    }

    /**
     * Gets the subject property value. The subject property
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
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeBooleanValue('hasUnread', $this->getHasUnread());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeStringValue('lastMessagePreview', $this->getLastMessagePreview());
        $writer->writeFloatValue('messageCount', $this->getMessageCount());
        $writer->writeCollectionOfObjectValues('messages', $this->getMessages());
        $writer->writeStringValue('recipientEmail', $this->getRecipientEmail());
        $writer->writeStringValue('recipientName', $this->getRecipientName());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the conversationId property value. The conversationId property
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByUserId property value. The createdByUserId property
     * @param string|null $value Value to set for the createdByUserId property.
    */
    public function setCreatedByUserId(?string $value): void {
        $this->createdByUserId = $value;
    }

    /**
     * Sets the hasUnread property value. A reply came in that nobody has opened yet.
     * @param bool|null $value Value to set for the hasUnread property.
    */
    public function setHasUnread(?bool $value): void {
        $this->hasUnread = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessagePreview property value. The lastMessagePreview property
     * @param string|null $value Value to set for the lastMessagePreview property.
    */
    public function setLastMessagePreview(?string $value): void {
        $this->lastMessagePreview = $value;
    }

    /**
     * Sets the messageCount property value. The messageCount property
     * @param float|null $value Value to set for the messageCount property.
    */
    public function setMessageCount(?float $value): void {
        $this->messageCount = $value;
    }

    /**
     * Sets the messages property value. Oldest first; the newest 200.
     * @param array<SideConversationMessage>|null $value Value to set for the messages property.
    */
    public function setMessages(?array $value): void {
        $this->messages = $value;
    }

    /**
     * Sets the recipientEmail property value. The recipientEmail property
     * @param string|null $value Value to set for the recipientEmail property.
    */
    public function setRecipientEmail(?string $value): void {
        $this->recipientEmail = $value;
    }

    /**
     * Sets the recipientName property value. The recipientName property
     * @param string|null $value Value to set for the recipientName property.
    */
    public function setRecipientName(?string $value): void {
        $this->recipientName = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SideConversationDetail_status|null $value Value to set for the status property.
    */
    public function setStatus(?SideConversationDetail_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subject property value. The subject property
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

}
