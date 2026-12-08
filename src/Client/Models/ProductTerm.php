<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductTerm implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $intervalCount Number of intervals (e.g., 12 months for annual billed monthly)
    */
    private ?float $intervalCount = null;
    
    /**
     * @var ProductTerm_intervalUnit|null $intervalUnit The intervalUnit property
    */
    private ?ProductTerm_intervalUnit $intervalUnit = null;
    
    /**
     * @var bool|null $isActive Whether this term is available for new quotes
    */
    private ?bool $isActive = null;
    
    /**
     * @var bool|null $isPopular Whether this term is highlighted as "Most Popular" in marketing surfaces. Max one per product.
    */
    private ?bool $isPopular = null;
    
    /**
     * @var string|null $name Display label (unique within the product)
    */
    private ?string $name = null;
    
    /**
     * @var float|null $sortOrder Optional UI ordering hint (lower comes first)
    */
    private ?float $sortOrder = null;
    
    /**
     * Instantiates a new ProductTerm and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsActive(true);
        $this->setIsPopular(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductTerm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductTerm {
        return new ProductTerm();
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
            'intervalCount' => fn(ParseNode $n) => $o->setIntervalCount($n->getFloatValue()),
            'intervalUnit' => fn(ParseNode $n) => $o->setIntervalUnit($n->getEnumValue(ProductTerm_intervalUnit::class)),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'isPopular' => fn(ParseNode $n) => $o->setIsPopular($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
        ];
    }

    /**
     * Gets the intervalCount property value. Number of intervals (e.g., 12 months for annual billed monthly)
     * @return float|null
    */
    public function getIntervalCount(): ?float {
        return $this->intervalCount;
    }

    /**
     * Gets the intervalUnit property value. The intervalUnit property
     * @return ProductTerm_intervalUnit|null
    */
    public function getIntervalUnit(): ?ProductTerm_intervalUnit {
        return $this->intervalUnit;
    }

    /**
     * Gets the isActive property value. Whether this term is available for new quotes
     * @return bool|null
    */
    public function getIsActive(): ?bool {
        return $this->isActive;
    }

    /**
     * Gets the isPopular property value. Whether this term is highlighted as "Most Popular" in marketing surfaces. Max one per product.
     * @return bool|null
    */
    public function getIsPopular(): ?bool {
        return $this->isPopular;
    }

    /**
     * Gets the name property value. Display label (unique within the product)
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the sortOrder property value. Optional UI ordering hint (lower comes first)
     * @return float|null
    */
    public function getSortOrder(): ?float {
        return $this->sortOrder;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('intervalCount', $this->getIntervalCount());
        $writer->writeEnumValue('intervalUnit', $this->getIntervalUnit());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeBooleanValue('isPopular', $this->getIsPopular());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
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
     * Sets the intervalCount property value. Number of intervals (e.g., 12 months for annual billed monthly)
     * @param float|null $value Value to set for the intervalCount property.
    */
    public function setIntervalCount(?float $value): void {
        $this->intervalCount = $value;
    }

    /**
     * Sets the intervalUnit property value. The intervalUnit property
     * @param ProductTerm_intervalUnit|null $value Value to set for the intervalUnit property.
    */
    public function setIntervalUnit(?ProductTerm_intervalUnit $value): void {
        $this->intervalUnit = $value;
    }

    /**
     * Sets the isActive property value. Whether this term is available for new quotes
     * @param bool|null $value Value to set for the isActive property.
    */
    public function setIsActive(?bool $value): void {
        $this->isActive = $value;
    }

    /**
     * Sets the isPopular property value. Whether this term is highlighted as "Most Popular" in marketing surfaces. Max one per product.
     * @param bool|null $value Value to set for the isPopular property.
    */
    public function setIsPopular(?bool $value): void {
        $this->isPopular = $value;
    }

    /**
     * Sets the name property value. Display label (unique within the product)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the sortOrder property value. Optional UI ordering hint (lower comes first)
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
        $this->sortOrder = $value;
    }

}
