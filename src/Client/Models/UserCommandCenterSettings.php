<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserCommandCenterSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $briefOnOpen The briefOnOpen property
    */
    private ?bool $briefOnOpen = null;
    
    /**
     * @var string|null $profileId The assistant profile Canopy runs for this person.
    */
    private ?string $profileId = null;
    
    /**
     * @var bool|null $voiceEnabled The voiceEnabled property
    */
    private ?bool $voiceEnabled = null;
    
    /**
     * Instantiates a new UserCommandCenterSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserCommandCenterSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserCommandCenterSettings {
        return new UserCommandCenterSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the briefOnOpen property value. The briefOnOpen property
     * @return bool|null
    */
    public function getBriefOnOpen(): ?bool {
        return $this->briefOnOpen;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'briefOnOpen' => fn(ParseNode $n) => $o->setBriefOnOpen($n->getBooleanValue()),
            'profileId' => fn(ParseNode $n) => $o->setProfileId($n->getStringValue()),
            'voiceEnabled' => fn(ParseNode $n) => $o->setVoiceEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the profileId property value. The assistant profile Canopy runs for this person.
     * @return string|null
    */
    public function getProfileId(): ?string {
        return $this->profileId;
    }

    /**
     * Gets the voiceEnabled property value. The voiceEnabled property
     * @return bool|null
    */
    public function getVoiceEnabled(): ?bool {
        return $this->voiceEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('briefOnOpen', $this->getBriefOnOpen());
        $writer->writeStringValue('profileId', $this->getProfileId());
        $writer->writeBooleanValue('voiceEnabled', $this->getVoiceEnabled());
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
     * Sets the briefOnOpen property value. The briefOnOpen property
     * @param bool|null $value Value to set for the briefOnOpen property.
    */
    public function setBriefOnOpen(?bool $value): void {
        $this->briefOnOpen = $value;
    }

    /**
     * Sets the profileId property value. The assistant profile Canopy runs for this person.
     * @param string|null $value Value to set for the profileId property.
    */
    public function setProfileId(?string $value): void {
        $this->profileId = $value;
    }

    /**
     * Sets the voiceEnabled property value. The voiceEnabled property
     * @param bool|null $value Value to set for the voiceEnabled property.
    */
    public function setVoiceEnabled(?bool $value): void {
        $this->voiceEnabled = $value;
    }

}
