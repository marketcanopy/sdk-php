<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAdvertisingSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $instantIssueOnly When true, the public ad page feeds advertise only instant-issue products; when false they include every product the site can sell. Off by default.
    */
    private ?bool $instantIssueOnly = null;
    
    /**
     * Instantiates a new OrganizationAdvertisingSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setInstantIssueOnly(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAdvertisingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAdvertisingSettings {
        return new OrganizationAdvertisingSettings();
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
            'instantIssueOnly' => fn(ParseNode $n) => $o->setInstantIssueOnly($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the instantIssueOnly property value. When true, the public ad page feeds advertise only instant-issue products; when false they include every product the site can sell. Off by default.
     * @return bool|null
    */
    public function getInstantIssueOnly(): ?bool {
        return $this->instantIssueOnly;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('instantIssueOnly', $this->getInstantIssueOnly());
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
     * Sets the instantIssueOnly property value. When true, the public ad page feeds advertise only instant-issue products; when false they include every product the site can sell. Off by default.
     * @param bool|null $value Value to set for the instantIssueOnly property.
    */
    public function setInstantIssueOnly(?bool $value): void {
        $this->instantIssueOnly = $value;
    }

}
