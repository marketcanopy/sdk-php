<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SiteSeoOrganizationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteSeoPostalAddressResponse|null $address The address property
    */
    private ?SiteSeoPostalAddressResponse $address = null;
    
    /**
     * @var array<string>|null $areaServed The areaServed property
    */
    private ?array $areaServed = null;
    
    /**
     * @var SiteSeoGeoResponse|null $geo The geo property
    */
    private ?SiteSeoGeoResponse $geo = null;
    
    /**
     * @var array<string>|null $openingHours The openingHours property
    */
    private ?array $openingHours = null;
    
    /**
     * @var SiteSeoOrganizationResponse_type|null $type The type property
    */
    private ?SiteSeoOrganizationResponse_type $type = null;
    
    /**
     * Instantiates a new SiteSeoOrganizationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteSeoOrganizationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteSeoOrganizationResponse {
        return new SiteSeoOrganizationResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return SiteSeoPostalAddressResponse|null
    */
    public function getAddress(): ?SiteSeoPostalAddressResponse {
        return $this->address;
    }

    /**
     * Gets the areaServed property value. The areaServed property
     * @return array<string>|null
    */
    public function getAreaServed(): ?array {
        return $this->areaServed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([SiteSeoPostalAddressResponse::class, 'createFromDiscriminatorValue'])),
            'areaServed' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAreaServed($val);
            },
            'geo' => fn(ParseNode $n) => $o->setGeo($n->getObjectValue([SiteSeoGeoResponse::class, 'createFromDiscriminatorValue'])),
            'openingHours' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOpeningHours($val);
            },
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(SiteSeoOrganizationResponse_type::class)),
        ];
    }

    /**
     * Gets the geo property value. The geo property
     * @return SiteSeoGeoResponse|null
    */
    public function getGeo(): ?SiteSeoGeoResponse {
        return $this->geo;
    }

    /**
     * Gets the openingHours property value. The openingHours property
     * @return array<string>|null
    */
    public function getOpeningHours(): ?array {
        return $this->openingHours;
    }

    /**
     * Gets the type property value. The type property
     * @return SiteSeoOrganizationResponse_type|null
    */
    public function getType(): ?SiteSeoOrganizationResponse_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeCollectionOfPrimitiveValues('areaServed', $this->getAreaServed());
        $writer->writeObjectValue('geo', $this->getGeo());
        $writer->writeCollectionOfPrimitiveValues('openingHours', $this->getOpeningHours());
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
     * Sets the address property value. The address property
     * @param SiteSeoPostalAddressResponse|null $value Value to set for the address property.
    */
    public function setAddress(?SiteSeoPostalAddressResponse $value): void {
        $this->address = $value;
    }

    /**
     * Sets the areaServed property value. The areaServed property
     * @param array<string>|null $value Value to set for the areaServed property.
    */
    public function setAreaServed(?array $value): void {
        $this->areaServed = $value;
    }

    /**
     * Sets the geo property value. The geo property
     * @param SiteSeoGeoResponse|null $value Value to set for the geo property.
    */
    public function setGeo(?SiteSeoGeoResponse $value): void {
        $this->geo = $value;
    }

    /**
     * Sets the openingHours property value. The openingHours property
     * @param array<string>|null $value Value to set for the openingHours property.
    */
    public function setOpeningHours(?array $value): void {
        $this->openingHours = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param SiteSeoOrganizationResponse_type|null $value Value to set for the type property.
    */
    public function setType(?SiteSeoOrganizationResponse_type $value): void {
        $this->type = $value;
    }

}
