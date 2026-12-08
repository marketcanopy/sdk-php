<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageStatementResponseDto implements AdditionalDataHolder, Parsable 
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
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<UsageStatementMeterDto>|null $meters The meters property
    */
    private ?array $meters = null;
    
    /**
     * @var string|null $periodEnd The periodEnd property
    */
    private ?string $periodEnd = null;
    
    /**
     * @var string|null $periodStart The periodStart property
    */
    private ?string $periodStart = null;
    
    /**
     * @var UsageStatementResponseDto_periodStatus|null $periodStatus The periodStatus property
    */
    private ?UsageStatementResponseDto_periodStatus $periodStatus = null;
    
    /**
     * @var float|null $revision The revision property
    */
    private ?float $revision = null;
    
    /**
     * @var float|null $totalChargeMinor Payable usage total in minor units
    */
    private ?float $totalChargeMinor = null;
    
    /**
     * @var float|null $unpricedEventCount Events not yet priced when the revision was cut
    */
    private ?float $unpricedEventCount = null;
    
    /**
     * Instantiates a new UsageStatementResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageStatementResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageStatementResponseDto {
        return new UsageStatementResponseDto();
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
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([UsageStatementMeterDto::class, 'createFromDiscriminatorValue'])),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getStringValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getStringValue()),
            'periodStatus' => fn(ParseNode $n) => $o->setPeriodStatus($n->getEnumValue(UsageStatementResponseDto_periodStatus::class)),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'totalChargeMinor' => fn(ParseNode $n) => $o->setTotalChargeMinor($n->getFloatValue()),
            'unpricedEventCount' => fn(ParseNode $n) => $o->setUnpricedEventCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the meters property value. The meters property
     * @return array<UsageStatementMeterDto>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the periodEnd property value. The periodEnd property
     * @return string|null
    */
    public function getPeriodEnd(): ?string {
        return $this->periodEnd;
    }

    /**
     * Gets the periodStart property value. The periodStart property
     * @return string|null
    */
    public function getPeriodStart(): ?string {
        return $this->periodStart;
    }

    /**
     * Gets the periodStatus property value. The periodStatus property
     * @return UsageStatementResponseDto_periodStatus|null
    */
    public function getPeriodStatus(): ?UsageStatementResponseDto_periodStatus {
        return $this->periodStatus;
    }

    /**
     * Gets the revision property value. The revision property
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the totalChargeMinor property value. Payable usage total in minor units
     * @return float|null
    */
    public function getTotalChargeMinor(): ?float {
        return $this->totalChargeMinor;
    }

    /**
     * Gets the unpricedEventCount property value. Events not yet priced when the revision was cut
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
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeStringValue('periodEnd', $this->getPeriodEnd());
        $writer->writeStringValue('periodStart', $this->getPeriodStart());
        $writer->writeEnumValue('periodStatus', $this->getPeriodStatus());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the meters property value. The meters property
     * @param array<UsageStatementMeterDto>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the periodEnd property value. The periodEnd property
     * @param string|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?string $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodStart property value. The periodStart property
     * @param string|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?string $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the periodStatus property value. The periodStatus property
     * @param UsageStatementResponseDto_periodStatus|null $value Value to set for the periodStatus property.
    */
    public function setPeriodStatus(?UsageStatementResponseDto_periodStatus $value): void {
        $this->periodStatus = $value;
    }

    /**
     * Sets the revision property value. The revision property
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the totalChargeMinor property value. Payable usage total in minor units
     * @param float|null $value Value to set for the totalChargeMinor property.
    */
    public function setTotalChargeMinor(?float $value): void {
        $this->totalChargeMinor = $value;
    }

    /**
     * Sets the unpricedEventCount property value. Events not yet priced when the revision was cut
     * @param float|null $value Value to set for the unpricedEventCount property.
    */
    public function setUnpricedEventCount(?float $value): void {
        $this->unpricedEventCount = $value;
    }

}
