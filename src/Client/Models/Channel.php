<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Channel implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ChannelAgentPolicyResponse|null $agentPolicy How agents may address agents in this room and how many turns they may take (ADR 0416 decision 1). A room owner changes it.
    */
    private ?ChannelAgentPolicyResponse $agentPolicy = null;
    
    /**
     * @var string|null $conferenceBreakoutRoomId Breakout room id when purpose is conference_breakout. Absent on the main conference channel.
    */
    private ?string $conferenceBreakoutRoomId = null;
    
    /**
     * @var string|null $conferenceRef The conferenceRef property
    */
    private ?string $conferenceRef = null;
    
    /**
     * @var Channel_conferenceStatus|null $conferenceStatus The conferenceStatus property
    */
    private ?Channel_conferenceStatus $conferenceStatus = null;
    
    /**
     * @var string|null $createdAt ISO timestamp
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdByUserId The createdByUserId property
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var ChannelDirectPeer|null $directPeer The other participant of a direct channel, from the caller’s point of view. Set only on `type: direct`. Lets a list row name the DM and draw the peer’s presence dot without one member request per row.
    */
    private ?ChannelDirectPeer $directPeer = null;
    
    /**
     * @var string|null $homeOrganizationId The homeOrganizationId property
    */
    private ?string $homeOrganizationId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastMessageAt ISO timestamp
    */
    private ?string $lastMessageAt = null;
    
    /**
     * @var string|null $lastMessageId The lastMessageId property
    */
    private ?string $lastMessageId = null;
    
    /**
     * @var string|null $lastMessagePreview The lastMessagePreview property
    */
    private ?string $lastMessagePreview = null;
    
    /**
     * @var ChannelMember|null $myMembership The caller's own membership row, when they are a member
    */
    private ?ChannelMember $myMembership = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var Channel_purpose|null $purpose The purpose property
    */
    private ?Channel_purpose $purpose = null;
    
    /**
     * @var string|null $topic The topic property
    */
    private ?string $topic = null;
    
    /**
     * @var Channel_type|null $type The type property
    */
    private ?Channel_type $type = null;
    
    /**
     * @var float|null $unreadCount Unread message count for the caller
    */
    private ?float $unreadCount = null;
    
    /**
     * @var string|null $updatedAt ISO timestamp
    */
    private ?string $updatedAt = null;
    
    /**
     * @var Channel_visibility|null $visibility The visibility property
    */
    private ?Channel_visibility $visibility = null;
    
    /**
     * Instantiates a new Channel and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Channel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Channel {
        return new Channel();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentPolicy property value. How agents may address agents in this room and how many turns they may take (ADR 0416 decision 1). A room owner changes it.
     * @return ChannelAgentPolicyResponse|null
    */
    public function getAgentPolicy(): ?ChannelAgentPolicyResponse {
        return $this->agentPolicy;
    }

    /**
     * Gets the conferenceBreakoutRoomId property value. Breakout room id when purpose is conference_breakout. Absent on the main conference channel.
     * @return string|null
    */
    public function getConferenceBreakoutRoomId(): ?string {
        return $this->conferenceBreakoutRoomId;
    }

    /**
     * Gets the conferenceRef property value. The conferenceRef property
     * @return string|null
    */
    public function getConferenceRef(): ?string {
        return $this->conferenceRef;
    }

    /**
     * Gets the conferenceStatus property value. The conferenceStatus property
     * @return Channel_conferenceStatus|null
    */
    public function getConferenceStatus(): ?Channel_conferenceStatus {
        return $this->conferenceStatus;
    }

    /**
     * Gets the createdAt property value. ISO timestamp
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
     * Gets the directPeer property value. The other participant of a direct channel, from the caller’s point of view. Set only on `type: direct`. Lets a list row name the DM and draw the peer’s presence dot without one member request per row.
     * @return ChannelDirectPeer|null
    */
    public function getDirectPeer(): ?ChannelDirectPeer {
        return $this->directPeer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentPolicy' => fn(ParseNode $n) => $o->setAgentPolicy($n->getObjectValue([ChannelAgentPolicyResponse::class, 'createFromDiscriminatorValue'])),
            'conferenceBreakoutRoomId' => fn(ParseNode $n) => $o->setConferenceBreakoutRoomId($n->getStringValue()),
            'conferenceRef' => fn(ParseNode $n) => $o->setConferenceRef($n->getStringValue()),
            'conferenceStatus' => fn(ParseNode $n) => $o->setConferenceStatus($n->getEnumValue(Channel_conferenceStatus::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'directPeer' => fn(ParseNode $n) => $o->setDirectPeer($n->getObjectValue([ChannelDirectPeer::class, 'createFromDiscriminatorValue'])),
            'homeOrganizationId' => fn(ParseNode $n) => $o->setHomeOrganizationId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getStringValue()),
            'lastMessageId' => fn(ParseNode $n) => $o->setLastMessageId($n->getStringValue()),
            'lastMessagePreview' => fn(ParseNode $n) => $o->setLastMessagePreview($n->getStringValue()),
            'myMembership' => fn(ParseNode $n) => $o->setMyMembership($n->getObjectValue([ChannelMember::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getEnumValue(Channel_purpose::class)),
            'topic' => fn(ParseNode $n) => $o->setTopic($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(Channel_type::class)),
            'unreadCount' => fn(ParseNode $n) => $o->setUnreadCount($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(Channel_visibility::class)),
        ];
    }

    /**
     * Gets the homeOrganizationId property value. The homeOrganizationId property
     * @return string|null
    */
    public function getHomeOrganizationId(): ?string {
        return $this->homeOrganizationId;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastMessageAt property value. ISO timestamp
     * @return string|null
    */
    public function getLastMessageAt(): ?string {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessageId property value. The lastMessageId property
     * @return string|null
    */
    public function getLastMessageId(): ?string {
        return $this->lastMessageId;
    }

    /**
     * Gets the lastMessagePreview property value. The lastMessagePreview property
     * @return string|null
    */
    public function getLastMessagePreview(): ?string {
        return $this->lastMessagePreview;
    }

    /**
     * Gets the myMembership property value. The caller's own membership row, when they are a member
     * @return ChannelMember|null
    */
    public function getMyMembership(): ?ChannelMember {
        return $this->myMembership;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the purpose property value. The purpose property
     * @return Channel_purpose|null
    */
    public function getPurpose(): ?Channel_purpose {
        return $this->purpose;
    }

    /**
     * Gets the topic property value. The topic property
     * @return string|null
    */
    public function getTopic(): ?string {
        return $this->topic;
    }

    /**
     * Gets the type property value. The type property
     * @return Channel_type|null
    */
    public function getType(): ?Channel_type {
        return $this->type;
    }

    /**
     * Gets the unreadCount property value. Unread message count for the caller
     * @return float|null
    */
    public function getUnreadCount(): ?float {
        return $this->unreadCount;
    }

    /**
     * Gets the updatedAt property value. ISO timestamp
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the visibility property value. The visibility property
     * @return Channel_visibility|null
    */
    public function getVisibility(): ?Channel_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('agentPolicy', $this->getAgentPolicy());
        $writer->writeStringValue('conferenceBreakoutRoomId', $this->getConferenceBreakoutRoomId());
        $writer->writeStringValue('conferenceRef', $this->getConferenceRef());
        $writer->writeEnumValue('conferenceStatus', $this->getConferenceStatus());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeObjectValue('directPeer', $this->getDirectPeer());
        $writer->writeStringValue('homeOrganizationId', $this->getHomeOrganizationId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeStringValue('lastMessageId', $this->getLastMessageId());
        $writer->writeStringValue('lastMessagePreview', $this->getLastMessagePreview());
        $writer->writeObjectValue('myMembership', $this->getMyMembership());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('purpose', $this->getPurpose());
        $writer->writeStringValue('topic', $this->getTopic());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeFloatValue('unreadCount', $this->getUnreadCount());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeEnumValue('visibility', $this->getVisibility());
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
     * Sets the agentPolicy property value. How agents may address agents in this room and how many turns they may take (ADR 0416 decision 1). A room owner changes it.
     * @param ChannelAgentPolicyResponse|null $value Value to set for the agentPolicy property.
    */
    public function setAgentPolicy(?ChannelAgentPolicyResponse $value): void {
        $this->agentPolicy = $value;
    }

    /**
     * Sets the conferenceBreakoutRoomId property value. Breakout room id when purpose is conference_breakout. Absent on the main conference channel.
     * @param string|null $value Value to set for the conferenceBreakoutRoomId property.
    */
    public function setConferenceBreakoutRoomId(?string $value): void {
        $this->conferenceBreakoutRoomId = $value;
    }

    /**
     * Sets the conferenceRef property value. The conferenceRef property
     * @param string|null $value Value to set for the conferenceRef property.
    */
    public function setConferenceRef(?string $value): void {
        $this->conferenceRef = $value;
    }

    /**
     * Sets the conferenceStatus property value. The conferenceStatus property
     * @param Channel_conferenceStatus|null $value Value to set for the conferenceStatus property.
    */
    public function setConferenceStatus(?Channel_conferenceStatus $value): void {
        $this->conferenceStatus = $value;
    }

    /**
     * Sets the createdAt property value. ISO timestamp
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
     * Sets the directPeer property value. The other participant of a direct channel, from the caller’s point of view. Set only on `type: direct`. Lets a list row name the DM and draw the peer’s presence dot without one member request per row.
     * @param ChannelDirectPeer|null $value Value to set for the directPeer property.
    */
    public function setDirectPeer(?ChannelDirectPeer $value): void {
        $this->directPeer = $value;
    }

    /**
     * Sets the homeOrganizationId property value. The homeOrganizationId property
     * @param string|null $value Value to set for the homeOrganizationId property.
    */
    public function setHomeOrganizationId(?string $value): void {
        $this->homeOrganizationId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastMessageAt property value. ISO timestamp
     * @param string|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?string $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessageId property value. The lastMessageId property
     * @param string|null $value Value to set for the lastMessageId property.
    */
    public function setLastMessageId(?string $value): void {
        $this->lastMessageId = $value;
    }

    /**
     * Sets the lastMessagePreview property value. The lastMessagePreview property
     * @param string|null $value Value to set for the lastMessagePreview property.
    */
    public function setLastMessagePreview(?string $value): void {
        $this->lastMessagePreview = $value;
    }

    /**
     * Sets the myMembership property value. The caller's own membership row, when they are a member
     * @param ChannelMember|null $value Value to set for the myMembership property.
    */
    public function setMyMembership(?ChannelMember $value): void {
        $this->myMembership = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the purpose property value. The purpose property
     * @param Channel_purpose|null $value Value to set for the purpose property.
    */
    public function setPurpose(?Channel_purpose $value): void {
        $this->purpose = $value;
    }

    /**
     * Sets the topic property value. The topic property
     * @param string|null $value Value to set for the topic property.
    */
    public function setTopic(?string $value): void {
        $this->topic = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param Channel_type|null $value Value to set for the type property.
    */
    public function setType(?Channel_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the unreadCount property value. Unread message count for the caller
     * @param float|null $value Value to set for the unreadCount property.
    */
    public function setUnreadCount(?float $value): void {
        $this->unreadCount = $value;
    }

    /**
     * Sets the updatedAt property value. ISO timestamp
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the visibility property value. The visibility property
     * @param Channel_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?Channel_visibility $value): void {
        $this->visibility = $value;
    }

}
