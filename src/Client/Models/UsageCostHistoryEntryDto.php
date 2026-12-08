<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageCostHistoryEntryDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $periodEnd The periodEnd property
    */
    private ?string $periodEnd = null;
    
    /**
     * @var string|null $periodId The periodId property
    */
    private ?string $periodId = null;
    
    /**
     * @var string|null $periodStart The periodStart property
    */
    private ?string $periodStart = null;
    
    /**
     * @var float|null $revision Latest statement revision for the period
    */
    private ?float $revision = null;
    
    /**
     * @var float|null $totalChargeMinor The totalChargeMinor property
    */
    private ?float $totalChargeMinor = null;
    
    /**
     * @var float|null $unpricedEventCount Events still awaiting a price
    */
    private ?float $unpricedEventCount = null;
    
    /**
     * Instantiates a new UsageCostHistoryEntryDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageCostHistoryEntryDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageCostHistoryEntryDto {
        return new UsageCostHistoryEntryDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getStringValue()),
            'periodId' => fn(ParseNode $n) => $o->setPeriodId($n->getStringValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getStringValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'totalChargeMinor' => fn(ParseNode $n) => $o->setTotalChargeMinor($n->getFloatValue()),
            'unpricedEventCount' => fn(ParseNode $n) => $o->setUnpricedEventCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the periodEnd property value. The periodEnd property
     * @return string|null
    */
    public function getPeriodEnd(): ?string {
        return $this->periodEnd;
    }

    /**
     * Gets the periodId property value. The periodId property
     * @return string|null
    */
    public function getPeriodId(): ?string {
        return $this->periodId;
    }

    /**
     * Gets the periodStart property value. The periodStart property
     * @return string|null
    */
    public function getPeriodStart(): ?string {
        return $this->periodStart;
    }

    /**
     * Gets the revision property value. Latest statement revision for the period
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the totalChargeMinor property value. The totalChargeMinor property
     * @return float|null
    */
    public function getTotalChargeMinor(): ?float {
        return $this->totalChargeMinor;
    }

    /**
     * Gets the unpricedEventCount property value. Events still awaiting a price
     * @return float|null
    */
    public function getUnpricedEventCount(): ?float {
        return $this->unpricedEventCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('periodEnd', $this->getPeriodEnd());
        $writer->writeStringValue('periodId', $this->getPeriodId());
        $writer->writeStringValue('periodStart', $this->getPeriodStart());
        $writer->writeFloatValue('revision', $this->getRevision());
        $writer->writeFloatValue('totalChargeMinor', $this->getTotalChargeMinor());
        $writer->writeFloatValue('unpricedEventCount', $this->getUnpricedEventCount());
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
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the periodEnd property value. The periodEnd property
     * @param string|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?string $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodId property value. The periodId property
     * @param string|null $value Value to set for the periodId property.
    */
    public function setPeriodId(?string $value): void {
        $this->periodId = $value;
    }

    /**
     * Sets the periodStart property value. The periodStart property
     * @param string|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?string $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the revision property value. Latest statement revision for the period
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the totalChargeMinor property value. The totalChargeMinor property
     * @param float|null $value Value to set for the totalChargeMinor property.
    */
    public function setTotalChargeMinor(?float $value): void {
        $this->totalChargeMinor = $value;
    }

    /**
     * Sets the unpricedEventCount property value. Events still awaiting a price
     * @param float|null $value Value to set for the unpricedEventCount property.
    */
    public function setUnpricedEventCount(?float $value): void {
        $this->unpricedEventCount = $value;
    }

}
