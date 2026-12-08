<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageMeterPresentationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<UsageMeterDimensionPresentationDto>|null $dimensions The dimensions property
    */
    private ?array $dimensions = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $scale Decimal places of a quantity
    */
    private ?float $scale = null;
    
    /**
     * @var string|null $unit The unit property
    */
    private ?string $unit = null;
    
    /**
     * Instantiates a new UsageMeterPresentationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageMeterPresentationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageMeterPresentationDto {
        return new UsageMeterPresentationDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the dimensions property value. The dimensions property
     * @return array<UsageMeterDimensionPresentationDto>|null
    */
    public function getDimensions(): ?array {
        return $this->dimensions;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dimensions' => fn(ParseNode $n) => $o->setDimensions($n->getCollectionOfObjectValues([UsageMeterDimensionPresentationDto::class, 'createFromDiscriminatorValue'])),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'scale' => fn(ParseNode $n) => $o->setScale($n->getFloatValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getStringValue()),
        ];
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the scale property value. Decimal places of a quantity
     * @return float|null
    */
    public function getScale(): ?float {
        return $this->scale;
    }

    /**
     * Gets the unit property value. The unit property
     * @return string|null
    */
    public function getUnit(): ?string {
        return $this->unit;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('dimensions', $this->getDimensions());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('scale', $this->getScale());
        $writer->writeStringValue('unit', $this->getUnit());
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dimensions property value. The dimensions property
     * @param array<UsageMeterDimensionPresentationDto>|null $value Value to set for the dimensions property.
    */
    public function setDimensions(?array $value): void {
        $this->dimensions = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the scale property value. Decimal places of a quantity
     * @param float|null $value Value to set for the scale property.
    */
    public function setScale(?float $value): void {
        $this->scale = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param string|null $value Value to set for the unit property.
    */
    public function setUnit(?string $value): void {
        $this->unit = $value;
    }

}
