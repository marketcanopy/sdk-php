<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrVoicemailSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationSeconds Recorded message length in seconds, when known
    */
    private ?float $durationSeconds = null;
    
    /**
     * @var string|null $id Voicemail message id
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $receivedAt When the voicemail was received
    */
    private ?DateTime $receivedAt = null;
    
    /**
     * @var float|null $sizeBytes Recorded audio size in bytes, when known
    */
    private ?float $sizeBytes = null;
    
    /**
     * Instantiates a new CdrVoicemailSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoicemailSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoicemailSummary {
        return new CdrVoicemailSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationSeconds property value. Recorded message length in seconds, when known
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
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'receivedAt' => fn(ParseNode $n) => $o->setReceivedAt($n->getDateTimeValue()),
            'sizeBytes' => fn(ParseNode $n) => $o->setSizeBytes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. Voicemail message id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the receivedAt property value. When the voicemail was received
     * @return DateTime|null
    */
    public function getReceivedAt(): ?DateTime {
        return $this->receivedAt;
    }

    /**
     * Gets the sizeBytes property value. Recorded audio size in bytes, when known
     * @return float|null
    */
    public function getSizeBytes(): ?float {
        return $this->sizeBytes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationSeconds', $this->getDurationSeconds());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('receivedAt', $this->getReceivedAt());
        $writer->writeFloatValue('sizeBytes', $this->getSizeBytes());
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
     * Sets the durationSeconds property value. Recorded message length in seconds, when known
     * @param float|null $value Value to set for the durationSeconds property.
    */
    public function setDurationSeconds(?float $value): void {
        $this->durationSeconds = $value;
    }

    /**
     * Sets the id property value. Voicemail message id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the receivedAt property value. When the voicemail was received
     * @param DateTime|null $value Value to set for the receivedAt property.
    */
    public function setReceivedAt(?DateTime $value): void {
        $this->receivedAt = $value;
    }

    /**
     * Sets the sizeBytes property value. Recorded audio size in bytes, when known
     * @param float|null $value Value to set for the sizeBytes property.
    */
    public function setSizeBytes(?float $value): void {
        $this->sizeBytes = $value;
    }

}
