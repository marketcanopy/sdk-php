<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityType implements AdditionalDataHolder, Parsable 
{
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
     * @var array<ActivityType_modules>|null $modules Module scoping. If omitted/empty, visible to all modules. If set, only visible when the requesting module matches. Requests with no module context (e.g. the desktop app) see all org-owned types regardless of this field; module-scoped system types stay hidden there.
    */
    private ?array $modules = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var ActivityType_organizationId|null $organizationId Organization boundary. If omitted/null, this is a system ActivityType.
    */
    private ?ActivityType_organizationId $organizationId = null;
    
    /**
     * @var float|null $priority Sort priority for the add-activity menu. Higher values sort first; default 0.
    */
    private ?float $priority = null;
    
    /**
     * @var ActivityType_status|null $status The status property
    */
    private ?ActivityType_status $status = null;
    
    /**
     * @var string|null $type Stable ActivityType key (uppercase, underscore)
    */
    private ?string $type = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new ActivityType and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setPriority(0);
        $this->setStatus(new ActivityType_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityType
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityType {
        return new ActivityType();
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
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'modules' => fn(ParseNode $n) => $o->setModules($n->getCollectionOfEnumValues(ActivityType_modules::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getObjectValue([ActivityType_organizationId::class, 'createFromDiscriminatorValue'])),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ActivityType_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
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
     * Gets the modules property value. Module scoping. If omitted/empty, visible to all modules. If set, only visible when the requesting module matches. Requests with no module context (e.g. the desktop app) see all org-owned types regardless of this field; module-scoped system types stay hidden there.
     * @return array<ActivityType_modules>|null
    */
    public function getModules(): ?array {
        return $this->modules;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. Organization boundary. If omitted/null, this is a system ActivityType.
     * @return ActivityType_organizationId|null
    */
    public function getOrganizationId(): ?ActivityType_organizationId {
        return $this->organizationId;
    }

    /**
     * Gets the priority property value. Sort priority for the add-activity menu. Higher values sort first; default 0.
     * @return float|null
    */
    public function getPriority(): ?float {
        return $this->priority;
    }

    /**
     * Gets the status property value. The status property
     * @return ActivityType_status|null
    */
    public function getStatus(): ?ActivityType_status {
        return $this->status;
    }

    /**
     * Gets the type property value. Stable ActivityType key (uppercase, underscore)
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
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
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfEnumValues('modules', $this->getModules());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('organizationId', $this->getOrganizationId());
        $writer->writeFloatValue('priority', $this->getPriority());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the modules property value. Module scoping. If omitted/empty, visible to all modules. If set, only visible when the requesting module matches. Requests with no module context (e.g. the desktop app) see all org-owned types regardless of this field; module-scoped system types stay hidden there.
     * @param array<ActivityType_modules>|null $value Value to set for the modules property.
    */
    public function setModules(?array $value): void {
        $this->modules = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. Organization boundary. If omitted/null, this is a system ActivityType.
     * @param ActivityType_organizationId|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?ActivityType_organizationId $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the priority property value. Sort priority for the add-activity menu. Higher values sort first; default 0.
     * @param float|null $value Value to set for the priority property.
    */
    public function setPriority(?float $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ActivityType_status|null $value Value to set for the status property.
    */
    public function setStatus(?ActivityType_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. Stable ActivityType key (uppercase, underscore)
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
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
