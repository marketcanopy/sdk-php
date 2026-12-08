<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<OrganizationAiSettings_allowedProviders>|null $allowedProviders Model providers assistant turns may use, fallbacks included. Absent or empty means no restriction.
    */
    private ?array $allowedProviders = null;
    
    /**
     * @var OrganizationAiExtraUsageSettings|null $extraUsage The extraUsage property
    */
    private ?OrganizationAiExtraUsageSettings $extraUsage = null;
    
    /**
     * @var OrganizationAiModelPolicy|null $modelPolicy The modelPolicy property
    */
    private ?OrganizationAiModelPolicy $modelPolicy = null;
    
    /**
     * @var OrganizationAiPinningSettings|null $pinning The pinning property
    */
    private ?OrganizationAiPinningSettings $pinning = null;
    
    /**
     * @var OrganizationAiPlatformControls|null $platform The platform property
    */
    private ?OrganizationAiPlatformControls $platform = null;
    
    /**
     * @var OrganizationAiProviderKeySettings|null $providerKeys The providerKeys property
    */
    private ?OrganizationAiProviderKeySettings $providerKeys = null;
    
    /**
     * @var OrganizationAiVoiceSettings|null $voice The voice property
    */
    private ?OrganizationAiVoiceSettings $voice = null;
    
    /**
     * Instantiates a new OrganizationAiSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiSettings {
        return new OrganizationAiSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowedProviders property value. Model providers assistant turns may use, fallbacks included. Absent or empty means no restriction.
     * @return array<OrganizationAiSettings_allowedProviders>|null
    */
    public function getAllowedProviders(): ?array {
        return $this->allowedProviders;
    }

    /**
     * Gets the extraUsage property value. The extraUsage property
     * @return OrganizationAiExtraUsageSettings|null
    */
    public function getExtraUsage(): ?OrganizationAiExtraUsageSettings {
        return $this->extraUsage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowedProviders' => fn(ParseNode $n) => $o->setAllowedProviders($n->getCollectionOfEnumValues(OrganizationAiSettings_allowedProviders::class)),
            'extraUsage' => fn(ParseNode $n) => $o->setExtraUsage($n->getObjectValue([OrganizationAiExtraUsageSettings::class, 'createFromDiscriminatorValue'])),
            'modelPolicy' => fn(ParseNode $n) => $o->setModelPolicy($n->getObjectValue([OrganizationAiModelPolicy::class, 'createFromDiscriminatorValue'])),
            'pinning' => fn(ParseNode $n) => $o->setPinning($n->getObjectValue([OrganizationAiPinningSettings::class, 'createFromDiscriminatorValue'])),
            'platform' => fn(ParseNode $n) => $o->setPlatform($n->getObjectValue([OrganizationAiPlatformControls::class, 'createFromDiscriminatorValue'])),
            'providerKeys' => fn(ParseNode $n) => $o->setProviderKeys($n->getObjectValue([OrganizationAiProviderKeySettings::class, 'createFromDiscriminatorValue'])),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getObjectValue([OrganizationAiVoiceSettings::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the modelPolicy property value. The modelPolicy property
     * @return OrganizationAiModelPolicy|null
    */
    public function getModelPolicy(): ?OrganizationAiModelPolicy {
        return $this->modelPolicy;
    }

    /**
     * Gets the pinning property value. The pinning property
     * @return OrganizationAiPinningSettings|null
    */
    public function getPinning(): ?OrganizationAiPinningSettings {
        return $this->pinning;
    }

    /**
     * Gets the platform property value. The platform property
     * @return OrganizationAiPlatformControls|null
    */
    public function getPlatform(): ?OrganizationAiPlatformControls {
        return $this->platform;
    }

    /**
     * Gets the providerKeys property value. The providerKeys property
     * @return OrganizationAiProviderKeySettings|null
    */
    public function getProviderKeys(): ?OrganizationAiProviderKeySettings {
        return $this->providerKeys;
    }

    /**
     * Gets the voice property value. The voice property
     * @return OrganizationAiVoiceSettings|null
    */
    public function getVoice(): ?OrganizationAiVoiceSettings {
        return $this->voice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('allowedProviders', $this->getAllowedProviders());
        $writer->writeObjectValue('extraUsage', $this->getExtraUsage());
        $writer->writeObjectValue('modelPolicy', $this->getModelPolicy());
        $writer->writeObjectValue('pinning', $this->getPinning());
        $writer->writeObjectValue('platform', $this->getPlatform());
        $writer->writeObjectValue('providerKeys', $this->getProviderKeys());
        $writer->writeObjectValue('voice', $this->getVoice());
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
     * Sets the allowedProviders property value. Model providers assistant turns may use, fallbacks included. Absent or empty means no restriction.
     * @param array<OrganizationAiSettings_allowedProviders>|null $value Value to set for the allowedProviders property.
    */
    public function setAllowedProviders(?array $value): void {
        $this->allowedProviders = $value;
    }

    /**
     * Sets the extraUsage property value. The extraUsage property
     * @param OrganizationAiExtraUsageSettings|null $value Value to set for the extraUsage property.
    */
    public function setExtraUsage(?OrganizationAiExtraUsageSettings $value): void {
        $this->extraUsage = $value;
    }

    /**
     * Sets the modelPolicy property value. The modelPolicy property
     * @param OrganizationAiModelPolicy|null $value Value to set for the modelPolicy property.
    */
    public function setModelPolicy(?OrganizationAiModelPolicy $value): void {
        $this->modelPolicy = $value;
    }

    /**
     * Sets the pinning property value. The pinning property
     * @param OrganizationAiPinningSettings|null $value Value to set for the pinning property.
    */
    public function setPinning(?OrganizationAiPinningSettings $value): void {
        $this->pinning = $value;
    }

    /**
     * Sets the platform property value. The platform property
     * @param OrganizationAiPlatformControls|null $value Value to set for the platform property.
    */
    public function setPlatform(?OrganizationAiPlatformControls $value): void {
        $this->platform = $value;
    }

    /**
     * Sets the providerKeys property value. The providerKeys property
     * @param OrganizationAiProviderKeySettings|null $value Value to set for the providerKeys property.
    */
    public function setProviderKeys(?OrganizationAiProviderKeySettings $value): void {
        $this->providerKeys = $value;
    }

    /**
     * Sets the voice property value. The voice property
     * @param OrganizationAiVoiceSettings|null $value Value to set for the voice property.
    */
    public function setVoice(?OrganizationAiVoiceSettings $value): void {
        $this->voice = $value;
    }

}
