<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateUserVoicemailGreeting implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fileKey Uploaded audio file id (required when kind = audio)
    */
    private ?string $fileKey = null;
    
    /**
     * @var UpdateUserVoicemailGreeting_kind|null $kind The kind property
    */
    private ?UpdateUserVoicemailGreeting_kind $kind = null;
    
    /**
     * @var string|null $language ISO 639-1 language code for TTS
    */
    private ?string $language = null;
    
    /**
     * @var string|null $text Spoken text (required when kind = tts)
    */
    private ?string $text = null;
    
    /**
     * @var string|null $voice TTS voice id
    */
    private ?string $voice = null;
    
    /**
     * Instantiates a new UpdateUserVoicemailGreeting and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUserVoicemailGreeting
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUserVoicemailGreeting {
        return new UpdateUserVoicemailGreeting();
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
            'fileKey' => fn(ParseNode $n) => $o->setFileKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(UpdateUserVoicemailGreeting_kind::class)),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileKey property value. Uploaded audio file id (required when kind = audio)
     * @return string|null
    */
    public function getFileKey(): ?string {
        return $this->fileKey;
    }

    /**
     * Gets the kind property value. The kind property
     * @return UpdateUserVoicemailGreeting_kind|null
    */
    public function getKind(): ?UpdateUserVoicemailGreeting_kind {
        return $this->kind;
    }

    /**
     * Gets the language property value. ISO 639-1 language code for TTS
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the text property value. Spoken text (required when kind = tts)
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the voice property value. TTS voice id
     * @return string|null
    */
    public function getVoice(): ?string {
        return $this->voice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fileKey', $this->getFileKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeStringValue('voice', $this->getVoice());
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
     * Sets the fileKey property value. Uploaded audio file id (required when kind = audio)
     * @param string|null $value Value to set for the fileKey property.
    */
    public function setFileKey(?string $value): void {
        $this->fileKey = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param UpdateUserVoicemailGreeting_kind|null $value Value to set for the kind property.
    */
    public function setKind(?UpdateUserVoicemailGreeting_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the language property value. ISO 639-1 language code for TTS
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the text property value. Spoken text (required when kind = tts)
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the voice property value. TTS voice id
     * @param string|null $value Value to set for the voice property.
    */
    public function setVoice(?string $value): void {
        $this->voice = $value;
    }

}
