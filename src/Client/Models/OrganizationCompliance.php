<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationCompliance implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $disclosureText Pre-composed human-readable disclosure paragraph
    */
    private ?string $disclosureText = null;
    
    /**
     * @var array<OrganizationLicense>|null $licenses The licenses property
    */
    private ?array $licenses = null;
    
    /**
     * @var string|null $marketingName Marketing or DBA name used in customer-facing communications
    */
    private ?string $marketingName = null;
    
    /**
     * Instantiates a new OrganizationCompliance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCompliance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCompliance {
        return new OrganizationCompliance();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the disclosureText property value. Pre-composed human-readable disclosure paragraph
     * @return string|null
    */
    public function getDisclosureText(): ?string {
        return $this->disclosureText;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'disclosureText' => fn(ParseNode $n) => $o->setDisclosureText($n->getStringValue()),
            'licenses' => fn(ParseNode $n) => $o->setLicenses($n->getCollectionOfObjectValues([OrganizationLicense::class, 'createFromDiscriminatorValue'])),
            'marketingName' => fn(ParseNode $n) => $o->setMarketingName($n->getStringValue()),
        ];
    }

    /**
     * Gets the licenses property value. The licenses property
     * @return array<OrganizationLicense>|null
    */
    public function getLicenses(): ?array {
        return $this->licenses;
    }

    /**
     * Gets the marketingName property value. Marketing or DBA name used in customer-facing communications
     * @return string|null
    */
    public function getMarketingName(): ?string {
        return $this->marketingName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('disclosureText', $this->getDisclosureText());
        $writer->writeCollectionOfObjectValues('licenses', $this->getLicenses());
        $writer->writeStringValue('marketingName', $this->getMarketingName());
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
     * Sets the disclosureText property value. Pre-composed human-readable disclosure paragraph
     * @param string|null $value Value to set for the disclosureText property.
    */
    public function setDisclosureText(?string $value): void {
        $this->disclosureText = $value;
    }

    /**
     * Sets the licenses property value. The licenses property
     * @param array<OrganizationLicense>|null $value Value to set for the licenses property.
    */
    public function setLicenses(?array $value): void {
        $this->licenses = $value;
    }

    /**
     * Sets the marketingName property value. Marketing or DBA name used in customer-facing communications
     * @param string|null $value Value to set for the marketingName property.
    */
    public function setMarketingName(?string $value): void {
        $this->marketingName = $value;
    }

}
