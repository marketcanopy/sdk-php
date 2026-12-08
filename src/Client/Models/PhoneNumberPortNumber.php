<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortNumber implements AdditionalDataHolder, Parsable 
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
     * @var string|null $focDate The date the carrier committed
    */
    private ?string $focDate = null;
    
    /**
     * @var PhoneNumberPortNumber_funding|null $funding The funding property
    */
    private ?PhoneNumberPortNumber_funding $funding = null;
    
    /**
     * @var bool|null $hasPin Whether a PIN for this number was given
    */
    private ?bool $hasPin = null;
    
    /**
     * @var string|null $phoneNumberId The phone number created when it ported
    */
    private ?string $phoneNumberId = null;
    
    /**
     * @var string|null $portedAt The portedAt property
    */
    private ?string $portedAt = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $providerNumberId The providerNumberId property
    */
    private ?string $providerNumberId = null;
    
    /**
     * @var string|null $providerOrderRef The providerOrderRef property
    */
    private ?string $providerOrderRef = null;
    
    /**
     * @var PhoneNumberPortQuote|null $quote The quote property
    */
    private ?PhoneNumberPortQuote $quote = null;
    
    /**
     * @var PhoneNumberPortReason|null $reason The reason property
    */
    private ?PhoneNumberPortReason $reason = null;
    
    /**
     * @var PhoneNumberPortNumber_status|null $status The status property
    */
    private ?PhoneNumberPortNumber_status $status = null;
    
    /**
     * @var string|null $submittedAt When it was filed with the carrier
    */
    private ?string $submittedAt = null;
    
    /**
     * @var PhoneNumberPortNumber_type|null $type The type property
    */
    private ?PhoneNumberPortNumber_type $type = null;
    
    /**
     * Instantiates a new PhoneNumberPortNumber and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortNumber {
        return new PhoneNumberPortNumber();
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
            'focDate' => fn(ParseNode $n) => $o->setFocDate($n->getStringValue()),
            'funding' => fn(ParseNode $n) => $o->setFunding($n->getEnumValue(PhoneNumberPortNumber_funding::class)),
            'hasPin' => fn(ParseNode $n) => $o->setHasPin($n->getBooleanValue()),
            'phoneNumberId' => fn(ParseNode $n) => $o->setPhoneNumberId($n->getStringValue()),
            'portedAt' => fn(ParseNode $n) => $o->setPortedAt($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'providerNumberId' => fn(ParseNode $n) => $o->setProviderNumberId($n->getStringValue()),
            'providerOrderRef' => fn(ParseNode $n) => $o->setProviderOrderRef($n->getStringValue()),
            'quote' => fn(ParseNode $n) => $o->setQuote($n->getObjectValue([PhoneNumberPortQuote::class, 'createFromDiscriminatorValue'])),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getObjectValue([PhoneNumberPortReason::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PhoneNumberPortNumber_status::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PhoneNumberPortNumber_type::class)),
        ];
    }

    /**
     * Gets the focDate property value. The date the carrier committed
     * @return string|null
    */
    public function getFocDate(): ?string {
        return $this->focDate;
    }

    /**
     * Gets the funding property value. The funding property
     * @return PhoneNumberPortNumber_funding|null
    */
    public function getFunding(): ?PhoneNumberPortNumber_funding {
        return $this->funding;
    }

    /**
     * Gets the hasPin property value. Whether a PIN for this number was given
     * @return bool|null
    */
    public function getHasPin(): ?bool {
        return $this->hasPin;
    }

    /**
     * Gets the phoneNumberId property value. The phone number created when it ported
     * @return string|null
    */
    public function getPhoneNumberId(): ?string {
        return $this->phoneNumberId;
    }

    /**
     * Gets the portedAt property value. The portedAt property
     * @return string|null
    */
    public function getPortedAt(): ?string {
        return $this->portedAt;
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the providerNumberId property value. The providerNumberId property
     * @return string|null
    */
    public function getProviderNumberId(): ?string {
        return $this->providerNumberId;
    }

    /**
     * Gets the providerOrderRef property value. The providerOrderRef property
     * @return string|null
    */
    public function getProviderOrderRef(): ?string {
        return $this->providerOrderRef;
    }

    /**
     * Gets the quote property value. The quote property
     * @return PhoneNumberPortQuote|null
    */
    public function getQuote(): ?PhoneNumberPortQuote {
        return $this->quote;
    }

    /**
     * Gets the reason property value. The reason property
     * @return PhoneNumberPortReason|null
    */
    public function getReason(): ?PhoneNumberPortReason {
        return $this->reason;
    }

    /**
     * Gets the status property value. The status property
     * @return PhoneNumberPortNumber_status|null
    */
    public function getStatus(): ?PhoneNumberPortNumber_status {
        return $this->status;
    }

    /**
     * Gets the submittedAt property value. When it was filed with the carrier
     * @return string|null
    */
    public function getSubmittedAt(): ?string {
        return $this->submittedAt;
    }

    /**
     * Gets the type property value. The type property
     * @return PhoneNumberPortNumber_type|null
    */
    public function getType(): ?PhoneNumberPortNumber_type {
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
        $writer->writeStringValue('focDate', $this->getFocDate());
        $writer->writeEnumValue('funding', $this->getFunding());
        $writer->writeBooleanValue('hasPin', $this->getHasPin());
        $writer->writeStringValue('phoneNumberId', $this->getPhoneNumberId());
        $writer->writeStringValue('portedAt', $this->getPortedAt());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('providerNumberId', $this->getProviderNumberId());
        $writer->writeStringValue('providerOrderRef', $this->getProviderOrderRef());
        $writer->writeObjectValue('quote', $this->getQuote());
        $writer->writeObjectValue('reason', $this->getReason());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('submittedAt', $this->getSubmittedAt());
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
     * Sets the focDate property value. The date the carrier committed
     * @param string|null $value Value to set for the focDate property.
    */
    public function setFocDate(?string $value): void {
        $this->focDate = $value;
    }

    /**
     * Sets the funding property value. The funding property
     * @param PhoneNumberPortNumber_funding|null $value Value to set for the funding property.
    */
    public function setFunding(?PhoneNumberPortNumber_funding $value): void {
        $this->funding = $value;
    }

    /**
     * Sets the hasPin property value. Whether a PIN for this number was given
     * @param bool|null $value Value to set for the hasPin property.
    */
    public function setHasPin(?bool $value): void {
        $this->hasPin = $value;
    }

    /**
     * Sets the phoneNumberId property value. The phone number created when it ported
     * @param string|null $value Value to set for the phoneNumberId property.
    */
    public function setPhoneNumberId(?string $value): void {
        $this->phoneNumberId = $value;
    }

    /**
     * Sets the portedAt property value. The portedAt property
     * @param string|null $value Value to set for the portedAt property.
    */
    public function setPortedAt(?string $value): void {
        $this->portedAt = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the providerNumberId property value. The providerNumberId property
     * @param string|null $value Value to set for the providerNumberId property.
    */
    public function setProviderNumberId(?string $value): void {
        $this->providerNumberId = $value;
    }

    /**
     * Sets the providerOrderRef property value. The providerOrderRef property
     * @param string|null $value Value to set for the providerOrderRef property.
    */
    public function setProviderOrderRef(?string $value): void {
        $this->providerOrderRef = $value;
    }

    /**
     * Sets the quote property value. The quote property
     * @param PhoneNumberPortQuote|null $value Value to set for the quote property.
    */
    public function setQuote(?PhoneNumberPortQuote $value): void {
        $this->quote = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param PhoneNumberPortReason|null $value Value to set for the reason property.
    */
    public function setReason(?PhoneNumberPortReason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PhoneNumberPortNumber_status|null $value Value to set for the status property.
    */
    public function setStatus(?PhoneNumberPortNumber_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submittedAt property value. When it was filed with the carrier
     * @param string|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?string $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PhoneNumberPortNumber_type|null $value Value to set for the type property.
    */
    public function setType(?PhoneNumberPortNumber_type $value): void {
        $this->type = $value;
    }

}
