<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteFeeLineItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $calculatedAmount Calculated fee amount in dollars
    */
    private ?float $calculatedAmount = null;
    
    /**
     * @var string|null $currency Currency
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description Fee description shown to customer
    */
    private ?string $description = null;
    
    /**
     * @var string|null $name Fee name
    */
    private ?string $name = null;
    
    /**
     * @var float|null $originalValue Original fee value (dollar amount or percentage)
    */
    private ?float $originalValue = null;
    
    /**
     * @var QuoteFeeLineItem_type|null $type Fee type used for calculation
    */
    private ?QuoteFeeLineItem_type $type = null;
    
    /**
     * Instantiates a new QuoteFeeLineItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteFeeLineItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteFeeLineItem {
        return new QuoteFeeLineItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the calculatedAmount property value. Calculated fee amount in dollars
     * @return float|null
    */
    public function getCalculatedAmount(): ?float {
        return $this->calculatedAmount;
    }

    /**
     * Gets the currency property value. Currency
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. Fee description shown to customer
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
            'calculatedAmount' => fn(ParseNode $n) => $o->setCalculatedAmount($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'originalValue' => fn(ParseNode $n) => $o->setOriginalValue($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(QuoteFeeLineItem_type::class)),
        ];
    }

    /**
     * Gets the name property value. Fee name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the originalValue property value. Original fee value (dollar amount or percentage)
     * @return float|null
    */
    public function getOriginalValue(): ?float {
        return $this->originalValue;
    }

    /**
     * Gets the type property value. Fee type used for calculation
     * @return QuoteFeeLineItem_type|null
    */
    public function getType(): ?QuoteFeeLineItem_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('calculatedAmount', $this->getCalculatedAmount());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('originalValue', $this->getOriginalValue());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the calculatedAmount property value. Calculated fee amount in dollars
     * @param float|null $value Value to set for the calculatedAmount property.
    */
    public function setCalculatedAmount(?float $value): void {
        $this->calculatedAmount = $value;
    }

    /**
     * Sets the currency property value. Currency
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. Fee description shown to customer
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. Fee name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the originalValue property value. Original fee value (dollar amount or percentage)
     * @param float|null $value Value to set for the originalValue property.
    */
    public function setOriginalValue(?float $value): void {
        $this->originalValue = $value;
    }

    /**
     * Sets the type property value. Fee type used for calculation
     * @param QuoteFeeLineItem_type|null $value Value to set for the type property.
    */
    public function setType(?QuoteFeeLineItem_type $value): void {
        $this->type = $value;
    }

}
