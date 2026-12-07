<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationMessageVoiceMetadata implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationMs Provider-measured duration in milliseconds
    */
    private ?float $durationMs = null;
    
    /**
     * @var string|null $errorCode The errorCode property
    */
    private ?string $errorCode = null;
    
    /**
     * @var bool|null $retryable The retryable property
    */
    private ?bool $retryable = null;
    
    /**
     * @var ConversationMessageVoiceMetadata_transcriptionStatus|null $transcriptionStatus The transcriptionStatus property
    */
    private ?ConversationMessageVoiceMetadata_transcriptionStatus $transcriptionStatus = null;
    
    /**
     * Instantiates a new ConversationMessageVoiceMetadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationMessageVoiceMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationMessageVoiceMetadata {
        return new ConversationMessageVoiceMetadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationMs property value. Provider-measured duration in milliseconds
     * @return float|null
    */
    public function getDurationMs(): ?float {
        return $this->durationMs;
    }

    /**
     * Gets the errorCode property value. The errorCode property
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->errorCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'durationMs' => fn(ParseNode $n) => $o->setDurationMs($n->getFloatValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'retryable' => fn(ParseNode $n) => $o->setRetryable($n->getBooleanValue()),
            'transcriptionStatus' => fn(ParseNode $n) => $o->setTranscriptionStatus($n->getEnumValue(ConversationMessageVoiceMetadata_transcriptionStatus::class)),
        ];
    }

    /**
     * Gets the retryable property value. The retryable property
     * @return bool|null
    */
    public function getRetryable(): ?bool {
        return $this->retryable;
    }

    /**
     * Gets the transcriptionStatus property value. The transcriptionStatus property
     * @return ConversationMessageVoiceMetadata_transcriptionStatus|null
    */
    public function getTranscriptionStatus(): ?ConversationMessageVoiceMetadata_transcriptionStatus {
        return $this->transcriptionStatus;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationMs', $this->getDurationMs());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeBooleanValue('retryable', $this->getRetryable());
        $writer->writeEnumValue('transcriptionStatus', $this->getTranscriptionStatus());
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
     * Sets the durationMs property value. Provider-measured duration in milliseconds
     * @param float|null $value Value to set for the durationMs property.
    */
    public function setDurationMs(?float $value): void {
        $this->durationMs = $value;
    }

    /**
     * Sets the errorCode property value. The errorCode property
     * @param string|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?string $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the retryable property value. The retryable property
     * @param bool|null $value Value to set for the retryable property.
    */
    public function setRetryable(?bool $value): void {
        $this->retryable = $value;
    }

    /**
     * Sets the transcriptionStatus property value. The transcriptionStatus property
     * @param ConversationMessageVoiceMetadata_transcriptionStatus|null $value Value to set for the transcriptionStatus property.
    */
    public function setTranscriptionStatus(?ConversationMessageVoiceMetadata_transcriptionStatus $value): void {
        $this->transcriptionStatus = $value;
    }

}
