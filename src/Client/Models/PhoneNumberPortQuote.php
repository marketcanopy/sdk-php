<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortQuote implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $monthlyPrice Monthly price, major units, before plan coverage
    */
    private ?float $monthlyPrice = null;
    
    /**
     * @var PhoneNumberPortQuote_offeringKey|null $offeringKey The offeringKey property
    */
    private ?PhoneNumberPortQuote_offeringKey $offeringKey = null;
    
    /**
     * @var bool|null $overridden A reviewer set the price by hand
    */
    private ?bool $overridden = null;
    
    /**
     * @var string|null $provider The porting provider slug that takes the number
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $quotedAt The quotedAt property
    */
    private ?string $quotedAt = null;
    
    /**
     * @var float|null $setupPrice One-time port setup price, major units
    */
    private ?float $setupPrice = null;
    
    /**
     * Instantiates a new PhoneNumberPortQuote and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortQuote
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortQuote {
        return new PhoneNumberPortQuote();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'monthlyPrice' => fn(ParseNode $n) => $o->setMonthlyPrice($n->getFloatValue()),
            'offeringKey' => fn(ParseNode $n) => $o->setOfferingKey($n->getEnumValue(PhoneNumberPortQuote_offeringKey::class)),
            'overridden' => fn(ParseNode $n) => $o->setOverridden($n->getBooleanValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'quotedAt' => fn(ParseNode $n) => $o->setQuotedAt($n->getStringValue()),
            'setupPrice' => fn(ParseNode $n) => $o->setSetupPrice($n->getFloatValue()),
        ];
    }

    /**
     * Gets the monthlyPrice property value. Monthly price, major units, before plan coverage
     * @return float|null
    */
    public function getMonthlyPrice(): ?float {
        return $this->monthlyPrice;
    }

    /**
     * Gets the offeringKey property value. The offeringKey property
     * @return PhoneNumberPortQuote_offeringKey|null
    */
    public function getOfferingKey(): ?PhoneNumberPortQuote_offeringKey {
        return $this->offeringKey;
    }

    /**
     * Gets the overridden property value. A reviewer set the price by hand
     * @return bool|null
    */
    public function getOverridden(): ?bool {
        return $this->overridden;
    }

    /**
     * Gets the provider property value. The porting provider slug that takes the number
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the quotedAt property value. The quotedAt property
     * @return string|null
    */
    public function getQuotedAt(): ?string {
        return $this->quotedAt;
    }

    /**
     * Gets the setupPrice property value. One-time port setup price, major units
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
        $writer->writeFloatValue('monthlyPrice', $this->getMonthlyPrice());
        $writer->writeEnumValue('offeringKey', $this->getOfferingKey());
        $writer->writeBooleanValue('overridden', $this->getOverridden());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('quotedAt', $this->getQuotedAt());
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
     * Sets the monthlyPrice property value. Monthly price, major units, before plan coverage
     * @param float|null $value Value to set for the monthlyPrice property.
    */
    public function setMonthlyPrice(?float $value): void {
        $this->monthlyPrice = $value;
    }

    /**
     * Sets the offeringKey property value. The offeringKey property
     * @param PhoneNumberPortQuote_offeringKey|null $value Value to set for the offeringKey property.
    */
    public function setOfferingKey(?PhoneNumberPortQuote_offeringKey $value): void {
        $this->offeringKey = $value;
    }

    /**
     * Sets the overridden property value. A reviewer set the price by hand
     * @param bool|null $value Value to set for the overridden property.
    */
    public function setOverridden(?bool $value): void {
        $this->overridden = $value;
    }

    /**
     * Sets the provider property value. The porting provider slug that takes the number
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the quotedAt property value. The quotedAt property
     * @param string|null $value Value to set for the quotedAt property.
    */
    public function setQuotedAt(?string $value): void {
        $this->quotedAt = $value;
    }

    /**
     * Sets the setupPrice property value. One-time port setup price, major units
     * @param float|null $value Value to set for the setupPrice property.
    */
    public function setSetupPrice(?float $value): void {
        $this->setupPrice = $value;
    }

}
