<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberPurchaseContext implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $creditBalance Current prepaid balance
    */
    private ?float $creditBalance = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $defaultCountry Country to preselect, from the organization's address
    */
    private ?string $defaultCountry = null;
    
    /**
     * @var string|null $defaultRegion Region to preselect, from the organization's address
    */
    private ?string $defaultRegion = null;
    
    /**
     * @var float|null $includedNumbersRemaining Numbers the organization's plans still pay for (ADR 0443): one per licence plus four for the organization, less the plan-funded numbers its billing family holds
    */
    private ?float $includedNumbersRemaining = null;
    
    /**
     * @var array<VoipNumberOfferingAvailability>|null $offerings Number classes on sale for the requested `country`, or for `defaultCountry` when none is given
    */
    private ?array $offerings = null;
    
    /**
     * @var bool|null $purchasingEnabled Whether any carrier is currently selling
    */
    private ?bool $purchasingEnabled = null;
    
    /**
     * Instantiates a new VoipNumberPurchaseContext and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberPurchaseContext
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberPurchaseContext {
        return new VoipNumberPurchaseContext();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the creditBalance property value. Current prepaid balance
     * @return float|null
    */
    public function getCreditBalance(): ?float {
        return $this->creditBalance;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the defaultCountry property value. Country to preselect, from the organization's address
     * @return string|null
    */
    public function getDefaultCountry(): ?string {
        return $this->defaultCountry;
    }

    /**
     * Gets the defaultRegion property value. Region to preselect, from the organization's address
     * @return string|null
    */
    public function getDefaultRegion(): ?string {
        return $this->defaultRegion;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'creditBalance' => fn(ParseNode $n) => $o->setCreditBalance($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'defaultCountry' => fn(ParseNode $n) => $o->setDefaultCountry($n->getStringValue()),
            'defaultRegion' => fn(ParseNode $n) => $o->setDefaultRegion($n->getStringValue()),
            'includedNumbersRemaining' => fn(ParseNode $n) => $o->setIncludedNumbersRemaining($n->getFloatValue()),
            'offerings' => fn(ParseNode $n) => $o->setOfferings($n->getCollectionOfObjectValues([VoipNumberOfferingAvailability::class, 'createFromDiscriminatorValue'])),
            'purchasingEnabled' => fn(ParseNode $n) => $o->setPurchasingEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the includedNumbersRemaining property value. Numbers the organization's plans still pay for (ADR 0443): one per licence plus four for the organization, less the plan-funded numbers its billing family holds
     * @return float|null
    */
    public function getIncludedNumbersRemaining(): ?float {
        return $this->includedNumbersRemaining;
    }

    /**
     * Gets the offerings property value. Number classes on sale for the requested `country`, or for `defaultCountry` when none is given
     * @return array<VoipNumberOfferingAvailability>|null
    */
    public function getOfferings(): ?array {
        return $this->offerings;
    }

    /**
     * Gets the purchasingEnabled property value. Whether any carrier is currently selling
     * @return bool|null
    */
    public function getPurchasingEnabled(): ?bool {
        return $this->purchasingEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('creditBalance', $this->getCreditBalance());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('defaultCountry', $this->getDefaultCountry());
        $writer->writeStringValue('defaultRegion', $this->getDefaultRegion());
        $writer->writeFloatValue('includedNumbersRemaining', $this->getIncludedNumbersRemaining());
        $writer->writeCollectionOfObjectValues('offerings', $this->getOfferings());
        $writer->writeBooleanValue('purchasingEnabled', $this->getPurchasingEnabled());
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
     * Sets the creditBalance property value. Current prepaid balance
     * @param float|null $value Value to set for the creditBalance property.
    */
    public function setCreditBalance(?float $value): void {
        $this->creditBalance = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the defaultCountry property value. Country to preselect, from the organization's address
     * @param string|null $value Value to set for the defaultCountry property.
    */
    public function setDefaultCountry(?string $value): void {
        $this->defaultCountry = $value;
    }

    /**
     * Sets the defaultRegion property value. Region to preselect, from the organization's address
     * @param string|null $value Value to set for the defaultRegion property.
    */
    public function setDefaultRegion(?string $value): void {
        $this->defaultRegion = $value;
    }

    /**
     * Sets the includedNumbersRemaining property value. Numbers the organization's plans still pay for (ADR 0443): one per licence plus four for the organization, less the plan-funded numbers its billing family holds
     * @param float|null $value Value to set for the includedNumbersRemaining property.
    */
    public function setIncludedNumbersRemaining(?float $value): void {
        $this->includedNumbersRemaining = $value;
    }

    /**
     * Sets the offerings property value. Number classes on sale for the requested `country`, or for `defaultCountry` when none is given
     * @param array<VoipNumberOfferingAvailability>|null $value Value to set for the offerings property.
    */
    public function setOfferings(?array $value): void {
        $this->offerings = $value;
    }

    /**
     * Sets the purchasingEnabled property value. Whether any carrier is currently selling
     * @param bool|null $value Value to set for the purchasingEnabled property.
    */
    public function setPurchasingEnabled(?bool $value): void {
        $this->purchasingEnabled = $value;
    }

}
