<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LabeledAddress implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $county The county property
    */
    private ?string $county = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var string|null $postalCode The postalCode property
    */
    private ?string $postalCode = null;
    
    /**
     * @var LabeledAddress_state|null $state The state property
    */
    private ?LabeledAddress_state $state = null;
    
    /**
     * @var string|null $street1 The street1 property
    */
    private ?string $street1 = null;
    
    /**
     * @var string|null $street2 The street2 property
    */
    private ?string $street2 = null;
    
    /**
     * Instantiates a new LabeledAddress and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCountry('US');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LabeledAddress
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LabeledAddress {
        return new LabeledAddress();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the county property value. The county property
     * @return string|null
    */
    public function getCounty(): ?string {
        return $this->county;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'county' => fn(ParseNode $n) => $o->setCounty($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'postalCode' => fn(ParseNode $n) => $o->setPostalCode($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(LabeledAddress_state::class)),
            'street1' => fn(ParseNode $n) => $o->setStreet1($n->getStringValue()),
            'street2' => fn(ParseNode $n) => $o->setStreet2($n->getStringValue()),
        ];
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the postalCode property value. The postalCode property
     * @return string|null
    */
    public function getPostalCode(): ?string {
        return $this->postalCode;
    }

    /**
     * Gets the state property value. The state property
     * @return LabeledAddress_state|null
    */
    public function getState(): ?LabeledAddress_state {
        return $this->state;
    }

    /**
     * Gets the street1 property value. The street1 property
     * @return string|null
    */
    public function getStreet1(): ?string {
        return $this->street1;
    }

    /**
     * Gets the street2 property value. The street2 property
     * @return string|null
    */
    public function getStreet2(): ?string {
        return $this->street2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('county', $this->getCounty());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('postalCode', $this->getPostalCode());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('street1', $this->getStreet1());
        $writer->writeStringValue('street2', $this->getStreet2());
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
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the county property value. The county property
     * @param string|null $value Value to set for the county property.
    */
    public function setCounty(?string $value): void {
        $this->county = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the postalCode property value. The postalCode property
     * @param string|null $value Value to set for the postalCode property.
    */
    public function setPostalCode(?string $value): void {
        $this->postalCode = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param LabeledAddress_state|null $value Value to set for the state property.
    */
    public function setState(?LabeledAddress_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the street1 property value. The street1 property
     * @param string|null $value Value to set for the street1 property.
    */
    public function setStreet1(?string $value): void {
        $this->street1 = $value;
    }

    /**
     * Sets the street2 property value. The street2 property
     * @param string|null $value Value to set for the street2 property.
    */
    public function setStreet2(?string $value): void {
        $this->street2 = $value;
    }

}
