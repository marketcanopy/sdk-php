<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageStatementMeterDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $allowanceQuantity The allowanceQuantity property
    */
    private ?float $allowanceQuantity = null;
    
    /**
     * @var float|null $chargedQuantity The chargedQuantity property
    */
    private ?float $chargedQuantity = null;
    
    /**
     * @var float|null $chargeScaled Charge at 10^-9 currency units
    */
    private ?float $chargeScaled = null;
    
    /**
     * @var string|null $meterKey The meterKey property
    */
    private ?string $meterKey = null;
    
    /**
     * @var float|null $totalQuantity The totalQuantity property
    */
    private ?float $totalQuantity = null;
    
    /**
     * Instantiates a new UsageStatementMeterDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageStatementMeterDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageStatementMeterDto {
        return new UsageStatementMeterDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowanceQuantity property value. The allowanceQuantity property
     * @return float|null
    */
    public function getAllowanceQuantity(): ?float {
        return $this->allowanceQuantity;
    }

    /**
     * Gets the chargedQuantity property value. The chargedQuantity property
     * @return float|null
    */
    public function getChargedQuantity(): ?float {
        return $this->chargedQuantity;
    }

    /**
     * Gets the chargeScaled property value. Charge at 10^-9 currency units
     * @return float|null
    */
    public function getChargeScaled(): ?float {
        return $this->chargeScaled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowanceQuantity' => fn(ParseNode $n) => $o->setAllowanceQuantity($n->getFloatValue()),
            'chargedQuantity' => fn(ParseNode $n) => $o->setChargedQuantity($n->getFloatValue()),
            'chargeScaled' => fn(ParseNode $n) => $o->setChargeScaled($n->getFloatValue()),
            'meterKey' => fn(ParseNode $n) => $o->setMeterKey($n->getStringValue()),
            'totalQuantity' => fn(ParseNode $n) => $o->setTotalQuantity($n->getFloatValue()),
        ];
    }

    /**
     * Gets the meterKey property value. The meterKey property
     * @return string|null
    */
    public function getMeterKey(): ?string {
        return $this->meterKey;
    }

    /**
     * Gets the totalQuantity property value. The totalQuantity property
     * @return float|null
    */
    public function getTotalQuantity(): ?float {
        return $this->totalQuantity;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('allowanceQuantity', $this->getAllowanceQuantity());
        $writer->writeFloatValue('chargedQuantity', $this->getChargedQuantity());
        $writer->writeFloatValue('chargeScaled', $this->getChargeScaled());
        $writer->writeStringValue('meterKey', $this->getMeterKey());
        $writer->writeFloatValue('totalQuantity', $this->getTotalQuantity());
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
     * Sets the allowanceQuantity property value. The allowanceQuantity property
     * @param float|null $value Value to set for the allowanceQuantity property.
    */
    public function setAllowanceQuantity(?float $value): void {
        $this->allowanceQuantity = $value;
    }

    /**
     * Sets the chargedQuantity property value. The chargedQuantity property
     * @param float|null $value Value to set for the chargedQuantity property.
    */
    public function setChargedQuantity(?float $value): void {
        $this->chargedQuantity = $value;
    }

    /**
     * Sets the chargeScaled property value. Charge at 10^-9 currency units
     * @param float|null $value Value to set for the chargeScaled property.
    */
    public function setChargeScaled(?float $value): void {
        $this->chargeScaled = $value;
    }

    /**
     * Sets the meterKey property value. The meterKey property
     * @param string|null $value Value to set for the meterKey property.
    */
    public function setMeterKey(?string $value): void {
        $this->meterKey = $value;
    }

    /**
     * Sets the totalQuantity property value. The totalQuantity property
     * @param float|null $value Value to set for the totalQuantity property.
    */
    public function setTotalQuantity(?float $value): void {
        $this->totalQuantity = $value;
    }

}
