<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipAvailableNumber implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var VoipAvailableNumber_addressRequirement|null $addressRequirement The addressRequirement property
    */
    private ?VoipAvailableNumber_addressRequirement $addressRequirement = null;
    
    /**
     * @var string|null $areaCode Area/NPA code
    */
    private ?string $areaCode = null;
    
    /**
     * @var VoipAvailableNumberCapabilities|null $capabilities The capabilities property
    */
    private ?VoipAvailableNumberCapabilities $capabilities = null;
    
    /**
     * @var string|null $city Carrier city/area name
    */
    private ?string $city = null;
    
    /**
     * @var string|null $country ISO 3166-1 alpha-2
    */
    private ?string $country = null;
    
    /**
     * @var string|null $countryCode Country calling code, no leading +
    */
    private ?string $countryCode = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var bool|null $emergencyCapable Carrier can attach emergency service
    */
    private ?bool $emergencyCapable = null;
    
    /**
     * @var bool|null $included Whether the organization's plans would pay for this number if it were bought now (ADR 0443): every qualifying result is true while one included slot is left. The order decides how many the allowance covers.
    */
    private ?bool $included = null;
    
    /**
     * @var VoipAvailableNumber_includedReason|null $includedReason `included`, or why not: `toll_free` and `mobile` are never included, `over_cost_cap`, `no_cost_quote` and `setup_fee` come from the carrier quote, and `allowance_used` means no included slot is left
    */
    private ?VoipAvailableNumber_includedReason $includedReason = null;
    
    /**
     * @var float|null $monthlyPrice Monthly price charged to the organization, in platform currency. Derived from the carrier quote and the provider catalog pricing rules.
    */
    private ?float $monthlyPrice = null;
    
    /**
     * @var string|null $provider Provider-catalog slug offering this number
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $providerRef Opaque carrier-side reference for ordering
    */
    private ?string $providerRef = null;
    
    /**
     * @var string|null $providerSkuRef Secondary carrier reference (SKU id)
    */
    private ?string $providerSkuRef = null;
    
    /**
     * @var string|null $region Carrier region/state name
    */
    private ?string $region = null;
    
    /**
     * @var float|null $setupPrice One-time activation fee charged on purchase
    */
    private ?float $setupPrice = null;
    
    /**
     * @var VoipAvailableNumber_type|null $type The type property
    */
    private ?VoipAvailableNumber_type $type = null;
    
    /**
     * Instantiates a new VoipAvailableNumber and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipAvailableNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipAvailableNumber {
        return new VoipAvailableNumber();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the addressRequirement property value. The addressRequirement property
     * @return VoipAvailableNumber_addressRequirement|null
    */
    public function getAddressRequirement(): ?VoipAvailableNumber_addressRequirement {
        return $this->addressRequirement;
    }

    /**
     * Gets the areaCode property value. Area/NPA code
     * @return string|null
    */
    public function getAreaCode(): ?string {
        return $this->areaCode;
    }

    /**
     * Gets the capabilities property value. The capabilities property
     * @return VoipAvailableNumberCapabilities|null
    */
    public function getCapabilities(): ?VoipAvailableNumberCapabilities {
        return $this->capabilities;
    }

    /**
     * Gets the city property value. Carrier city/area name
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the country property value. ISO 3166-1 alpha-2
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the countryCode property value. Country calling code, no leading +
     * @return string|null
    */
    public function getCountryCode(): ?string {
        return $this->countryCode;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * Gets the emergencyCapable property value. Carrier can attach emergency service
     * @return bool|null
    */
    public function getEmergencyCapable(): ?bool {
        return $this->emergencyCapable;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'addressRequirement' => fn(ParseNode $n) => $o->setAddressRequirement($n->getEnumValue(VoipAvailableNumber_addressRequirement::class)),
            'areaCode' => fn(ParseNode $n) => $o->setAreaCode($n->getStringValue()),
            'capabilities' => fn(ParseNode $n) => $o->setCapabilities($n->getObjectValue([VoipAvailableNumberCapabilities::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'countryCode' => fn(ParseNode $n) => $o->setCountryCode($n->getStringValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'emergencyCapable' => fn(ParseNode $n) => $o->setEmergencyCapable($n->getBooleanValue()),
            'included' => fn(ParseNode $n) => $o->setIncluded($n->getBooleanValue()),
            'includedReason' => fn(ParseNode $n) => $o->setIncludedReason($n->getEnumValue(VoipAvailableNumber_includedReason::class)),
            'monthlyPrice' => fn(ParseNode $n) => $o->setMonthlyPrice($n->getFloatValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'providerRef' => fn(ParseNode $n) => $o->setProviderRef($n->getStringValue()),
            'providerSkuRef' => fn(ParseNode $n) => $o->setProviderSkuRef($n->getStringValue()),
            'region' => fn(ParseNode $n) => $o->setRegion($n->getStringValue()),
            'setupPrice' => fn(ParseNode $n) => $o->setSetupPrice($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(VoipAvailableNumber_type::class)),
        ];
    }

    /**
     * Gets the included property value. Whether the organization's plans would pay for this number if it were bought now (ADR 0443): every qualifying result is true while one included slot is left. The order decides how many the allowance covers.
     * @return bool|null
    */
    public function getIncluded(): ?bool {
        return $this->included;
    }

    /**
     * Gets the includedReason property value. `included`, or why not: `toll_free` and `mobile` are never included, `over_cost_cap`, `no_cost_quote` and `setup_fee` come from the carrier quote, and `allowance_used` means no included slot is left
     * @return VoipAvailableNumber_includedReason|null
    */
    public function getIncludedReason(): ?VoipAvailableNumber_includedReason {
        return $this->includedReason;
    }

    /**
     * Gets the monthlyPrice property value. Monthly price charged to the organization, in platform currency. Derived from the carrier quote and the provider catalog pricing rules.
     * @return float|null
    */
    public function getMonthlyPrice(): ?float {
        return $this->monthlyPrice;
    }

    /**
     * Gets the provider property value. Provider-catalog slug offering this number
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the providerRef property value. Opaque carrier-side reference for ordering
     * @return string|null
    */
    public function getProviderRef(): ?string {
        return $this->providerRef;
    }

    /**
     * Gets the providerSkuRef property value. Secondary carrier reference (SKU id)
     * @return string|null
    */
    public function getProviderSkuRef(): ?string {
        return $this->providerSkuRef;
    }

    /**
     * Gets the region property value. Carrier region/state name
     * @return string|null
    */
    public function getRegion(): ?string {
        return $this->region;
    }

    /**
     * Gets the setupPrice property value. One-time activation fee charged on purchase
     * @return float|null
    */
    public function getSetupPrice(): ?float {
        return $this->setupPrice;
    }

    /**
     * Gets the type property value. The type property
     * @return VoipAvailableNumber_type|null
    */
    public function getType(): ?VoipAvailableNumber_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('addressRequirement', $this->getAddressRequirement());
        $writer->writeStringValue('areaCode', $this->getAreaCode());
        $writer->writeObjectValue('capabilities', $this->getCapabilities());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('countryCode', $this->getCountryCode());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeBooleanValue('emergencyCapable', $this->getEmergencyCapable());
        $writer->writeBooleanValue('included', $this->getIncluded());
        $writer->writeEnumValue('includedReason', $this->getIncludedReason());
        $writer->writeFloatValue('monthlyPrice', $this->getMonthlyPrice());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('providerRef', $this->getProviderRef());
        $writer->writeStringValue('providerSkuRef', $this->getProviderSkuRef());
        $writer->writeStringValue('region', $this->getRegion());
        $writer->writeFloatValue('setupPrice', $this->getSetupPrice());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the addressRequirement property value. The addressRequirement property
     * @param VoipAvailableNumber_addressRequirement|null $value Value to set for the addressRequirement property.
    */
    public function setAddressRequirement(?VoipAvailableNumber_addressRequirement $value): void {
        $this->addressRequirement = $value;
    }

    /**
     * Sets the areaCode property value. Area/NPA code
     * @param string|null $value Value to set for the areaCode property.
    */
    public function setAreaCode(?string $value): void {
        $this->areaCode = $value;
    }

    /**
     * Sets the capabilities property value. The capabilities property
     * @param VoipAvailableNumberCapabilities|null $value Value to set for the capabilities property.
    */
    public function setCapabilities(?VoipAvailableNumberCapabilities $value): void {
        $this->capabilities = $value;
    }

    /**
     * Sets the city property value. Carrier city/area name
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the country property value. ISO 3166-1 alpha-2
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the countryCode property value. Country calling code, no leading +
     * @param string|null $value Value to set for the countryCode property.
    */
    public function setCountryCode(?string $value): void {
        $this->countryCode = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the emergencyCapable property value. Carrier can attach emergency service
     * @param bool|null $value Value to set for the emergencyCapable property.
    */
    public function setEmergencyCapable(?bool $value): void {
        $this->emergencyCapable = $value;
    }

    /**
     * Sets the included property value. Whether the organization's plans would pay for this number if it were bought now (ADR 0443): every qualifying result is true while one included slot is left. The order decides how many the allowance covers.
     * @param bool|null $value Value to set for the included property.
    */
    public function setIncluded(?bool $value): void {
        $this->included = $value;
    }

    /**
     * Sets the includedReason property value. `included`, or why not: `toll_free` and `mobile` are never included, `over_cost_cap`, `no_cost_quote` and `setup_fee` come from the carrier quote, and `allowance_used` means no included slot is left
     * @param VoipAvailableNumber_includedReason|null $value Value to set for the includedReason property.
    */
    public function setIncludedReason(?VoipAvailableNumber_includedReason $value): void {
        $this->includedReason = $value;
    }

    /**
     * Sets the monthlyPrice property value. Monthly price charged to the organization, in platform currency. Derived from the carrier quote and the provider catalog pricing rules.
     * @param float|null $value Value to set for the monthlyPrice property.
    */
    public function setMonthlyPrice(?float $value): void {
        $this->monthlyPrice = $value;
    }

    /**
     * Sets the provider property value. Provider-catalog slug offering this number
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the providerRef property value. Opaque carrier-side reference for ordering
     * @param string|null $value Value to set for the providerRef property.
    */
    public function setProviderRef(?string $value): void {
        $this->providerRef = $value;
    }

    /**
     * Sets the providerSkuRef property value. Secondary carrier reference (SKU id)
     * @param string|null $value Value to set for the providerSkuRef property.
    */
    public function setProviderSkuRef(?string $value): void {
        $this->providerSkuRef = $value;
    }

    /**
     * Sets the region property value. Carrier region/state name
     * @param string|null $value Value to set for the region property.
    */
    public function setRegion(?string $value): void {
        $this->region = $value;
    }

    /**
     * Sets the setupPrice property value. One-time activation fee charged on purchase
     * @param float|null $value Value to set for the setupPrice property.
    */
    public function setSetupPrice(?float $value): void {
        $this->setupPrice = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param VoipAvailableNumber_type|null $value Value to set for the type property.
    */
    public function setType(?VoipAvailableNumber_type $value): void {
        $this->type = $value;
    }

}
