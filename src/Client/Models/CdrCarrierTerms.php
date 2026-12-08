<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCarrierTerms implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $currency ISO 4217 currency of these terms
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $dialPrefix Dial prefix the rate matched
    */
    private ?string $dialPrefix = null;
    
    /**
     * @var float|null $incrementSeconds Billing increment in seconds
    */
    private ?float $incrementSeconds = null;
    
    /**
     * @var float|null $minimumSeconds Minimum billable seconds
    */
    private ?float $minimumSeconds = null;
    
    /**
     * @var string|null $rateId Rate row the terms were frozen from
    */
    private ?string $rateId = null;
    
    /**
     * @var float|null $ratePerMinuteScaled Per-minute rate at 10^-9 currency units
    */
    private ?float $ratePerMinuteScaled = null;
    
    /**
     * Instantiates a new CdrCarrierTerms and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCarrierTerms
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCarrierTerms {
        return new CdrCarrierTerms();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currency property value. ISO 4217 currency of these terms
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
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'dialPrefix' => fn(ParseNode $n) => $o->setDialPrefix($n->getStringValue()),
            'incrementSeconds' => fn(ParseNode $n) => $o->setIncrementSeconds($n->getFloatValue()),
            'minimumSeconds' => fn(ParseNode $n) => $o->setMinimumSeconds($n->getFloatValue()),
            'rateId' => fn(ParseNode $n) => $o->setRateId($n->getStringValue()),
            'ratePerMinuteScaled' => fn(ParseNode $n) => $o->setRatePerMinuteScaled($n->getFloatValue()),
        ];
    }

    /**
     * Gets the incrementSeconds property value. Billing increment in seconds
     * @return float|null
    */
    public function getIncrementSeconds(): ?float {
        return $this->incrementSeconds;
    }

    /**
     * Gets the minimumSeconds property value. Minimum billable seconds
     * @return float|null
    */
    public function getMinimumSeconds(): ?float {
        return $this->minimumSeconds;
    }

    /**
     * Gets the rateId property value. Rate row the terms were frozen from
     * @return string|null
    */
    public function getRateId(): ?string {
        return $this->rateId;
    }

    /**
     * Gets the ratePerMinuteScaled property value. Per-minute rate at 10^-9 currency units
     * @return float|null
    */
    public function getRatePerMinuteScaled(): ?float {
        return $this->ratePerMinuteScaled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('dialPrefix', $this->getDialPrefix());
        $writer->writeFloatValue('incrementSeconds', $this->getIncrementSeconds());
        $writer->writeFloatValue('minimumSeconds', $this->getMinimumSeconds());
        $writer->writeStringValue('rateId', $this->getRateId());
        $writer->writeFloatValue('ratePerMinuteScaled', $this->getRatePerMinuteScaled());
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
     * Sets the currency property value. ISO 4217 currency of these terms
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
     * Sets the incrementSeconds property value. Billing increment in seconds
     * @param float|null $value Value to set for the incrementSeconds property.
    */
    public function setIncrementSeconds(?float $value): void {
        $this->incrementSeconds = $value;
    }

    /**
     * Sets the minimumSeconds property value. Minimum billable seconds
     * @param float|null $value Value to set for the minimumSeconds property.
    */
    public function setMinimumSeconds(?float $value): void {
        $this->minimumSeconds = $value;
    }

    /**
     * Sets the rateId property value. Rate row the terms were frozen from
     * @param string|null $value Value to set for the rateId property.
    */
    public function setRateId(?string $value): void {
        $this->rateId = $value;
    }

    /**
     * Sets the ratePerMinuteScaled property value. Per-minute rate at 10^-9 currency units
     * @param float|null $value Value to set for the ratePerMinuteScaled property.
    */
    public function setRatePerMinuteScaled(?float $value): void {
        $this->ratePerMinuteScaled = $value;
    }

}
