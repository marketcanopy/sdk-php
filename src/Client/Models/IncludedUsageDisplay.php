<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IncludedUsageDisplay implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $canopyTokenUsdPerMillionScaled `canopy_tokens` only: the rate the grant was published at, in 10^-9 USD per 1M Canopy tokens. A later rate edit does not change it.
    */
    private ?float $canopyTokenUsdPerMillionScaled = null;
    
    /**
     * @var float|null $includedQuantity What the grant includes: dollars for `usd`, whole Canopy tokens for `canopy_tokens`.
    */
    private ?float $includedQuantity = null;
    
    /**
     * @var float|null $remainingQuantity Remaining, in the same unit.
    */
    private ?float $remainingQuantity = null;
    
    /**
     * @var IncludedUsageDisplay_unit|null $unit The unit property
    */
    private ?IncludedUsageDisplay_unit $unit = null;
    
    /**
     * @var string|null $unitLabel The unit as a customer reads it.
    */
    private ?string $unitLabel = null;
    
    /**
     * @var float|null $usedQuantity Used, in the same unit.
    */
    private ?float $usedQuantity = null;
    
    /**
     * Instantiates a new IncludedUsageDisplay and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IncludedUsageDisplay
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IncludedUsageDisplay {
        return new IncludedUsageDisplay();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canopyTokenUsdPerMillionScaled property value. `canopy_tokens` only: the rate the grant was published at, in 10^-9 USD per 1M Canopy tokens. A later rate edit does not change it.
     * @return float|null
    */
    public function getCanopyTokenUsdPerMillionScaled(): ?float {
        return $this->canopyTokenUsdPerMillionScaled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'canopyTokenUsdPerMillionScaled' => fn(ParseNode $n) => $o->setCanopyTokenUsdPerMillionScaled($n->getFloatValue()),
            'includedQuantity' => fn(ParseNode $n) => $o->setIncludedQuantity($n->getFloatValue()),
            'remainingQuantity' => fn(ParseNode $n) => $o->setRemainingQuantity($n->getFloatValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(IncludedUsageDisplay_unit::class)),
            'unitLabel' => fn(ParseNode $n) => $o->setUnitLabel($n->getStringValue()),
            'usedQuantity' => fn(ParseNode $n) => $o->setUsedQuantity($n->getFloatValue()),
        ];
    }

    /**
     * Gets the includedQuantity property value. What the grant includes: dollars for `usd`, whole Canopy tokens for `canopy_tokens`.
     * @return float|null
    */
    public function getIncludedQuantity(): ?float {
        return $this->includedQuantity;
    }

    /**
     * Gets the remainingQuantity property value. Remaining, in the same unit.
     * @return float|null
    */
    public function getRemainingQuantity(): ?float {
        return $this->remainingQuantity;
    }

    /**
     * Gets the unit property value. The unit property
     * @return IncludedUsageDisplay_unit|null
    */
    public function getUnit(): ?IncludedUsageDisplay_unit {
        return $this->unit;
    }

    /**
     * Gets the unitLabel property value. The unit as a customer reads it.
     * @return string|null
    */
    public function getUnitLabel(): ?string {
        return $this->unitLabel;
    }

    /**
     * Gets the usedQuantity property value. Used, in the same unit.
     * @return float|null
    */
    public function getUsedQuantity(): ?float {
        return $this->usedQuantity;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('canopyTokenUsdPerMillionScaled', $this->getCanopyTokenUsdPerMillionScaled());
        $writer->writeFloatValue('includedQuantity', $this->getIncludedQuantity());
        $writer->writeFloatValue('remainingQuantity', $this->getRemainingQuantity());
        $writer->writeEnumValue('unit', $this->getUnit());
        $writer->writeStringValue('unitLabel', $this->getUnitLabel());
        $writer->writeFloatValue('usedQuantity', $this->getUsedQuantity());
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
     * Sets the canopyTokenUsdPerMillionScaled property value. `canopy_tokens` only: the rate the grant was published at, in 10^-9 USD per 1M Canopy tokens. A later rate edit does not change it.
     * @param float|null $value Value to set for the canopyTokenUsdPerMillionScaled property.
    */
    public function setCanopyTokenUsdPerMillionScaled(?float $value): void {
        $this->canopyTokenUsdPerMillionScaled = $value;
    }

    /**
     * Sets the includedQuantity property value. What the grant includes: dollars for `usd`, whole Canopy tokens for `canopy_tokens`.
     * @param float|null $value Value to set for the includedQuantity property.
    */
    public function setIncludedQuantity(?float $value): void {
        $this->includedQuantity = $value;
    }

    /**
     * Sets the remainingQuantity property value. Remaining, in the same unit.
     * @param float|null $value Value to set for the remainingQuantity property.
    */
    public function setRemainingQuantity(?float $value): void {
        $this->remainingQuantity = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param IncludedUsageDisplay_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?IncludedUsageDisplay_unit $value): void {
        $this->unit = $value;
    }

    /**
     * Sets the unitLabel property value. The unit as a customer reads it.
     * @param string|null $value Value to set for the unitLabel property.
    */
    public function setUnitLabel(?string $value): void {
        $this->unitLabel = $value;
    }

    /**
     * Sets the usedQuantity property value. Used, in the same unit.
     * @param float|null $value Value to set for the usedQuantity property.
    */
    public function setUsedQuantity(?float $value): void {
        $this->usedQuantity = $value;
    }

}
