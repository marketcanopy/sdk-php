<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductPricing implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AdditionalFee>|null $additionalFees Additional fees applied on top of base price
    */
    private ?array $additionalFees = null;
    
    /**
     * @var string|null $defaultCurrency Default currency code
    */
    private ?string $defaultCurrency = null;
    
    /**
     * @var array<FixedPrice>|null $fixedPrices Fixed prices by term (only meaningful when pricing.mode is fixed)
    */
    private ?array $fixedPrices = null;
    
    /**
     * @var ProductPricing_mode|null $mode How base pricing is generated
    */
    private ?ProductPricing_mode $mode = null;
    
    /**
     * Instantiates a new ProductPricing and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDefaultCurrency('USD');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductPricing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductPricing {
        return new ProductPricing();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the additionalFees property value. Additional fees applied on top of base price
     * @return array<AdditionalFee>|null
    */
    public function getAdditionalFees(): ?array {
        return $this->additionalFees;
    }

    /**
     * Gets the defaultCurrency property value. Default currency code
     * @return string|null
    */
    public function getDefaultCurrency(): ?string {
        return $this->defaultCurrency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'additionalFees' => fn(ParseNode $n) => $o->setAdditionalFees($n->getCollectionOfObjectValues([AdditionalFee::class, 'createFromDiscriminatorValue'])),
            'defaultCurrency' => fn(ParseNode $n) => $o->setDefaultCurrency($n->getStringValue()),
            'fixedPrices' => fn(ParseNode $n) => $o->setFixedPrices($n->getCollectionOfObjectValues([FixedPrice::class, 'createFromDiscriminatorValue'])),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(ProductPricing_mode::class)),
        ];
    }

    /**
     * Gets the fixedPrices property value. Fixed prices by term (only meaningful when pricing.mode is fixed)
     * @return array<FixedPrice>|null
    */
    public function getFixedPrices(): ?array {
        return $this->fixedPrices;
    }

    /**
     * Gets the mode property value. How base pricing is generated
     * @return ProductPricing_mode|null
    */
    public function getMode(): ?ProductPricing_mode {
        return $this->mode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('additionalFees', $this->getAdditionalFees());
        $writer->writeStringValue('defaultCurrency', $this->getDefaultCurrency());
        $writer->writeCollectionOfObjectValues('fixedPrices', $this->getFixedPrices());
        $writer->writeEnumValue('mode', $this->getMode());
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
     * Sets the additionalFees property value. Additional fees applied on top of base price
     * @param array<AdditionalFee>|null $value Value to set for the additionalFees property.
    */
    public function setAdditionalFees(?array $value): void {
        $this->additionalFees = $value;
    }

    /**
     * Sets the defaultCurrency property value. Default currency code
     * @param string|null $value Value to set for the defaultCurrency property.
    */
    public function setDefaultCurrency(?string $value): void {
        $this->defaultCurrency = $value;
    }

    /**
     * Sets the fixedPrices property value. Fixed prices by term (only meaningful when pricing.mode is fixed)
     * @param array<FixedPrice>|null $value Value to set for the fixedPrices property.
    */
    public function setFixedPrices(?array $value): void {
        $this->fixedPrices = $value;
    }

    /**
     * Sets the mode property value. How base pricing is generated
     * @param ProductPricing_mode|null $value Value to set for the mode property.
    */
    public function setMode(?ProductPricing_mode $value): void {
        $this->mode = $value;
    }

}
