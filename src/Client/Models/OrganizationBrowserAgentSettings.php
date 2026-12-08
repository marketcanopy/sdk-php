<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationBrowserAgentSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultOption The browser option runs start on when none is named; absent means the deployment default.
    */
    private ?string $defaultOption = null;
    
    /**
     * @var float|null $maxActiveRuns The most browser runs active in the organization at once, idle browsers included; absent means 6.
    */
    private ?float $maxActiveRuns = null;
    
    /**
     * Instantiates a new OrganizationBrowserAgentSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationBrowserAgentSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationBrowserAgentSettings {
        return new OrganizationBrowserAgentSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultOption property value. The browser option runs start on when none is named; absent means the deployment default.
     * @return string|null
    */
    public function getDefaultOption(): ?string {
        return $this->defaultOption;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultOption' => fn(ParseNode $n) => $o->setDefaultOption($n->getStringValue()),
            'maxActiveRuns' => fn(ParseNode $n) => $o->setMaxActiveRuns($n->getFloatValue()),
        ];
    }

    /**
     * Gets the maxActiveRuns property value. The most browser runs active in the organization at once, idle browsers included; absent means 6.
     * @return float|null
    */
    public function getMaxActiveRuns(): ?float {
        return $this->maxActiveRuns;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultOption', $this->getDefaultOption());
        $writer->writeFloatValue('maxActiveRuns', $this->getMaxActiveRuns());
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
     * Sets the defaultOption property value. The browser option runs start on when none is named; absent means the deployment default.
     * @param string|null $value Value to set for the defaultOption property.
    */
    public function setDefaultOption(?string $value): void {
        $this->defaultOption = $value;
    }

    /**
     * Sets the maxActiveRuns property value. The most browser runs active in the organization at once, idle browsers included; absent means 6.
     * @param float|null $value Value to set for the maxActiveRuns property.
    */
    public function setMaxActiveRuns(?float $value): void {
        $this->maxActiveRuns = $value;
    }

}
