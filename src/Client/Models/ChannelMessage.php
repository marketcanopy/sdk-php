<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ChannelMessage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<float>|null $answeredBlocks The positions in `blocks` of the forms a person has sent (ADR 0608 decision 2)
    */
    private ?array $answeredBlocks = null;
    
    /**
     * @var array<ChannelMessageAttachmentRef>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $authorName The author's name when the author is not a room member (an agent added to a meeting's voice)
    */
    private ?string $authorName = null;
    
    /**
     * @var ChannelMessageAuthor|null $authorRef The authorRef property
    */
    private ?ChannelMessageAuthor $authorRef = null;
    
    /**
     * @var array<ChannelMessageBlockItem>|null $blocks Room-safe blocks on an agent's reply (ADR 0415 decision 1); the body may be empty when present.
    */
    private ?array $blocks = null;
    
    /**
     * @var string|null $body The body property
    */
    private ?string $body = null;
    
    /**
     * @var ChannelMessageCard|null $card Structured status card (AI call, ADR 0288 decision 5); present only on assistant-authored card messages.
    */
    private ?ChannelMessageCard $card = null;
    
    /**
     * @var string|null $channelId The channelId property
    */
    private ?string $channelId = null;
    
    /**
     * @var string|null $createdAt ISO timestamp
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $deletedAt ISO timestamp
    */
    private ?string $deletedAt = null;
    
    /**
     * @var string|null $draftedByProfileId The agent that drafted a message the author approved and sent as their own
    */
    private ?string $draftedByProfileId = null;
    
    /**
     * @var string|null $editedAt ISO timestamp
    */
    private ?string $editedAt = null;
    
    /**
     * @var array<ChannelMessageEntityMentionRef>|null $entityMentions CRM records this message is about (ADR 0294).
    */
    private ?array $entityMentions = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastReplyAt ISO timestamp
    */
    private ?string $lastReplyAt = null;
    
    /**
     * @var array<ChannelMessageMentionRef>|null $mentions The mentions property
    */
    private ?array $mentions = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $parentMessageId The parentMessageId property
    */
    private ?string $parentMessageId = null;
    
    /**
     * @var array<ChannelMessageReactionGroup>|null $reactions The reactions property
    */
    private ?array $reactions = null;
    
    /**
     * @var string|null $reasoningSummary The reasoningSummary property
    */
    private ?string $reasoningSummary = null;
    
    /**
     * @var float|null $replyCount The replyCount property
    */
    private ?float $replyCount = null;
    
    /**
     * @var ChannelMessageReplyTo|null $replyTo The earlier message this one quotes (ADR 0534); distinct from the thread fields.
    */
    private ?ChannelMessageReplyTo $replyTo = null;
    
    /**
     * @var string|null $rootMessageId The rootMessageId property
    */
    private ?string $rootMessageId = null;
    
    /**
     * @var ChannelMessageTurnSummary|null $turn How an agent's turn ended (ADR 0415 decision 2); only on agent-authored replies and notices.
    */
    private ?ChannelMessageTurnSummary $turn = null;
    
    /**
     * @var string|null $updatedAt ISO timestamp
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new ChannelMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessage {
        return new ChannelMessage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answeredBlocks property value. The positions in `blocks` of the forms a person has sent (ADR 0608 decision 2)
     * @return array<float>|null
    */
    public function getAnsweredBlocks(): ?array {
        return $this->answeredBlocks;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<ChannelMessageAttachmentRef>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the authorName property value. The author's name when the author is not a room member (an agent added to a meeting's voice)
     * @return string|null
    */
    public function getAuthorName(): ?string {
        return $this->authorName;
    }

    /**
     * Gets the authorRef property value. The authorRef property
     * @return ChannelMessageAuthor|null
    */
    public function getAuthorRef(): ?ChannelMessageAuthor {
        return $this->authorRef;
    }

    /**
     * Gets the blocks property value. Room-safe blocks on an agent's reply (ADR 0415 decision 1); the body may be empty when present.
     * @return array<ChannelMessageBlockItem>|null
    */
    public function getBlocks(): ?array {
        return $this->blocks;
    }

    /**
     * Gets the body property value. The body property
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the card property value. Structured status card (AI call, ADR 0288 decision 5); present only on assistant-authored card messages.
     * @return ChannelMessageCard|null
    */
    public function getCard(): ?ChannelMessageCard {
        return $this->card;
    }

    /**
     * Gets the channelId property value. The channelId property
     * @return string|null
    */
    public function getChannelId(): ?string {
        return $this->channelId;
    }

    /**
     * Gets the createdAt property value. ISO timestamp
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the deletedAt property value. ISO timestamp
     * @return string|null
    */
    public function getDeletedAt(): ?string {
        return $this->deletedAt;
    }

    /**
     * Gets the draftedByProfileId property value. The agent that drafted a message the author approved and sent as their own
     * @return string|null
    */
    public function getDraftedByProfileId(): ?string {
        return $this->draftedByProfileId;
    }

    /**
     * Gets the editedAt property value. ISO timestamp
     * @return string|null
    */
    public function getEditedAt(): ?string {
        return $this->editedAt;
    }

    /**
     * Gets the entityMentions property value. CRM records this message is about (ADR 0294).
     * @return array<ChannelMessageEntityMentionRef>|null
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
            'answeredBlocks' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setAnsweredBlocks($val);
            },
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([ChannelMessageAttachmentRef::class, 'createFromDiscriminatorValue'])),
            'authorName' => fn(ParseNode $n) => $o->setAuthorName($n->getStringValue()),
            'authorRef' => fn(ParseNode $n) => $o->setAuthorRef($n->getObjectValue([ChannelMessageAuthor::class, 'createFromDiscriminatorValue'])),
            'blocks' => fn(ParseNode $n) => $o->setBlocks($n->getCollectionOfObjectValues([ChannelMessageBlockItem::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'card' => fn(ParseNode $n) => $o->setCard($n->getObjectValue([ChannelMessageCard::class, 'createFromDiscriminatorValue'])),
            'channelId' => fn(ParseNode $n) => $o->setChannelId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getStringValue()),
            'draftedByProfileId' => fn(ParseNode $n) => $o->setDraftedByProfileId($n->getStringValue()),
            'editedAt' => fn(ParseNode $n) => $o->setEditedAt($n->getStringValue()),
            'entityMentions' => fn(ParseNode $n) => $o->setEntityMentions($n->getCollectionOfObjectValues([ChannelMessageEntityMentionRef::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastReplyAt' => fn(ParseNode $n) => $o->setLastReplyAt($n->getStringValue()),
            'mentions' => fn(ParseNode $n) => $o->setMentions($n->getCollectionOfObjectValues([ChannelMessageMentionRef::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentMessageId' => fn(ParseNode $n) => $o->setParentMessageId($n->getStringValue()),
            'reactions' => fn(ParseNode $n) => $o->setReactions($n->getCollectionOfObjectValues([ChannelMessageReactionGroup::class, 'createFromDiscriminatorValue'])),
            'reasoningSummary' => fn(ParseNode $n) => $o->setReasoningSummary($n->getStringValue()),
            'replyCount' => fn(ParseNode $n) => $o->setReplyCount($n->getFloatValue()),
            'replyTo' => fn(ParseNode $n) => $o->setReplyTo($n->getObjectValue([ChannelMessageReplyTo::class, 'createFromDiscriminatorValue'])),
            'rootMessageId' => fn(ParseNode $n) => $o->setRootMessageId($n->getStringValue()),
            'turn' => fn(ParseNode $n) => $o->setTurn($n->getObjectValue([ChannelMessageTurnSummary::class, 'createFromDiscriminatorValue'])),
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
     * Gets the lastReplyAt property value. ISO timestamp
     * @return string|null
    */
    public function getLastReplyAt(): ?string {
        return $this->lastReplyAt;
    }

    /**
     * Gets the mentions property value. The mentions property
     * @return array<ChannelMessageMentionRef>|null
    */
    public function getMentions(): ?array {
        return $this->mentions;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentMessageId property value. The parentMessageId property
     * @return string|null
    */
    public function getParentMessageId(): ?string {
        return $this->parentMessageId;
    }

    /**
     * Gets the reactions property value. The reactions property
     * @return array<ChannelMessageReactionGroup>|null
    */
    public function getReactions(): ?array {
        return $this->reactions;
    }

    /**
     * Gets the reasoningSummary property value. The reasoningSummary property
     * @return string|null
    */
    public function getReasoningSummary(): ?string {
        return $this->reasoningSummary;
    }

    /**
     * Gets the replyCount property value. The replyCount property
     * @return float|null
    */
    public function getReplyCount(): ?float {
        return $this->replyCount;
    }

    /**
     * Gets the replyTo property value. The earlier message this one quotes (ADR 0534); distinct from the thread fields.
     * @return ChannelMessageReplyTo|null
    */
    public function getReplyTo(): ?ChannelMessageReplyTo {
        return $this->replyTo;
    }

    /**
     * Gets the rootMessageId property value. The rootMessageId property
     * @return string|null
    */
    public function getRootMessageId(): ?string {
        return $this->rootMessageId;
    }

    /**
     * Gets the turn property value. How an agent's turn ended (ADR 0415 decision 2); only on agent-authored replies and notices.
     * @return ChannelMessageTurnSummary|null
    */
    public function getTurn(): ?ChannelMessageTurnSummary {
        return $this->turn;
    }

    /**
     * Gets the updatedAt property value. ISO timestamp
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
        $writer->writeCollectionOfPrimitiveValues('answeredBlocks', $this->getAnsweredBlocks());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('authorName', $this->getAuthorName());
        $writer->writeObjectValue('authorRef', $this->getAuthorRef());
        $writer->writeCollectionOfObjectValues('blocks', $this->getBlocks());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeObjectValue('card', $this->getCard());
        $writer->writeStringValue('channelId', $this->getChannelId());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('draftedByProfileId', $this->getDraftedByProfileId());
        $writer->writeStringValue('editedAt', $this->getEditedAt());
        $writer->writeCollectionOfObjectValues('entityMentions', $this->getEntityMentions());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastReplyAt', $this->getLastReplyAt());
        $writer->writeCollectionOfObjectValues('mentions', $this->getMentions());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('parentMessageId', $this->getParentMessageId());
        $writer->writeCollectionOfObjectValues('reactions', $this->getReactions());
        $writer->writeStringValue('reasoningSummary', $this->getReasoningSummary());
        $writer->writeFloatValue('replyCount', $this->getReplyCount());
        $writer->writeObjectValue('replyTo', $this->getReplyTo());
        $writer->writeStringValue('rootMessageId', $this->getRootMessageId());
        $writer->writeObjectValue('turn', $this->getTurn());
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
     * Sets the answeredBlocks property value. The positions in `blocks` of the forms a person has sent (ADR 0608 decision 2)
     * @param array<float>|null $value Value to set for the answeredBlocks property.
    */
    public function setAnsweredBlocks(?array $value): void {
        $this->answeredBlocks = $value;
    }

    /**
     * Sets the attachments property value. The attachments property
     * @param array<ChannelMessageAttachmentRef>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the authorName property value. The author's name when the author is not a room member (an agent added to a meeting's voice)
     * @param string|null $value Value to set for the authorName property.
    */
    public function setAuthorName(?string $value): void {
        $this->authorName = $value;
    }

    /**
     * Sets the authorRef property value. The authorRef property
     * @param ChannelMessageAuthor|null $value Value to set for the authorRef property.
    */
    public function setAuthorRef(?ChannelMessageAuthor $value): void {
        $this->authorRef = $value;
    }

    /**
     * Sets the blocks property value. Room-safe blocks on an agent's reply (ADR 0415 decision 1); the body may be empty when present.
     * @param array<ChannelMessageBlockItem>|null $value Value to set for the blocks property.
    */
    public function setBlocks(?array $value): void {
        $this->blocks = $value;
    }

    /**
     * Sets the body property value. The body property
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the card property value. Structured status card (AI call, ADR 0288 decision 5); present only on assistant-authored card messages.
     * @param ChannelMessageCard|null $value Value to set for the card property.
    */
    public function setCard(?ChannelMessageCard $value): void {
        $this->card = $value;
    }

    /**
     * Sets the channelId property value. The channelId property
     * @param string|null $value Value to set for the channelId property.
    */
    public function setChannelId(?string $value): void {
        $this->channelId = $value;
    }

    /**
     * Sets the createdAt property value. ISO timestamp
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deletedAt property value. ISO timestamp
     * @param string|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?string $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the draftedByProfileId property value. The agent that drafted a message the author approved and sent as their own
     * @param string|null $value Value to set for the draftedByProfileId property.
    */
    public function setDraftedByProfileId(?string $value): void {
        $this->draftedByProfileId = $value;
    }

    /**
     * Sets the editedAt property value. ISO timestamp
     * @param string|null $value Value to set for the editedAt property.
    */
    public function setEditedAt(?string $value): void {
        $this->editedAt = $value;
    }

    /**
     * Sets the entityMentions property value. CRM records this message is about (ADR 0294).
     * @param array<ChannelMessageEntityMentionRef>|null $value Value to set for the entityMentions property.
    */
    public function setEntityMentions(?array $value): void {
        $this->entityMentions = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastReplyAt property value. ISO timestamp
     * @param string|null $value Value to set for the lastReplyAt property.
    */
    public function setLastReplyAt(?string $value): void {
        $this->lastReplyAt = $value;
    }

    /**
     * Sets the mentions property value. The mentions property
     * @param array<ChannelMessageMentionRef>|null $value Value to set for the mentions property.
    */
    public function setMentions(?array $value): void {
        $this->mentions = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentMessageId property value. The parentMessageId property
     * @param string|null $value Value to set for the parentMessageId property.
    */
    public function setParentMessageId(?string $value): void {
        $this->parentMessageId = $value;
    }

    /**
     * Sets the reactions property value. The reactions property
     * @param array<ChannelMessageReactionGroup>|null $value Value to set for the reactions property.
    */
    public function setReactions(?array $value): void {
        $this->reactions = $value;
    }

    /**
     * Sets the reasoningSummary property value. The reasoningSummary property
     * @param string|null $value Value to set for the reasoningSummary property.
    */
    public function setReasoningSummary(?string $value): void {
        $this->reasoningSummary = $value;
    }

    /**
     * Sets the replyCount property value. The replyCount property
     * @param float|null $value Value to set for the replyCount property.
    */
    public function setReplyCount(?float $value): void {
        $this->replyCount = $value;
    }

    /**
     * Sets the replyTo property value. The earlier message this one quotes (ADR 0534); distinct from the thread fields.
     * @param ChannelMessageReplyTo|null $value Value to set for the replyTo property.
    */
    public function setReplyTo(?ChannelMessageReplyTo $value): void {
        $this->replyTo = $value;
    }

    /**
     * Sets the rootMessageId property value. The rootMessageId property
     * @param string|null $value Value to set for the rootMessageId property.
    */
    public function setRootMessageId(?string $value): void {
        $this->rootMessageId = $value;
    }

    /**
     * Sets the turn property value. How an agent's turn ended (ADR 0415 decision 2); only on agent-authored replies and notices.
     * @param ChannelMessageTurnSummary|null $value Value to set for the turn property.
    */
    public function setTurn(?ChannelMessageTurnSummary $value): void {
        $this->turn = $value;
    }

    /**
     * Sets the updatedAt property value. ISO timestamp
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
