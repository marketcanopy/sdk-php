<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyPricingSnapshotDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $basePremium The basePremium property
    */
    private ?float $basePremium = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var array<QuoteFeeLineItem>|null $feeLineItems The feeLineItems property
    */
    private ?array $feeLineItems = null;
    
    /**
     * @var PolicyFinancingSnapshotDto|null $financing The financing property
    */
    private ?PolicyFinancingSnapshotDto $financing = null;
    
    /**
     * @var PolicyFulfillmentSnapshotDto|null $fulfillment The fulfillment property
    */
    private ?PolicyFulfillmentSnapshotDto $fulfillment = null;
    
    /**
     * @var float|null $intervalCount The intervalCount property
    */
    private ?float $intervalCount = null;
    
    /**
     * @var string|null $intervalUnit The intervalUnit property
    */
    private ?string $intervalUnit = null;
    
    /**
     * @var DateTime|null $snapshotAt The snapshotAt property
    */
    private ?DateTime $snapshotAt = null;
    
    /**
     * @var array<QuoteTaxLineItem>|null $taxLineItems The taxLineItems property
    */
    private ?array $taxLineItems = null;
    
    /**
     * @var string|null $termName The termName property
    */
    private ?string $termName = null;
    
    /**
     * @var float|null $totalAmount The totalAmount property
    */
    private ?float $totalAmount = null;
    
    /**
     * @var float|null $totalFees The totalFees property
    */
    private ?float $totalFees = null;
    
    /**
     * @var float|null $totalTaxes The totalTaxes property
    */
    private ?float $totalTaxes = null;
    
    /**
     * Instantiates a new PolicyPricingSnapshotDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyPricingSnapshotDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyPricingSnapshotDto {
        return new PolicyPricingSnapshotDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the basePremium property value. The basePremium property
     * @return float|null
    */
    public function getBasePremium(): ?float {
        return $this->basePremium;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the feeLineItems property value. The feeLineItems property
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
            'financing' => fn(ParseNode $n) => $o->setFinancing($n->getObjectValue([PolicyFinancingSnapshotDto::class, 'createFromDiscriminatorValue'])),
            'fulfillment' => fn(ParseNode $n) => $o->setFulfillment($n->getObjectValue([PolicyFulfillmentSnapshotDto::class, 'createFromDiscriminatorValue'])),
            'intervalCount' => fn(ParseNode $n) => $o->setIntervalCount($n->getFloatValue()),
            'intervalUnit' => fn(ParseNode $n) => $o->setIntervalUnit($n->getStringValue()),
            'snapshotAt' => fn(ParseNode $n) => $o->setSnapshotAt($n->getDateTimeValue()),
            'taxLineItems' => fn(ParseNode $n) => $o->setTaxLineItems($n->getCollectionOfObjectValues([QuoteTaxLineItem::class, 'createFromDiscriminatorValue'])),
            'termName' => fn(ParseNode $n) => $o->setTermName($n->getStringValue()),
            'totalAmount' => fn(ParseNode $n) => $o->setTotalAmount($n->getFloatValue()),
            'totalFees' => fn(ParseNode $n) => $o->setTotalFees($n->getFloatValue()),
            'totalTaxes' => fn(ParseNode $n) => $o->setTotalTaxes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the financing property value. The financing property
     * @return PolicyFinancingSnapshotDto|null
    */
    public function getFinancing(): ?PolicyFinancingSnapshotDto {
        return $this->financing;
    }

    /**
     * Gets the fulfillment property value. The fulfillment property
     * @return PolicyFulfillmentSnapshotDto|null
    */
    public function getFulfillment(): ?PolicyFulfillmentSnapshotDto {
        return $this->fulfillment;
    }

    /**
     * Gets the intervalCount property value. The intervalCount property
     * @return float|null
    */
    public function getIntervalCount(): ?float {
        return $this->intervalCount;
    }

    /**
     * Gets the intervalUnit property value. The intervalUnit property
     * @return string|null
    */
    public function getIntervalUnit(): ?string {
        return $this->intervalUnit;
    }

    /**
     * Gets the snapshotAt property value. The snapshotAt property
     * @return DateTime|null
    */
    public function getSnapshotAt(): ?DateTime {
        return $this->snapshotAt;
    }

    /**
     * Gets the taxLineItems property value. The taxLineItems property
     * @return array<QuoteTaxLineItem>|null
    */
    public function getTaxLineItems(): ?array {
        return $this->taxLineItems;
    }

    /**
     * Gets the termName property value. The termName property
     * @return string|null
    */
    public function getTermName(): ?string {
        return $this->termName;
    }

    /**
     * Gets the totalAmount property value. The totalAmount property
     * @return float|null
    */
    public function getTotalAmount(): ?float {
        return $this->totalAmount;
    }

    /**
     * Gets the totalFees property value. The totalFees property
     * @return float|null
    */
    public function getTotalFees(): ?float {
        return $this->totalFees;
    }

    /**
     * Gets the totalTaxes property value. The totalTaxes property
     * @return float|null
    */
    public function getTotalTaxes(): ?float {
        return $this->totalTaxes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('basePremium', $this->getBasePremium());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeCollectionOfObjectValues('feeLineItems', $this->getFeeLineItems());
        $writer->writeObjectValue('financing', $this->getFinancing());
        $writer->writeObjectValue('fulfillment', $this->getFulfillment());
        $writer->writeFloatValue('intervalCount', $this->getIntervalCount());
        $writer->writeStringValue('intervalUnit', $this->getIntervalUnit());
        $writer->writeDateTimeValue('snapshotAt', $this->getSnapshotAt());
        $writer->writeCollectionOfObjectValues('taxLineItems', $this->getTaxLineItems());
        $writer->writeStringValue('termName', $this->getTermName());
        $writer->writeFloatValue('totalAmount', $this->getTotalAmount());
        $writer->writeFloatValue('totalFees', $this->getTotalFees());
        $writer->writeFloatValue('totalTaxes', $this->getTotalTaxes());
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
     * Sets the basePremium property value. The basePremium property
     * @param float|null $value Value to set for the basePremium property.
    */
    public function setBasePremium(?float $value): void {
        $this->basePremium = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the feeLineItems property value. The feeLineItems property
     * @param array<QuoteFeeLineItem>|null $value Value to set for the feeLineItems property.
    */
    public function setFeeLineItems(?array $value): void {
        $this->feeLineItems = $value;
    }

    /**
     * Sets the financing property value. The financing property
     * @param PolicyFinancingSnapshotDto|null $value Value to set for the financing property.
    */
    public function setFinancing(?PolicyFinancingSnapshotDto $value): void {
        $this->financing = $value;
    }

    /**
     * Sets the fulfillment property value. The fulfillment property
     * @param PolicyFulfillmentSnapshotDto|null $value Value to set for the fulfillment property.
    */
    public function setFulfillment(?PolicyFulfillmentSnapshotDto $value): void {
        $this->fulfillment = $value;
    }

    /**
     * Sets the intervalCount property value. The intervalCount property
     * @param float|null $value Value to set for the intervalCount property.
    */
    public function setIntervalCount(?float $value): void {
        $this->intervalCount = $value;
    }

    /**
     * Sets the intervalUnit property value. The intervalUnit property
     * @param string|null $value Value to set for the intervalUnit property.
    */
    public function setIntervalUnit(?string $value): void {
        $this->intervalUnit = $value;
    }

    /**
     * Sets the snapshotAt property value. The snapshotAt property
     * @param DateTime|null $value Value to set for the snapshotAt property.
    */
    public function setSnapshotAt(?DateTime $value): void {
        $this->snapshotAt = $value;
    }

    /**
     * Sets the taxLineItems property value. The taxLineItems property
     * @param array<QuoteTaxLineItem>|null $value Value to set for the taxLineItems property.
    */
    public function setTaxLineItems(?array $value): void {
        $this->taxLineItems = $value;
    }

    /**
     * Sets the termName property value. The termName property
     * @param string|null $value Value to set for the termName property.
    */
    public function setTermName(?string $value): void {
        $this->termName = $value;
    }

    /**
     * Sets the totalAmount property value. The totalAmount property
     * @param float|null $value Value to set for the totalAmount property.
    */
    public function setTotalAmount(?float $value): void {
        $this->totalAmount = $value;
    }

    /**
     * Sets the totalFees property value. The totalFees property
     * @param float|null $value Value to set for the totalFees property.
    */
    public function setTotalFees(?float $value): void {
        $this->totalFees = $value;
    }

    /**
     * Sets the totalTaxes property value. The totalTaxes property
     * @param float|null $value Value to set for the totalTaxes property.
    */
    public function setTotalTaxes(?float $value): void {
        $this->totalTaxes = $value;
    }

}
