<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortPricingInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var float|null $monthlyPrice Monthly price, major units
    */
    private ?float $monthlyPrice = null;
    
    /**
     * @var string|null $provider Re-quote the number from this porting provider
    */
    private ?string $provider = null;
    
    /**
     * @var float|null $setupPrice Setup price, major units
    */
    private ?float $setupPrice = null;
    
    /**
     * Instantiates a new PhoneNumberPortPricingInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortPricingInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortPricingInput {
        return new PhoneNumberPortPricingInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'monthlyPrice' => fn(ParseNode $n) => $o->setMonthlyPrice($n->getFloatValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'setupPrice' => fn(ParseNode $n) => $o->setSetupPrice($n->getFloatValue()),
        ];
    }

    /**
     * Gets the monthlyPrice property value. Monthly price, major units
     * @return float|null
    */
    public function getMonthlyPrice(): ?float {
        return $this->monthlyPrice;
    }

    /**
     * Gets the provider property value. Re-quote the number from this porting provider
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the setupPrice property value. Setup price, major units
     * @return float|null
    */
    public function getSetupPrice(): ?float {
        return $this->setupPrice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeFloatValue('monthlyPrice', $this->getMonthlyPrice());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeFloatValue('setupPrice', $this->getSetupPrice());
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
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the monthlyPrice property value. Monthly price, major units
     * @param float|null $value Value to set for the monthlyPrice property.
    */
    public function setMonthlyPrice(?float $value): void {
        $this->monthlyPrice = $value;
    }

    /**
     * Sets the provider property value. Re-quote the number from this porting provider
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the setupPrice property value. Setup price, major units
     * @param float|null $value Value to set for the setupPrice property.
    */
    public function setSetupPrice(?float $value): void {
        $this->setupPrice = $value;
    }

}
