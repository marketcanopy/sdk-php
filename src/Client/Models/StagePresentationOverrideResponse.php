<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class StagePresentationOverrideResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $icon The icon property
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $id Override id
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var string|null $organizationId Owning organization
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $stageKey The stageKey property
    */
    private ?string $stageKey = null;
    
    /**
     * @var string|null $systemPipelineKey The systemPipelineKey property
    */
    private ?string $systemPipelineKey = null;
    
    /**
     * Instantiates a new StagePresentationOverrideResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StagePresentationOverrideResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StagePresentationOverrideResponse {
        return new StagePresentationOverrideResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'stageKey' => fn(ParseNode $n) => $o->setStageKey($n->getStringValue()),
            'systemPipelineKey' => fn(ParseNode $n) => $o->setSystemPipelineKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the id property value. Override id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the organizationId property value. Owning organization
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the stageKey property value. The stageKey property
     * @return string|null
    */
    public function getStageKey(): ?string {
        return $this->stageKey;
    }

    /**
     * Gets the systemPipelineKey property value. The systemPipelineKey property
     * @return string|null
    */
    public function getSystemPipelineKey(): ?string {
        return $this->systemPipelineKey;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('stageKey', $this->getStageKey());
        $writer->writeStringValue('systemPipelineKey', $this->getSystemPipelineKey());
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
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the id property value. Override id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the organizationId property value. Owning organization
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the stageKey property value. The stageKey property
     * @param string|null $value Value to set for the stageKey property.
    */
    public function setStageKey(?string $value): void {
        $this->stageKey = $value;
    }

    /**
     * Sets the systemPipelineKey property value. The systemPipelineKey property
     * @param string|null $value Value to set for the systemPipelineKey property.
    */
    public function setSystemPipelineKey(?string $value): void {
        $this->systemPipelineKey = $value;
    }

}
