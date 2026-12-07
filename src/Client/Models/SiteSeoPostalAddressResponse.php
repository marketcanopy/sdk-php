<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteSeoPostalAddressResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $addressCountry The addressCountry property
    */
    private ?string $addressCountry = null;
    
    /**
     * @var string|null $addressLocality The addressLocality property
    */
    private ?string $addressLocality = null;
    
    /**
     * @var string|null $addressRegion The addressRegion property
    */
    private ?string $addressRegion = null;
    
    /**
     * @var string|null $postalCode The postalCode property
    */
    private ?string $postalCode = null;
    
    /**
     * @var string|null $streetAddress The streetAddress property
    */
    private ?string $streetAddress = null;
    
    /**
     * Instantiates a new SiteSeoPostalAddressResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteSeoPostalAddressResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteSeoPostalAddressResponse {
        return new SiteSeoPostalAddressResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the addressCountry property value. The addressCountry property
     * @return string|null
    */
    public function getAddressCountry(): ?string {
        return $this->addressCountry;
    }

    /**
     * Gets the addressLocality property value. The addressLocality property
     * @return string|null
    */
    public function getAddressLocality(): ?string {
        return $this->addressLocality;
    }

    /**
     * Gets the addressRegion property value. The addressRegion property
     * @return string|null
    */
    public function getAddressRegion(): ?string {
        return $this->addressRegion;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'addressCountry' => fn(ParseNode $n) => $o->setAddressCountry($n->getStringValue()),
            'addressLocality' => fn(ParseNode $n) => $o->setAddressLocality($n->getStringValue()),
            'addressRegion' => fn(ParseNode $n) => $o->setAddressRegion($n->getStringValue()),
            'postalCode' => fn(ParseNode $n) => $o->setPostalCode($n->getStringValue()),
            'streetAddress' => fn(ParseNode $n) => $o->setStreetAddress($n->getStringValue()),
        ];
    }

    /**
     * Gets the postalCode property value. The postalCode property
     * @return string|null
    */
    public function getPostalCode(): ?string {
        return $this->postalCode;
    }

    /**
     * Gets the streetAddress property value. The streetAddress property
     * @return string|null
    */
    public function getStreetAddress(): ?string {
        return $this->streetAddress;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('addressCountry', $this->getAddressCountry());
        $writer->writeStringValue('addressLocality', $this->getAddressLocality());
        $writer->writeStringValue('addressRegion', $this->getAddressRegion());
        $writer->writeStringValue('postalCode', $this->getPostalCode());
        $writer->writeStringValue('streetAddress', $this->getStreetAddress());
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
     * Sets the addressCountry property value. The addressCountry property
     * @param string|null $value Value to set for the addressCountry property.
    */
    public function setAddressCountry(?string $value): void {
        $this->addressCountry = $value;
    }

    /**
     * Sets the addressLocality property value. The addressLocality property
     * @param string|null $value Value to set for the addressLocality property.
    */
    public function setAddressLocality(?string $value): void {
        $this->addressLocality = $value;
    }

    /**
     * Sets the addressRegion property value. The addressRegion property
     * @param string|null $value Value to set for the addressRegion property.
    */
    public function setAddressRegion(?string $value): void {
        $this->addressRegion = $value;
    }

    /**
     * Sets the postalCode property value. The postalCode property
     * @param string|null $value Value to set for the postalCode property.
    */
    public function setPostalCode(?string $value): void {
        $this->postalCode = $value;
    }

    /**
     * Sets the streetAddress property value. The streetAddress property
     * @param string|null $value Value to set for the streetAddress property.
    */
    public function setStreetAddress(?string $value): void {
        $this->streetAddress = $value;
    }

}
