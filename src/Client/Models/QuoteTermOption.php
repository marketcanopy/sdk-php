<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteTermOption implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TermFinancing|null $financing Optional financing offer for this term. When present, customers may pay a down payment and finance the remainder via the referenced FinanceCompany.
    */
    private ?TermFinancing $financing = null;
    
    /**
     * @var float|null $intervalCount Number of intervals
    */
    private ?float $intervalCount = null;
    
    /**
     * @var QuoteTermOption_intervalUnit|null $intervalUnit Interval unit
    */
    private ?QuoteTermOption_intervalUnit $intervalUnit = null;
    
    /**
     * @var string|null $name Term name
    */
    private ?string $name = null;
    
    /**
     * @var QuotePricing|null $pricing Pricing for this term
    */
    private ?QuotePricing $pricing = null;
    
    /**
     * Instantiates a new QuoteTermOption and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteTermOption
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteTermOption {
        return new QuoteTermOption();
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
            'financing' => fn(ParseNode $n) => $o->setFinancing($n->getObjectValue([TermFinancing::class, 'createFromDiscriminatorValue'])),
            'intervalCount' => fn(ParseNode $n) => $o->setIntervalCount($n->getFloatValue()),
            'intervalUnit' => fn(ParseNode $n) => $o->setIntervalUnit($n->getEnumValue(QuoteTermOption_intervalUnit::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricing' => fn(ParseNode $n) => $o->setPricing($n->getObjectValue([QuotePricing::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the financing property value. Optional financing offer for this term. When present, customers may pay a down payment and finance the remainder via the referenced FinanceCompany.
     * @return TermFinancing|null
    */
    public function getFinancing(): ?TermFinancing {
        return $this->financing;
    }

    /**
     * Gets the intervalCount property value. Number of intervals
     * @return float|null
    */
    public function getIntervalCount(): ?float {
        return $this->intervalCount;
    }

    /**
     * Gets the intervalUnit property value. Interval unit
     * @return QuoteTermOption_intervalUnit|null
    */
    public function getIntervalUnit(): ?QuoteTermOption_intervalUnit {
        return $this->intervalUnit;
    }

    /**
     * Gets the name property value. Term name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the pricing property value. Pricing for this term
     * @return QuotePricing|null
    */
    public function getPricing(): ?QuotePricing {
        return $this->pricing;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('financing', $this->getFinancing());
        $writer->writeFloatValue('intervalCount', $this->getIntervalCount());
        $writer->writeEnumValue('intervalUnit', $this->getIntervalUnit());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('pricing', $this->getPricing());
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
     * Sets the financing property value. Optional financing offer for this term. When present, customers may pay a down payment and finance the remainder via the referenced FinanceCompany.
     * @param TermFinancing|null $value Value to set for the financing property.
    */
    public function setFinancing(?TermFinancing $value): void {
        $this->financing = $value;
    }

    /**
     * Sets the intervalCount property value. Number of intervals
     * @param float|null $value Value to set for the intervalCount property.
    */
    public function setIntervalCount(?float $value): void {
        $this->intervalCount = $value;
    }

    /**
     * Sets the intervalUnit property value. Interval unit
     * @param QuoteTermOption_intervalUnit|null $value Value to set for the intervalUnit property.
    */
    public function setIntervalUnit(?QuoteTermOption_intervalUnit $value): void {
        $this->intervalUnit = $value;
    }

    /**
     * Sets the name property value. Term name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the pricing property value. Pricing for this term
     * @param QuotePricing|null $value Value to set for the pricing property.
    */
    public function setPricing(?QuotePricing $value): void {
        $this->pricing = $value;
    }

}
