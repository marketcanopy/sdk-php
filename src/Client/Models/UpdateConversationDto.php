<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UpdateConversationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assignedUserId Assignee user id, or null to clear
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var string|null $customerOrganizationId Linked customer organization id, or null to clear
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var UpdateConversationDto_priority|null $priority Inbox triage level
    */
    private ?UpdateConversationDto_priority $priority = null;
    
    /**
     * @var string|null $subject Conversation subject (persists across replies)
    */
    private ?string $subject = null;
    
    /**
     * @var array<string>|null $tags Replace ticket tags
    */
    private ?array $tags = null;
    
    /**
     * @var UpdateConversationDto_ticketStatus|null $ticketStatus The ticketStatus property
    */
    private ?UpdateConversationDto_ticketStatus $ticketStatus = null;
    
    /**
     * @var UpdateConversationDto_type|null $type The type property
    */
    private ?UpdateConversationDto_type $type = null;
    
    /**
     * @var UpdateConversationDto_visibility|null $visibility Who reads the thread: private (its assignee, and admins) or team (everyone with the channel)
    */
    private ?UpdateConversationDto_visibility $visibility = null;
    
    /**
     * Instantiates a new UpdateConversationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateConversationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateConversationDto {
        return new UpdateConversationDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedUserId property value. Assignee user id, or null to clear
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the customerOrganizationId property value. Linked customer organization id, or null to clear
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(UpdateConversationDto_priority::class)),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'ticketStatus' => fn(ParseNode $n) => $o->setTicketStatus($n->getEnumValue(UpdateConversationDto_ticketStatus::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(UpdateConversationDto_type::class)),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(UpdateConversationDto_visibility::class)),
        ];
    }

    /**
     * Gets the priority property value. Inbox triage level
     * @return UpdateConversationDto_priority|null
    */
    public function getPriority(): ?UpdateConversationDto_priority {
        return $this->priority;
    }

    /**
     * Gets the subject property value. Conversation subject (persists across replies)
     * @return string|null
    */
    public function getSubject(): ?string {
        return $this->subject;
    }

    /**
     * Gets the tags property value. Replace ticket tags
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the ticketStatus property value. The ticketStatus property
     * @return UpdateConversationDto_ticketStatus|null
    */
    public function getTicketStatus(): ?UpdateConversationDto_ticketStatus {
        return $this->ticketStatus;
    }

    /**
     * Gets the type property value. The type property
     * @return UpdateConversationDto_type|null
    */
    public function getType(): ?UpdateConversationDto_type {
        return $this->type;
    }

    /**
     * Gets the visibility property value. Who reads the thread: private (its assignee, and admins) or team (everyone with the channel)
     * @return UpdateConversationDto_visibility|null
    */
    public function getVisibility(): ?UpdateConversationDto_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeStringValue('subject', $this->getSubject());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeEnumValue('ticketStatus', $this->getTicketStatus());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the assignedUserId property value. Assignee user id, or null to clear
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the customerOrganizationId property value. Linked customer organization id, or null to clear
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the priority property value. Inbox triage level
     * @param UpdateConversationDto_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?UpdateConversationDto_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the subject property value. Conversation subject (persists across replies)
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

    /**
     * Sets the tags property value. Replace ticket tags
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the ticketStatus property value. The ticketStatus property
     * @param UpdateConversationDto_ticketStatus|null $value Value to set for the ticketStatus property.
    */
    public function setTicketStatus(?UpdateConversationDto_ticketStatus $value): void {
        $this->ticketStatus = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param UpdateConversationDto_type|null $value Value to set for the type property.
    */
    public function setType(?UpdateConversationDto_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the visibility property value. Who reads the thread: private (its assignee, and admins) or team (everyone with the channel)
     * @param UpdateConversationDto_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?UpdateConversationDto_visibility $value): void {
        $this->visibility = $value;
    }

}
