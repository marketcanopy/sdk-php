<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuotePricing implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $basePremium Base premium before fees
    */
    private ?float $basePremium = null;
    
    /**
     * @var string|null $currency Currency
    */
    private ?string $currency = null;
    
    /**
     * @var array<QuoteFeeLineItem>|null $feeLineItems Individual fee line items
    */
    private ?array $feeLineItems = null;
    
    /**
     * @var QuoteFormulaSnapshot|null $formulaSnapshot The formulaSnapshot property
    */
    private ?QuoteFormulaSnapshot $formulaSnapshot = null;
    
    /**
     * @var QuotePricing_mode|null $mode How price was determined
    */
    private ?QuotePricing_mode $mode = null;
    
    /**
     * @var float|null $originalCalculatedAmount Original calculated amount before manual adjustment
    */
    private ?float $originalCalculatedAmount = null;
    
    /**
     * @var array<QuoteTaxLineItem>|null $taxLineItems Tax line items (e.g. state premium tax, surplus lines tax). Empty when no taxes apply.
    */
    private ?array $taxLineItems = null;
    
    /**
     * @var float|null $totalAmount Total amount (basePremium + totalFees + totalTaxes)
    */
    private ?float $totalAmount = null;
    
    /**
     * @var float|null $totalFees Total fees (sum of all fee line items)
    */
    private ?float $totalFees = null;
    
    /**
     * @var float|null $totalTaxes Total taxes (sum of all tax line items)
    */
    private ?float $totalTaxes = null;
    
    /**
     * @var bool|null $wasManuallyAdjusted True if agent manually adjusted the calculated price
    */
    private ?bool $wasManuallyAdjusted = null;
    
    /**
     * Instantiates a new QuotePricing and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
        $this->setTotalTaxes(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuotePricing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuotePricing {
        return new QuotePricing();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the basePremium property value. Base premium before fees
     * @return float|null
    */
    public function getBasePremium(): ?float {
        return $this->basePremium;
    }

    /**
     * Gets the currency property value. Currency
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the feeLineItems property value. Individual fee line items
     * @return array<QuoteFeeLineItem>|null
    */
    public function getFeeLineItems(): ?array {
        return $this->feeLineItems;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'basePremium' => fn(ParseNode $n) => $o->setBasePremium($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'feeLineItems' => fn(ParseNode $n) => $o->setFeeLineItems($n->getCollectionOfObjectValues([QuoteFeeLineItem::class, 'createFromDiscriminatorValue'])),
            'formulaSnapshot' => fn(ParseNode $n) => $o->setFormulaSnapshot($n->getObjectValue([QuoteFormulaSnapshot::class, 'createFromDiscriminatorValue'])),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(QuotePricing_mode::class)),
            'originalCalculatedAmount' => fn(ParseNode $n) => $o->setOriginalCalculatedAmount($n->getFloatValue()),
            'taxLineItems' => fn(ParseNode $n) => $o->setTaxLineItems($n->getCollectionOfObjectValues([QuoteTaxLineItem::class, 'createFromDiscriminatorValue'])),
            'totalAmount' => fn(ParseNode $n) => $o->setTotalAmount($n->getFloatValue()),
            'totalFees' => fn(ParseNode $n) => $o->setTotalFees($n->getFloatValue()),
            'totalTaxes' => fn(ParseNode $n) => $o->setTotalTaxes($n->getFloatValue()),
            'wasManuallyAdjusted' => fn(ParseNode $n) => $o->setWasManuallyAdjusted($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the formulaSnapshot property value. The formulaSnapshot property
     * @return QuoteFormulaSnapshot|null
    */
    public function getFormulaSnapshot(): ?QuoteFormulaSnapshot {
        return $this->formulaSnapshot;
    }

    /**
     * Gets the mode property value. How price was determined
     * @return QuotePricing_mode|null
    */
    public function getMode(): ?QuotePricing_mode {
        return $this->mode;
    }

    /**
     * Gets the originalCalculatedAmount property value. Original calculated amount before manual adjustment
     * @return float|null
    */
    public function getOriginalCalculatedAmount(): ?float {
        return $this->originalCalculatedAmount;
    }

    /**
     * Gets the taxLineItems property value. Tax line items (e.g. state premium tax, surplus lines tax). Empty when no taxes apply.
     * @return array<QuoteTaxLineItem>|null
    */
    public function getTaxLineItems(): ?array {
        return $this->taxLineItems;
    }

    /**
     * Gets the totalAmount property value. Total amount (basePremium + totalFees + totalTaxes)
     * @return float|null
    */
    public function getTotalAmount(): ?float {
        return $this->totalAmount;
    }

    /**
     * Gets the totalFees property value. Total fees (sum of all fee line items)
     * @return float|null
    */
    public function getTotalFees(): ?float {
        return $this->totalFees;
    }

    /**
     * Gets the totalTaxes property value. Total taxes (sum of all tax line items)
     * @return float|null
    */
    public function getTotalTaxes(): ?float {
        return $this->totalTaxes;
    }

    /**
     * Gets the wasManuallyAdjusted property value. True if agent manually adjusted the calculated price
     * @return bool|null
    */
    public function getWasManuallyAdjusted(): ?bool {
        return $this->wasManuallyAdjusted;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('basePremium', $this->getBasePremium());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeCollectionOfObjectValues('feeLineItems', $this->getFeeLineItems());
        $writer->writeObjectValue('formulaSnapshot', $this->getFormulaSnapshot());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeFloatValue('originalCalculatedAmount', $this->getOriginalCalculatedAmount());
        $writer->writeCollectionOfObjectValues('taxLineItems', $this->getTaxLineItems());
        $writer->writeFloatValue('totalAmount', $this->getTotalAmount());
        $writer->writeFloatValue('totalFees', $this->getTotalFees());
        $writer->writeFloatValue('totalTaxes', $this->getTotalTaxes());
        $writer->writeBooleanValue('wasManuallyAdjusted', $this->getWasManuallyAdjusted());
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
     * Sets the basePremium property value. Base premium before fees
     * @param float|null $value Value to set for the basePremium property.
    */
    public function setBasePremium(?float $value): void {
        $this->basePremium = $value;
    }

    /**
     * Sets the currency property value. Currency
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the feeLineItems property value. Individual fee line items
     * @param array<QuoteFeeLineItem>|null $value Value to set for the feeLineItems property.
    */
    public function setFeeLineItems(?array $value): void {
        $this->feeLineItems = $value;
    }

    /**
     * Sets the formulaSnapshot property value. The formulaSnapshot property
     * @param QuoteFormulaSnapshot|null $value Value to set for the formulaSnapshot property.
    */
    public function setFormulaSnapshot(?QuoteFormulaSnapshot $value): void {
        $this->formulaSnapshot = $value;
    }

    /**
     * Sets the mode property value. How price was determined
     * @param QuotePricing_mode|null $value Value to set for the mode property.
    */
    public function setMode(?QuotePricing_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the originalCalculatedAmount property value. Original calculated amount before manual adjustment
     * @param float|null $value Value to set for the originalCalculatedAmount property.
    */
    public function setOriginalCalculatedAmount(?float $value): void {
        $this->originalCalculatedAmount = $value;
    }

    /**
     * Sets the taxLineItems property value. Tax line items (e.g. state premium tax, surplus lines tax). Empty when no taxes apply.
     * @param array<QuoteTaxLineItem>|null $value Value to set for the taxLineItems property.
    */
    public function setTaxLineItems(?array $value): void {
        $this->taxLineItems = $value;
    }

    /**
     * Sets the totalAmount property value. Total amount (basePremium + totalFees + totalTaxes)
     * @param float|null $value Value to set for the totalAmount property.
    */
    public function setTotalAmount(?float $value): void {
        $this->totalAmount = $value;
    }

    /**
     * Sets the totalFees property value. Total fees (sum of all fee line items)
     * @param float|null $value Value to set for the totalFees property.
    */
    public function setTotalFees(?float $value): void {
        $this->totalFees = $value;
    }

    /**
     * Sets the totalTaxes property value. Total taxes (sum of all tax line items)
     * @param float|null $value Value to set for the totalTaxes property.
    */
    public function setTotalTaxes(?float $value): void {
        $this->totalTaxes = $value;
    }

    /**
     * Sets the wasManuallyAdjusted property value. True if agent manually adjusted the calculated price
     * @param bool|null $value Value to set for the wasManuallyAdjusted property.
    */
    public function setWasManuallyAdjusted(?bool $value): void {
        $this->wasManuallyAdjusted = $value;
    }

}
