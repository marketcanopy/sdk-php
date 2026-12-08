<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiPlatformControls implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $pinningDisabled Platform staff turned pinning off for this organization.
    */
    private ?bool $pinningDisabled = null;
    
    /**
     * @var bool|null $providerKeysDisabled Platform staff turned own provider keys off for this organization (ADR 0482 decision 7); every key row is `disabled` and turns run on Canopy's keys.
    */
    private ?bool $providerKeysDisabled = null;
    
    /**
     * Instantiates a new OrganizationAiPlatformControls and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiPlatformControls
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiPlatformControls {
        return new OrganizationAiPlatformControls();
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
            'pinningDisabled' => fn(ParseNode $n) => $o->setPinningDisabled($n->getBooleanValue()),
            'providerKeysDisabled' => fn(ParseNode $n) => $o->setProviderKeysDisabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the pinningDisabled property value. Platform staff turned pinning off for this organization.
     * @return bool|null
    */
    public function getPinningDisabled(): ?bool {
        return $this->pinningDisabled;
    }

    /**
     * Gets the providerKeysDisabled property value. Platform staff turned own provider keys off for this organization (ADR 0482 decision 7); every key row is `disabled` and turns run on Canopy's keys.
     * @return bool|null
    */
    public function getProviderKeysDisabled(): ?bool {
        return $this->providerKeysDisabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('pinningDisabled', $this->getPinningDisabled());
        $writer->writeBooleanValue('providerKeysDisabled', $this->getProviderKeysDisabled());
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
     * Sets the pinningDisabled property value. Platform staff turned pinning off for this organization.
     * @param bool|null $value Value to set for the pinningDisabled property.
    */
    public function setPinningDisabled(?bool $value): void {
        $this->pinningDisabled = $value;
    }

    /**
     * Sets the providerKeysDisabled property value. Platform staff turned own provider keys off for this organization (ADR 0482 decision 7); every key row is `disabled` and turns run on Canopy's keys.
     * @param bool|null $value Value to set for the providerKeysDisabled property.
    */
    public function setProviderKeysDisabled(?bool $value): void {
        $this->providerKeysDisabled = $value;
    }

}
