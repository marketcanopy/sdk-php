<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EmailLogListItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bodyPreview Short preview snippet from the email body
    */
    private ?string $bodyPreview = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $deliveredAt When the receiving mail server accepted the email (provider delivery confirmation)
    */
    private ?DateTime $deliveredAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $messageId The messageId property
    */
    private ?string $messageId = null;
    
    /**
     * @var EmailLogListItem_provider|null $provider The provider property
    */
    private ?EmailLogListItem_provider $provider = null;
    
    /**
     * @var string|null $recipientEmail The recipientEmail property
    */
    private ?string $recipientEmail = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var EmailLogListItem_status|null $status The status property
    */
    private ?EmailLogListItem_status $status = null;
    
    /**
     * @var string|null $subject The subject property
    */
    private ?string $subject = null;
    
    /**
     * Instantiates a new EmailLogListItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmailLogListItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmailLogListItem {
        return new EmailLogListItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bodyPreview property value. Short preview snippet from the email body
     * @return string|null
    */
    public function getBodyPreview(): ?string {
        return $this->bodyPreview;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deliveredAt property value. When the receiving mail server accepted the email (provider delivery confirmation)
     * @return DateTime|null
    */
    public function getDeliveredAt(): ?DateTime {
        return $this->deliveredAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bodyPreview' => fn(ParseNode $n) => $o->setBodyPreview($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'messageId' => fn(ParseNode $n) => $o->setMessageId($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getObjectValue([EmailLogListItem_provider::class, 'createFromDiscriminatorValue'])),
            'recipientEmail' => fn(ParseNode $n) => $o->setRecipientEmail($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(EmailLogListItem_status::class)),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the messageId property value. The messageId property
     * @return string|null
    */
    public function getMessageId(): ?string {
        return $this->messageId;
    }

    /**
     * Gets the provider property value. The provider property
     * @return EmailLogListItem_provider|null
    */
    public function getProvider(): ?EmailLogListItem_provider {
        return $this->provider;
    }

    /**
     * Gets the recipientEmail property value. The recipientEmail property
     * @return string|null
    */
    public function getRecipientEmail(): ?string {
        return $this->recipientEmail;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return EmailLogListItem_status|null
    */
    public function getStatus(): ?EmailLogListItem_status {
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
        $writer->writeStringValue('bodyPreview', $this->getBodyPreview());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('messageId', $this->getMessageId());
        $writer->writeObjectValue('provider', $this->getProvider());
        $writer->writeStringValue('recipientEmail', $this->getRecipientEmail());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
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
     * Sets the bodyPreview property value. Short preview snippet from the email body
     * @param string|null $value Value to set for the bodyPreview property.
    */
    public function setBodyPreview(?string $value): void {
        $this->bodyPreview = $value;
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deliveredAt property value. When the receiving mail server accepted the email (provider delivery confirmation)
     * @param DateTime|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?DateTime $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the messageId property value. The messageId property
     * @param string|null $value Value to set for the messageId property.
    */
    public function setMessageId(?string $value): void {
        $this->messageId = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param EmailLogListItem_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?EmailLogListItem_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the recipientEmail property value. The recipientEmail property
     * @param string|null $value Value to set for the recipientEmail property.
    */
    public function setRecipientEmail(?string $value): void {
        $this->recipientEmail = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param EmailLogListItem_status|null $value Value to set for the status property.
    */
    public function setStatus(?EmailLogListItem_status $value): void {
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
