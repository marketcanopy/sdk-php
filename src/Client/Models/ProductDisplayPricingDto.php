<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductDisplayPricingDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ProductDisplayFixedPriceDto>|null $fixedPrices The fixedPrices property
    */
    private ?array $fixedPrices = null;
    
    /**
     * @var ProductDisplayPricingDto_mode|null $mode Whether fixed display prices are available.
    */
    private ?ProductDisplayPricingDto_mode $mode = null;
    
    /**
     * @var ProductDisplayPricingDto_strategy|null $strategy Strategy used to derive fixed display prices.
    */
    private ?ProductDisplayPricingDto_strategy $strategy = null;
    
    /**
     * Instantiates a new ProductDisplayPricingDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductDisplayPricingDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductDisplayPricingDto {
        return new ProductDisplayPricingDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fixedPrices' => fn(ParseNode $n) => $o->setFixedPrices($n->getCollectionOfObjectValues([ProductDisplayFixedPriceDto::class, 'createFromDiscriminatorValue'])),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(ProductDisplayPricingDto_mode::class)),
            'strategy' => fn(ParseNode $n) => $o->setStrategy($n->getEnumValue(ProductDisplayPricingDto_strategy::class)),
        ];
    }

    /**
     * Gets the fixedPrices property value. The fixedPrices property
     * @return array<ProductDisplayFixedPriceDto>|null
    */
    public function getFixedPrices(): ?array {
        return $this->fixedPrices;
    }

    /**
     * Gets the mode property value. Whether fixed display prices are available.
     * @return ProductDisplayPricingDto_mode|null
    */
    public function getMode(): ?ProductDisplayPricingDto_mode {
        return $this->mode;
    }

    /**
     * Gets the strategy property value. Strategy used to derive fixed display prices.
     * @return ProductDisplayPricingDto_strategy|null
    */
    public function getStrategy(): ?ProductDisplayPricingDto_strategy {
        return $this->strategy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('fixedPrices', $this->getFixedPrices());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeEnumValue('strategy', $this->getStrategy());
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
     * Sets the fixedPrices property value. The fixedPrices property
     * @param array<ProductDisplayFixedPriceDto>|null $value Value to set for the fixedPrices property.
    */
    public function setFixedPrices(?array $value): void {
        $this->fixedPrices = $value;
    }

    /**
     * Sets the mode property value. Whether fixed display prices are available.
     * @param ProductDisplayPricingDto_mode|null $value Value to set for the mode property.
    */
    public function setMode(?ProductDisplayPricingDto_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the strategy property value. Strategy used to derive fixed display prices.
     * @param ProductDisplayPricingDto_strategy|null $value Value to set for the strategy property.
    */
    public function setStrategy(?ProductDisplayPricingDto_strategy $value): void {
        $this->strategy = $value;
    }

}
