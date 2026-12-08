<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrRateSnapshot implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $buyIncrement Buy-side billing increment in seconds
    */
    private ?float $buyIncrement = null;
    
    /**
     * @var float|null $buyRate Per-minute rate charged by the carrier
    */
    private ?float $buyRate = null;
    
    /**
     * @var string|null $currency ISO 4217 currency of the frozen terms
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $dialPrefix Dial prefix the rate matched
    */
    private ?string $dialPrefix = null;
    
    /**
     * @var string|null $rateId Carrier rate id the terms were frozen from
    */
    private ?string $rateId = null;
    
    /**
     * @var float|null $sellIncrement Sell-side billing increment in seconds
    */
    private ?float $sellIncrement = null;
    
    /**
     * @var float|null $sellMinimum Minimum billable seconds per call
    */
    private ?float $sellMinimum = null;
    
    /**
     * @var float|null $sellRate Per-minute rate billed to the org
    */
    private ?float $sellRate = null;
    
    /**
     * @var DateTime|null $snapshotAt When the terms were frozen
    */
    private ?DateTime $snapshotAt = null;
    
    /**
     * Instantiates a new CdrRateSnapshot and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrRateSnapshot
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrRateSnapshot {
        return new CdrRateSnapshot();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the buyIncrement property value. Buy-side billing increment in seconds
     * @return float|null
    */
    public function getBuyIncrement(): ?float {
        return $this->buyIncrement;
    }

    /**
     * Gets the buyRate property value. Per-minute rate charged by the carrier
     * @return float|null
    */
    public function getBuyRate(): ?float {
        return $this->buyRate;
    }

    /**
     * Gets the currency property value. ISO 4217 currency of the frozen terms
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the dialPrefix property value. Dial prefix the rate matched
     * @return string|null
    */
    public function getDialPrefix(): ?string {
        return $this->dialPrefix;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'buyIncrement' => fn(ParseNode $n) => $o->setBuyIncrement($n->getFloatValue()),
            'buyRate' => fn(ParseNode $n) => $o->setBuyRate($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'dialPrefix' => fn(ParseNode $n) => $o->setDialPrefix($n->getStringValue()),
            'rateId' => fn(ParseNode $n) => $o->setRateId($n->getStringValue()),
            'sellIncrement' => fn(ParseNode $n) => $o->setSellIncrement($n->getFloatValue()),
            'sellMinimum' => fn(ParseNode $n) => $o->setSellMinimum($n->getFloatValue()),
            'sellRate' => fn(ParseNode $n) => $o->setSellRate($n->getFloatValue()),
            'snapshotAt' => fn(ParseNode $n) => $o->setSnapshotAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the rateId property value. Carrier rate id the terms were frozen from
     * @return string|null
    */
    public function getRateId(): ?string {
        return $this->rateId;
    }

    /**
     * Gets the sellIncrement property value. Sell-side billing increment in seconds
     * @return float|null
    */
    public function getSellIncrement(): ?float {
        return $this->sellIncrement;
    }

    /**
     * Gets the sellMinimum property value. Minimum billable seconds per call
     * @return float|null
    */
    public function getSellMinimum(): ?float {
        return $this->sellMinimum;
    }

    /**
     * Gets the sellRate property value. Per-minute rate billed to the org
     * @return float|null
    */
    public function getSellRate(): ?float {
        return $this->sellRate;
    }

    /**
     * Gets the snapshotAt property value. When the terms were frozen
     * @return DateTime|null
    */
    public function getSnapshotAt(): ?DateTime {
        return $this->snapshotAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('buyIncrement', $this->getBuyIncrement());
        $writer->writeFloatValue('buyRate', $this->getBuyRate());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('dialPrefix', $this->getDialPrefix());
        $writer->writeStringValue('rateId', $this->getRateId());
        $writer->writeFloatValue('sellIncrement', $this->getSellIncrement());
        $writer->writeFloatValue('sellMinimum', $this->getSellMinimum());
        $writer->writeFloatValue('sellRate', $this->getSellRate());
        $writer->writeDateTimeValue('snapshotAt', $this->getSnapshotAt());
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
     * Sets the buyIncrement property value. Buy-side billing increment in seconds
     * @param float|null $value Value to set for the buyIncrement property.
    */
    public function setBuyIncrement(?float $value): void {
        $this->buyIncrement = $value;
    }

    /**
     * Sets the buyRate property value. Per-minute rate charged by the carrier
     * @param float|null $value Value to set for the buyRate property.
    */
    public function setBuyRate(?float $value): void {
        $this->buyRate = $value;
    }

    /**
     * Sets the currency property value. ISO 4217 currency of the frozen terms
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the dialPrefix property value. Dial prefix the rate matched
     * @param string|null $value Value to set for the dialPrefix property.
    */
    public function setDialPrefix(?string $value): void {
        $this->dialPrefix = $value;
    }

    /**
     * Sets the rateId property value. Carrier rate id the terms were frozen from
     * @param string|null $value Value to set for the rateId property.
    */
    public function setRateId(?string $value): void {
        $this->rateId = $value;
    }

    /**
     * Sets the sellIncrement property value. Sell-side billing increment in seconds
     * @param float|null $value Value to set for the sellIncrement property.
    */
    public function setSellIncrement(?float $value): void {
        $this->sellIncrement = $value;
    }

    /**
     * Sets the sellMinimum property value. Minimum billable seconds per call
     * @param float|null $value Value to set for the sellMinimum property.
    */
    public function setSellMinimum(?float $value): void {
        $this->sellMinimum = $value;
    }

    /**
     * Sets the sellRate property value. Per-minute rate billed to the org
     * @param float|null $value Value to set for the sellRate property.
    */
    public function setSellRate(?float $value): void {
        $this->sellRate = $value;
    }

    /**
     * Sets the snapshotAt property value. When the terms were frozen
     * @param DateTime|null $value Value to set for the snapshotAt property.
    */
    public function setSnapshotAt(?DateTime $value): void {
        $this->snapshotAt = $value;
    }

}
