<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrRecordingMeta implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationSeconds Recording duration in seconds
    */
    private ?float $durationSeconds = null;
    
    /**
     * @var string|null $providerUrl Provider recording URL (initially stored)
    */
    private ?string $providerUrl = null;
    
    /**
     * @var string|null $recordingUrl Platform recording URL (after copy to storage)
    */
    private ?string $recordingUrl = null;
    
    /**
     * Instantiates a new CdrRecordingMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrRecordingMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrRecordingMeta {
        return new CdrRecordingMeta();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationSeconds property value. Recording duration in seconds
     * @return float|null
    */
    public function getDurationSeconds(): ?float {
        return $this->durationSeconds;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'durationSeconds' => fn(ParseNode $n) => $o->setDurationSeconds($n->getFloatValue()),
            'providerUrl' => fn(ParseNode $n) => $o->setProviderUrl($n->getStringValue()),
            'recordingUrl' => fn(ParseNode $n) => $o->setRecordingUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the providerUrl property value. Provider recording URL (initially stored)
     * @return string|null
    */
    public function getProviderUrl(): ?string {
        return $this->providerUrl;
    }

    /**
     * Gets the recordingUrl property value. Platform recording URL (after copy to storage)
     * @return string|null
    */
    public function getRecordingUrl(): ?string {
        return $this->recordingUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationSeconds', $this->getDurationSeconds());
        $writer->writeStringValue('providerUrl', $this->getProviderUrl());
        $writer->writeStringValue('recordingUrl', $this->getRecordingUrl());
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
     * Sets the durationSeconds property value. Recording duration in seconds
     * @param float|null $value Value to set for the durationSeconds property.
    */
    public function setDurationSeconds(?float $value): void {
        $this->durationSeconds = $value;
    }

    /**
     * Sets the providerUrl property value. Provider recording URL (initially stored)
     * @param string|null $value Value to set for the providerUrl property.
    */
    public function setProviderUrl(?string $value): void {
        $this->providerUrl = $value;
    }

    /**
     * Sets the recordingUrl property value. Platform recording URL (after copy to storage)
     * @param string|null $value Value to set for the recordingUrl property.
    */
    public function setRecordingUrl(?string $value): void {
        $this->recordingUrl = $value;
    }

}
