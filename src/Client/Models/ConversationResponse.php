<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AgentRunProjection|null $agent The agent property
    */
    private ?AgentRunProjection $agent = null;
    
    /**
     * @var ConversationAgentHandoffResponse|null $agentHandoff The agentHandoff property
    */
    private ?ConversationAgentHandoffResponse $agentHandoff = null;
    
    /**
     * @var string|null $assignedUserId The assignedUserId property
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var bool|null $blocked True when the contact matches an org firewall rule. Computed at read time.
    */
    private ?bool $blocked = null;
    
    /**
     * @var DateTime|null $closedAt The closedAt property
    */
    private ?DateTime $closedAt = null;
    
    /**
     * @var string|null $closedByUserId The closedByUserId property
    */
    private ?string $closedByUserId = null;
    
    /**
     * @var ConversationCommentThread|null $commentThread The post a thread of public comments belongs to (ADR 0742)
    */
    private ?ConversationCommentThread $commentThread = null;
    
    /**
     * @var string|null $contactAvatarUrl Stable API path for the anchored Contact's avatar image, populated on the same read paths as the name fields. Absent when the contact has no avatar.
    */
    private ?string $contactAvatarUrl = null;
    
    /**
     * @var string|null $contactDisplayName Anchored Contact's display name. A live-chat visitor is captured as a display name and may carry no first/last name, so this is what names the thread for widget conversations.
    */
    private ?string $contactDisplayName = null;
    
    /**
     * @var string|null $contactFirstName Anchored Contact's first name.
    */
    private ?string $contactFirstName = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var string|null $contactLastName Anchored Contact's last name.
    */
    private ?string $contactLastName = null;
    
    /**
     * @var ConversationCopilot|null $copilot The copilot property
    */
    private ?ConversationCopilot $copilot = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $customerLanguage The language the live-chat customer is served in (ISO 639-1). A reply typed in another language is translated into it before it is sent.
    */
    private ?string $customerLanguage = null;
    
    /**
     * @var ConversationCustomerOrganizationSummary|null $customerOrganization The customerOrganization property
    */
    private ?ConversationCustomerOrganizationSummary $customerOrganization = null;
    
    /**
     * @var string|null $customerOrganizationId The customerOrganizationId property
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var string|null $customerPhoneE164 The customerPhoneE164 property
    */
    private ?string $customerPhoneE164 = null;
    
    /**
     * @var ConversationResponse_handoverState|null $handoverState Live-chat handover state (absent for SMS threads)
    */
    private ?ConversationResponse_handoverState $handoverState = null;
    
    /**
     * @var bool|null $hasUnread The hasUnread property
    */
    private ?bool $hasUnread = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isEmail True when the conversation is an email thread (derived; the raw email reply token is never exposed).
    */
    private ?bool $isEmail = null;
    
    /**
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var string|null $lastMessageDirection The lastMessageDirection property
    */
    private ?string $lastMessageDirection = null;
    
    /**
     * @var string|null $lastMessageId The lastMessageId property
    */
    private ?string $lastMessageId = null;
    
    /**
     * @var string|null $lastMessagePreview The lastMessagePreview property
    */
    private ?string $lastMessagePreview = null;
    
    /**
     * @var DateTime|null $lastReadAt The lastReadAt property
    */
    private ?DateTime $lastReadAt = null;
    
    /**
     * @var float|null $messageCount Total messages on the thread (all purposes and directions)
    */
    private ?float $messageCount = null;
    
    /**
     * @var string|null $messagingChannelId Messaging channel of a messaging thread (ADR 0682)
    */
    private ?string $messagingChannelId = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $orgPhoneE164 The orgPhoneE164 property
    */
    private ?string $orgPhoneE164 = null;
    
    /**
     * @var bool|null $pinned Whether the conversation is pinned to the top of the inbox (org-wide).
    */
    private ?bool $pinned = null;
    
    /**
     * @var DateTime|null $pinnedAt When the conversation was pinned. Drives the secondary sort within pinned threads.
    */
    private ?DateTime $pinnedAt = null;
    
    /**
     * @var ConversationResponse_priority|null $priority The priority property
    */
    private ?ConversationResponse_priority $priority = null;
    
    /**
     * @var string|null $refId The refId property
    */
    private ?string $refId = null;
    
    /**
     * @var ConversationResponse_refType|null $refType The refType property
    */
    private ?ConversationResponse_refType $refType = null;
    
    /**
     * @var ConversationSatisfaction|null $satisfaction The satisfaction property
    */
    private ?ConversationSatisfaction $satisfaction = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var string|null $subject The subject property
    */
    private ?string $subject = null;
    
    /**
     * @var string|null $summaryTitle The summaryTitle property
    */
    private ?string $summaryTitle = null;
    
    /**
     * @var array<ConversationTeammateQuestion>|null $teammateQuestions The teammateQuestions property
    */
    private ?array $teammateQuestions = null;
    
    /**
     * @var ConversationTicketResponse|null $ticket The ticket property
    */
    private ?ConversationTicketResponse $ticket = null;
    
    /**
     * @var ConversationResponse_ticketStatus|null $ticketStatus The ticketStatus property
    */
    private ?ConversationResponse_ticketStatus $ticketStatus = null;
    
    /**
     * @var ConversationTriage|null $triage The triage property
    */
    private ?ConversationTriage $triage = null;
    
    /**
     * @var float|null $unreadCount The unreadCount property
    */
    private ?float $unreadCount = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var ConversationResponse_visibility|null $visibility The visibility property
    */
    private ?ConversationResponse_visibility $visibility = null;
    
    /**
     * @var DateTime|null $visitorLastReadMessageAt createdAt of the newest message the visitor has read.
    */
    private ?DateTime $visitorLastReadMessageAt = null;
    
    /**
     * @var DateTime|null $visitorLastSeenAt Last time the live-chat visitor was seen viewing the thread.
    */
    private ?DateTime $visitorLastSeenAt = null;
    
    /**
     * Instantiates a new ConversationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationResponse {
        return new ConversationResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agent property value. The agent property
     * @return AgentRunProjection|null
    */
    public function getAgent(): ?AgentRunProjection {
        return $this->agent;
    }

    /**
     * Gets the agentHandoff property value. The agentHandoff property
     * @return ConversationAgentHandoffResponse|null
    */
    public function getAgentHandoff(): ?ConversationAgentHandoffResponse {
        return $this->agentHandoff;
    }

    /**
     * Gets the assignedUserId property value. The assignedUserId property
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the blocked property value. True when the contact matches an org firewall rule. Computed at read time.
     * @return bool|null
    */
    public function getBlocked(): ?bool {
        return $this->blocked;
    }

    /**
     * Gets the closedAt property value. The closedAt property
     * @return DateTime|null
    */
    public function getClosedAt(): ?DateTime {
        return $this->closedAt;
    }

    /**
     * Gets the closedByUserId property value. The closedByUserId property
     * @return string|null
    */
    public function getClosedByUserId(): ?string {
        return $this->closedByUserId;
    }

    /**
     * Gets the commentThread property value. The post a thread of public comments belongs to (ADR 0742)
     * @return ConversationCommentThread|null
    */
    public function getCommentThread(): ?ConversationCommentThread {
        return $this->commentThread;
    }

    /**
     * Gets the contactAvatarUrl property value. Stable API path for the anchored Contact's avatar image, populated on the same read paths as the name fields. Absent when the contact has no avatar.
     * @return string|null
    */
    public function getContactAvatarUrl(): ?string {
        return $this->contactAvatarUrl;
    }

    /**
     * Gets the contactDisplayName property value. Anchored Contact's display name. A live-chat visitor is captured as a display name and may carry no first/last name, so this is what names the thread for widget conversations.
     * @return string|null
    */
    public function getContactDisplayName(): ?string {
        return $this->contactDisplayName;
    }

    /**
     * Gets the contactFirstName property value. Anchored Contact's first name.
     * @return string|null
    */
    public function getContactFirstName(): ?string {
        return $this->contactFirstName;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the contactLastName property value. Anchored Contact's last name.
     * @return string|null
    */
    public function getContactLastName(): ?string {
        return $this->contactLastName;
    }

    /**
     * Gets the copilot property value. The copilot property
     * @return ConversationCopilot|null
    */
    public function getCopilot(): ?ConversationCopilot {
        return $this->copilot;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the customerLanguage property value. The language the live-chat customer is served in (ISO 639-1). A reply typed in another language is translated into it before it is sent.
     * @return string|null
    */
    public function getCustomerLanguage(): ?string {
        return $this->customerLanguage;
    }

    /**
     * Gets the customerOrganization property value. The customerOrganization property
     * @return ConversationCustomerOrganizationSummary|null
    */
    public function getCustomerOrganization(): ?ConversationCustomerOrganizationSummary {
        return $this->customerOrganization;
    }

    /**
     * Gets the customerOrganizationId property value. The customerOrganizationId property
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * Gets the customerPhoneE164 property value. The customerPhoneE164 property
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
            'agent' => fn(ParseNode $n) => $o->setAgent($n->getObjectValue([AgentRunProjection::class, 'createFromDiscriminatorValue'])),
            'agentHandoff' => fn(ParseNode $n) => $o->setAgentHandoff($n->getObjectValue([ConversationAgentHandoffResponse::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'blocked' => fn(ParseNode $n) => $o->setBlocked($n->getBooleanValue()),
            'closedAt' => fn(ParseNode $n) => $o->setClosedAt($n->getDateTimeValue()),
            'closedByUserId' => fn(ParseNode $n) => $o->setClosedByUserId($n->getStringValue()),
            'commentThread' => fn(ParseNode $n) => $o->setCommentThread($n->getObjectValue([ConversationCommentThread::class, 'createFromDiscriminatorValue'])),
            'contactAvatarUrl' => fn(ParseNode $n) => $o->setContactAvatarUrl($n->getStringValue()),
            'contactDisplayName' => fn(ParseNode $n) => $o->setContactDisplayName($n->getStringValue()),
            'contactFirstName' => fn(ParseNode $n) => $o->setContactFirstName($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'contactLastName' => fn(ParseNode $n) => $o->setContactLastName($n->getStringValue()),
            'copilot' => fn(ParseNode $n) => $o->setCopilot($n->getObjectValue([ConversationCopilot::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'customerLanguage' => fn(ParseNode $n) => $o->setCustomerLanguage($n->getStringValue()),
            'customerOrganization' => fn(ParseNode $n) => $o->setCustomerOrganization($n->getObjectValue([ConversationCustomerOrganizationSummary::class, 'createFromDiscriminatorValue'])),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'customerPhoneE164' => fn(ParseNode $n) => $o->setCustomerPhoneE164($n->getStringValue()),
            'handoverState' => fn(ParseNode $n) => $o->setHandoverState($n->getEnumValue(ConversationResponse_handoverState::class)),
            'hasUnread' => fn(ParseNode $n) => $o->setHasUnread($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isEmail' => fn(ParseNode $n) => $o->setIsEmail($n->getBooleanValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'lastMessageDirection' => fn(ParseNode $n) => $o->setLastMessageDirection($n->getStringValue()),
            'lastMessageId' => fn(ParseNode $n) => $o->setLastMessageId($n->getStringValue()),
            'lastMessagePreview' => fn(ParseNode $n) => $o->setLastMessagePreview($n->getStringValue()),
            'lastReadAt' => fn(ParseNode $n) => $o->setLastReadAt($n->getDateTimeValue()),
            'messageCount' => fn(ParseNode $n) => $o->setMessageCount($n->getFloatValue()),
            'messagingChannelId' => fn(ParseNode $n) => $o->setMessagingChannelId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'orgPhoneE164' => fn(ParseNode $n) => $o->setOrgPhoneE164($n->getStringValue()),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'pinnedAt' => fn(ParseNode $n) => $o->setPinnedAt($n->getDateTimeValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(ConversationResponse_priority::class)),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(ConversationResponse_refType::class)),
            'satisfaction' => fn(ParseNode $n) => $o->setSatisfaction($n->getObjectValue([ConversationSatisfaction::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
            'summaryTitle' => fn(ParseNode $n) => $o->setSummaryTitle($n->getStringValue()),
            'teammateQuestions' => fn(ParseNode $n) => $o->setTeammateQuestions($n->getCollectionOfObjectValues([ConversationTeammateQuestion::class, 'createFromDiscriminatorValue'])),
            'ticket' => fn(ParseNode $n) => $o->setTicket($n->getObjectValue([ConversationTicketResponse::class, 'createFromDiscriminatorValue'])),
            'ticketStatus' => fn(ParseNode $n) => $o->setTicketStatus($n->getEnumValue(ConversationResponse_ticketStatus::class)),
            'triage' => fn(ParseNode $n) => $o->setTriage($n->getObjectValue([ConversationTriage::class, 'createFromDiscriminatorValue'])),
            'unreadCount' => fn(ParseNode $n) => $o->setUnreadCount($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(ConversationResponse_visibility::class)),
            'visitorLastReadMessageAt' => fn(ParseNode $n) => $o->setVisitorLastReadMessageAt($n->getDateTimeValue()),
            'visitorLastSeenAt' => fn(ParseNode $n) => $o->setVisitorLastSeenAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the handoverState property value. Live-chat handover state (absent for SMS threads)
     * @return ConversationResponse_handoverState|null
    */
    public function getHandoverState(): ?ConversationResponse_handoverState {
        return $this->handoverState;
    }

    /**
     * Gets the hasUnread property value. The hasUnread property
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
     * Gets the isEmail property value. True when the conversation is an email thread (derived; the raw email reply token is never exposed).
     * @return bool|null
    */
    public function getIsEmail(): ?bool {
        return $this->isEmail;
    }

    /**
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessageDirection property value. The lastMessageDirection property
     * @return string|null
    */
    public function getLastMessageDirection(): ?string {
        return $this->lastMessageDirection;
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
     * Gets the lastReadAt property value. The lastReadAt property
     * @return DateTime|null
    */
    public function getLastReadAt(): ?DateTime {
        return $this->lastReadAt;
    }

    /**
     * Gets the messageCount property value. Total messages on the thread (all purposes and directions)
     * @return float|null
    */
    public function getMessageCount(): ?float {
        return $this->messageCount;
    }

    /**
     * Gets the messagingChannelId property value. Messaging channel of a messaging thread (ADR 0682)
     * @return string|null
    */
    public function getMessagingChannelId(): ?string {
        return $this->messagingChannelId;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the orgPhoneE164 property value. The orgPhoneE164 property
     * @return string|null
    */
    public function getOrgPhoneE164(): ?string {
        return $this->orgPhoneE164;
    }

    /**
     * Gets the pinned property value. Whether the conversation is pinned to the top of the inbox (org-wide).
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the pinnedAt property value. When the conversation was pinned. Drives the secondary sort within pinned threads.
     * @return DateTime|null
    */
    public function getPinnedAt(): ?DateTime {
        return $this->pinnedAt;
    }

    /**
     * Gets the priority property value. The priority property
     * @return ConversationResponse_priority|null
    */
    public function getPriority(): ?ConversationResponse_priority {
        return $this->priority;
    }

    /**
     * Gets the refId property value. The refId property
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. The refType property
     * @return ConversationResponse_refType|null
    */
    public function getRefType(): ?ConversationResponse_refType {
        return $this->refType;
    }

    /**
     * Gets the satisfaction property value. The satisfaction property
     * @return ConversationSatisfaction|null
    */
    public function getSatisfaction(): ?ConversationSatisfaction {
        return $this->satisfaction;
    }

    /**
     * Gets the status property value. The status property
     * @return string|null
    */
    public function getStatus(): ?string {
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
     * Gets the summaryTitle property value. The summaryTitle property
     * @return string|null
    */
    public function getSummaryTitle(): ?string {
        return $this->summaryTitle;
    }

    /**
     * Gets the teammateQuestions property value. The teammateQuestions property
     * @return array<ConversationTeammateQuestion>|null
    */
    public function getTeammateQuestions(): ?array {
        return $this->teammateQuestions;
    }

    /**
     * Gets the ticket property value. The ticket property
     * @return ConversationTicketResponse|null
    */
    public function getTicket(): ?ConversationTicketResponse {
        return $this->ticket;
    }

    /**
     * Gets the ticketStatus property value. The ticketStatus property
     * @return ConversationResponse_ticketStatus|null
    */
    public function getTicketStatus(): ?ConversationResponse_ticketStatus {
        return $this->ticketStatus;
    }

    /**
     * Gets the triage property value. The triage property
     * @return ConversationTriage|null
    */
    public function getTriage(): ?ConversationTriage {
        return $this->triage;
    }

    /**
     * Gets the unreadCount property value. The unreadCount property
     * @return float|null
    */
    public function getUnreadCount(): ?float {
        return $this->unreadCount;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the visibility property value. The visibility property
     * @return ConversationResponse_visibility|null
    */
    public function getVisibility(): ?ConversationResponse_visibility {
        return $this->visibility;
    }

    /**
     * Gets the visitorLastReadMessageAt property value. createdAt of the newest message the visitor has read.
     * @return DateTime|null
    */
    public function getVisitorLastReadMessageAt(): ?DateTime {
        return $this->visitorLastReadMessageAt;
    }

    /**
     * Gets the visitorLastSeenAt property value. Last time the live-chat visitor was seen viewing the thread.
     * @return DateTime|null
    */
    public function getVisitorLastSeenAt(): ?DateTime {
        return $this->visitorLastSeenAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('agent', $this->getAgent());
        $writer->writeObjectValue('agentHandoff', $this->getAgentHandoff());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeBooleanValue('blocked', $this->getBlocked());
        $writer->writeDateTimeValue('closedAt', $this->getClosedAt());
        $writer->writeStringValue('closedByUserId', $this->getClosedByUserId());
        $writer->writeObjectValue('commentThread', $this->getCommentThread());
        $writer->writeStringValue('contactAvatarUrl', $this->getContactAvatarUrl());
        $writer->writeStringValue('contactDisplayName', $this->getContactDisplayName());
        $writer->writeStringValue('contactFirstName', $this->getContactFirstName());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeStringValue('contactLastName', $this->getContactLastName());
        $writer->writeObjectValue('copilot', $this->getCopilot());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerLanguage', $this->getCustomerLanguage());
        $writer->writeObjectValue('customerOrganization', $this->getCustomerOrganization());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeStringValue('customerPhoneE164', $this->getCustomerPhoneE164());
        $writer->writeEnumValue('handoverState', $this->getHandoverState());
        $writer->writeBooleanValue('hasUnread', $this->getHasUnread());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isEmail', $this->getIsEmail());
        $writer->writeDateTimeValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeStringValue('lastMessageDirection', $this->getLastMessageDirection());
        $writer->writeStringValue('lastMessageId', $this->getLastMessageId());
        $writer->writeStringValue('lastMessagePreview', $this->getLastMessagePreview());
        $writer->writeDateTimeValue('lastReadAt', $this->getLastReadAt());
        $writer->writeFloatValue('messageCount', $this->getMessageCount());
        $writer->writeStringValue('messagingChannelId', $this->getMessagingChannelId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('orgPhoneE164', $this->getOrgPhoneE164());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeDateTimeValue('pinnedAt', $this->getPinnedAt());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeObjectValue('satisfaction', $this->getSatisfaction());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeStringValue('subject', $this->getSubject());
        $writer->writeStringValue('summaryTitle', $this->getSummaryTitle());
        $writer->writeCollectionOfObjectValues('teammateQuestions', $this->getTeammateQuestions());
        $writer->writeObjectValue('ticket', $this->getTicket());
        $writer->writeEnumValue('ticketStatus', $this->getTicketStatus());
        $writer->writeObjectValue('triage', $this->getTriage());
        $writer->writeFloatValue('unreadCount', $this->getUnreadCount());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeEnumValue('visibility', $this->getVisibility());
        $writer->writeDateTimeValue('visitorLastReadMessageAt', $this->getVisitorLastReadMessageAt());
        $writer->writeDateTimeValue('visitorLastSeenAt', $this->getVisitorLastSeenAt());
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
     * Sets the agent property value. The agent property
     * @param AgentRunProjection|null $value Value to set for the agent property.
    */
    public function setAgent(?AgentRunProjection $value): void {
        $this->agent = $value;
    }

    /**
     * Sets the agentHandoff property value. The agentHandoff property
     * @param ConversationAgentHandoffResponse|null $value Value to set for the agentHandoff property.
    */
    public function setAgentHandoff(?ConversationAgentHandoffResponse $value): void {
        $this->agentHandoff = $value;
    }

    /**
     * Sets the assignedUserId property value. The assignedUserId property
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the blocked property value. True when the contact matches an org firewall rule. Computed at read time.
     * @param bool|null $value Value to set for the blocked property.
    */
    public function setBlocked(?bool $value): void {
        $this->blocked = $value;
    }

    /**
     * Sets the closedAt property value. The closedAt property
     * @param DateTime|null $value Value to set for the closedAt property.
    */
    public function setClosedAt(?DateTime $value): void {
        $this->closedAt = $value;
    }

    /**
     * Sets the closedByUserId property value. The closedByUserId property
     * @param string|null $value Value to set for the closedByUserId property.
    */
    public function setClosedByUserId(?string $value): void {
        $this->closedByUserId = $value;
    }

    /**
     * Sets the commentThread property value. The post a thread of public comments belongs to (ADR 0742)
     * @param ConversationCommentThread|null $value Value to set for the commentThread property.
    */
    public function setCommentThread(?ConversationCommentThread $value): void {
        $this->commentThread = $value;
    }

    /**
     * Sets the contactAvatarUrl property value. Stable API path for the anchored Contact's avatar image, populated on the same read paths as the name fields. Absent when the contact has no avatar.
     * @param string|null $value Value to set for the contactAvatarUrl property.
    */
    public function setContactAvatarUrl(?string $value): void {
        $this->contactAvatarUrl = $value;
    }

    /**
     * Sets the contactDisplayName property value. Anchored Contact's display name. A live-chat visitor is captured as a display name and may carry no first/last name, so this is what names the thread for widget conversations.
     * @param string|null $value Value to set for the contactDisplayName property.
    */
    public function setContactDisplayName(?string $value): void {
        $this->contactDisplayName = $value;
    }

    /**
     * Sets the contactFirstName property value. Anchored Contact's first name.
     * @param string|null $value Value to set for the contactFirstName property.
    */
    public function setContactFirstName(?string $value): void {
        $this->contactFirstName = $value;
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the contactLastName property value. Anchored Contact's last name.
     * @param string|null $value Value to set for the contactLastName property.
    */
    public function setContactLastName(?string $value): void {
        $this->contactLastName = $value;
    }

    /**
     * Sets the copilot property value. The copilot property
     * @param ConversationCopilot|null $value Value to set for the copilot property.
    */
    public function setCopilot(?ConversationCopilot $value): void {
        $this->copilot = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerLanguage property value. The language the live-chat customer is served in (ISO 639-1). A reply typed in another language is translated into it before it is sent.
     * @param string|null $value Value to set for the customerLanguage property.
    */
    public function setCustomerLanguage(?string $value): void {
        $this->customerLanguage = $value;
    }

    /**
     * Sets the customerOrganization property value. The customerOrganization property
     * @param ConversationCustomerOrganizationSummary|null $value Value to set for the customerOrganization property.
    */
    public function setCustomerOrganization(?ConversationCustomerOrganizationSummary $value): void {
        $this->customerOrganization = $value;
    }

    /**
     * Sets the customerOrganizationId property value. The customerOrganizationId property
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the customerPhoneE164 property value. The customerPhoneE164 property
     * @param string|null $value Value to set for the customerPhoneE164 property.
    */
    public function setCustomerPhoneE164(?string $value): void {
        $this->customerPhoneE164 = $value;
    }

    /**
     * Sets the handoverState property value. Live-chat handover state (absent for SMS threads)
     * @param ConversationResponse_handoverState|null $value Value to set for the handoverState property.
    */
    public function setHandoverState(?ConversationResponse_handoverState $value): void {
        $this->handoverState = $value;
    }

    /**
     * Sets the hasUnread property value. The hasUnread property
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
     * Sets the isEmail property value. True when the conversation is an email thread (derived; the raw email reply token is never exposed).
     * @param bool|null $value Value to set for the isEmail property.
    */
    public function setIsEmail(?bool $value): void {
        $this->isEmail = $value;
    }

    /**
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessageDirection property value. The lastMessageDirection property
     * @param string|null $value Value to set for the lastMessageDirection property.
    */
    public function setLastMessageDirection(?string $value): void {
        $this->lastMessageDirection = $value;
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
     * Sets the lastReadAt property value. The lastReadAt property
     * @param DateTime|null $value Value to set for the lastReadAt property.
    */
    public function setLastReadAt(?DateTime $value): void {
        $this->lastReadAt = $value;
    }

    /**
     * Sets the messageCount property value. Total messages on the thread (all purposes and directions)
     * @param float|null $value Value to set for the messageCount property.
    */
    public function setMessageCount(?float $value): void {
        $this->messageCount = $value;
    }

    /**
     * Sets the messagingChannelId property value. Messaging channel of a messaging thread (ADR 0682)
     * @param string|null $value Value to set for the messagingChannelId property.
    */
    public function setMessagingChannelId(?string $value): void {
        $this->messagingChannelId = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the orgPhoneE164 property value. The orgPhoneE164 property
     * @param string|null $value Value to set for the orgPhoneE164 property.
    */
    public function setOrgPhoneE164(?string $value): void {
        $this->orgPhoneE164 = $value;
    }

    /**
     * Sets the pinned property value. Whether the conversation is pinned to the top of the inbox (org-wide).
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the pinnedAt property value. When the conversation was pinned. Drives the secondary sort within pinned threads.
     * @param DateTime|null $value Value to set for the pinnedAt property.
    */
    public function setPinnedAt(?DateTime $value): void {
        $this->pinnedAt = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param ConversationResponse_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?ConversationResponse_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the refId property value. The refId property
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. The refType property
     * @param ConversationResponse_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?ConversationResponse_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the satisfaction property value. The satisfaction property
     * @param ConversationSatisfaction|null $value Value to set for the satisfaction property.
    */
    public function setSatisfaction(?ConversationSatisfaction $value): void {
        $this->satisfaction = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subject property value. The subject property
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

    /**
     * Sets the summaryTitle property value. The summaryTitle property
     * @param string|null $value Value to set for the summaryTitle property.
    */
    public function setSummaryTitle(?string $value): void {
        $this->summaryTitle = $value;
    }

    /**
     * Sets the teammateQuestions property value. The teammateQuestions property
     * @param array<ConversationTeammateQuestion>|null $value Value to set for the teammateQuestions property.
    */
    public function setTeammateQuestions(?array $value): void {
        $this->teammateQuestions = $value;
    }

    /**
     * Sets the ticket property value. The ticket property
     * @param ConversationTicketResponse|null $value Value to set for the ticket property.
    */
    public function setTicket(?ConversationTicketResponse $value): void {
        $this->ticket = $value;
    }

    /**
     * Sets the ticketStatus property value. The ticketStatus property
     * @param ConversationResponse_ticketStatus|null $value Value to set for the ticketStatus property.
    */
    public function setTicketStatus(?ConversationResponse_ticketStatus $value): void {
        $this->ticketStatus = $value;
    }

    /**
     * Sets the triage property value. The triage property
     * @param ConversationTriage|null $value Value to set for the triage property.
    */
    public function setTriage(?ConversationTriage $value): void {
        $this->triage = $value;
    }

    /**
     * Sets the unreadCount property value. The unreadCount property
     * @param float|null $value Value to set for the unreadCount property.
    */
    public function setUnreadCount(?float $value): void {
        $this->unreadCount = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the visibility property value. The visibility property
     * @param ConversationResponse_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?ConversationResponse_visibility $value): void {
        $this->visibility = $value;
    }

    /**
     * Sets the visitorLastReadMessageAt property value. createdAt of the newest message the visitor has read.
     * @param DateTime|null $value Value to set for the visitorLastReadMessageAt property.
    */
    public function setVisitorLastReadMessageAt(?DateTime $value): void {
        $this->visitorLastReadMessageAt = $value;
    }

    /**
     * Sets the visitorLastSeenAt property value. Last time the live-chat visitor was seen viewing the thread.
     * @param DateTime|null $value Value to set for the visitorLastSeenAt property.
    */
    public function setVisitorLastSeenAt(?DateTime $value): void {
        $this->visitorLastSeenAt = $value;
    }

}
