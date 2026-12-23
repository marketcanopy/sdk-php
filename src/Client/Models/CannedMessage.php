<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CannedMessage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var CannedMessageActions|null $actions Ticket changes made in the same click (a macro). Absent on a plain text message.
    */
    private ?CannedMessageActions $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt When this record was archived
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this record
    */
    private ?string $archivedBy = null;
    
    /**
     * @var string|null $body Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim and filled in when the message is used on a conversation. Empty on a macro that only changes the ticket.
    */
    private ?string $body = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label Human-friendly title shown in the picker
    */
    private ?string $label = null;
    
    /**
     * @var string|null $organizationId Owning organization ID
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $shortcut Short slash trigger used for inline autocomplete (lowercase, no spaces). Stored without the leading slash.
    */
    private ?string $shortcut = null;
    
    /**
     * @var CannedMessage_status|null $status The status property
    */
    private ?CannedMessage_status $status = null;
    
    /**
     * @var array<CannedMessage_types>|null $types Features this canned message applies to
    */
    private ?array $types = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new CannedMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new CannedMessage_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CannedMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CannedMessage {
        return new CannedMessage();
    }

    /**
     * Gets the actions property value. Ticket changes made in the same click (a macro). Absent on a plain text message.
     * @return CannedMessageActions|null
    */
    public function getActions(): ?CannedMessageActions {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. When this record was archived
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this record
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
    }

    /**
     * Gets the body property value. Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim and filled in when the message is used on a conversation. Empty on a macro that only changes the ticket.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getObjectValue([CannedMessageActions::class, 'createFromDiscriminatorValue'])),
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'shortcut' => fn(ParseNode $n) => $o->setShortcut($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CannedMessage_status::class)),
            'types' => fn(ParseNode $n) => $o->setTypes($n->getCollectionOfEnumValues(CannedMessage_types::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. Human-friendly title shown in the picker
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the organizationId property value. Owning organization ID
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the shortcut property value. Short slash trigger used for inline autocomplete (lowercase, no spaces). Stored without the leading slash.
     * @return string|null
    */
    public function getShortcut(): ?string {
        return $this->shortcut;
    }

    /**
     * Gets the status property value. The status property
     * @return CannedMessage_status|null
    */
    public function getStatus(): ?CannedMessage_status {
        return $this->status;
    }

    /**
     * Gets the types property value. Features this canned message applies to
     * @return array<CannedMessage_types>|null
    */
    public function getTypes(): ?array {
        return $this->types;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('actions', $this->getActions());
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('shortcut', $this->getShortcut());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfEnumValues('types', $this->getTypes());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. Ticket changes made in the same click (a macro). Absent on a plain text message.
     * @param CannedMessageActions|null $value Value to set for the actions property.
    */
    public function setActions(?CannedMessageActions $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the archivedAt property value. When this record was archived
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this record
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
    }

    /**
     * Sets the body property value. Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim and filled in when the message is used on a conversation. Empty on a macro that only changes the ticket.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. Human-friendly title shown in the picker
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the organizationId property value. Owning organization ID
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the shortcut property value. Short slash trigger used for inline autocomplete (lowercase, no spaces). Stored without the leading slash.
     * @param string|null $value Value to set for the shortcut property.
    */
    public function setShortcut(?string $value): void {
        $this->shortcut = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CannedMessage_status|null $value Value to set for the status property.
    */
    public function setStatus(?CannedMessage_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the types property value. Features this canned message applies to
     * @param array<CannedMessage_types>|null $value Value to set for the types property.
    */
    public function setTypes(?array $value): void {
        $this->types = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

}
