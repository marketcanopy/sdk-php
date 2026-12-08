<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiProviderKeySettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoKeyedOnly Auto runs only on keyed providers. Ignored unless useFor is all. Absent means false.
    */
    private ?bool $autoKeyedOnly = null;
    
    /**
     * @var OrganizationAiProviderKeySettings_onKeyFailure|null $onKeyFailure When a key fails: stop the turn, or continue on Canopy's key at the published rate. Absent means stop.
    */
    private ?OrganizationAiProviderKeySettings_onKeyFailure $onKeyFailure = null;
    
    /**
     * @var OrganizationAiProviderKeySettings_useFor|null $useFor Which turns run on the keys: every model whose provider has a key, or only models members choose. Absent means all.
    */
    private ?OrganizationAiProviderKeySettings_useFor $useFor = null;
    
    /**
     * Instantiates a new OrganizationAiProviderKeySettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiProviderKeySettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiProviderKeySettings {
        return new OrganizationAiProviderKeySettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoKeyedOnly property value. Auto runs only on keyed providers. Ignored unless useFor is all. Absent means false.
     * @return bool|null
    */
    public function getAutoKeyedOnly(): ?bool {
        return $this->autoKeyedOnly;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoKeyedOnly' => fn(ParseNode $n) => $o->setAutoKeyedOnly($n->getBooleanValue()),
            'onKeyFailure' => fn(ParseNode $n) => $o->setOnKeyFailure($n->getEnumValue(OrganizationAiProviderKeySettings_onKeyFailure::class)),
            'useFor' => fn(ParseNode $n) => $o->setUseFor($n->getEnumValue(OrganizationAiProviderKeySettings_useFor::class)),
        ];
    }

    /**
     * Gets the onKeyFailure property value. When a key fails: stop the turn, or continue on Canopy's key at the published rate. Absent means stop.
     * @return OrganizationAiProviderKeySettings_onKeyFailure|null
    */
    public function getOnKeyFailure(): ?OrganizationAiProviderKeySettings_onKeyFailure {
        return $this->onKeyFailure;
    }

    /**
     * Gets the useFor property value. Which turns run on the keys: every model whose provider has a key, or only models members choose. Absent means all.
     * @return OrganizationAiProviderKeySettings_useFor|null
    */
    public function getUseFor(): ?OrganizationAiProviderKeySettings_useFor {
        return $this->useFor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoKeyedOnly', $this->getAutoKeyedOnly());
        $writer->writeEnumValue('onKeyFailure', $this->getOnKeyFailure());
        $writer->writeEnumValue('useFor', $this->getUseFor());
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
     * Sets the autoKeyedOnly property value. Auto runs only on keyed providers. Ignored unless useFor is all. Absent means false.
     * @param bool|null $value Value to set for the autoKeyedOnly property.
    */
    public function setAutoKeyedOnly(?bool $value): void {
        $this->autoKeyedOnly = $value;
    }

    /**
     * Sets the onKeyFailure property value. When a key fails: stop the turn, or continue on Canopy's key at the published rate. Absent means stop.
     * @param OrganizationAiProviderKeySettings_onKeyFailure|null $value Value to set for the onKeyFailure property.
    */
    public function setOnKeyFailure(?OrganizationAiProviderKeySettings_onKeyFailure $value): void {
        $this->onKeyFailure = $value;
    }

    /**
     * Sets the useFor property value. Which turns run on the keys: every model whose provider has a key, or only models members choose. Absent means all.
     * @param OrganizationAiProviderKeySettings_useFor|null $value Value to set for the useFor property.
    */
    public function setUseFor(?OrganizationAiProviderKeySettings_useFor $value): void {
        $this->useFor = $value;
    }

}
