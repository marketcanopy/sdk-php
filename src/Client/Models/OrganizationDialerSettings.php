<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationDialerSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoRecordEnabled When true, dialer sessions may be recorded automatically where supported.
    */
    private ?bool $autoRecordEnabled = null;
    
    /**
     * @var bool|null $predictiveModeEnabled When true, predictive dialing behavior is enabled for the embedded dialer.
    */
    private ?bool $predictiveModeEnabled = null;
    
    /**
     * Instantiates a new OrganizationDialerSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoRecordEnabled(false);
        $this->setPredictiveModeEnabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationDialerSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationDialerSettings {
        return new OrganizationDialerSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoRecordEnabled property value. When true, dialer sessions may be recorded automatically where supported.
     * @return bool|null
    */
    public function getAutoRecordEnabled(): ?bool {
        return $this->autoRecordEnabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoRecordEnabled' => fn(ParseNode $n) => $o->setAutoRecordEnabled($n->getBooleanValue()),
            'predictiveModeEnabled' => fn(ParseNode $n) => $o->setPredictiveModeEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the predictiveModeEnabled property value. When true, predictive dialing behavior is enabled for the embedded dialer.
     * @return bool|null
    */
    public function getPredictiveModeEnabled(): ?bool {
        return $this->predictiveModeEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoRecordEnabled', $this->getAutoRecordEnabled());
        $writer->writeBooleanValue('predictiveModeEnabled', $this->getPredictiveModeEnabled());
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
     * Sets the autoRecordEnabled property value. When true, dialer sessions may be recorded automatically where supported.
     * @param bool|null $value Value to set for the autoRecordEnabled property.
    */
    public function setAutoRecordEnabled(?bool $value): void {
        $this->autoRecordEnabled = $value;
    }

    /**
     * Sets the predictiveModeEnabled property value. When true, predictive dialing behavior is enabled for the embedded dialer.
     * @param bool|null $value Value to set for the predictiveModeEnabled property.
    */
    public function setPredictiveModeEnabled(?bool $value): void {
        $this->predictiveModeEnabled = $value;
    }

}
