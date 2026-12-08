<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMember implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ChannelMemberAgentTriggerConfig|null $agentConfig Set only on assistant_profile memberships (ADR-0196)
    */
    private ?ChannelMemberAgentTriggerConfig $agentConfig = null;
    
    /**
     * @var string|null $channelId The channelId property
    */
    private ?string $channelId = null;
    
    /**
     * @var bool|null $conferenceActive Whether this membership may participate in a live conference chat. False memberships retain historical read access for authenticated users.
    */
    private ?bool $conferenceActive = null;
    
    /**
     * @var string|null $displayName Display name of the referenced member
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $email Email of the referenced user
    */
    private ?string $email = null;
    
    /**
     * @var string|null $historyClearedAt ISO timestamp. Messages at or before this are hidden from this member only.
    */
    private ?string $historyClearedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastReadMessageId The lastReadMessageId property
    */
    private ?string $lastReadMessageId = null;
    
    /**
     * @var string|null $memberId The memberId property
    */
    private ?string $memberId = null;
    
    /**
     * @var ChannelMember_memberKind|null $memberKind The memberKind property
    */
    private ?ChannelMember_memberKind $memberKind = null;
    
    /**
     * @var string|null $mutedUntil ISO timestamp
    */
    private ?string $mutedUntil = null;
    
    /**
     * @var ChannelMember_notificationLevel|null $notificationLevel The notificationLevel property
    */
    private ?ChannelMember_notificationLevel $notificationLevel = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $ownerUserId The person whose access the agent acts with in this room: whoever added it (ADR 0413). Set only on assistant_profile memberships.
    */
    private ?string $ownerUserId = null;
    
    /**
     * @var bool|null $pinned The pinned property
    */
    private ?bool $pinned = null;
    
    /**
     * @var ChannelMember_role|null $role The role property
    */
    private ?ChannelMember_role $role = null;
    
    /**
     * Instantiates a new ChannelMember and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMember
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMember {
        return new ChannelMember();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentConfig property value. Set only on assistant_profile memberships (ADR-0196)
     * @return ChannelMemberAgentTriggerConfig|null
    */
    public function getAgentConfig(): ?ChannelMemberAgentTriggerConfig {
        return $this->agentConfig;
    }

    /**
     * Gets the channelId property value. The channelId property
     * @return string|null
    */
    public function getChannelId(): ?string {
        return $this->channelId;
    }

    /**
     * Gets the conferenceActive property value. Whether this membership may participate in a live conference chat. False memberships retain historical read access for authenticated users.
     * @return bool|null
    */
    public function getConferenceActive(): ?bool {
        return $this->conferenceActive;
    }

    /**
     * Gets the displayName property value. Display name of the referenced member
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * Gets the email property value. Email of the referenced user
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentConfig' => fn(ParseNode $n) => $o->setAgentConfig($n->getObjectValue([ChannelMemberAgentTriggerConfig::class, 'createFromDiscriminatorValue'])),
            'channelId' => fn(ParseNode $n) => $o->setChannelId($n->getStringValue()),
            'conferenceActive' => fn(ParseNode $n) => $o->setConferenceActive($n->getBooleanValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'historyClearedAt' => fn(ParseNode $n) => $o->setHistoryClearedAt($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastReadMessageId' => fn(ParseNode $n) => $o->setLastReadMessageId($n->getStringValue()),
            'memberId' => fn(ParseNode $n) => $o->setMemberId($n->getStringValue()),
            'memberKind' => fn(ParseNode $n) => $o->setMemberKind($n->getEnumValue(ChannelMember_memberKind::class)),
            'mutedUntil' => fn(ParseNode $n) => $o->setMutedUntil($n->getStringValue()),
            'notificationLevel' => fn(ParseNode $n) => $o->setNotificationLevel($n->getEnumValue(ChannelMember_notificationLevel::class)),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getStringValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'role' => fn(ParseNode $n) => $o->setRole($n->getEnumValue(ChannelMember_role::class)),
        ];
    }

    /**
     * Gets the historyClearedAt property value. ISO timestamp. Messages at or before this are hidden from this member only.
     * @return string|null
    */
    public function getHistoryClearedAt(): ?string {
        return $this->historyClearedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastReadMessageId property value. The lastReadMessageId property
     * @return string|null
    */
    public function getLastReadMessageId(): ?string {
        return $this->lastReadMessageId;
    }

    /**
     * Gets the memberId property value. The memberId property
     * @return string|null
    */
    public function getMemberId(): ?string {
        return $this->memberId;
    }

    /**
     * Gets the memberKind property value. The memberKind property
     * @return ChannelMember_memberKind|null
    */
    public function getMemberKind(): ?ChannelMember_memberKind {
        return $this->memberKind;
    }

    /**
     * Gets the mutedUntil property value. ISO timestamp
     * @return string|null
    */
    public function getMutedUntil(): ?string {
        return $this->mutedUntil;
    }

    /**
     * Gets the notificationLevel property value. The notificationLevel property
     * @return ChannelMember_notificationLevel|null
    */
    public function getNotificationLevel(): ?ChannelMember_notificationLevel {
        return $this->notificationLevel;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the ownerUserId property value. The person whose access the agent acts with in this room: whoever added it (ADR 0413). Set only on assistant_profile memberships.
     * @return string|null
    */
    public function getOwnerUserId(): ?string {
        return $this->ownerUserId;
    }

    /**
     * Gets the pinned property value. The pinned property
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the role property value. The role property
     * @return ChannelMember_role|null
    */
    public function getRole(): ?ChannelMember_role {
        return $this->role;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('agentConfig', $this->getAgentConfig());
        $writer->writeStringValue('channelId', $this->getChannelId());
        $writer->writeBooleanValue('conferenceActive', $this->getConferenceActive());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('historyClearedAt', $this->getHistoryClearedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastReadMessageId', $this->getLastReadMessageId());
        $writer->writeStringValue('memberId', $this->getMemberId());
        $writer->writeEnumValue('memberKind', $this->getMemberKind());
        $writer->writeStringValue('mutedUntil', $this->getMutedUntil());
        $writer->writeEnumValue('notificationLevel', $this->getNotificationLevel());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeEnumValue('role', $this->getRole());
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
     * Sets the agentConfig property value. Set only on assistant_profile memberships (ADR-0196)
     * @param ChannelMemberAgentTriggerConfig|null $value Value to set for the agentConfig property.
    */
    public function setAgentConfig(?ChannelMemberAgentTriggerConfig $value): void {
        $this->agentConfig = $value;
    }

    /**
     * Sets the channelId property value. The channelId property
     * @param string|null $value Value to set for the channelId property.
    */
    public function setChannelId(?string $value): void {
        $this->channelId = $value;
    }

    /**
     * Sets the conferenceActive property value. Whether this membership may participate in a live conference chat. False memberships retain historical read access for authenticated users.
     * @param bool|null $value Value to set for the conferenceActive property.
    */
    public function setConferenceActive(?bool $value): void {
        $this->conferenceActive = $value;
    }

    /**
     * Sets the displayName property value. Display name of the referenced member
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the email property value. Email of the referenced user
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the historyClearedAt property value. ISO timestamp. Messages at or before this are hidden from this member only.
     * @param string|null $value Value to set for the historyClearedAt property.
    */
    public function setHistoryClearedAt(?string $value): void {
        $this->historyClearedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastReadMessageId property value. The lastReadMessageId property
     * @param string|null $value Value to set for the lastReadMessageId property.
    */
    public function setLastReadMessageId(?string $value): void {
        $this->lastReadMessageId = $value;
    }

    /**
     * Sets the memberId property value. The memberId property
     * @param string|null $value Value to set for the memberId property.
    */
    public function setMemberId(?string $value): void {
        $this->memberId = $value;
    }

    /**
     * Sets the memberKind property value. The memberKind property
     * @param ChannelMember_memberKind|null $value Value to set for the memberKind property.
    */
    public function setMemberKind(?ChannelMember_memberKind $value): void {
        $this->memberKind = $value;
    }

    /**
     * Sets the mutedUntil property value. ISO timestamp
     * @param string|null $value Value to set for the mutedUntil property.
    */
    public function setMutedUntil(?string $value): void {
        $this->mutedUntil = $value;
    }

    /**
     * Sets the notificationLevel property value. The notificationLevel property
     * @param ChannelMember_notificationLevel|null $value Value to set for the notificationLevel property.
    */
    public function setNotificationLevel(?ChannelMember_notificationLevel $value): void {
        $this->notificationLevel = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the ownerUserId property value. The person whose access the agent acts with in this room: whoever added it (ADR 0413). Set only on assistant_profile memberships.
     * @param string|null $value Value to set for the ownerUserId property.
    */
    public function setOwnerUserId(?string $value): void {
        $this->ownerUserId = $value;
    }

    /**
     * Sets the pinned property value. The pinned property
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the role property value. The role property
     * @param ChannelMember_role|null $value Value to set for the role property.
    */
    public function setRole(?ChannelMember_role $value): void {
        $this->role = $value;
    }

}
