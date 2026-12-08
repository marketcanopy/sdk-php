<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCostMeta implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CdrCarrierAdmission>|null $admissions The admissions property
    */
    private ?array $admissions = null;
    
    /**
     * @var float|null $billedCost The billedCost property
    */
    private ?float $billedCost = null;
    
    /**
     * @var float|null $carrierProjectedCost Carrier price summed from the legs
    */
    private ?float $carrierProjectedCost = null;
    
    /**
     * @var float|null $cnamCost Wallet-funded CNAM lookup price (ADR 0273)
    */
    private ?float $cnamCost = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var float|null $providerCost The providerCost property
    */
    private ?float $providerCost = null;
    
    /**
     * @var string|null $rateId The rateId property
    */
    private ?string $rateId = null;
    
    /**
     * @var CdrRateSnapshot|null $rateSnapshot The rateSnapshot property
    */
    private ?CdrRateSnapshot $rateSnapshot = null;
    
    /**
     * Instantiates a new CdrCostMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCostMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCostMeta {
        return new CdrCostMeta();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the admissions property value. The admissions property
     * @return array<CdrCarrierAdmission>|null
    */
    public function getAdmissions(): ?array {
        return $this->admissions;
    }

    /**
     * Gets the billedCost property value. The billedCost property
     * @return float|null
    */
    public function getBilledCost(): ?float {
        return $this->billedCost;
    }

    /**
     * Gets the carrierProjectedCost property value. Carrier price summed from the legs
     * @return float|null
    */
    public function getCarrierProjectedCost(): ?float {
        return $this->carrierProjectedCost;
    }

    /**
     * Gets the cnamCost property value. Wallet-funded CNAM lookup price (ADR 0273)
     * @return float|null
    */
    public function getCnamCost(): ?float {
        return $this->cnamCost;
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
            'admissions' => fn(ParseNode $n) => $o->setAdmissions($n->getCollectionOfObjectValues([CdrCarrierAdmission::class, 'createFromDiscriminatorValue'])),
            'billedCost' => fn(ParseNode $n) => $o->setBilledCost($n->getFloatValue()),
            'carrierProjectedCost' => fn(ParseNode $n) => $o->setCarrierProjectedCost($n->getFloatValue()),
            'cnamCost' => fn(ParseNode $n) => $o->setCnamCost($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'providerCost' => fn(ParseNode $n) => $o->setProviderCost($n->getFloatValue()),
            'rateId' => fn(ParseNode $n) => $o->setRateId($n->getStringValue()),
            'rateSnapshot' => fn(ParseNode $n) => $o->setRateSnapshot($n->getObjectValue([CdrRateSnapshot::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the providerCost property value. The providerCost property
     * @return float|null
    */
    public function getProviderCost(): ?float {
        return $this->providerCost;
    }

    /**
     * Gets the rateId property value. The rateId property
     * @return string|null
    */
    public function getRateId(): ?string {
        return $this->rateId;
    }

    /**
     * Gets the rateSnapshot property value. The rateSnapshot property
     * @return CdrRateSnapshot|null
    */
    public function getRateSnapshot(): ?CdrRateSnapshot {
        return $this->rateSnapshot;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('admissions', $this->getAdmissions());
        $writer->writeFloatValue('billedCost', $this->getBilledCost());
        $writer->writeFloatValue('carrierProjectedCost', $this->getCarrierProjectedCost());
        $writer->writeFloatValue('cnamCost', $this->getCnamCost());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeFloatValue('providerCost', $this->getProviderCost());
        $writer->writeStringValue('rateId', $this->getRateId());
        $writer->writeObjectValue('rateSnapshot', $this->getRateSnapshot());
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
     * Sets the admissions property value. The admissions property
     * @param array<CdrCarrierAdmission>|null $value Value to set for the admissions property.
    */
    public function setAdmissions(?array $value): void {
        $this->admissions = $value;
    }

    /**
     * Sets the billedCost property value. The billedCost property
     * @param float|null $value Value to set for the billedCost property.
    */
    public function setBilledCost(?float $value): void {
        $this->billedCost = $value;
    }

    /**
     * Sets the carrierProjectedCost property value. Carrier price summed from the legs
     * @param float|null $value Value to set for the carrierProjectedCost property.
    */
    public function setCarrierProjectedCost(?float $value): void {
        $this->carrierProjectedCost = $value;
    }

    /**
     * Sets the cnamCost property value. Wallet-funded CNAM lookup price (ADR 0273)
     * @param float|null $value Value to set for the cnamCost property.
    */
    public function setCnamCost(?float $value): void {
        $this->cnamCost = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the providerCost property value. The providerCost property
     * @param float|null $value Value to set for the providerCost property.
    */
    public function setProviderCost(?float $value): void {
        $this->providerCost = $value;
    }

    /**
     * Sets the rateId property value. The rateId property
     * @param string|null $value Value to set for the rateId property.
    */
    public function setRateId(?string $value): void {
        $this->rateId = $value;
    }

    /**
     * Sets the rateSnapshot property value. The rateSnapshot property
     * @param CdrRateSnapshot|null $value Value to set for the rateSnapshot property.
    */
    public function setRateSnapshot(?CdrRateSnapshot $value): void {
        $this->rateSnapshot = $value;
    }

}
