<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyCancellationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $cancelledAt The cancelledAt property
    */
    private ?DateTime $cancelledAt = null;
    
    /**
     * @var string|null $cancelledBy User id who cancelled
    */
    private ?string $cancelledBy = null;
    
    /**
     * @var DateTime|null $effectiveDate The effectiveDate property
    */
    private ?DateTime $effectiveDate = null;
    
    /**
     * @var string|null $reasonCode The reasonCode property
    */
    private ?string $reasonCode = null;
    
    /**
     * @var string|null $reasonDescription The reasonDescription property
    */
    private ?string $reasonDescription = null;
    
    /**
     * @var float|null $returnCommission The returnCommission property
    */
    private ?float $returnCommission = null;
    
    /**
     * @var float|null $returnPremium The returnPremium property
    */
    private ?float $returnPremium = null;
    
    /**
     * @var string|null $source Source: 'admin' | 'carrier_api' | 'system'
    */
    private ?string $source = null;
    
    /**
     * Instantiates a new PolicyCancellationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyCancellationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyCancellationDto {
        return new PolicyCancellationDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the cancelledAt property value. The cancelledAt property
     * @return DateTime|null
    */
    public function getCancelledAt(): ?DateTime {
        return $this->cancelledAt;
    }

    /**
     * Gets the cancelledBy property value. User id who cancelled
     * @return string|null
    */
    public function getCancelledBy(): ?string {
        return $this->cancelledBy;
    }

    /**
     * Gets the effectiveDate property value. The effectiveDate property
     * @return DateTime|null
    */
    public function getEffectiveDate(): ?DateTime {
        return $this->effectiveDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cancelledAt' => fn(ParseNode $n) => $o->setCancelledAt($n->getDateTimeValue()),
            'cancelledBy' => fn(ParseNode $n) => $o->setCancelledBy($n->getStringValue()),
            'effectiveDate' => fn(ParseNode $n) => $o->setEffectiveDate($n->getDateTimeValue()),
            'reasonCode' => fn(ParseNode $n) => $o->setReasonCode($n->getStringValue()),
            'reasonDescription' => fn(ParseNode $n) => $o->setReasonDescription($n->getStringValue()),
            'returnCommission' => fn(ParseNode $n) => $o->setReturnCommission($n->getFloatValue()),
            'returnPremium' => fn(ParseNode $n) => $o->setReturnPremium($n->getFloatValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
        ];
    }

    /**
     * Gets the reasonCode property value. The reasonCode property
     * @return string|null
    */
    public function getReasonCode(): ?string {
        return $this->reasonCode;
    }

    /**
     * Gets the reasonDescription property value. The reasonDescription property
     * @return string|null
    */
    public function getReasonDescription(): ?string {
        return $this->reasonDescription;
    }

    /**
     * Gets the returnCommission property value. The returnCommission property
     * @return float|null
    */
    public function getReturnCommission(): ?float {
        return $this->returnCommission;
    }

    /**
     * Gets the returnPremium property value. The returnPremium property
     * @return float|null
    */
    public function getReturnPremium(): ?float {
        return $this->returnPremium;
    }

    /**
     * Gets the source property value. Source: 'admin' | 'carrier_api' | 'system'
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('cancelledAt', $this->getCancelledAt());
        $writer->writeStringValue('cancelledBy', $this->getCancelledBy());
        $writer->writeDateTimeValue('effectiveDate', $this->getEffectiveDate());
        $writer->writeStringValue('reasonCode', $this->getReasonCode());
        $writer->writeStringValue('reasonDescription', $this->getReasonDescription());
        $writer->writeFloatValue('returnCommission', $this->getReturnCommission());
        $writer->writeFloatValue('returnPremium', $this->getReturnPremium());
        $writer->writeStringValue('source', $this->getSource());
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
     * Sets the cancelledAt property value. The cancelledAt property
     * @param DateTime|null $value Value to set for the cancelledAt property.
    */
    public function setCancelledAt(?DateTime $value): void {
        $this->cancelledAt = $value;
    }

    /**
     * Sets the cancelledBy property value. User id who cancelled
     * @param string|null $value Value to set for the cancelledBy property.
    */
    public function setCancelledBy(?string $value): void {
        $this->cancelledBy = $value;
    }

    /**
     * Sets the effectiveDate property value. The effectiveDate property
     * @param DateTime|null $value Value to set for the effectiveDate property.
    */
    public function setEffectiveDate(?DateTime $value): void {
        $this->effectiveDate = $value;
    }

    /**
     * Sets the reasonCode property value. The reasonCode property
     * @param string|null $value Value to set for the reasonCode property.
    */
    public function setReasonCode(?string $value): void {
        $this->reasonCode = $value;
    }

    /**
     * Sets the reasonDescription property value. The reasonDescription property
     * @param string|null $value Value to set for the reasonDescription property.
    */
    public function setReasonDescription(?string $value): void {
        $this->reasonDescription = $value;
    }

    /**
     * Sets the returnCommission property value. The returnCommission property
     * @param float|null $value Value to set for the returnCommission property.
    */
    public function setReturnCommission(?float $value): void {
        $this->returnCommission = $value;
    }

    /**
     * Sets the returnPremium property value. The returnPremium property
     * @param float|null $value Value to set for the returnPremium property.
    */
    public function setReturnPremium(?float $value): void {
        $this->returnPremium = $value;
    }

    /**
     * Sets the source property value. Source: 'admin' | 'carrier_api' | 'system'
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

}
