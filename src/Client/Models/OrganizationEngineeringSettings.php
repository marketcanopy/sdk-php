<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationEngineeringSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $shareTracesForFixes Share this organization's redacted Canopy traces with the platform for fixes and evaluation cases. Absent means on; false turns it off.
    */
    private ?bool $shareTracesForFixes = null;
    
    /**
     * Instantiates a new OrganizationEngineeringSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationEngineeringSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationEngineeringSettings {
        return new OrganizationEngineeringSettings();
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
            'shareTracesForFixes' => fn(ParseNode $n) => $o->setShareTracesForFixes($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the shareTracesForFixes property value. Share this organization's redacted Canopy traces with the platform for fixes and evaluation cases. Absent means on; false turns it off.
     * @return bool|null
    */
    public function getShareTracesForFixes(): ?bool {
        return $this->shareTracesForFixes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('shareTracesForFixes', $this->getShareTracesForFixes());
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
     * Sets the shareTracesForFixes property value. Share this organization's redacted Canopy traces with the platform for fixes and evaluation cases. Absent means on; false turns it off.
     * @param bool|null $value Value to set for the shareTracesForFixes property.
    */
    public function setShareTracesForFixes(?bool $value): void {
        $this->shareTracesForFixes = $value;
    }

}
