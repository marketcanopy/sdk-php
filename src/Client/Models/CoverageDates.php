<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CoverageDates implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CoverageDates_effectiveDateMode|null $effectiveDateMode How the quote effective date is determined. `source_field` requires a synced product (sourceRef) and a resolvable sourceFieldPath.
    */
    private ?CoverageDates_effectiveDateMode $effectiveDateMode = null;
    
    /**
     * @var float|null $maxFutureMonths For `customer_selectable`: the furthest the customer may post-date the effective date, in months from today. Defaults to 3.
    */
    private ?float $maxFutureMonths = null;
    
    /**
     * @var float|null $quoteValidityDays How many days a generated quote remains valid (sets validUntil = createdAt + this). Defaults to 30.
    */
    private ?float $quoteValidityDays = null;
    
    /**
     * @var string|null $sourceFieldPath For `source_field`: dot-path into application.answers where the effective date is read (e.g. "bond.effective_date"). Required when effectiveDateMode is source_field.
    */
    private ?string $sourceFieldPath = null;
    
    /**
     * Instantiates a new CoverageDates and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CoverageDates
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CoverageDates {
        return new CoverageDates();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the effectiveDateMode property value. How the quote effective date is determined. `source_field` requires a synced product (sourceRef) and a resolvable sourceFieldPath.
     * @return CoverageDates_effectiveDateMode|null
    */
    public function getEffectiveDateMode(): ?CoverageDates_effectiveDateMode {
        return $this->effectiveDateMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'effectiveDateMode' => fn(ParseNode $n) => $o->setEffectiveDateMode($n->getEnumValue(CoverageDates_effectiveDateMode::class)),
            'maxFutureMonths' => fn(ParseNode $n) => $o->setMaxFutureMonths($n->getFloatValue()),
            'quoteValidityDays' => fn(ParseNode $n) => $o->setQuoteValidityDays($n->getFloatValue()),
            'sourceFieldPath' => fn(ParseNode $n) => $o->setSourceFieldPath($n->getStringValue()),
        ];
    }

    /**
     * Gets the maxFutureMonths property value. For `customer_selectable`: the furthest the customer may post-date the effective date, in months from today. Defaults to 3.
     * @return float|null
    */
    public function getMaxFutureMonths(): ?float {
        return $this->maxFutureMonths;
    }

    /**
     * Gets the quoteValidityDays property value. How many days a generated quote remains valid (sets validUntil = createdAt + this). Defaults to 30.
     * @return float|null
    */
    public function getQuoteValidityDays(): ?float {
        return $this->quoteValidityDays;
    }

    /**
     * Gets the sourceFieldPath property value. For `source_field`: dot-path into application.answers where the effective date is read (e.g. "bond.effective_date"). Required when effectiveDateMode is source_field.
     * @return string|null
    */
    public function getSourceFieldPath(): ?string {
        return $this->sourceFieldPath;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('effectiveDateMode', $this->getEffectiveDateMode());
        $writer->writeFloatValue('maxFutureMonths', $this->getMaxFutureMonths());
        $writer->writeFloatValue('quoteValidityDays', $this->getQuoteValidityDays());
        $writer->writeStringValue('sourceFieldPath', $this->getSourceFieldPath());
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
     * Sets the effectiveDateMode property value. How the quote effective date is determined. `source_field` requires a synced product (sourceRef) and a resolvable sourceFieldPath.
     * @param CoverageDates_effectiveDateMode|null $value Value to set for the effectiveDateMode property.
    */
    public function setEffectiveDateMode(?CoverageDates_effectiveDateMode $value): void {
        $this->effectiveDateMode = $value;
    }

    /**
     * Sets the maxFutureMonths property value. For `customer_selectable`: the furthest the customer may post-date the effective date, in months from today. Defaults to 3.
     * @param float|null $value Value to set for the maxFutureMonths property.
    */
    public function setMaxFutureMonths(?float $value): void {
        $this->maxFutureMonths = $value;
    }

    /**
     * Sets the quoteValidityDays property value. How many days a generated quote remains valid (sets validUntil = createdAt + this). Defaults to 30.
     * @param float|null $value Value to set for the quoteValidityDays property.
    */
    public function setQuoteValidityDays(?float $value): void {
        $this->quoteValidityDays = $value;
    }

    /**
     * Sets the sourceFieldPath property value. For `source_field`: dot-path into application.answers where the effective date is read (e.g. "bond.effective_date"). Required when effectiveDateMode is source_field.
     * @param string|null $value Value to set for the sourceFieldPath property.
    */
    public function setSourceFieldPath(?string $value): void {
        $this->sourceFieldPath = $value;
    }

}
