<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortCheckNumber implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortCharge|null $charge The charge property
    */
    private ?PhoneNumberPortCharge $charge = null;
    
    /**
     * @var string|null $country ISO 3166-1 alpha-2
    */
    private ?string $country = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var PhoneNumberPortCheckNumber_funding|null $funding The funding property
    */
    private ?PhoneNumberPortCheckNumber_funding $funding = null;
    
    /**
     * @var bool|null $portable The portable property
    */
    private ?bool $portable = null;
    
    /**
     * @var PhoneNumberPortQuote|null $quote The quote property
    */
    private ?PhoneNumberPortQuote $quote = null;
    
    /**
     * @var string|null $reason Why the number can't be ported, in the customer's terms
    */
    private ?string $reason = null;
    
    /**
     * @var PhoneNumberPortCheckNumber_region|null $region The region property
    */
    private ?PhoneNumberPortCheckNumber_region $region = null;
    
    /**
     * @var PhoneNumberPortCheckNumber_type|null $type The type property
    */
    private ?PhoneNumberPortCheckNumber_type $type = null;
    
    /**
     * Instantiates a new PhoneNumberPortCheckNumber and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortCheckNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortCheckNumber {
        return new PhoneNumberPortCheckNumber();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the charge property value. The charge property
     * @return PhoneNumberPortCharge|null
    */
    public function getCharge(): ?PhoneNumberPortCharge {
        return $this->charge;
    }

    /**
     * Gets the country property value. ISO 3166-1 alpha-2
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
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
            'charge' => fn(ParseNode $n) => $o->setCharge($n->getObjectValue([PhoneNumberPortCharge::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'funding' => fn(ParseNode $n) => $o->setFunding($n->getEnumValue(PhoneNumberPortCheckNumber_funding::class)),
            'portable' => fn(ParseNode $n) => $o->setPortable($n->getBooleanValue()),
            'quote' => fn(ParseNode $n) => $o->setQuote($n->getObjectValue([PhoneNumberPortQuote::class, 'createFromDiscriminatorValue'])),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'region' => fn(ParseNode $n) => $o->setRegion($n->getEnumValue(PhoneNumberPortCheckNumber_region::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PhoneNumberPortCheckNumber_type::class)),
        ];
    }

    /**
     * Gets the funding property value. The funding property
     * @return PhoneNumberPortCheckNumber_funding|null
    */
    public function getFunding(): ?PhoneNumberPortCheckNumber_funding {
        return $this->funding;
    }

    /**
     * Gets the portable property value. The portable property
     * @return bool|null
    */
    public function getPortable(): ?bool {
        return $this->portable;
    }

    /**
     * Gets the quote property value. The quote property
     * @return PhoneNumberPortQuote|null
    */
    public function getQuote(): ?PhoneNumberPortQuote {
        return $this->quote;
    }

    /**
     * Gets the reason property value. Why the number can't be ported, in the customer's terms
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the region property value. The region property
     * @return PhoneNumberPortCheckNumber_region|null
    */
    public function getRegion(): ?PhoneNumberPortCheckNumber_region {
        return $this->region;
    }

    /**
     * Gets the type property value. The type property
     * @return PhoneNumberPortCheckNumber_type|null
    */
    public function getType(): ?PhoneNumberPortCheckNumber_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('charge', $this->getCharge());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeEnumValue('funding', $this->getFunding());
        $writer->writeBooleanValue('portable', $this->getPortable());
        $writer->writeObjectValue('quote', $this->getQuote());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeEnumValue('region', $this->getRegion());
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
     * Sets the charge property value. The charge property
     * @param PhoneNumberPortCharge|null $value Value to set for the charge property.
    */
    public function setCharge(?PhoneNumberPortCharge $value): void {
        $this->charge = $value;
    }

    /**
     * Sets the country property value. ISO 3166-1 alpha-2
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the funding property value. The funding property
     * @param PhoneNumberPortCheckNumber_funding|null $value Value to set for the funding property.
    */
    public function setFunding(?PhoneNumberPortCheckNumber_funding $value): void {
        $this->funding = $value;
    }

    /**
     * Sets the portable property value. The portable property
     * @param bool|null $value Value to set for the portable property.
    */
    public function setPortable(?bool $value): void {
        $this->portable = $value;
    }

    /**
     * Sets the quote property value. The quote property
     * @param PhoneNumberPortQuote|null $value Value to set for the quote property.
    */
    public function setQuote(?PhoneNumberPortQuote $value): void {
        $this->quote = $value;
    }

    /**
     * Sets the reason property value. Why the number can't be ported, in the customer's terms
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the region property value. The region property
     * @param PhoneNumberPortCheckNumber_region|null $value Value to set for the region property.
    */
    public function setRegion(?PhoneNumberPortCheckNumber_region $value): void {
        $this->region = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PhoneNumberPortCheckNumber_type|null $value Value to set for the type property.
    */
    public function setType(?PhoneNumberPortCheckNumber_type $value): void {
        $this->type = $value;
    }

}
