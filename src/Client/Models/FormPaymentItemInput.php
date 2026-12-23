<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormPaymentItemInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Price of one, in cents
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $id The id of an item already on the form; a new item has none
    */
    private ?string $id = null;
    
    /**
     * @var float|null $maxPerPerson The maxPerPerson property
    */
    private ?float $maxPerPerson = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $stock How many there are in all; null for no limit
    */
    private ?float $stock = null;
    
    /**
     * Instantiates a new FormPaymentItemInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormPaymentItemInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormPaymentItemInput {
        return new FormPaymentItemInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Price of one, in cents
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maxPerPerson' => fn(ParseNode $n) => $o->setMaxPerPerson($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'stock' => fn(ParseNode $n) => $o->setStock($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. The id of an item already on the form; a new item has none
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the maxPerPerson property value. The maxPerPerson property
     * @return float|null
    */
    public function getMaxPerPerson(): ?float {
        return $this->maxPerPerson;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the stock property value. How many there are in all; null for no limit
     * @return float|null
    */
    public function getStock(): ?float {
        return $this->stock;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('maxPerPerson', $this->getMaxPerPerson());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('stock', $this->getStock());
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
     * Sets the amount property value. Price of one, in cents
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the id property value. The id of an item already on the form; a new item has none
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the maxPerPerson property value. The maxPerPerson property
     * @param float|null $value Value to set for the maxPerPerson property.
    */
    public function setMaxPerPerson(?float $value): void {
        $this->maxPerPerson = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the stock property value. How many there are in all; null for no limit
     * @param float|null $value Value to set for the stock property.
    */
    public function setStock(?float $value): void {
        $this->stock = $value;
    }

}
