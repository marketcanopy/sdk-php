<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationSatisfactionRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ConversationSatisfactionRow_aiDrivers>|null $aiDrivers The aiDrivers property
    */
    private ?array $aiDrivers = null;
    
    /**
     * @var string|null $aiReason The aiReason property
    */
    private ?string $aiReason = null;
    
    /**
     * @var float|null $aiScore The aiScore property
    */
    private ?float $aiScore = null;
    
    /**
     * @var string|null $assignedUserId The assignedUserId property
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var string|null $channel The origin surface (refType)
    */
    private ?string $channel = null;
    
    /**
     * @var string|null $comment The comment property
    */
    private ?string $comment = null;
    
    /**
     * @var string|null $conversationId The conversationId property
    */
    private ?string $conversationId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var float|null $rating The rating property
    */
    private ?float $rating = null;
    
    /**
     * @var ConversationSatisfactionRow_status|null $status The status property
    */
    private ?ConversationSatisfactionRow_status $status = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new ConversationSatisfactionRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationSatisfactionRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationSatisfactionRow {
        return new ConversationSatisfactionRow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiDrivers property value. The aiDrivers property
     * @return array<ConversationSatisfactionRow_aiDrivers>|null
    */
    public function getAiDrivers(): ?array {
        return $this->aiDrivers;
    }

    /**
     * Gets the aiReason property value. The aiReason property
     * @return string|null
    */
    public function getAiReason(): ?string {
        return $this->aiReason;
    }

    /**
     * Gets the aiScore property value. The aiScore property
     * @return float|null
    */
    public function getAiScore(): ?float {
        return $this->aiScore;
    }

    /**
     * Gets the assignedUserId property value. The assignedUserId property
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the channel property value. The origin surface (refType)
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the comment property value. The comment property
     * @return string|null
    */
    public function getComment(): ?string {
        return $this->comment;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiDrivers' => fn(ParseNode $n) => $o->setAiDrivers($n->getCollectionOfEnumValues(ConversationSatisfactionRow_aiDrivers::class)),
            'aiReason' => fn(ParseNode $n) => $o->setAiReason($n->getStringValue()),
            'aiScore' => fn(ParseNode $n) => $o->setAiScore($n->getFloatValue()),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getStringValue()),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'rating' => fn(ParseNode $n) => $o->setRating($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationSatisfactionRow_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the rating property value. The rating property
     * @return float|null
    */
    public function getRating(): ?float {
        return $this->rating;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationSatisfactionRow_status|null
    */
    public function getStatus(): ?ConversationSatisfactionRow_status {
        return $this->status;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('aiDrivers', $this->getAiDrivers());
        $writer->writeStringValue('aiReason', $this->getAiReason());
        $writer->writeFloatValue('aiScore', $this->getAiScore());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeStringValue('comment', $this->getComment());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeFloatValue('rating', $this->getRating());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the aiDrivers property value. The aiDrivers property
     * @param array<ConversationSatisfactionRow_aiDrivers>|null $value Value to set for the aiDrivers property.
    */
    public function setAiDrivers(?array $value): void {
        $this->aiDrivers = $value;
    }

    /**
     * Sets the aiReason property value. The aiReason property
     * @param string|null $value Value to set for the aiReason property.
    */
    public function setAiReason(?string $value): void {
        $this->aiReason = $value;
    }

    /**
     * Sets the aiScore property value. The aiScore property
     * @param float|null $value Value to set for the aiScore property.
    */
    public function setAiScore(?float $value): void {
        $this->aiScore = $value;
    }

    /**
     * Sets the assignedUserId property value. The assignedUserId property
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the channel property value. The origin surface (refType)
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the comment property value. The comment property
     * @param string|null $value Value to set for the comment property.
    */
    public function setComment(?string $value): void {
        $this->comment = $value;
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
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the rating property value. The rating property
     * @param float|null $value Value to set for the rating property.
    */
    public function setRating(?float $value): void {
        $this->rating = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationSatisfactionRow_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationSatisfactionRow_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
