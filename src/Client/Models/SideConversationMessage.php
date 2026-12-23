<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SideConversationMessage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ConversationMessageAttachment>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $body Plain text.
    */
    private ?string $body = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdByUserId The staff member who wrote it.
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var SideConversationMessage_delivery|null $delivery Outbound only. `suppressed`: the address may not be emailed; `failed`: it was not sent.
    */
    private ?SideConversationMessage_delivery $delivery = null;
    
    /**
     * @var SideConversationMessage_direction|null $direction The direction property
    */
    private ?SideConversationMessage_direction $direction = null;
    
    /**
     * @var string|null $fromEmail The address a reply came from.
    */
    private ?string $fromEmail = null;
    
    /**
     * @var string|null $fromName The fromName property
    */
    private ?string $fromName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * Instantiates a new SideConversationMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SideConversationMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SideConversationMessage {
        return new SideConversationMessage();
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
     * @return array<ConversationMessageAttachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the body property value. Plain text.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByUserId property value. The staff member who wrote it.
     * @return string|null
    */
    public function getCreatedByUserId(): ?string {
        return $this->createdByUserId;
    }

    /**
     * Gets the delivery property value. Outbound only. `suppressed`: the address may not be emailed; `failed`: it was not sent.
     * @return SideConversationMessage_delivery|null
    */
    public function getDelivery(): ?SideConversationMessage_delivery {
        return $this->delivery;
    }

    /**
     * Gets the direction property value. The direction property
     * @return SideConversationMessage_direction|null
    */
    public function getDirection(): ?SideConversationMessage_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([ConversationMessageAttachment::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'delivery' => fn(ParseNode $n) => $o->setDelivery($n->getEnumValue(SideConversationMessage_delivery::class)),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(SideConversationMessage_direction::class)),
            'fromEmail' => fn(ParseNode $n) => $o->setFromEmail($n->getStringValue()),
            'fromName' => fn(ParseNode $n) => $o->setFromName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromEmail property value. The address a reply came from.
     * @return string|null
    */
    public function getFromEmail(): ?string {
        return $this->fromEmail;
    }

    /**
     * Gets the fromName property value. The fromName property
     * @return string|null
    */
    public function getFromName(): ?string {
        return $this->fromName;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeEnumValue('delivery', $this->getDelivery());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('fromEmail', $this->getFromEmail());
        $writer->writeStringValue('fromName', $this->getFromName());
        $writer->writeStringValue('id', $this->getId());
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
     * @param array<ConversationMessageAttachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the body property value. Plain text.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByUserId property value. The staff member who wrote it.
     * @param string|null $value Value to set for the createdByUserId property.
    */
    public function setCreatedByUserId(?string $value): void {
        $this->createdByUserId = $value;
    }

    /**
     * Sets the delivery property value. Outbound only. `suppressed`: the address may not be emailed; `failed`: it was not sent.
     * @param SideConversationMessage_delivery|null $value Value to set for the delivery property.
    */
    public function setDelivery(?SideConversationMessage_delivery $value): void {
        $this->delivery = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param SideConversationMessage_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?SideConversationMessage_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the fromEmail property value. The address a reply came from.
     * @param string|null $value Value to set for the fromEmail property.
    */
    public function setFromEmail(?string $value): void {
        $this->fromEmail = $value;
    }

    /**
     * Sets the fromName property value. The fromName property
     * @param string|null $value Value to set for the fromName property.
    */
    public function setFromName(?string $value): void {
        $this->fromName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

}
