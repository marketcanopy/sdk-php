<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApplicationAddressDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city City
    */
    private ?string $city = null;
    
    /**
     * @var string|null $country Country code (e.g., "US")
    */
    private ?string $country = null;
    
    /**
     * @var string|null $county County (e.g., "Los Angeles") from Google Places administrative_area_level_2
    */
    private ?string $county = null;
    
    /**
     * @var string|null $formatted Full formatted address string from Google Places
    */
    private ?string $formatted = null;
    
    /**
     * @var string|null $state State code (e.g., "MA")
    */
    private ?string $state = null;
    
    /**
     * @var string|null $street1 Street address line 1 (e.g., "123 Main St")
    */
    private ?string $street1 = null;
    
    /**
     * @var string|null $street2 Street address line 2 (e.g., "Suite 200") — user-entered
    */
    private ?string $street2 = null;
    
    /**
     * @var string|null $zip ZIP/postal code
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new ApplicationAddressDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApplicationAddressDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApplicationAddressDto {
        return new ApplicationAddressDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. City
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the country property value. Country code (e.g., "US")
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the county property value. County (e.g., "Los Angeles") from Google Places administrative_area_level_2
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
            'formatted' => fn(ParseNode $n) => $o->setFormatted($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'street1' => fn(ParseNode $n) => $o->setStreet1($n->getStringValue()),
            'street2' => fn(ParseNode $n) => $o->setStreet2($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
        ];
    }

    /**
     * Gets the formatted property value. Full formatted address string from Google Places
     * @return string|null
    */
    public function getFormatted(): ?string {
        return $this->formatted;
    }

    /**
     * Gets the state property value. State code (e.g., "MA")
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the street1 property value. Street address line 1 (e.g., "123 Main St")
     * @return string|null
    */
    public function getStreet1(): ?string {
        return $this->street1;
    }

    /**
     * Gets the street2 property value. Street address line 2 (e.g., "Suite 200") — user-entered
     * @return string|null
    */
    public function getStreet2(): ?string {
        return $this->street2;
    }

    /**
     * Gets the zip property value. ZIP/postal code
     * @return string|null
    */
    public function getZip(): ?string {
        return $this->zip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('county', $this->getCounty());
        $writer->writeStringValue('formatted', $this->getFormatted());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeStringValue('street1', $this->getStreet1());
        $writer->writeStringValue('street2', $this->getStreet2());
        $writer->writeStringValue('zip', $this->getZip());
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
     * Sets the city property value. City
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the country property value. Country code (e.g., "US")
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the county property value. County (e.g., "Los Angeles") from Google Places administrative_area_level_2
     * @param string|null $value Value to set for the county property.
    */
    public function setCounty(?string $value): void {
        $this->county = $value;
    }

    /**
     * Sets the formatted property value. Full formatted address string from Google Places
     * @param string|null $value Value to set for the formatted property.
    */
    public function setFormatted(?string $value): void {
        $this->formatted = $value;
    }

    /**
     * Sets the state property value. State code (e.g., "MA")
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the street1 property value. Street address line 1 (e.g., "123 Main St")
     * @param string|null $value Value to set for the street1 property.
    */
    public function setStreet1(?string $value): void {
        $this->street1 = $value;
    }

    /**
     * Sets the street2 property value. Street address line 2 (e.g., "Suite 200") — user-entered
     * @param string|null $value Value to set for the street2 property.
    */
    public function setStreet2(?string $value): void {
        $this->street2 = $value;
    }

    /**
     * Sets the zip property value. ZIP/postal code
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
