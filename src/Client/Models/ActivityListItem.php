<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityListItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activityType Denormalized ActivityType.type. Server-set at creation time; never trust client input.
    */
    private ?string $activityType = null;
    
    /**
     * @var ActivityListItem_activityTypeId|null $activityTypeId ActivityType reference. When populated (via `populate=activityTypeId`), contains the full ActivityType object.
    */
    private ?ActivityListItem_activityTypeId $activityTypeId = null;
    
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
     * @var string|null $body Optional body
    */
    private ?string $body = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var ActivityListItem_createdBy|null $createdBy User who created this record. When populated (via `populate=createdBy`), contains the public user reference shape (`UserPublicRef`), not a raw ObjectId string.
    */
    private ?ActivityListItem_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdByService Only set for system-generated activities (e.g. 'quote-engine', 'email-service').
    */
    private ?string $createdByService = null;
    
    /**
     * @var ActivityData|null $data The data property
    */
    private ?ActivityData $data = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $occurredAt When the activity occurred (supports backdating)
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var string|null $organizationId Organization ID
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $parentId The activity this one replies to, when it is a reply
    */
    private ?string $parentId = null;
    
    /**
     * @var string|null $refId Referenced entity id
    */
    private ?string $refId = null;
    
    /**
     * @var ActivityListItem_refType|null $refType Referenced entity type (Mongoose model name)
    */
    private ?ActivityListItem_refType $refType = null;
    
    /**
     * @var ActivityListItem_source|null $source Provenance
    */
    private ?ActivityListItem_source $source = null;
    
    /**
     * @var ActivityListItem_status|null $status Archive state
    */
    private ?ActivityListItem_status $status = null;
    
    /**
     * @var string|null $title Optional title
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new ActivityListItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityListItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityListItem {
        return new ActivityListItem();
    }

    /**
     * Gets the activityType property value. Denormalized ActivityType.type. Server-set at creation time; never trust client input.
     * @return string|null
    */
    public function getActivityType(): ?string {
        return $this->activityType;
    }

    /**
     * Gets the activityTypeId property value. ActivityType reference. When populated (via `populate=activityTypeId`), contains the full ActivityType object.
     * @return ActivityListItem_activityTypeId|null
    */
    public function getActivityTypeId(): ?ActivityListItem_activityTypeId {
        return $this->activityTypeId;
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
     * Gets the body property value. Optional body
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
     * Gets the createdBy property value. User who created this record. When populated (via `populate=createdBy`), contains the public user reference shape (`UserPublicRef`), not a raw ObjectId string.
     * @return ActivityListItem_createdBy|null
    */
    public function getCreatedBy(): ?ActivityListItem_createdBy {
        return $this->createdBy;
    }

    /**
     * Gets the createdByService property value. Only set for system-generated activities (e.g. 'quote-engine', 'email-service').
     * @return string|null
    */
    public function getCreatedByService(): ?string {
        return $this->createdByService;
    }

    /**
     * Gets the data property value. The data property
     * @return ActivityData|null
    */
    public function getData(): ?ActivityData {
        return $this->data;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activityType' => fn(ParseNode $n) => $o->setActivityType($n->getStringValue()),
            'activityTypeId' => fn(ParseNode $n) => $o->setActivityTypeId($n->getObjectValue([ActivityListItem_activityTypeId::class, 'createFromDiscriminatorValue'])),
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([ActivityListItem_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdByService' => fn(ParseNode $n) => $o->setCreatedByService($n->getStringValue()),
            'data' => fn(ParseNode $n) => $o->setData($n->getObjectValue([ActivityData::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(ActivityListItem_refType::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(ActivityListItem_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ActivityListItem_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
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
     * Gets the occurredAt property value. When the activity occurred (supports backdating)
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the organizationId property value. Organization ID
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentId property value. The activity this one replies to, when it is a reply
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the refId property value. Referenced entity id
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Referenced entity type (Mongoose model name)
     * @return ActivityListItem_refType|null
    */
    public function getRefType(): ?ActivityListItem_refType {
        return $this->refType;
    }

    /**
     * Gets the source property value. Provenance
     * @return ActivityListItem_source|null
    */
    public function getSource(): ?ActivityListItem_source {
        return $this->source;
    }

    /**
     * Gets the status property value. Archive state
     * @return ActivityListItem_status|null
    */
    public function getStatus(): ?ActivityListItem_status {
        return $this->status;
    }

    /**
     * Gets the title property value. Optional title
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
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
        $writer->writeStringValue('activityType', $this->getActivityType());
        $writer->writeObjectValue('activityTypeId', $this->getActivityTypeId());
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdByService', $this->getCreatedByService());
        $writer->writeObjectValue('data', $this->getData());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activityType property value. Denormalized ActivityType.type. Server-set at creation time; never trust client input.
     * @param string|null $value Value to set for the activityType property.
    */
    public function setActivityType(?string $value): void {
        $this->activityType = $value;
    }

    /**
     * Sets the activityTypeId property value. ActivityType reference. When populated (via `populate=activityTypeId`), contains the full ActivityType object.
     * @param ActivityListItem_activityTypeId|null $value Value to set for the activityTypeId property.
    */
    public function setActivityTypeId(?ActivityListItem_activityTypeId $value): void {
        $this->activityTypeId = $value;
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
     * Sets the body property value. Optional body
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
     * Sets the createdBy property value. User who created this record. When populated (via `populate=createdBy`), contains the public user reference shape (`UserPublicRef`), not a raw ObjectId string.
     * @param ActivityListItem_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?ActivityListItem_createdBy $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the createdByService property value. Only set for system-generated activities (e.g. 'quote-engine', 'email-service').
     * @param string|null $value Value to set for the createdByService property.
    */
    public function setCreatedByService(?string $value): void {
        $this->createdByService = $value;
    }

    /**
     * Sets the data property value. The data property
     * @param ActivityData|null $value Value to set for the data property.
    */
    public function setData(?ActivityData $value): void {
        $this->data = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the occurredAt property value. When the activity occurred (supports backdating)
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentId property value. The activity this one replies to, when it is a reply
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the refId property value. Referenced entity id
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Referenced entity type (Mongoose model name)
     * @param ActivityListItem_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?ActivityListItem_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the source property value. Provenance
     * @param ActivityListItem_source|null $value Value to set for the source property.
    */
    public function setSource(?ActivityListItem_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. Archive state
     * @param ActivityListItem_status|null $value Value to set for the status property.
    */
    public function setStatus(?ActivityListItem_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. Optional title
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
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
