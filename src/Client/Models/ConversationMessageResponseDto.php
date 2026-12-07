<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationMessageResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentReplyCheckId The pre-send check behind an automatic agent reply (ADR 0424); read it at GET /v1/agent-reply-checks/:id.
    */
    private ?string $agentReplyCheckId = null;
    
    /**
     * @var array<ConversationMessageAttachment>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var array<AttemptHistoryEntry>|null $attemptHistory The attemptHistory property
    */
    private ?array $attemptHistory = null;
    
    /**
     * @var string|null $body The body property
    */
    private ?string $body = null;
    
    /**
     * @var ConversationMessageResponseDto_channel|null $channel The channel property
    */
    private ?ConversationMessageResponseDto_channel $channel = null;
    
    /**
     * @var ConversationMessageChannelMetadata|null $channelMetadata The channelMetadata property
    */
    private ?ConversationMessageChannelMetadata $channelMetadata = null;
    
    /**
     * @var string|null $conversationId The conversationId property
    */
    private ?string $conversationId = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdByUserId The createdByUserId property
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var DateTime|null $deliveredViaEmailAt When this outbound reply was delivered to an offline visitor via the follow-up email.
    */
    private ?DateTime $deliveredViaEmailAt = null;
    
    /**
     * @var ConversationMessageResponseDto_direction|null $direction The direction property
    */
    private ?ConversationMessageResponseDto_direction $direction = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboundAddressId The inbound email address this message arrived at (ADR 0423); inbound email only.
    */
    private ?string $inboundAddressId = null;
    
    /**
     * @var string|null $outboundCorrelationId The outboundCorrelationId property
    */
    private ?string $outboundCorrelationId = null;
    
    /**
     * @var ConversationMessageResponseDto_purpose|null $purpose The purpose property
    */
    private ?ConversationMessageResponseDto_purpose $purpose = null;
    
    /**
     * @var ConversationMessageAddress|null $recipient The recipient property
    */
    private ?ConversationMessageAddress $recipient = null;
    
    /**
     * @var ConversationMessageAddress|null $sender The sender property
    */
    private ?ConversationMessageAddress $sender = null;
    
    /**
     * @var bool|null $sentByAssistant The sentByAssistant property
    */
    private ?bool $sentByAssistant = null;
    
    /**
     * @var string|null $sourceSessionId AssistantSession that produced the AI-authored send (set only when sentByAssistant=true).
    */
    private ?string $sourceSessionId = null;
    
    /**
     * @var string|null $subject Email subject line (channel='email' messages only).
    */
    private ?string $subject = null;
    
    /**
     * @var array<ConversationMessageTranslationDto>|null $translations Translations of this message into teammates' languages, made on first read. Absent until one is made.
    */
    private ?array $translations = null;
    
    /**
     * @var array<ChatUiBlockDoc>|null $uiBlocks Interactive intake form / quick-reply blocks the live-chat assistant attached to this reply (livechat outbound only).
    */
    private ?array $uiBlocks = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new ConversationMessageResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setSentByAssistant(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationMessageResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationMessageResponseDto {
        return new ConversationMessageResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentReplyCheckId property value. The pre-send check behind an automatic agent reply (ADR 0424); read it at GET /v1/agent-reply-checks/:id.
     * @return string|null
    */
    public function getAgentReplyCheckId(): ?string {
        return $this->agentReplyCheckId;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<ConversationMessageAttachment>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the attemptHistory property value. The attemptHistory property
     * @return array<AttemptHistoryEntry>|null
    */
    public function getAttemptHistory(): ?array {
        return $this->attemptHistory;
    }

    /**
     * Gets the body property value. The body property
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the channel property value. The channel property
     * @return ConversationMessageResponseDto_channel|null
    */
    public function getChannel(): ?ConversationMessageResponseDto_channel {
        return $this->channel;
    }

    /**
     * Gets the channelMetadata property value. The channelMetadata property
     * @return ConversationMessageChannelMetadata|null
    */
    public function getChannelMetadata(): ?ConversationMessageChannelMetadata {
        return $this->channelMetadata;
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
     * @return string|null
    */
    public function getCreatedAt(): ?string {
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
     * Gets the deliveredViaEmailAt property value. When this outbound reply was delivered to an offline visitor via the follow-up email.
     * @return DateTime|null
    */
    public function getDeliveredViaEmailAt(): ?DateTime {
        return $this->deliveredViaEmailAt;
    }

    /**
     * Gets the direction property value. The direction property
     * @return ConversationMessageResponseDto_direction|null
    */
    public function getDirection(): ?ConversationMessageResponseDto_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentReplyCheckId' => fn(ParseNode $n) => $o->setAgentReplyCheckId($n->getStringValue()),
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([ConversationMessageAttachment::class, 'createFromDiscriminatorValue'])),
            'attemptHistory' => fn(ParseNode $n) => $o->setAttemptHistory($n->getCollectionOfObjectValues([AttemptHistoryEntry::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(ConversationMessageResponseDto_channel::class)),
            'channelMetadata' => fn(ParseNode $n) => $o->setChannelMetadata($n->getObjectValue([ConversationMessageChannelMetadata::class, 'createFromDiscriminatorValue'])),
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'deliveredViaEmailAt' => fn(ParseNode $n) => $o->setDeliveredViaEmailAt($n->getDateTimeValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(ConversationMessageResponseDto_direction::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboundAddressId' => fn(ParseNode $n) => $o->setInboundAddressId($n->getStringValue()),
            'outboundCorrelationId' => fn(ParseNode $n) => $o->setOutboundCorrelationId($n->getStringValue()),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getEnumValue(ConversationMessageResponseDto_purpose::class)),
            'recipient' => fn(ParseNode $n) => $o->setRecipient($n->getObjectValue([ConversationMessageAddress::class, 'createFromDiscriminatorValue'])),
            'sender' => fn(ParseNode $n) => $o->setSender($n->getObjectValue([ConversationMessageAddress::class, 'createFromDiscriminatorValue'])),
            'sentByAssistant' => fn(ParseNode $n) => $o->setSentByAssistant($n->getBooleanValue()),
            'sourceSessionId' => fn(ParseNode $n) => $o->setSourceSessionId($n->getStringValue()),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
            'translations' => fn(ParseNode $n) => $o->setTranslations($n->getCollectionOfObjectValues([ConversationMessageTranslationDto::class, 'createFromDiscriminatorValue'])),
            'uiBlocks' => fn(ParseNode $n) => $o->setUiBlocks($n->getCollectionOfObjectValues([ChatUiBlockDoc::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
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
     * Gets the inboundAddressId property value. The inbound email address this message arrived at (ADR 0423); inbound email only.
     * @return string|null
    */
    public function getInboundAddressId(): ?string {
        return $this->inboundAddressId;
    }

    /**
     * Gets the outboundCorrelationId property value. The outboundCorrelationId property
     * @return string|null
    */
    public function getOutboundCorrelationId(): ?string {
        return $this->outboundCorrelationId;
    }

    /**
     * Gets the purpose property value. The purpose property
     * @return ConversationMessageResponseDto_purpose|null
    */
    public function getPurpose(): ?ConversationMessageResponseDto_purpose {
        return $this->purpose;
    }

    /**
     * Gets the recipient property value. The recipient property
     * @return ConversationMessageAddress|null
    */
    public function getRecipient(): ?ConversationMessageAddress {
        return $this->recipient;
    }

    /**
     * Gets the sender property value. The sender property
     * @return ConversationMessageAddress|null
    */
    public function getSender(): ?ConversationMessageAddress {
        return $this->sender;
    }

    /**
     * Gets the sentByAssistant property value. The sentByAssistant property
     * @return bool|null
    */
    public function getSentByAssistant(): ?bool {
        return $this->sentByAssistant;
    }

    /**
     * Gets the sourceSessionId property value. AssistantSession that produced the AI-authored send (set only when sentByAssistant=true).
     * @return string|null
    */
    public function getSourceSessionId(): ?string {
        return $this->sourceSessionId;
    }

    /**
     * Gets the subject property value. Email subject line (channel='email' messages only).
     * @return string|null
    */
    public function getSubject(): ?string {
        return $this->subject;
    }

    /**
     * Gets the translations property value. Translations of this message into teammates' languages, made on first read. Absent until one is made.
     * @return array<ConversationMessageTranslationDto>|null
    */
    public function getTranslations(): ?array {
        return $this->translations;
    }

    /**
     * Gets the uiBlocks property value. Interactive intake form / quick-reply blocks the live-chat assistant attached to this reply (livechat outbound only).
     * @return array<ChatUiBlockDoc>|null
    */
    public function getUiBlocks(): ?array {
        return $this->uiBlocks;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('agentReplyCheckId', $this->getAgentReplyCheckId());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeCollectionOfObjectValues('attemptHistory', $this->getAttemptHistory());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('channelMetadata', $this->getChannelMetadata());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeDateTimeValue('deliveredViaEmailAt', $this->getDeliveredViaEmailAt());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboundAddressId', $this->getInboundAddressId());
        $writer->writeStringValue('outboundCorrelationId', $this->getOutboundCorrelationId());
        $writer->writeEnumValue('purpose', $this->getPurpose());
        $writer->writeObjectValue('recipient', $this->getRecipient());
        $writer->writeObjectValue('sender', $this->getSender());
        $writer->writeBooleanValue('sentByAssistant', $this->getSentByAssistant());
        $writer->writeStringValue('sourceSessionId', $this->getSourceSessionId());
        $writer->writeStringValue('subject', $this->getSubject());
        $writer->writeCollectionOfObjectValues('translations', $this->getTranslations());
        $writer->writeCollectionOfObjectValues('uiBlocks', $this->getUiBlocks());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the agentReplyCheckId property value. The pre-send check behind an automatic agent reply (ADR 0424); read it at GET /v1/agent-reply-checks/:id.
     * @param string|null $value Value to set for the agentReplyCheckId property.
    */
    public function setAgentReplyCheckId(?string $value): void {
        $this->agentReplyCheckId = $value;
    }

    /**
     * Sets the attachments property value. The attachments property
     * @param array<ConversationMessageAttachment>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the attemptHistory property value. The attemptHistory property
     * @param array<AttemptHistoryEntry>|null $value Value to set for the attemptHistory property.
    */
    public function setAttemptHistory(?array $value): void {
        $this->attemptHistory = $value;
    }

    /**
     * Sets the body property value. The body property
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param ConversationMessageResponseDto_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?ConversationMessageResponseDto_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the channelMetadata property value. The channelMetadata property
     * @param ConversationMessageChannelMetadata|null $value Value to set for the channelMetadata property.
    */
    public function setChannelMetadata(?ConversationMessageChannelMetadata $value): void {
        $this->channelMetadata = $value;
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
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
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
     * Sets the deliveredViaEmailAt property value. When this outbound reply was delivered to an offline visitor via the follow-up email.
     * @param DateTime|null $value Value to set for the deliveredViaEmailAt property.
    */
    public function setDeliveredViaEmailAt(?DateTime $value): void {
        $this->deliveredViaEmailAt = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param ConversationMessageResponseDto_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?ConversationMessageResponseDto_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboundAddressId property value. The inbound email address this message arrived at (ADR 0423); inbound email only.
     * @param string|null $value Value to set for the inboundAddressId property.
    */
    public function setInboundAddressId(?string $value): void {
        $this->inboundAddressId = $value;
    }

    /**
     * Sets the outboundCorrelationId property value. The outboundCorrelationId property
     * @param string|null $value Value to set for the outboundCorrelationId property.
    */
    public function setOutboundCorrelationId(?string $value): void {
        $this->outboundCorrelationId = $value;
    }

    /**
     * Sets the purpose property value. The purpose property
     * @param ConversationMessageResponseDto_purpose|null $value Value to set for the purpose property.
    */
    public function setPurpose(?ConversationMessageResponseDto_purpose $value): void {
        $this->purpose = $value;
    }

    /**
     * Sets the recipient property value. The recipient property
     * @param ConversationMessageAddress|null $value Value to set for the recipient property.
    */
    public function setRecipient(?ConversationMessageAddress $value): void {
        $this->recipient = $value;
    }

    /**
     * Sets the sender property value. The sender property
     * @param ConversationMessageAddress|null $value Value to set for the sender property.
    */
    public function setSender(?ConversationMessageAddress $value): void {
        $this->sender = $value;
    }

    /**
     * Sets the sentByAssistant property value. The sentByAssistant property
     * @param bool|null $value Value to set for the sentByAssistant property.
    */
    public function setSentByAssistant(?bool $value): void {
        $this->sentByAssistant = $value;
    }

    /**
     * Sets the sourceSessionId property value. AssistantSession that produced the AI-authored send (set only when sentByAssistant=true).
     * @param string|null $value Value to set for the sourceSessionId property.
    */
    public function setSourceSessionId(?string $value): void {
        $this->sourceSessionId = $value;
    }

    /**
     * Sets the subject property value. Email subject line (channel='email' messages only).
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

    /**
     * Sets the translations property value. Translations of this message into teammates' languages, made on first read. Absent until one is made.
     * @param array<ConversationMessageTranslationDto>|null $value Value to set for the translations property.
    */
    public function setTranslations(?array $value): void {
        $this->translations = $value;
    }

    /**
     * Sets the uiBlocks property value. Interactive intake form / quick-reply blocks the live-chat assistant attached to this reply (livechat outbound only).
     * @param array<ChatUiBlockDoc>|null $value Value to set for the uiBlocks property.
    */
    public function setUiBlocks(?array $value): void {
        $this->uiBlocks = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
