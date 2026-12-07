<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class StagePresentationOverrideDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $color Send `null` to clear this preference and use the canonical value.
    */
    private ?string $color = null;
    
    /**
     * @var string|null $description Send `null` to clear this preference and use the canonical value.
    */
    private ?string $description = null;
    
    /**
     * @var string|null $icon Send `null` to clear this preference and use the canonical value.
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $label Send `null` to clear this preference and use the canonical value.
    */
    private ?string $label = null;
    
    /**
     * @var float|null $order Send `null` to clear this preference and use the canonical value.
    */
    private ?float $order = null;
    
    /**
     * Instantiates a new StagePresentationOverrideDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StagePresentationOverrideDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StagePresentationOverrideDto {
        return new StagePresentationOverrideDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. Send `null` to clear this preference and use the canonical value.
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the description property value. Send `null` to clear this preference and use the canonical value.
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
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
        ];
    }

    /**
     * Gets the icon property value. Send `null` to clear this preference and use the canonical value.
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the label property value. Send `null` to clear this preference and use the canonical value.
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the order property value. Send `null` to clear this preference and use the canonical value.
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('order', $this->getOrder());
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
     * Sets the color property value. Send `null` to clear this preference and use the canonical value.
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. Send `null` to clear this preference and use the canonical value.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the icon property value. Send `null` to clear this preference and use the canonical value.
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the label property value. Send `null` to clear this preference and use the canonical value.
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the order property value. Send `null` to clear this preference and use the canonical value.
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

}
