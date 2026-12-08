<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UsageSelectionPositionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $chargedQuantity Tokens billed beyond the allowance
    */
    private ?float $chargedQuantity = null;
    
    /**
     * @var float|null $consumedQuantity Allowance-covered plus charged tokens
    */
    private ?float $consumedQuantity = null;
    
    /**
     * @var float|null $customerChargeMinor What these tokens cost, in minor units
    */
    private ?float $customerChargeMinor = null;
    
    /**
     * @var array<string>|null $models Display names of the models that served this selection
    */
    private ?array $models = null;
    
    /**
     * @var UsageSelectionPositionDto_selection|null $selection How the model was chosen; `byok` is every token on the organization own key
    */
    private ?UsageSelectionPositionDto_selection $selection = null;
    
    /**
     * Instantiates a new UsageSelectionPositionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageSelectionPositionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageSelectionPositionDto {
        return new UsageSelectionPositionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chargedQuantity property value. Tokens billed beyond the allowance
     * @return float|null
    */
    public function getChargedQuantity(): ?float {
        return $this->chargedQuantity;
    }

    /**
     * Gets the consumedQuantity property value. Allowance-covered plus charged tokens
     * @return float|null
    */
    public function getConsumedQuantity(): ?float {
        return $this->consumedQuantity;
    }

    /**
     * Gets the customerChargeMinor property value. What these tokens cost, in minor units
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
            'chargedQuantity' => fn(ParseNode $n) => $o->setChargedQuantity($n->getFloatValue()),
            'consumedQuantity' => fn(ParseNode $n) => $o->setConsumedQuantity($n->getFloatValue()),
            'customerChargeMinor' => fn(ParseNode $n) => $o->setCustomerChargeMinor($n->getFloatValue()),
            'models' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setModels($val);
            },
            'selection' => fn(ParseNode $n) => $o->setSelection($n->getEnumValue(UsageSelectionPositionDto_selection::class)),
        ];
    }

    /**
     * Gets the models property value. Display names of the models that served this selection
     * @return array<string>|null
    */
    public function getModels(): ?array {
        return $this->models;
    }

    /**
     * Gets the selection property value. How the model was chosen; `byok` is every token on the organization own key
     * @return UsageSelectionPositionDto_selection|null
    */
    public function getSelection(): ?UsageSelectionPositionDto_selection {
        return $this->selection;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('chargedQuantity', $this->getChargedQuantity());
        $writer->writeFloatValue('consumedQuantity', $this->getConsumedQuantity());
        $writer->writeFloatValue('customerChargeMinor', $this->getCustomerChargeMinor());
        $writer->writeCollectionOfPrimitiveValues('models', $this->getModels());
        $writer->writeEnumValue('selection', $this->getSelection());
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
     * Sets the chargedQuantity property value. Tokens billed beyond the allowance
     * @param float|null $value Value to set for the chargedQuantity property.
    */
    public function setChargedQuantity(?float $value): void {
        $this->chargedQuantity = $value;
    }

    /**
     * Sets the consumedQuantity property value. Allowance-covered plus charged tokens
     * @param float|null $value Value to set for the consumedQuantity property.
    */
    public function setConsumedQuantity(?float $value): void {
        $this->consumedQuantity = $value;
    }

    /**
     * Sets the customerChargeMinor property value. What these tokens cost, in minor units
     * @param float|null $value Value to set for the customerChargeMinor property.
    */
    public function setCustomerChargeMinor(?float $value): void {
        $this->customerChargeMinor = $value;
    }

    /**
     * Sets the models property value. Display names of the models that served this selection
     * @param array<string>|null $value Value to set for the models property.
    */
    public function setModels(?array $value): void {
        $this->models = $value;
    }

    /**
     * Sets the selection property value. How the model was chosen; `byok` is every token on the organization own key
     * @param UsageSelectionPositionDto_selection|null $value Value to set for the selection property.
    */
    public function setSelection(?UsageSelectionPositionDto_selection $value): void {
        $this->selection = $value;
    }

}
