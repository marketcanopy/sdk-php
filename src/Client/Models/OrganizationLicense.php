<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationLicense implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $licenseNumber The licenseNumber property
    */
    private ?string $licenseNumber = null;
    
    /**
     * @var OrganizationLicense_state|null $state The state property
    */
    private ?OrganizationLicense_state $state = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new OrganizationLicense and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationLicense
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationLicense {
        return new OrganizationLicense();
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
            'licenseNumber' => fn(ParseNode $n) => $o->setLicenseNumber($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(OrganizationLicense_state::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the licenseNumber property value. The licenseNumber property
     * @return string|null
    */
    public function getLicenseNumber(): ?string {
        return $this->licenseNumber;
    }

    /**
     * Gets the state property value. The state property
     * @return OrganizationLicense_state|null
    */
    public function getState(): ?OrganizationLicense_state {
        return $this->state;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('licenseNumber', $this->getLicenseNumber());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('type', $this->getType());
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
     * Sets the licenseNumber property value. The licenseNumber property
     * @param string|null $value Value to set for the licenseNumber property.
    */
    public function setLicenseNumber(?string $value): void {
        $this->licenseNumber = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param OrganizationLicense_state|null $value Value to set for the state property.
    */
    public function setState(?OrganizationLicense_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
