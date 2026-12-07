<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Stage implements AdditionalDataHolder, Parsable 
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
     * @var Stage_category|null $category Stage category (Jira-style: open/active/closed)
    */
    private ?Stage_category $category = null;
    
    /**
     * @var string|null $color Optional color key or hex
    */
    private ?string $color = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $description Optional help text
    */
    private ?string $description = null;
    
    /**
     * @var Stage_entityType|null $entityType Entity type that uses this stage
    */
    private ?Stage_entityType $entityType = null;
    
    /**
     * @var string|null $icon Optional icon key
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDefault If true, new records start with this stage
    */
    private ?bool $isDefault = null;
    
    /**
     * @var string|null $key Stable stage key (lowercase, underscore)
    */
    private ?string $key = null;
    
    /**
     * @var string|null $label Display label
    */
    private ?string $label = null;
    
    /**
     * @var array<Stage_modules>|null $modules Module scoping. If omitted/empty, visible to all modules. If set, only visible when requesting module matches.
    */
    private ?array $modules = null;
    
    /**
     * @var float|null $order Sort order for display
    */
    private ?float $order = null;
    
    /**
     * @var Stage_organizationId|null $organizationId Organization boundary. If omitted/null, this is a system Stage.
    */
    private ?Stage_organizationId $organizationId = null;
    
    /**
     * @var string|null $pipelineId Pipeline this stage belongs to. Required: no code may resolve a stage by key without naming its pipeline (ADR 0243 decision 4).
    */
    private ?string $pipelineId = null;
    
    /**
     * @var Stage_status|null $status The status property
    */
    private ?Stage_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new Stage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsDefault(false);
        $this->setStatus(new Stage_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Stage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Stage {
        return new Stage();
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
     * Gets the category property value. Stage category (Jira-style: open/active/closed)
     * @return Stage_category|null
    */
    public function getCategory(): ?Stage_category {
        return $this->category;
    }

    /**
     * Gets the color property value. Optional color key or hex
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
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
     * Gets the description property value. Optional help text
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the entityType property value. Entity type that uses this stage
     * @return Stage_entityType|null
    */
    public function getEntityType(): ?Stage_entityType {
        return $this->entityType;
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
            'category' => fn(ParseNode $n) => $o->setCategory($n->getEnumValue(Stage_category::class)),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(Stage_entityType::class)),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDefault' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'modules' => fn(ParseNode $n) => $o->setModules($n->getCollectionOfEnumValues(Stage_modules::class)),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getObjectValue([Stage_organizationId::class, 'createFromDiscriminatorValue'])),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Stage_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the icon property value. Optional icon key
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isDefault property value. If true, new records start with this stage
     * @return bool|null
    */
    public function getIsDefault(): ?bool {
        return $this->isDefault;
    }

    /**
     * Gets the key property value. Stable stage key (lowercase, underscore)
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the label property value. Display label
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the modules property value. Module scoping. If omitted/empty, visible to all modules. If set, only visible when requesting module matches.
     * @return array<Stage_modules>|null
    */
    public function getModules(): ?array {
        return $this->modules;
    }

    /**
     * Gets the order property value. Sort order for display
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the organizationId property value. Organization boundary. If omitted/null, this is a system Stage.
     * @return Stage_organizationId|null
    */
    public function getOrganizationId(): ?Stage_organizationId {
        return $this->organizationId;
    }

    /**
     * Gets the pipelineId property value. Pipeline this stage belongs to. Required: no code may resolve a stage by key without naming its pipeline (ADR 0243 decision 4).
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Gets the status property value. The status property
     * @return Stage_status|null
    */
    public function getStatus(): ?Stage_status {
        return $this->status;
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
        $writer->writeEnumValue('category', $this->getCategory());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDefault', $this->getIsDefault());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeCollectionOfEnumValues('modules', $this->getModules());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the category property value. Stage category (Jira-style: open/active/closed)
     * @param Stage_category|null $value Value to set for the category property.
    */
    public function setCategory(?Stage_category $value): void {
        $this->category = $value;
    }

    /**
     * Sets the color property value. Optional color key or hex
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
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
     * Sets the description property value. Optional help text
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the entityType property value. Entity type that uses this stage
     * @param Stage_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?Stage_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the icon property value. Optional icon key
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isDefault property value. If true, new records start with this stage
     * @param bool|null $value Value to set for the isDefault property.
    */
    public function setIsDefault(?bool $value): void {
        $this->isDefault = $value;
    }

    /**
     * Sets the key property value. Stable stage key (lowercase, underscore)
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the label property value. Display label
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the modules property value. Module scoping. If omitted/empty, visible to all modules. If set, only visible when requesting module matches.
     * @param array<Stage_modules>|null $value Value to set for the modules property.
    */
    public function setModules(?array $value): void {
        $this->modules = $value;
    }

    /**
     * Sets the order property value. Sort order for display
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the organizationId property value. Organization boundary. If omitted/null, this is a system Stage.
     * @param Stage_organizationId|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?Stage_organizationId $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the pipelineId property value. Pipeline this stage belongs to. Required: no code may resolve a stage by key without naming its pipeline (ADR 0243 decision 4).
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Stage_status|null $value Value to set for the status property.
    */
    public function setStatus(?Stage_status $value): void {
        $this->status = $value;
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
