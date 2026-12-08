<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UsageMeterPositionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $chargedQuantity Quantity billed beyond the allowance
    */
    private ?float $chargedQuantity = null;
    
    /**
     * @var float|null $consumedQuantity Allowance-covered plus charged quantity
    */
    private ?float $consumedQuantity = null;
    
    /**
     * @var float|null $customerChargeMinor Customer cost for this meter, in minor units
    */
    private ?float $customerChargeMinor = null;
    
    /**
     * @var IncludedUsageDisplay|null $display ai.included-usage only: included, used and remaining in the unit its grants are shown in, when they share one, else in dollars (ADR 0567 decision 4)
    */
    private ?IncludedUsageDisplay $display = null;
    
    /**
     * @var array<UsageIncludedGrantPositionDto>|null $grants ai.included-usage only: each grant of the period in the unit its plan states it in
    */
    private ?array $grants = null;
    
    /**
     * @var float|null $includedQuantity Quantity the plan allowance granted
    */
    private ?float $includedQuantity = null;
    
    /**
     * @var float|null $includedValueScaled ai.included-usage, and a legacy ai.tokens pool: the included AI usage in money, at 10^-9 currency units (ADR 0492 decision 8)
    */
    private ?float $includedValueScaled = null;
    
    /**
     * @var string|null $meterKey The meterKey property
    */
    private ?string $meterKey = null;
    
    /**
     * @var UsageMeterPresentationDto|null $presentation The presentation property
    */
    private ?UsageMeterPresentationDto $presentation = null;
    
    /**
     * @var float|null $remainingQuantity Allowance still available; never negative
    */
    private ?float $remainingQuantity = null;
    
    /**
     * @var float|null $remainingValueScaled ai.included-usage and a legacy ai.tokens pool: the included AI usage left, at 10^-9
    */
    private ?float $remainingValueScaled = null;
    
    /**
     * @var float|null $reservedQuantity Allowance held by live capacity leases
    */
    private ?float $reservedQuantity = null;
    
    /**
     * @var array<UsageSelectionPositionDto>|null $selections ai.tokens only: the meter broken down by selection
    */
    private ?array $selections = null;
    
    /**
     * @var array<float>|null $thresholdsReached ai.included-usage only: which of the 50%, 80% and 100% thresholds the amount used has reached (ADR 0492 decision 8)
    */
    private ?array $thresholdsReached = null;
    
    /**
     * @var float|null $usedValueScaled ai.included-usage and a legacy ai.tokens pool: the included AI usage drawn, at 10^-9
    */
    private ?float $usedValueScaled = null;
    
    /**
     * Instantiates a new UsageMeterPositionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageMeterPositionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageMeterPositionDto {
        return new UsageMeterPositionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chargedQuantity property value. Quantity billed beyond the allowance
     * @return float|null
    */
    public function getChargedQuantity(): ?float {
        return $this->chargedQuantity;
    }

    /**
     * Gets the consumedQuantity property value. Allowance-covered plus charged quantity
     * @return float|null
    */
    public function getConsumedQuantity(): ?float {
        return $this->consumedQuantity;
    }

    /**
     * Gets the customerChargeMinor property value. Customer cost for this meter, in minor units
     * @return float|null
    */
    public function getCustomerChargeMinor(): ?float {
        return $this->customerChargeMinor;
    }

    /**
     * Gets the display property value. ai.included-usage only: included, used and remaining in the unit its grants are shown in, when they share one, else in dollars (ADR 0567 decision 4)
     * @return IncludedUsageDisplay|null
    */
    public function getDisplay(): ?IncludedUsageDisplay {
        return $this->display;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'chargedQuantity' => fn(ParseNode $n) => $o->setChargedQuantity($n->getFloatValue()),
            'consumedQuantity' => fn(ParseNode $n) => $o->setConsumedQuantity($n->getFloatValue()),
            'customerChargeMinor' => fn(ParseNode $n) => $o->setCustomerChargeMinor($n->getFloatValue()),
            'display' => fn(ParseNode $n) => $o->setDisplay($n->getObjectValue([IncludedUsageDisplay::class, 'createFromDiscriminatorValue'])),
            'grants' => fn(ParseNode $n) => $o->setGrants($n->getCollectionOfObjectValues([UsageIncludedGrantPositionDto::class, 'createFromDiscriminatorValue'])),
            'includedQuantity' => fn(ParseNode $n) => $o->setIncludedQuantity($n->getFloatValue()),
            'includedValueScaled' => fn(ParseNode $n) => $o->setIncludedValueScaled($n->getFloatValue()),
            'meterKey' => fn(ParseNode $n) => $o->setMeterKey($n->getStringValue()),
            'presentation' => fn(ParseNode $n) => $o->setPresentation($n->getObjectValue([UsageMeterPresentationDto::class, 'createFromDiscriminatorValue'])),
            'remainingQuantity' => fn(ParseNode $n) => $o->setRemainingQuantity($n->getFloatValue()),
            'remainingValueScaled' => fn(ParseNode $n) => $o->setRemainingValueScaled($n->getFloatValue()),
            'reservedQuantity' => fn(ParseNode $n) => $o->setReservedQuantity($n->getFloatValue()),
            'selections' => fn(ParseNode $n) => $o->setSelections($n->getCollectionOfObjectValues([UsageSelectionPositionDto::class, 'createFromDiscriminatorValue'])),
            'thresholdsReached' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setThresholdsReached($val);
            },
            'usedValueScaled' => fn(ParseNode $n) => $o->setUsedValueScaled($n->getFloatValue()),
        ];
    }

    /**
     * Gets the grants property value. ai.included-usage only: each grant of the period in the unit its plan states it in
     * @return array<UsageIncludedGrantPositionDto>|null
    */
    public function getGrants(): ?array {
        return $this->grants;
    }

    /**
     * Gets the includedQuantity property value. Quantity the plan allowance granted
     * @return float|null
    */
    public function getIncludedQuantity(): ?float {
        return $this->includedQuantity;
    }

    /**
     * Gets the includedValueScaled property value. ai.included-usage, and a legacy ai.tokens pool: the included AI usage in money, at 10^-9 currency units (ADR 0492 decision 8)
     * @return float|null
    */
    public function getIncludedValueScaled(): ?float {
        return $this->includedValueScaled;
    }

    /**
     * Gets the meterKey property value. The meterKey property
     * @return string|null
    */
    public function getMeterKey(): ?string {
        return $this->meterKey;
    }

    /**
     * Gets the presentation property value. The presentation property
     * @return UsageMeterPresentationDto|null
    */
    public function getPresentation(): ?UsageMeterPresentationDto {
        return $this->presentation;
    }

    /**
     * Gets the remainingQuantity property value. Allowance still available; never negative
     * @return float|null
    */
    public function getRemainingQuantity(): ?float {
        return $this->remainingQuantity;
    }

    /**
     * Gets the remainingValueScaled property value. ai.included-usage and a legacy ai.tokens pool: the included AI usage left, at 10^-9
     * @return float|null
    */
    public function getRemainingValueScaled(): ?float {
        return $this->remainingValueScaled;
    }

    /**
     * Gets the reservedQuantity property value. Allowance held by live capacity leases
     * @return float|null
    */
    public function getReservedQuantity(): ?float {
        return $this->reservedQuantity;
    }

    /**
     * Gets the selections property value. ai.tokens only: the meter broken down by selection
     * @return array<UsageSelectionPositionDto>|null
    */
    public function getSelections(): ?array {
        return $this->selections;
    }

    /**
     * Gets the thresholdsReached property value. ai.included-usage only: which of the 50%, 80% and 100% thresholds the amount used has reached (ADR 0492 decision 8)
     * @return array<float>|null
    */
    public function getThresholdsReached(): ?array {
        return $this->thresholdsReached;
    }

    /**
     * Gets the usedValueScaled property value. ai.included-usage and a legacy ai.tokens pool: the included AI usage drawn, at 10^-9
     * @return float|null
    */
    public function getUsedValueScaled(): ?float {
        return $this->usedValueScaled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('chargedQuantity', $this->getChargedQuantity());
        $writer->writeFloatValue('consumedQuantity', $this->getConsumedQuantity());
        $writer->writeFloatValue('customerChargeMinor', $this->getCustomerChargeMinor());
        $writer->writeObjectValue('display', $this->getDisplay());
        $writer->writeCollectionOfObjectValues('grants', $this->getGrants());
        $writer->writeFloatValue('includedQuantity', $this->getIncludedQuantity());
        $writer->writeFloatValue('includedValueScaled', $this->getIncludedValueScaled());
        $writer->writeStringValue('meterKey', $this->getMeterKey());
        $writer->writeObjectValue('presentation', $this->getPresentation());
        $writer->writeFloatValue('remainingQuantity', $this->getRemainingQuantity());
        $writer->writeFloatValue('remainingValueScaled', $this->getRemainingValueScaled());
        $writer->writeFloatValue('reservedQuantity', $this->getReservedQuantity());
        $writer->writeCollectionOfObjectValues('selections', $this->getSelections());
        $writer->writeCollectionOfPrimitiveValues('thresholdsReached', $this->getThresholdsReached());
        $writer->writeFloatValue('usedValueScaled', $this->getUsedValueScaled());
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
     * Sets the chargedQuantity property value. Quantity billed beyond the allowance
     * @param float|null $value Value to set for the chargedQuantity property.
    */
    public function setChargedQuantity(?float $value): void {
        $this->chargedQuantity = $value;
    }

    /**
     * Sets the consumedQuantity property value. Allowance-covered plus charged quantity
     * @param float|null $value Value to set for the consumedQuantity property.
    */
    public function setConsumedQuantity(?float $value): void {
        $this->consumedQuantity = $value;
    }

    /**
     * Sets the customerChargeMinor property value. Customer cost for this meter, in minor units
     * @param float|null $value Value to set for the customerChargeMinor property.
    */
    public function setCustomerChargeMinor(?float $value): void {
        $this->customerChargeMinor = $value;
    }

    /**
     * Sets the display property value. ai.included-usage only: included, used and remaining in the unit its grants are shown in, when they share one, else in dollars (ADR 0567 decision 4)
     * @param IncludedUsageDisplay|null $value Value to set for the display property.
    */
    public function setDisplay(?IncludedUsageDisplay $value): void {
        $this->display = $value;
    }

    /**
     * Sets the grants property value. ai.included-usage only: each grant of the period in the unit its plan states it in
     * @param array<UsageIncludedGrantPositionDto>|null $value Value to set for the grants property.
    */
    public function setGrants(?array $value): void {
        $this->grants = $value;
    }

    /**
     * Sets the includedQuantity property value. Quantity the plan allowance granted
     * @param float|null $value Value to set for the includedQuantity property.
    */
    public function setIncludedQuantity(?float $value): void {
        $this->includedQuantity = $value;
    }

    /**
     * Sets the includedValueScaled property value. ai.included-usage, and a legacy ai.tokens pool: the included AI usage in money, at 10^-9 currency units (ADR 0492 decision 8)
     * @param float|null $value Value to set for the includedValueScaled property.
    */
    public function setIncludedValueScaled(?float $value): void {
        $this->includedValueScaled = $value;
    }

    /**
     * Sets the meterKey property value. The meterKey property
     * @param string|null $value Value to set for the meterKey property.
    */
    public function setMeterKey(?string $value): void {
        $this->meterKey = $value;
    }

    /**
     * Sets the presentation property value. The presentation property
     * @param UsageMeterPresentationDto|null $value Value to set for the presentation property.
    */
    public function setPresentation(?UsageMeterPresentationDto $value): void {
        $this->presentation = $value;
    }

    /**
     * Sets the remainingQuantity property value. Allowance still available; never negative
     * @param float|null $value Value to set for the remainingQuantity property.
    */
    public function setRemainingQuantity(?float $value): void {
        $this->remainingQuantity = $value;
    }

    /**
     * Sets the remainingValueScaled property value. ai.included-usage and a legacy ai.tokens pool: the included AI usage left, at 10^-9
     * @param float|null $value Value to set for the remainingValueScaled property.
    */
    public function setRemainingValueScaled(?float $value): void {
        $this->remainingValueScaled = $value;
    }

    /**
     * Sets the reservedQuantity property value. Allowance held by live capacity leases
     * @param float|null $value Value to set for the reservedQuantity property.
    */
    public function setReservedQuantity(?float $value): void {
        $this->reservedQuantity = $value;
    }

    /**
     * Sets the selections property value. ai.tokens only: the meter broken down by selection
     * @param array<UsageSelectionPositionDto>|null $value Value to set for the selections property.
    */
    public function setSelections(?array $value): void {
        $this->selections = $value;
    }

    /**
     * Sets the thresholdsReached property value. ai.included-usage only: which of the 50%, 80% and 100% thresholds the amount used has reached (ADR 0492 decision 8)
     * @param array<float>|null $value Value to set for the thresholdsReached property.
    */
    public function setThresholdsReached(?array $value): void {
        $this->thresholdsReached = $value;
    }

    /**
     * Sets the usedValueScaled property value. ai.included-usage and a legacy ai.tokens pool: the included AI usage drawn, at 10^-9
     * @param float|null $value Value to set for the usedValueScaled property.
    */
    public function setUsedValueScaled(?float $value): void {
        $this->usedValueScaled = $value;
    }

}
