<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipVoicemailTranscript implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $confidence Provider-reported confidence in the range 0..1
    */
    private ?float $confidence = null;
    
    /**
     * @var string|null $language Language code requested of the provider
    */
    private ?string $language = null;
    
    /**
     * @var string|null $model Speech-to-text model used
    */
    private ?string $model = null;
    
    /**
     * @var string|null $provider Speech-to-text provider used
    */
    private ?string $provider = null;
    
    /**
     * @var VoipVoicemailTranscript_status|null $status Transcription lifecycle state
    */
    private ?VoipVoicemailTranscript_status $status = null;
    
    /**
     * @var string|null $text Transcribed text (present when status = completed)
    */
    private ?string $text = null;
    
    /**
     * @var DateTime|null $transcribedAt When the transcript was produced
    */
    private ?DateTime $transcribedAt = null;
    
    /**
     * Instantiates a new VoipVoicemailTranscript and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipVoicemailTranscript
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipVoicemailTranscript {
        return new VoipVoicemailTranscript();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the confidence property value. Provider-reported confidence in the range 0..1
     * @return float|null
    */
    public function getConfidence(): ?float {
        return $this->confidence;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'confidence' => fn(ParseNode $n) => $o->setConfidence($n->getFloatValue()),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VoipVoicemailTranscript_status::class)),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'transcribedAt' => fn(ParseNode $n) => $o->setTranscribedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the language property value. Language code requested of the provider
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the model property value. Speech-to-text model used
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the provider property value. Speech-to-text provider used
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the status property value. Transcription lifecycle state
     * @return VoipVoicemailTranscript_status|null
    */
    public function getStatus(): ?VoipVoicemailTranscript_status {
        return $this->status;
    }

    /**
     * Gets the text property value. Transcribed text (present when status = completed)
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the transcribedAt property value. When the transcript was produced
     * @return DateTime|null
    */
    public function getTranscribedAt(): ?DateTime {
        return $this->transcribedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('confidence', $this->getConfidence());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeDateTimeValue('transcribedAt', $this->getTranscribedAt());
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
     * Sets the confidence property value. Provider-reported confidence in the range 0..1
     * @param float|null $value Value to set for the confidence property.
    */
    public function setConfidence(?float $value): void {
        $this->confidence = $value;
    }

    /**
     * Sets the language property value. Language code requested of the provider
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the model property value. Speech-to-text model used
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the provider property value. Speech-to-text provider used
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the status property value. Transcription lifecycle state
     * @param VoipVoicemailTranscript_status|null $value Value to set for the status property.
    */
    public function setStatus(?VoipVoicemailTranscript_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the text property value. Transcribed text (present when status = completed)
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the transcribedAt property value. When the transcript was produced
     * @param DateTime|null $value Value to set for the transcribedAt property.
    */
    public function setTranscribedAt(?DateTime $value): void {
        $this->transcribedAt = $value;
    }

}
