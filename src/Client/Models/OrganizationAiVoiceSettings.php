<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiVoiceSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $engineChoice Platform staff let this organization choose its voice agents' speech recognition and voice engines. Absent means the platform sets them.
    */
    private ?bool $engineChoice = null;
    
    /**
     * Instantiates a new OrganizationAiVoiceSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiVoiceSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiVoiceSettings {
        return new OrganizationAiVoiceSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the engineChoice property value. Platform staff let this organization choose its voice agents' speech recognition and voice engines. Absent means the platform sets them.
     * @return bool|null
    */
    public function getEngineChoice(): ?bool {
        return $this->engineChoice;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'engineChoice' => fn(ParseNode $n) => $o->setEngineChoice($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('engineChoice', $this->getEngineChoice());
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
     * Sets the engineChoice property value. Platform staff let this organization choose its voice agents' speech recognition and voice engines. Absent means the platform sets them.
     * @param bool|null $value Value to set for the engineChoice property.
    */
    public function setEngineChoice(?bool $value): void {
        $this->engineChoice = $value;
    }

}
