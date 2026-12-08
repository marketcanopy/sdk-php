<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UsageServicePositionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $customerChargeMinor This service's share of the cost, in minor units
    */
    private ?float $customerChargeMinor = null;
    
    /**
     * @var string|null $label The service as the customer sees it: its price rule's label, or the meter's label for a line with none
    */
    private ?string $label = null;
    
    /**
     * @var array<string>|null $meterKeys The meterKeys property
    */
    private ?array $meterKeys = null;
    
    /**
     * Instantiates a new UsageServicePositionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageServicePositionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageServicePositionDto {
        return new UsageServicePositionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customerChargeMinor property value. This service's share of the cost, in minor units
     * @return float|null
    */
    public function getCustomerChargeMinor(): ?float {
        return $this->customerChargeMinor;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerChargeMinor' => fn(ParseNode $n) => $o->setCustomerChargeMinor($n->getFloatValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'meterKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setMeterKeys($val);
            },
        ];
    }

    /**
     * Gets the label property value. The service as the customer sees it: its price rule's label, or the meter's label for a line with none
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the meterKeys property value. The meterKeys property
     * @return array<string>|null
    */
    public function getMeterKeys(): ?array {
        return $this->meterKeys;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('customerChargeMinor', $this->getCustomerChargeMinor());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeCollectionOfPrimitiveValues('meterKeys', $this->getMeterKeys());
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
     * Sets the customerChargeMinor property value. This service's share of the cost, in minor units
     * @param float|null $value Value to set for the customerChargeMinor property.
    */
    public function setCustomerChargeMinor(?float $value): void {
        $this->customerChargeMinor = $value;
    }

    /**
     * Sets the label property value. The service as the customer sees it: its price rule's label, or the meter's label for a line with none
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the meterKeys property value. The meterKeys property
     * @param array<string>|null $value Value to set for the meterKeys property.
    */
    public function setMeterKeys(?array $value): void {
        $this->meterKeys = $value;
    }

}
