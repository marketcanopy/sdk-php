<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateStage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CreateStage_category|null $category Stage category (Jira-style: open/active/closed)
    */
    private ?CreateStage_category $category = null;
    
    /**
     * @var string|null $color Hex color (#RRGGBB) or color key
    */
    private ?string $color = null;
    
    /**
     * @var string|null $description Help text
    */
    private ?string $description = null;
    
    /**
     * @var CreateStage_entityType|null $entityType Entity type that uses this stage
    */
    private ?CreateStage_entityType $entityType = null;
    
    /**
     * @var string|null $icon Icon key
    */
    private ?string $icon = null;
    
    /**
     * @var bool|null $isDefault The isDefault property
    */
    private ?bool $isDefault = null;
    
    /**
     * @var string|null $key Stable stage key (lowercase, underscore)
    */
    private ?string $key = null;
    
    /**
     * @var string|null $label Display name
    */
    private ?string $label = null;
    
    /**
     * @var float|null $order Sort order
    */
    private ?float $order = null;
    
    /**
     * @var string|null $pipelineId Pipeline this stage belongs to. Required: no stage exists outside a pipeline, and a key is only unique within one (ADR 0243 decision 1).
    */
    private ?string $pipelineId = null;
    
    /**
     * Instantiates a new CreateStage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsDefault(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateStage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateStage {
        return new CreateStage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the category property value. Stage category (Jira-style: open/active/closed)
     * @return CreateStage_category|null
    */
    public function getCategory(): ?CreateStage_category {
        return $this->category;
    }

    /**
     * Gets the color property value. Hex color (#RRGGBB) or color key
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the description property value. Help text
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the entityType property value. Entity type that uses this stage
     * @return CreateStage_entityType|null
    */
    public function getEntityType(): ?CreateStage_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'category' => fn(ParseNode $n) => $o->setCategory($n->getEnumValue(CreateStage_category::class)),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(CreateStage_entityType::class)),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'isDefault' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
        ];
    }

    /**
     * Gets the icon property value. Icon key
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the isDefault property value. The isDefault property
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
     * Gets the label property value. Display name
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the order property value. Sort order
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the pipelineId property value. Pipeline this stage belongs to. Required: no stage exists outside a pipeline, and a key is only unique within one (ADR 0243 decision 1).
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('category', $this->getCategory());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeBooleanValue('isDefault', $this->getIsDefault());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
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
     * Sets the category property value. Stage category (Jira-style: open/active/closed)
     * @param CreateStage_category|null $value Value to set for the category property.
    */
    public function setCategory(?CreateStage_category $value): void {
        $this->category = $value;
    }

    /**
     * Sets the color property value. Hex color (#RRGGBB) or color key
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. Help text
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the entityType property value. Entity type that uses this stage
     * @param CreateStage_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?CreateStage_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the icon property value. Icon key
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the isDefault property value. The isDefault property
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
     * Sets the label property value. Display name
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the order property value. Sort order
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the pipelineId property value. Pipeline this stage belongs to. Required: no stage exists outside a pipeline, and a key is only unique within one (ADR 0243 decision 1).
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

}
