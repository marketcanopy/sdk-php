<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrVoipRecording implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationSec Recording duration in seconds
    */
    private ?float $durationSec = null;
    
    /**
     * @var string|null $path Storage key of the call recording (e.g. {orgId}/recordings/{YYYY}/{MM}/{DD}/{cdrId}.wav)
    */
    private ?string $path = null;
    
    /**
     * @var DateTime|null $startedAt When session recording started
    */
    private ?DateTime $startedAt = null;
    
    /**
     * Instantiates a new CdrVoipRecording and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoipRecording
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoipRecording {
        return new CdrVoipRecording();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationSec property value. Recording duration in seconds
     * @return float|null
    */
    public function getDurationSec(): ?float {
        return $this->durationSec;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'durationSec' => fn(ParseNode $n) => $o->setDurationSec($n->getFloatValue()),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the path property value. Storage key of the call recording (e.g. {orgId}/recordings/{YYYY}/{MM}/{DD}/{cdrId}.wav)
     * @return string|null
    */
    public function getPath(): ?string {
        return $this->path;
    }

    /**
     * Gets the startedAt property value. When session recording started
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationSec', $this->getDurationSec());
        $writer->writeStringValue('path', $this->getPath());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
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
     * Sets the durationSec property value. Recording duration in seconds
     * @param float|null $value Value to set for the durationSec property.
    */
    public function setDurationSec(?float $value): void {
        $this->durationSec = $value;
    }

    /**
     * Sets the path property value. Storage key of the call recording (e.g. {orgId}/recordings/{YYYY}/{MM}/{DD}/{cdrId}.wav)
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->path = $value;
    }

    /**
     * Sets the startedAt property value. When session recording started
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

}
