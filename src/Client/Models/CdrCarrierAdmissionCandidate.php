<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCarrierAdmissionCandidate implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CdrCarrierTerms|null $buy Carrier terms in the carrier native currency
    */
    private ?CdrCarrierTerms $buy = null;
    
    /**
     * @var string|null $carrierProviderId Carrier provider catalog id
    */
    private ?string $carrierProviderId = null;
    
    /**
     * @var string|null $carrierTrunkRef Carrier trunk id
    */
    private ?string $carrierTrunkRef = null;
    
    /**
     * @var string|null $rateTier Pooling tier for this carrier: standard or premium
    */
    private ?string $rateTier = null;
    
    /**
     * @var CdrCarrierTerms|null $sell Customer terms, always USD
    */
    private ?CdrCarrierTerms $sell = null;
    
    /**
     * Instantiates a new CdrCarrierAdmissionCandidate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCarrierAdmissionCandidate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCarrierAdmissionCandidate {
        return new CdrCarrierAdmissionCandidate();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the buy property value. Carrier terms in the carrier native currency
     * @return CdrCarrierTerms|null
    */
    public function getBuy(): ?CdrCarrierTerms {
        return $this->buy;
    }

    /**
     * Gets the carrierProviderId property value. Carrier provider catalog id
     * @return string|null
    */
    public function getCarrierProviderId(): ?string {
        return $this->carrierProviderId;
    }

    /**
     * Gets the carrierTrunkRef property value. Carrier trunk id
     * @return string|null
    */
    public function getCarrierTrunkRef(): ?string {
        return $this->carrierTrunkRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'buy' => fn(ParseNode $n) => $o->setBuy($n->getObjectValue([CdrCarrierTerms::class, 'createFromDiscriminatorValue'])),
            'carrierProviderId' => fn(ParseNode $n) => $o->setCarrierProviderId($n->getStringValue()),
            'carrierTrunkRef' => fn(ParseNode $n) => $o->setCarrierTrunkRef($n->getStringValue()),
            'rateTier' => fn(ParseNode $n) => $o->setRateTier($n->getStringValue()),
            'sell' => fn(ParseNode $n) => $o->setSell($n->getObjectValue([CdrCarrierTerms::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the rateTier property value. Pooling tier for this carrier: standard or premium
     * @return string|null
    */
    public function getRateTier(): ?string {
        return $this->rateTier;
    }

    /**
     * Gets the sell property value. Customer terms, always USD
     * @return CdrCarrierTerms|null
    */
    public function getSell(): ?CdrCarrierTerms {
        return $this->sell;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('buy', $this->getBuy());
        $writer->writeStringValue('carrierProviderId', $this->getCarrierProviderId());
        $writer->writeStringValue('carrierTrunkRef', $this->getCarrierTrunkRef());
        $writer->writeStringValue('rateTier', $this->getRateTier());
        $writer->writeObjectValue('sell', $this->getSell());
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
     * Sets the buy property value. Carrier terms in the carrier native currency
     * @param CdrCarrierTerms|null $value Value to set for the buy property.
    */
    public function setBuy(?CdrCarrierTerms $value): void {
        $this->buy = $value;
    }

    /**
     * Sets the carrierProviderId property value. Carrier provider catalog id
     * @param string|null $value Value to set for the carrierProviderId property.
    */
    public function setCarrierProviderId(?string $value): void {
        $this->carrierProviderId = $value;
    }

    /**
     * Sets the carrierTrunkRef property value. Carrier trunk id
     * @param string|null $value Value to set for the carrierTrunkRef property.
    */
    public function setCarrierTrunkRef(?string $value): void {
        $this->carrierTrunkRef = $value;
    }

    /**
     * Sets the rateTier property value. Pooling tier for this carrier: standard or premium
     * @param string|null $value Value to set for the rateTier property.
    */
    public function setRateTier(?string $value): void {
        $this->rateTier = $value;
    }

    /**
     * Sets the sell property value. Customer terms, always USD
     * @param CdrCarrierTerms|null $value Value to set for the sell property.
    */
    public function setSell(?CdrCarrierTerms $value): void {
        $this->sell = $value;
    }

}
